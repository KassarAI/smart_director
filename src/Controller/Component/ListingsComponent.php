<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\ORM\Table;

/**
 * Shared logic of the two marketplace modules: offers and demands.
 *
 * Both tables have the same shape (only the column prefix differs) and both are
 * managed from two places: the admin panel and the owner's dashboard. The four
 * controllers keep the standard index / save / delete actions and hand the work
 * that would otherwise be copied four times to this component.
 *
 * Load it with ['model' => 'Offers', 'field' => 'offer'] or
 * ['model' => 'Demands', 'field' => 'demand'].
 *
 * @property \App\Controller\Component\ImagesComponent $Images
 * @property \App\Controller\Component\DoComponent $Do
 */
class ListingsComponent extends Component
{
    /** `*_photos` is a varchar(255) holding a JSON list of file names */
    public const MAX_PHOTOS = 5;
    public const MAX_PHOTO_BYTES = 3 * 1024 * 1024;
    public const MAX_PHOTO_WIDTH = 1600;
    public const THUMB = ['doThumb' => true, 'w' => 400, 'h' => 300, 'dst' => 'thumb'];

    /** Most rows a record keeps under configs.specs / configs.features */
    public const MAX_ROWS = 20;

    protected $components = ['Images', 'Do'];

    protected $_defaultConfig = [
        'model' => 'Offers',
        'field' => 'offer',
    ];

    public function table(): Table
    {
        return $this->getController()->fetchTable($this->getConfig('model'));
    }

    /** Column name for this module: col('title') is offer_title or demand_title. */
    public function col(string $name): string
    {
        return $this->getConfig('field') . '_' . $name;
    }

    /** Photo folder under webroot/img, as the admin getPhoto() helper expects it. */
    public function photoFolder(): string
    {
        return strtolower((string)$this->getConfig('model')) . '_photos';
    }

    public function contain(): array
    {
        return [
            'Categories' => ['fields' => ['id', 'category_name']],
            'Companies' => ['fields' => ['id', 'company_name']],
            'Users' => ['fields' => ['id', 'user_fullname', 'email']],
        ];
    }

    /**
     * Query conditions from a search form.
     *
     * @param array $search search fields posted by the list page
     * @param int|null $ownerId limit the list to this user's records (dashboard)
     */
    public function conditions(array $search, ?int $ownerId = null): array
    {
        $alias = $this->getConfig('model') . '.';
        $likeFields = [$this->col('title'), $this->col('desc')];
        $exactFields = ['id', 'category_id', 'company_id', 'user_id', 'rec_state', $this->col('currency')];
        $conditions = $ownerId ? [$alias . 'user_id' => $ownerId] : [];

        foreach ($search as $col => $val) {
            if (is_array($val) || (empty($val) && $val !== '0' && $val !== 0)) {
                continue;
            }
            if ($col === 'from') {
                $conditions[$alias . 'stat_created > '] = $val;
            }
            if ($col === 'to') {
                $conditions[$alias . 'stat_created < '] = $val;
            }
            if (in_array($col, $likeFields, true)) {
                $conditions[$alias . $col . ' LIKE '] = '%' . $val . '%';
            }
            if (in_array($col, $exactFields, true)) {
                $conditions[$alias . $col] = $val;
            }
        }

        return $conditions;
    }

    /** Sort order from the `col` / `direction` query params; unknown columns fall back to newest first. */
    public function order(?string $col, ?string $direction): array
    {
        $sortable = ['id', 'rec_state', 'stat_created', 'stat_updated', $this->col('title'), $this->col('price')];
        $col = in_array($col, $sortable, true) ? $col : 'id';

        return [$this->getConfig('model') . '.' . $col => strtoupper((string)$direction) === 'ASC' ? 'ASC' : 'DESC'];
    }

