<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

class CategoriesController extends AppController
{
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Auth->allow(['index']);
    }

    public function index($parentId = null)
    {
        if ($this->request->is('post') || $this->request->getQuery('list') || $this->request->getQuery('id')) {
            $this->autoRender = false;
            
            if ($id = $this->request->getQuery('id')) {
                $item = $this->Categories->get($id, ['contain' => ['Companies', 'ParentCategories']]);
                echo json_encode([
                    'status' => 'SUCCESS',
                    'data' => $this->Do->convertJson($item)
                ]);
                die();
            }

            $dt = $this->request->getData();
            $conditions = ['Categories.rec_state !=' => 2];

            // Filter by parent_id from URL pass param or AJAX search
            $filterParentId = $parentId;
            if (!isset($filterParentId) && isset($dt['search']['parent_id']) && $dt['search']['parent_id'] !== '') {
                $filterParentId = $dt['search']['parent_id'];
            }
            if ($filterParentId !== null && $filterParentId !== '') {
                $conditions['Categories.parent_id'] = (int)$filterParentId;
            }
            
            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    if ($val !== '' && $val !== null && $col !== 'parent_id') {
                        if (in_array($col, ['category_name'])) {
                            $conditions['Categories.' . $col . ' LIKE'] = '%' . $val . '%';
                        } else {
                            $conditions['Categories.' . $col] = $val;
                        }
                    }
                }
            }

            $query = $this->Categories->find('all')
                ->where($conditions)
                ->contain(['Companies', 'ParentCategories']);
            
            try {
                $data = $this->paginate($query, [
                    'limit' => 20,
                    'order' => ['Categories.category_priority' => 'ASC', 'Categories.id' => 'ASC']
                ]);
                
                $paging = $this->request->getAttribute('paging')['Categories'];
                
                echo json_encode([
                    "status" => "SUCCESS", 
                    "data" => $this->Do->convertJson($data), 
                    "paging" => $paging
                ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            } catch (\Exception $e) {
                echo json_encode(["status" => "FAIL", "msg" => $e->getMessage()]);
            }
            die();
        }

        // For non-AJAX: pass companies and parent categories lists, plus paginated categories list for SEO
        $this->set('companies', $this->Categories->Companies->find('list')->toArray());
        $this->set('parentId', $parentId);
        
        // All non-deleted categories for parent selector
        $parentCategories = $this->Categories->find('all')
            ->where(['rec_state !=' => 2])
            ->order(['category_priority' => 'ASC', 'category_name' => 'ASC'])
            ->toArray();
        $this->set('parentCategories', $parentCategories);

        // Root/Main categories for icon grid display
        $rootCategories = $this->Categories->find('all')
            ->where(['Categories.rec_state' => 1, 'Categories.parent_id' => 0])
            ->order(['Categories.category_priority' => 'ASC', 'Categories.category_name' => 'ASC'])
            ->toArray();
        $this->set('rootCategories', $rootCategories);

        // Server-side paginated categories for SEO table
        $catConditions = ['Categories.rec_state !=' => 2];
        if ($parentId !== null && $parentId !== '') {
            $catConditions['Categories.parent_id'] = (int)$parentId;
        }
        $catQuery = $this->Categories->find('all')
            ->where($catConditions)
            ->contain(['Companies', 'ParentCategories'])
            ->order(['Categories.category_priority' => 'ASC', 'Categories.id' => 'ASC']);
        $categoriesList = $this->paginate($catQuery, ['limit' => 20]);
        $this->set('categoriesList', $categoriesList);
    }
}
