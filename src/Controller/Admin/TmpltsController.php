<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\EventInterface;

class TmpltsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadModel('Tmplts');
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
            $_taglist = $this->request->getQuery('taglist');
            $conditions = [];
            $data = [];

            $noneSearchable = [];
            $likeFields = ['tmplt_name', 'tmplt_code'];
            $exactFields = ['id', 'rec_state'];

            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    if ((empty($val) && $val !== '0') || in_array($col, $noneSearchable)) {
                        continue;
                    }
                    if ($col === 'from') {
                        $conditions['Tmplts.stat_created > '] = $val;
                    }
                    if ($col === 'to') {
                        $conditions['Tmplts.stat_created < '] = $val;
                    }
                    if (in_array($col, $likeFields)) {
                        $conditions['Tmplts.' . $col . ' LIKE '] = '%' . $val . '%';
                    }
                    if (in_array($col, $exactFields)) {
                        $conditions['Tmplts.' . $col] = $val;
                    }
                }
            }

            // ONE RECORD
            if (!empty($_id)) {
                $data = $this->Tmplts->get($_id)->toArray();
                echo json_encode(["status" => "SUCCESS", "data" => $this->Do->convertJson($data)], JSON_UNESCAPED_UNICODE);
                die();
            }

            if (!empty($_taglist)) {
                $data = $this->Tmplts->find('list', [
                    'conditions' => $conditions,
                    'order' => ['Tmplts.tmplt_name' => 'ASC'],
                ])->toArray();
                dd($data);
                echo json_encode(["status" => "SUCCESS", "data" => $data], JSON_UNESCAPED_UNICODE);
                die();
            }

            // LIST
            if (!empty($_list)) {
                $data = $this->paginate($this->Tmplts, [
                    'order' => ['Tmplts.' . $_col => $_dir],
                    'conditions' => $conditions,
                ]);
            }

            echo json_encode(
                ["status" => "SUCCESS", "data" => $this->Do->convertJson($data), "paging" => $this->request->getAttribute('paging')],
                JSON_UNESCAPED_UNICODE
            );
            die();
        }
    }

    public function save($id = -1)
    {
        $dt = $this->request->getData();

        if ($this->request->is(['patch', 'put'])) {
            $rec = $this->Tmplts->get($dt['id']);
        }

        if ($this->request->is(['post'])) {
            $rec = $this->Tmplts->newEmptyEntity();
            $dt['id'] = null;
            $dt['stat_created'] = date('Y-m-d H:i:s');
            $dt['rec_state'] = $dt['rec_state'] ?? 1;
        }

        if ($this->request->is(['post', 'patch', 'put'])) {
            $this->autoRender = false;

            if (!empty($dt['img'])) {
                if (!empty($rec->tmplt_photo)) {
                    $this->Images->deleteFile('img/tmplts_photos', $rec->tmplt_photo);
                }
                $thumbParams = [
                    ['doThumb' => true, 'w' => 350, 'h' => 350, 'dst' => 'thumb'],
                ];
                $uploadedPhoto = null;
                foreach ($dt['img'] as $k => $img) {
                    $uploadedPhoto = $this->Images->url_uploader('img/tmplts_photos', $img, time() . $k . '.webp', $thumbParams);
                }
                if ($uploadedPhoto) {
                    $dt['tmplt_photo'] = $uploadedPhoto;
                } else {
                    unset($dt['tmplt_photo']);
                }
            } else {
                unset($dt['tmplt_photo']);
            }

            $rec = $this->Tmplts->patchEntity($rec, $dt);

            if ($newRec = $this->Tmplts->save($rec)) {
                echo json_encode(["status" => "SUCCESS", "data" => $this->Do->convertJson($newRec)], JSON_UNESCAPED_UNICODE);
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

        $delRec = $this->Tmplts->deleteAll(['id IN ' => explode(',', $id)]);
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
        foreach (explode(',', $ids) as $k => $recId) {
            if (!is_numeric($recId)) {
                continue;
            }
            $rec = $this->Tmplts->newEmptyEntity();
            $rec['id'] = $recId;
            $rec['rec_state'] = $val;
            $updateRec[$k] = $this->Tmplts->save($rec);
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
}