    /**
     * A record as the Vue pages read it: photos always a list of file names and
     * configs always {specs: [{name, value}], features: [text]}.
     *
     * @param \Cake\Datasource\EntityInterface|array $record
     */
    public function present($record): array
    {
        $row = (array)$this->Do->convertJson($record);

        $photos = $row[$this->col('photos')] ?? [];
        if (!is_array($photos)) {
            $photos = trim((string)$photos) === '' ? [] : [(string)$photos];
        }
        $row[$this->col('photos')] = array_values(array_map('strval', $photos));

        $configs = is_array($row[$this->col('configs')] ?? null) ? $row[$this->col('configs')] : [];
        $specs = [];
        foreach ((array)($configs['specs'] ?? []) as $name => $value) {
            if (!is_array($value)) {
                $specs[] = ['name' => (string)$name, 'value' => (string)$value];
            }
        }
        $features = [];
        foreach ((array)($configs['features'] ?? []) as $feature) {
            if (!is_array($feature)) {
                $features[] = (string)$feature;
            }
        }
        $row[$this->col('configs')] = ['specs' => $specs, 'features' => $features];

        return $row;
    }

    /**
     * Create or update one record, including its photos.
     *
     * @param array $dt posted record; `img` holds new photos as [{tmp_name: data URL}],
     *                  `*_photos` the already stored file names the user kept
     * @param int|null $ownerId the signed-in user when saving from the dashboard: the record is
     *                          theirs and they cannot touch anyone else's. Null in the admin panel,
     *                          where the owner comes from `user_id` and `rec_state` is editable.
     * @return array response payload: status SUCCESS with the saved record, or FAIL with msg + field errors
     */
    public function save(array $dt, ?int $ownerId = null): array
    {
        $table = $this->table();
        $id = (int)($dt['id'] ?? 0);

        if ($id > 0) {
            $rec = $table->find()->where(['id' => $id] + ($ownerId ? ['user_id' => $ownerId] : []))->first();
            if (!$rec) {
                return $this->fail(__('Record not found'));
            }
        } else {
            $rec = $table->newEmptyEntity();
        }

        $errors = [];

        // Owner and company: a record always belongs to a user and to that user's company
        $userId = $ownerId ?: (int)($dt['user_id'] ?? 0);
        $owner = $userId
            ? $table->Users->find()->select(['id', 'company_id'])->where(['id' => $userId, 'rec_state !=' => 2])->first()
            : null;
        $hasCompany = $owner && $owner->company_id && $table->Companies->exists(['id' => $owner->company_id]);
        if ($ownerId && !$hasCompany) {
            return $this->fail(__('Please complete your company profile first'));
        }
        if (!$owner) {
            $errors['user_id'] = ['required' => __('Please choose the owner')];
        } elseif (!$hasCompany) {
            $errors['user_id'] = ['company' => __('This user has no company profile yet')];
        }

        $title = trim((string)($dt[$this->col('title')] ?? ''));
        if ($title === '') {
            $errors[$this->col('title')] = ['_empty' => __('Please enter a title')];
        }

        $video = trim((string)($dt[$this->col('videos')] ?? ''));
        if ($video !== '' && (mb_strlen($video) > 255 || !preg_match('#^https?://#i', $video) || !filter_var($video, FILTER_VALIDATE_URL))) {
            $errors[$this->col('videos')] = ['url' => __('Please enter a valid video link (https://...)')];
        }

        $price = $dt[$this->col('price')] ?? null;
        if ($price === null || $price === '') {
            $price = null;
        } elseif (!is_numeric($price) || $price < 0 || $price > 2147483647) {
            $errors[$this->col('price')] = ['numeric' => __('Please enter a valid price')];
        } else {
            $price = (int)round((float)$price);
        }

        $currencies = (array)Configure::read('currencies');
        $currency = (int)($dt[$this->col('currency')] ?? 0);
        if (!isset($currencies[$currency])) {
            $currency = $price === null ? null : (int)array_key_first($currencies);
        }

        $categoryId = (int)($dt['category_id'] ?? 0);
        if ($categoryId && !$table->Categories->exists(['id' => $categoryId, 'rec_state !=' => 2])) {
            $categoryId = 0;
        }

        // Photos: keep the stored ones the form still lists, add the new uploads
        $stored = $this->storedPhotos($rec);
        $kept = array_key_exists($this->col('photos'), $dt)
            ? array_values(array_intersect($stored, array_map('strval', (array)$dt[$this->col('photos')])))
            : $stored;
        $uploads = $this->uploads($dt['img'] ?? []);
        if ($uploads === null) {
            $errors[$this->col('photos')] = ['image' => __('Photos must be PNG, JPG or WebP images of up to 3 MB each')];
        } elseif (count($kept) + count($uploads) > self::MAX_PHOTOS) {
            $errors[$this->col('photos')] = ['max' => __('You can add up to {0} photos', self::MAX_PHOTOS)];
        }

        if ($errors) {
            return $this->fail(current(current($errors)), $errors);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'user_id' => $owner->id,
            'company_id' => $owner->company_id,
            'category_id' => $categoryId ?: null,
            $this->col('title') => mb_substr($title, 0, 255),
            $this->col('desc') => mb_substr(trim((string)($dt[$this->col('desc')] ?? '')), 0, 5000) ?: null,
            $this->col('videos') => $video ?: null,
            $this->col('price') => $price,
            $this->col('currency') => $currency,
            $this->col('configs') => $this->encodeConfigs($dt[$this->col('configs')] ?? []),
            'stat_updated' => $now,
        ];
        if ($rec->isNew()) {
            $data['stat_created'] = $now;
            // Dashboard records go live at once, like company profiles; admins pick the state
            $data['rec_state'] = ($ownerId || !empty($dt['rec_state'] ?? 1)) ? 1 : 0;
        } elseif (!$ownerId && isset($dt['rec_state'])) {
            $data['rec_state'] = empty($dt['rec_state']) ? 0 : 1;
        }

        $rec = $table->patchEntity($rec, $data);
        if ($rec->getErrors()) {
            return $this->fail(__('Please check the form and try again'), $rec->getErrors());
        }

        $added = $this->storeUploads($uploads);
        if ($added === null) {
            return $this->fail(__('Could not save the photos, please try again'));
        }
        $rec->set($this->col('photos'), ($kept || $added) ? json_encode(array_merge($kept, $added)) : null);

        if (!$table->save($rec)) {
            $this->deletePhotos($added);

            return $this->fail(__('Could not save, please try again'), $rec->getErrors());
        }
        $this->deletePhotos(array_values(array_diff($stored, $kept)));

        return [
            'status' => 'SUCCESS',
            'msg' => __('Saved successfully'),
            'data' => $this->present($table->get($rec->id, ['contain' => $this->contain()])),
        ];
    }

