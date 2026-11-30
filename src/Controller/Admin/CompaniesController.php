<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\EventInterface;

class CompaniesController extends AppController
{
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
            $likeFields = ['company_name', 'company_shortdesc', 'company_email', 'company_mobile', 'company_city'];
            $exactFields = ['id', 'category_id', 'tmplt_id', 'rec_state'];

            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    if ((empty($val) && $val !== '0') || in_array($col, $noneSearchable)) {
                        continue;
                    }
                    if ($col === 'from') {
                        $conditions['Companies.stat_created > '] = $val;
                    }
                    if ($col === 'to') {
                        $conditions['Companies.stat_created < '] = $val;
                    }
                    if (in_array($col, $likeFields)) {
                        $conditions['Companies.' . $col . ' LIKE '] = '%' . $val . '%';
                    }
                    if (in_array($col, $exactFields)) {
                        $conditions['Companies.' . $col] = $val;
                    }
                }
            }

            $contain = [
                'Tmplts' => ['fields' => ['id', 'tmplt_name']],
                'Categories' => ['fields' => ['id', 'category_name']],
            ];

            if (!empty($_id)) {
                $data = $this->Companies->get($_id, ['contain' => $contain])->toArray();
                echo json_encode(["status" => "SUCCESS", "data" => $this->Do->convertJson($data)], JSON_UNESCAPED_UNICODE);
                die();
            }

            if (!empty($_list)) {
                $data = $this->paginate($this->Companies, [
                    'contain' => $contain,
                    'order' => ['Companies.' . $_col => $_dir],
                    'conditions' => $conditions,
                ]);
            }

            echo json_encode(
                ["status" => "SUCCESS", "data" => $this->Do->convertJson($data), "paging" => $this->request->getAttribute('paging')],
                JSON_UNESCAPED_UNICODE
            );
            die();
        }

        $categories = $this->Companies->Categories->find('list', ['order' => ['Categories.category_name' => 'ASC']])->toArray();
        $tmplts = $this->Companies->Tmplts->find('list', ['order' => ['Tmplts.tmplt_name' => 'ASC']])->toArray();
        $this->set(compact('categories', 'tmplts'));
    }

    public function save($id = -1)
    {
        $dt = $this->request->getData();

        if ($this->request->is(['patch', 'put'])) {
            $rec = $this->Companies->get($dt['id']);
        }

        if ($this->request->is(['post'])) {
            $rec = $this->Companies->newEmptyEntity();
            $dt['id'] = null;
            $dt['stat_created'] = date('Y-m-d H:i:s');
            $dt['rec_state'] = $dt['rec_state'] ?? 1;
        }

        if ($this->request->is(['post', 'patch', 'put'])) {
            $this->autoRender = false;

            $dt['stat_updated'] = date('Y-m-d H:i:s');
            $dt['company_configs'] = json_encode($dt['company_configs'] ?? [], JSON_UNESCAPED_UNICODE);

            $rec = $this->Companies->patchEntity($rec, $dt);

            if ($newRec = $this->Companies->save($rec)) {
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

        $delRec = $this->Companies->deleteAll(['id IN ' => explode(',', $id)]);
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
            $rec = $this->Companies->newEmptyEntity();
            $rec['id'] = $recId;
            $rec['rec_state'] = $val;
            $updateRec[$k] = $this->Companies->save($rec);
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
