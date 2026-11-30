<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\EventInterface;

class WorkersController extends AppController
{
    public static function defaultCvSections(): array
    {
        return [
            'personal_summary' => '',
            'skills' => '[]',
            'work_experience' => '[]',
            'education' => '[]',
            'certifications' => '[]',
            'languages' => '[]',
            'projects' => '',
        ];
    }

    public function index()
    {
        if ($this->request->is('post')) {
            $this->autoRender = false;

            $dt = $this->request->getData();
            $_col = $this->request->getQuery('col', 'id');
            $_dir = $this->request->getQuery('direction', 'DESC');
            $_id = $this->request->getQuery('id');
            $_list = $this->request->getQuery('list');
            $conditions = [];
            $data = [];

            $noneSearchable = [];
            $likeFields = ['worker_name', 'worker_shortdesc', 'worker_email', 'worker_mobile', 'worker_city', 'worker_country'];
            $exactFields = ['id', 'category_id', 'tmplt_id', 'rec_state'];

            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    if ((empty($val) && $val !== '0') || in_array($col, $noneSearchable, true)) {
                        continue;
                    }
                    if ($col === 'from') {
                        $conditions['Workers.stat_created > '] = $val;
                    }
                    if ($col === 'to') {
                        $conditions['Workers.stat_created < '] = $val;
                    }
                    if (in_array($col, $likeFields, true)) {
                        $conditions['Workers.' . $col . ' LIKE '] = '%' . $val . '%';
                    }
                    if (in_array($col, $exactFields, true)) {
                        $conditions['Workers.' . $col] = $val;
                    }
                }
            }

            $contain = [
                'Tmplts' => ['fields' => ['id', 'tmplt_name']],
                'Categories' => ['fields' => ['id', 'category_name']],
            ];

            if (!empty($_id)) {
                $record = $this->Workers->get($_id, ['contain' => $contain])->toArray();
                $record = $this->prepareWorkerData($record);
                echo json_encode(["status" => "SUCCESS", "data" => $this->Do->convertJson($record)], JSON_UNESCAPED_UNICODE);
                die();
            }

            if (!empty($_list)) {
                $paginated = $this->paginate($this->Workers, [
                    'contain' => $contain,
                    'order' => ['Workers.' . $_col => $_dir],
                    'conditions' => $conditions,
                ]);
                $data = [];
                foreach ($paginated as $itm) {
                    $data[] = $this->prepareWorkerData($itm->toArray());
                }
            }