    /**
     * Enable (1) or disable (0) records.
     *
     * @param int[] $ids
     * @param int|null $ownerId only this user's records (dashboard)
     * @return int number of records changed
     */
    public function setState(array $ids, int $state, ?int $ownerId = null): int
    {
        if (!$ids) {
            return 0;
        }

        return $this->table()->updateAll(
            ['rec_state' => $state ? 1 : 0, 'stat_updated' => date('Y-m-d H:i:s')],
            ['id IN' => $ids] + ($ownerId ? ['user_id' => $ownerId] : [])
        );
    }

    /**
     * Delete records together with their photo files.
     *
     * @param int[] $ids
     * @param int|null $ownerId only this user's records (dashboard)
     * @return int number of records deleted
     */
    public function remove(array $ids, ?int $ownerId = null): int
    {
        if (!$ids) {
            return 0;
        }
        $table = $this->table();
        $records = $table->find()->where(['id IN' => $ids] + ($ownerId ? ['user_id' => $ownerId] : []))->all()->toList();

        $photos = [];
        $deleted = $table->getConnection()->transactional(function () use ($table, $records, &$photos) {
            $count = 0;
            foreach ($records as $rec) {
                $files = $this->storedPhotos($rec);
                if (!$table->delete($rec)) {
                    return false; // roll back: all or nothing
                }
                $photos = array_merge($photos, $files);
                $count++;
            }

            return $count;
        });

        if ($deleted) {
            $this->deletePhotos($photos);
        }

        return (int)$deleted;
    }

    /** "3" or "3,7,12" (as the list pages send it) to a list of ids. */
    public function ids($raw): array
    {
        $ids = array_map('intval', is_array($raw) ? $raw : explode(',', (string)$raw));

        return array_values(array_unique(array_filter($ids, function ($id) {
            return $id > 0;
        })));
    }

    public function fail(string $msg, array $errors = []): array
    {
        return ['status' => 'FAIL', 'msg' => $msg, 'data' => $errors];
    }

