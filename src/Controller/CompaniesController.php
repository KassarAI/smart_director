<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;

/**
 * Companies Controller (Frontend)
 *
 * @property \App\Model\Table\CompaniesTable $Companies
 */
class CompaniesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        // Allow public read/listing actions
        $this->Auth->allow(['index', 'view', 'save']);
    }

    /**
     * Index method: supports both standard HTML view and AJAX JSON listing/filter
     */
    public function index()
    {
        $selectedCategoryId = $this->request->getQuery('category_id');
        $searchQuery = $this->request->getQuery('q');
        $city = $this->request->getQuery('city');

        if ($this->request->is('post') || $this->request->getQuery('list') || $this->request->getQuery('id')) {
            $this->autoRender = false;

            if ($id = $this->request->getQuery('id')) {
                $item = $this->Companies->get($id, [
                    'contain' => ['Categories', 'Tmplts']
                ]);
                echo json_encode([
                    'status' => 'SUCCESS',
                    'data' => $this->Do->convertJson($item)
                ], JSON_UNESCAPED_UNICODE);
                die();
            }

            $dt = $this->request->getData();
            $_col = $this->request->getQuery('col', 'id');
            $_dir = $this->request->getQuery('direction', 'DESC');

            $conditions = ['Companies.rec_state !=' => 2];

            // Category filter
            if (!empty($dt['search']['category_id'])) {
                $conditions['Companies.category_id'] = $dt['search']['category_id'];
            } elseif (!empty($selectedCategoryId)) {
                $conditions['Companies.category_id'] = (int)$selectedCategoryId;
            }

            // Text search
            if (!empty($dt['search']['company_name'])) {
                $conditions['Companies.company_name LIKE'] = '%' . $dt['search']['company_name'] . '%';
            } elseif (!empty($searchQuery)) {
                $conditions['OR'] = [
                    'Companies.company_name LIKE' => '%' . $searchQuery . '%',
                    'Companies.company_shortdesc LIKE' => '%' . $searchQuery . '%',
                    'Companies.company_city LIKE' => '%' . $searchQuery . '%',
                ];
            }

            if (!empty($dt['search']['company_city'])) {
                $conditions['Companies.company_city LIKE'] = '%' . $dt['search']['company_city'] . '%';
            } elseif (!empty($city) && $city !== 'All Cities') {
                $conditions['Companies.company_city LIKE'] = '%' . $city . '%';
            }

            if (isset($dt['search']['rec_state']) && $dt['search']['rec_state'] !== '') {
                $conditions['Companies.rec_state'] = $dt['search']['rec_state'];
            }

            $contain = [
                'Tmplts' => ['fields' => ['id', 'tmplt_name', 'tmplt_photo']],
                'Categories' => ['fields' => ['id', 'category_name', 'category_configs']],
            ];

            $query = $this->Companies->find('all')
                ->where($conditions)
                ->contain($contain)
                ->order(['Companies.' . $_col => $_dir]);

            $data = $this->paginate($query, [
                'limit' => 12
            ]);

            $paging = $this->request->getAttribute('paging')['Companies'] ?? [];

            echo json_encode([
                'status' => 'SUCCESS',
                'data' => $this->Do->convertJson($data),
                'paging' => $paging
            ], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Standard GET: fetch filter lists & paginate companies for SEO-friendly server-side rendering
        $conditions = ['Companies.rec_state !=' => 2];
        if (!empty($selectedCategoryId)) {
            $conditions['Companies.category_id'] = (int)$selectedCategoryId;
        }
        if (!empty($searchQuery)) {
            $conditions['OR'] = [
                'Companies.company_name LIKE' => '%' . $searchQuery . '%',
                'Companies.company_shortdesc LIKE' => '%' . $searchQuery . '%',
                'Companies.company_city LIKE' => '%' . $searchQuery . '%',
            ];
        }
        if (!empty($city) && $city !== 'All Cities') {
            $conditions['Companies.company_city LIKE'] = '%' . $city . '%';
        }

        $contain = [
            'Tmplts' => ['fields' => ['id', 'tmplt_name', 'tmplt_photo']],
            'Categories' => ['fields' => ['id', 'category_name', 'category_configs']],
        ];

        $_col = $this->request->getQuery('col', 'id');
        $_dir = $this->request->getQuery('direction', 'DESC');

        $query = $this->Companies->find('all')
            ->where($conditions)
            ->contain($contain)
            ->order(['Companies.' . $_col => $_dir]);

        $companies = $this->paginate($query, [
            'limit' => 12
        ]);

        $categories = $this->Companies->Categories->find('all')
            ->where(['Categories.rec_state !=' => 2, 'Categories.parent_id' => 0])
            ->order(['Categories.category_priority' => 'ASC', 'Categories.category_name' => 'ASC'])
            ->toArray();

        $allCategoriesList = $this->Companies->Categories->find('list', [
            'keyField' => 'id',
            'valueField' => 'category_name'
        ])->where(['Categories.rec_state !=' => 2])->toArray();

        $tmplts = $this->Companies->Tmplts->find('list', [
            'keyField' => 'id',
            'valueField' => 'tmplt_name'
        ])->where(['Tmplts.rec_state' => 1])->toArray();

        $this->set(compact('companies', 'categories', 'allCategoriesList', 'tmplts', 'selectedCategoryId', 'searchQuery', 'city'));
        $this->set('title', __('Discover Companies & Providers'));
    }

    /**
     * View company details
     */
    public function view($id = null)
    {
        $company = $this->Companies->get($id, [
            'contain' => ['Categories', 'Tmplts', 'Users']
        ]);

        $this->set(compact('company'));
        $this->set('title', $company->company_name);
    }

    /**
     * Save company (Add or Edit) - allows AJAX submission from modal or form
     */
    public function save($id = null)
    {
        $this->autoRender = false;
        $dt = $this->request->getData();

        if ($this->request->is(['post', 'put', 'patch'])) {
            if (!empty($id)) {
                $rec = $this->Companies->get($id);
            } elseif (!empty($dt['id'])) {
                $rec = $this->Companies->get($dt['id']);
            } else {
                $rec = $this->Companies->newEmptyEntity();
                $dt['stat_created'] = date('Y-m-d H:i:s');
                if (!isset($dt['rec_state'])) {
                    $dt['rec_state'] = 1;
                }
            }

            $dt['stat_updated'] = date('Y-m-d H:i:s');

            // Handle logo upload if provided as file or base64
            if (!empty($dt['company_logo']) && strpos($dt['company_logo'], 'data:') === 0) {
                $path = 'img/companies_logos';
                $thumb_params = [['doThumb' => true, 'w' => 300, 'h' => 300, 'dst' => 'thumb']];
                $filename = 'logo_' . time() . '.webp';
                $imgData = ['tmp_name' => $dt['company_logo']];
                if ($uploadedFile = $this->Images->url_uploader($path, $imgData, $filename, $thumb_params)) {
                    $dt['company_logo'] = $uploadedFile;
                }
            }

            if (isset($dt['company_configs']) && is_array($dt['company_configs'])) {
                $dt['company_configs'] = json_encode($dt['company_configs'], JSON_UNESCAPED_UNICODE);
            }

            $rec = $this->Companies->patchEntity($rec, $dt);

            if ($saved = $this->Companies->save($rec)) {
                echo json_encode([
                    'status' => 'SUCCESS',
                    'data' => $this->Do->convertJson($saved),
                    'msg' => __('Business profile saved successfully!')
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status' => 'FAIL',
                    'data' => $rec->getErrors(),
                    'msg' => __('Could not save business profile. Please check inputs.')
                ], JSON_UNESCAPED_UNICODE);
            }
            die();
        }
    }

    /**
     * Delete company
     */
    public function delete($id = null)
    {
        $this->autoRender = false;
        $this->request->allowMethod(['post', 'delete']);

        $dt = $this->request->getData();
        if (!empty($dt['ids'])) {
            $ids = $dt['ids'];
            $action = $dt['action'] ?? 'delete';
            $data = [];
            foreach ($ids as $val) {
                $item = ['id' => $val];
                if ($action === 'delete') {
                    $item['rec_state'] = 2;
                } elseif ($action === 'enable') {
                    $item['rec_state'] = 1;
                } elseif ($action === 'disable') {
                    $item['rec_state'] = 0;
                }
                $data[] = $item;
            }
            if ($this->Do->adder($data, 'Companies')) {
                echo json_encode(['status' => 'SUCCESS', 'msg' => __('Operation successful')]);
            } else {
                echo json_encode(['status' => 'FAIL', 'msg' => __('Operation failed')]);
            }
            die();
        }

        if ($id) {
            $company = $this->Companies->get($id);
            $company->rec_state = 2; // Soft delete
            if ($this->Companies->save($company)) {
                echo json_encode(['status' => 'SUCCESS', 'msg' => __('Company deleted successfully')]);
            } else {
                echo json_encode(['status' => 'FAIL', 'msg' => __('Failed to delete company')]);
            }
            die();
        }
    }
}
