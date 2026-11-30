<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use Cake\Routing\Router;

/**
 * Tmplts Controller (Frontend)
 *
 * Business card template gallery, template selection and the public card page.
 *
 * @property \App\Model\Table\TmpltsTable $Tmplts
 */
class TmpltsController extends AppController
{
    /** Card fields a user can edit, in display order. */
    public const CARD_FIELDS = ['name', 'role', 'company', 'phone', 'email', 'website', 'location', 'bio'];

    /** Folder (under webroot) that holds uploaded card logos. */
    public const LOGO_DIR = 'img/cards_logos';

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $this->Auth->allow(['index', 'card', 'stat']);
    }

    /**
     * The data printed on a user's card.
     *
     * Values the user saved in the card builder win; anything not saved yet
     * falls back to the user profile and linked company.
     *
     * @param \App\Model\Entity\User $user User entity (with `company` contained when available)
     * @return array{name:string,role:string,company:string,phone:string,email:string,website:string,location:string,bio:string,logo:string,saved:bool}
     */
    public static function buildCardData($user): array
    {
        $decode = function ($value): array {
            if (is_array($value)) {
                return $value;
            }
            $decoded = json_decode((string)$value, true);

            return is_array($decoded) ? $decoded : [];
        };

        $saved = $decode($user->user_configs)['card'] ?? [];
        $saved = is_array($saved) ? $saved : [];
        $company = $user->company ?? null;
        $companyConfigs = $company ? $decode($company->company_configs) : [];

        $defaults = [
            'name' => (string)$user->user_fullname,
            'role' => (string)$user->user_job,
            'company' => (string)($company->company_name ?? ''),
            'phone' => (string)($user->user_mobile ?: ($user->user_phone ?: ($company->company_mobile ?? ''))),
            'email' => (string)$user->email,
            'website' => (string)($companyConfigs['website'] ?? ''),
            'location' => implode(', ', array_filter([(string)$user->user_city, (string)$user->user_country])),
            'bio' => (string)($user->user_shortdesc ?: ($company->company_shortdesc ?? '')),
        ];

        $card = [];
        foreach (self::CARD_FIELDS as $field) {
            $card[$field] = array_key_exists($field, $saved) ? (string)$saved[$field] : $defaults[$field];
        }
        $card['logo'] = (string)($saved['logo'] ?? '');
        $card['saved'] = !empty($saved);

        return $card;
    }

    /**
     * Template gallery. `?id=N` (or `?list=1`) answers with JSON for the live preview.
     */
    public function index()
    {
        if ($id = (int)$this->request->getQuery('id')) {
            $this->autoRender = false;
            $tmplt = $this->Tmplts->find()
                ->select(['id', 'category_id', 'tmplt_name', 'tmplt_code', 'tmplt_photo'])
                ->where(['Tmplts.id' => $id, 'Tmplts.rec_state' => 1])
                ->first();

            return $this->response->withType('application/json')->withStringBody(json_encode(
                $tmplt
                    ? ['status' => 'SUCCESS', 'data' => $tmplt->toArray()]
                    : ['status' => 'FAIL', 'msg' => __('Template not found')],
                JSON_UNESCAPED_UNICODE
            ));
        }

        $categoryId = (int)$this->request->getQuery('category_id');
        $search = trim((string)$this->request->getQuery('q'));

        $query = $this->Tmplts->find()
            ->select(['Tmplts.id', 'Tmplts.category_id', 'Tmplts.tmplt_name', 'Tmplts.tmplt_photo', 'Tmplts.stat_selects'])
            ->contain(['Categories' => ['fields' => ['Categories.id', 'Categories.category_name']]])
            ->where(['Tmplts.rec_state' => 1])
            ->order(['Tmplts.category_id IS NULL' => 'ASC', 'Tmplts.category_id' => 'ASC', 'Tmplts.id' => 'ASC']);

        if ($categoryId) {
            $query->where(['Tmplts.category_id' => $categoryId]);
        }
        if ($search !== '') {
            $query->where(['Tmplts.tmplt_name LIKE' => '%' . $search . '%']);
        }
        $tmplts = $query->all()->toList();

        // Only the categories that actually have templates
        $usedIds = $this->Tmplts->find()
            ->select(['category_id'])
            ->distinct(['category_id'])
            ->where(['rec_state' => 1, 'category_id IS NOT' => null])
            ->all()
            ->extract('category_id')
            ->toList();
        $categories = $usedIds
            ? $this->fetchTable('Categories')->find('list', ['keyField' => 'id', 'valueField' => 'category_name'])
                ->where(['id IN' => $usedIds])
                ->order(['category_name' => 'ASC'])
                ->toArray()
            : [];

        $selectedTmpltId = null;
        $previewCard = null;
        if ($userId = $this->Auth->user('id')) {
            $user = $this->fetchTable('Users')->get($userId, ['contain' => ['Companies']]);
            $selectedTmpltId = $user->tmplt_id;
            $previewCard = self::buildCardData($user);
            $previewCard['url'] = Router::url('/card/' . $user->id, true);
        }

        $this->set('title', __('Business Card Templates'));
        $this->set(compact('tmplts', 'categories', 'categoryId', 'search', 'selectedTmpltId', 'previewCard'));
    }

    /**
     * Pick a template for the signed-in user's card.
     */
    public function select()
    {
        $this->request->allowMethod(['post']);
        $this->autoRender = false;

        $id = (int)$this->request->getData('id');
        $tmplt = $this->Tmplts->find()->where(['id' => $id, 'rec_state' => 1])->first();
        if (!$tmplt) {
            return $this->json(['status' => 'FAIL', 'msg' => __('Template not found')]);
        }

        $Users = $this->fetchTable('Users');
        $user = $Users->get($this->Auth->user('id'));
        if ((int)$user->tmplt_id !== $id) {
            $user->tmplt_id = $id;
            if (!$Users->save($user)) {
                return $this->json(['status' => 'FAIL', 'msg' => __('Could not select this template')]);
            }
            $this->Tmplts->updateAll(['stat_selects = COALESCE(stat_selects, 0) + 1'], ['id' => $id]);
            $this->Auth->setUser($this->Do->convertJson($user->toArray()));
        }

        return $this->json([
            'status' => 'SUCCESS',
            'redirect' => Router::url('/dashboard?tab=card'),
        ]);
    }

    /**
     * Count a share / image save / contact download for a template.
     */
    public function stat()
    {
        $this->request->allowMethod(['post']);
        $this->autoRender = false;

        $columns = ['share' => 'stat_shares', 'save' => 'stat_saves', 'download' => 'stat_downloads'];
        $column = $columns[(string)$this->request->getData('type')] ?? null;
        $id = (int)$this->request->getData('id');
        if ($column && $id) {
            $this->Tmplts->updateAll(["$column = COALESCE($column, 0) + 1"], ['id' => $id, 'rec_state' => 1]);
        }

        return $this->json(['status' => 'SUCCESS']);
    }

    /**
     * Public business card of a user: this is what the card's QR code opens.
     *
     * @param string|null $id User id
     */
    public function card($id = null)
    {
        $user = $this->fetchTable('Users')->find()
            ->contain(['Companies'])
            ->where(['Users.id' => (int)$id, 'Users.rec_state !=' => 2])
            ->first();
        $card = $user ? self::buildCardData($user) : null;
        $tmplt = ($user && $user->tmplt_id)
            ? $this->Tmplts->find()->where(['id' => $user->tmplt_id, 'rec_state' => 1])->first()
            : null;

        // A card is public only once its owner has saved it in the builder.
        if (!$card || !$card['saved'] || !$tmplt) {
            throw new NotFoundException(__('Business card not found'));
        }

        $this->Tmplts->updateAll(['stat_views = COALESCE(stat_views, 0) + 1'], ['id' => $tmplt->id]);

        $card['url'] = Router::url('/card/' . $user->id, true);
        $isOwner = (int)$this->Auth->user('id') === (int)$user->id;

        $this->set('title', $card['name'] ?: __('Business Card'));
        $this->set(compact('card', 'tmplt', 'isOwner'));
    }

    private function json(array $payload)
    {
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
}