    /** File names stored on a record. Anything that is not a bare file name is dropped. */
    private function storedPhotos($rec): array
    {
        $raw = $rec->get($this->col('photos'));
        $list = is_array($raw) ? $raw : json_decode((string)$raw, true);
        if (!is_array($list)) {
            $list = trim((string)$raw) === '' ? [] : [(string)$raw];
        }

        return array_values(array_filter(array_map('strval', $list), function ($name) {
            return $name !== '' && basename($name) === $name;
        }));
    }

    /**
     * New photos from the form as a list of data URLs.
     *
     * @param mixed $img [{tmp_name: "data:image/..."}] (Vue filesInfo) or plain data URLs
     * @return string[]|null null when one of them is not an acceptable image
     */
    private function uploads($img): ?array
    {
        $uploads = [];
        foreach ((array)$img as $file) {
            $dataUrl = (string)(is_array($file) ? ($file['tmp_name'] ?? '') : $file);
            if ($dataUrl === '') {
                continue;
            }
            if (!preg_match('#^data:image/(png|jpe?g|webp);base64,#i', $dataUrl, $m)) {
                return null;
            }
            $binary = base64_decode(substr($dataUrl, strlen($m[0])), true);
            if ($binary === false || strlen($binary) > self::MAX_PHOTO_BYTES) {
                return null;
            }
            // Decode it for real: a file with a valid header can still be a broken image
            if (!@imagecreatefromstring($binary)) {
                return null;
            }
            $uploads[] = $dataUrl;
        }

        return $uploads;
    }

    /**
     * Write uploads to the photo folder as WebP with a thumbnail.
     *
     * @param string[] $uploads data URLs already checked by uploads()
     * @return string[]|null stored file names, or null when one could not be written (nothing is kept then)
     */
    private function storeUploads(array $uploads): ?array
    {
        if (!$uploads) {
            return [];
        }
        $dir = WWW_ROOT . 'img' . DS . $this->photoFolder();
        if (!is_dir($dir . DS . 'thumb') && !@mkdir($dir . DS . 'thumb', 0755, true)) {
            return null;
        }

        $stored = [];
        foreach ($uploads as $k => $dataUrl) {
            $name = time() . $k . bin2hex(random_bytes(2)) . '.webp';
            $file = $this->Images->url_uploader($dir, ['tmp_name' => $dataUrl], $name, [self::THUMB]);
            if (!$file) {
                $this->deletePhotos($stored);

                return null;
            }
            $size = @getimagesize($dir . DS . $file);
            if ($size && $size[0] > self::MAX_PHOTO_WIDTH) {
                $this->Images->resizer($dir . DS . $file, $dir . DS . $file, self::MAX_PHOTO_WIDTH, 0);
            }
            $stored[] = $file;
        }

        return $stored;
    }

    private function deletePhotos(array $names): void
    {
        if ($names) {
            $this->Images->deleteFile(WWW_ROOT . 'img' . DS . $this->photoFolder(), $names);
        }
    }

    /**
     * Clean configs posted by the forms into the stored JSON: {"specs": {name: value}, "features": [text]}.
     *
     * @param mixed $input {specs: [{name, value}], features: [text]} (or its JSON)
     */
    private function encodeConfigs($input): string
    {
        $input = is_string($input) ? (json_decode($input, true) ?: []) : (array)$input;

        $specs = [];
        foreach ((array)($input['specs'] ?? []) as $key => $row) {
            // rows of {name, value}; a plain {name: value} map is accepted too
            [$name, $value] = is_array($row) ? [$row['name'] ?? '', $row['value'] ?? ''] : [$key, $row];
            $name = mb_substr(trim((string)$name), 0, 60);
            $value = mb_substr(trim((string)$value), 0, 160);
            if ($name !== '' && $value !== '' && count($specs) < self::MAX_ROWS) {
                $specs[$name] = $value;
            }
        }

        $features = [];
        foreach ((array)($input['features'] ?? []) as $feature) {
            $feature = is_array($feature) ? '' : mb_substr(trim((string)$feature), 0, 160);
            if ($feature !== '' && !in_array($feature, $features, true) && count($features) < self::MAX_ROWS) {
                $features[] = $feature;
            }
        }

        return json_encode(['specs' => (object)$specs, 'features' => $features], JSON_UNESCAPED_UNICODE);
    }
}