            echo json_encode(
                ["status" => "SUCCESS", "data" => $this->Do->convertJson($data), "paging" => $this->request->getAttribute('paging')],
                JSON_UNESCAPED_UNICODE
            );
            die();
        }

        $categories = $this->Workers->Categories->find('list', [
            'order' => ['Categories.category_name' => 'ASC']
        ])->where(['Categories.rec_state !=' => 2])->toArray();

        $tmplts = $this->Workers->Tmplts->find('list', [
            'order' => ['Tmplts.tmplt_name' => 'ASC']
        ])->where(['Tmplts.rec_state' => 1])->toArray();

        $allTmplts = $this->Workers->Tmplts->find('all')
            ->where(['Tmplts.rec_state' => 1])
            ->order(['Tmplts.tmplt_name' => 'ASC'])
            ->toArray();

        $defaultCv = self::defaultCvSections();
        $this->set(compact('categories', 'tmplts', 'allTmplts', 'defaultCv'));
    }

    public function save($id = -1)
    {
        $dt = $this->request->getData();

        if ($this->request->is(['patch', 'put'])) {
            $rec = $this->Workers->get($dt['id']);
        }

        if ($this->request->is(['post'])) {
            $rec = $this->Workers->newEmptyEntity();
            $dt['id'] = null;
            $dt['stat_created'] = date('Y-m-d H:i:s');
            $dt['rec_state'] = $dt['rec_state'] ?? 1;
        }

        if ($this->request->is(['post', 'patch', 'put'])) {
            $this->autoRender = false;

            $dt['stat_updated'] = date('Y-m-d H:i:s');

            // Handle worker_photo file upload from Vue filesInfo/img
            if (!empty($dt['img'])) {
                if (!empty($rec->worker_photo)) {
                    $this->Images->deleteFile('img/workers_photos', $rec->worker_photo);
                }
                $thumbParams = [
                    ['doThumb' => true, 'w' => 300, 'h' => 300, 'dst' => 'thumb'],
                ];
                $uploadedPhoto = null;
                foreach ($dt['img'] as $k => $img) {
                    $uploadedPhoto = $this->Images->url_uploader('img/workers_photos', $img, time() . $k . '.webp', $thumbParams);
                }
                if ($uploadedPhoto) {
                    $dt['worker_photo'] = $uploadedPhoto;
                }
            } elseif (!empty($dt['worker_photo']) && strpos($dt['worker_photo'], 'data:') === 0) {
                $path = 'img/workers_photos';
                $thumb_params = [['doThumb' => true, 'w' => 300, 'h' => 300, 'dst' => 'thumb']];
                $filename = 'worker_' . time() . '.webp';
                $imgData = ['tmp_name' => $dt['worker_photo']];
                if ($uploadedFile = $this->Images->url_uploader($path, $imgData, $filename, $thumb_params)) {
                    $dt['worker_photo'] = $uploadedFile;
                }
            }

            // Handle worker_cv JSON serialization
            $defaultCv = self::defaultCvSections();
            if (isset($dt['worker_cv'])) {
                $cvInput = $dt['worker_cv'];
                if (is_string($cvInput)) {
                    $decoded = json_decode($cvInput, true);
                    $cvInput = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : ['personal_summary' => $cvInput];
                }
                if (!is_array($cvInput)) {
                    $cvInput = [];
                }

                $formattedCv = array_merge($defaultCv, $cvInput);
                $jsonSubSections = ['skills', 'work_experience', 'education', 'certifications', 'languages'];
                foreach ($jsonSubSections as $sec) {
                    if (isset($formattedCv[$sec])) {
                        if (is_array($formattedCv[$sec])) {
                            $formattedCv[$sec] = json_encode(array_values($formattedCv[$sec]), JSON_UNESCAPED_UNICODE);
                        } elseif (is_string($formattedCv[$sec])) {
                            $trimmed = trim($formattedCv[$sec]);
                            if ($trimmed === '' || ($trimmed[0] !== '[' && $trimmed[0] !== '{')) {
                                $dec = json_decode($trimmed, true);
                                $formattedCv[$sec] = (json_last_error() === JSON_ERROR_NONE && is_array($dec)) ? $trimmed : '[]';
                            }
                        }
                    } else {
                        $formattedCv[$sec] = '[]';
                    }
                }
                $dt['worker_cv'] = json_encode($formattedCv, JSON_UNESCAPED_UNICODE);
            } else {
                $dt['worker_cv'] = json_encode($defaultCv, JSON_UNESCAPED_UNICODE);
            }

            // Handle worker_configs JSON serialization
            if (isset($dt['worker_configs']) && is_array($dt['worker_configs'])) {
                $dt['worker_configs'] = json_encode($dt['worker_configs'], JSON_UNESCAPED_UNICODE);
            }

            $rec = $this->Workers->patchEntity($rec, $dt);

            if ($newRec = $this->Workers->save($rec)) {
                $recordArray = $this->prepareWorkerData($newRec->toArray());
                echo json_encode(["status" => "SUCCESS", "data" => $this->Do->convertJson($recordArray)], JSON_UNESCAPED_UNICODE);
                die();
            }

            echo json_encode(["status" => "FAIL", "data" => $rec->getErrors()], JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    public function delete($id = null)
    {
        if (!$id) {
            echo json_encode(["status" => "FAIL", "msg" => __("is-selected-empty-msg"), "data" => []]);
            die();
        }
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender = false;

        if (!$this->_isAuthorized(true)) {
            echo json_encode(["status" => "FAIL", "msg" => __("no-auth"), "data" => []]);
            die();
        }

        $delRec = $this->Workers->deleteAll(['id IN ' => explode(',', (string)$id)]);
        echo json_encode($delRec ? ["status" => "SUCCESS", "data" => $delRec] : ["status" => "FAIL", "data" => $delRec]);
        die();
    }

    public function enable($val = 1, $ids = null)
    {
        if (!$ids) {
            echo json_encode(["status" => "FAIL", "msg" => __("is-selected-empty-msg"), "data" => []]);
            die();
        }
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender = false;

        if (!$this->_isAuthorized(true)) {
            echo json_encode(["status" => "FAIL", "msg" => __("no-auth"), "data" => []]);
            die();
        }

        $updateRec = [];
        foreach (explode(',', (string)$ids) as $k => $recId) {
            if (!is_numeric($recId)) {
                continue;
            }
            $rec = $this->Workers->newEmptyEntity();
            $rec['id'] = $recId;
            $rec['rec_state'] = (int)$val;
            $updateRec[$k] = $this->Workers->save($rec);
        }

        echo json_encode(!empty(array_filter($updateRec)) ? ["status" => "SUCCESS", "data" => $updateRec] : ["status" => "FAIL", "data" => $updateRec]);
        die();
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        if ($this->request->is(['post', 'patch', 'put', 'delete'])) {
            if (!$this->_isAuthorized(true, 'read')) {
                echo json_encode(["status" => "FAIL", "redirect" => $this->app_folder . '/?login=1']);
                die();
            }
        }
    }

    private function prepareWorkerData(array $record): array
    {
        $defaultCv = self::defaultCvSections();
        if (empty($record['worker_cv'])) {
            $record['worker_cv'] = $defaultCv;
        } elseif (is_string($record['worker_cv'])) {
            $decoded = json_decode($record['worker_cv'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $record['worker_cv'] = array_merge($defaultCv, $decoded);
            } else {
                $record['worker_cv'] = array_merge($defaultCv, ['personal_summary' => $record['worker_cv']]);
            }
        } elseif (is_array($record['worker_cv'])) {
            $record['worker_cv'] = array_merge($defaultCv, $record['worker_cv']);
        }
        return $record;
    }
}
