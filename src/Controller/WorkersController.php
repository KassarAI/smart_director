<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;

/**
 * Workers Controller (Frontend / Users Portal)
 *
 * @property \App\Model\Table\WorkersTable $Workers
 */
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

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        // Public read-only actions; talent profiles are managed from the admin panel
        $this->Auth->allow(['index', 'view']);
    }

    /**
     * Index: list talents / workers with filters, search, and pagination
     */
    public function index()
    {
        $selectedCategoryId = $this->request->getQuery('category_id');
        $searchQuery = $this->request->getQuery('q');
        $city = $this->request->getQuery('city');

        if ($this->request->is('post') || $this->request->getQuery('list') || $this->request->getQuery('id')) {
            $this->autoRender = false;

            if ($id = $this->request->getQuery('id')) {
                $item = $this->Workers->get($id, [
                    'contain' => ['Categories', 'Tmplts']
                ])->toArray();
                $item = $this->prepareWorkerData($item);
                echo json_encode([
                    'status' => 'SUCCESS',
                    'data' => $this->Do->convertJson($item)
                ], JSON_UNESCAPED_UNICODE);
                die();
            }

            $dt = $this->request->getData();
            $_col = $this->request->getQuery('col', 'id');
            $_dir = $this->request->getQuery('direction', 'DESC');

            $conditions = ['Workers.rec_state !=' => 2];

            // Category filter
            if (!empty($dt['search']['category_id'])) {
                $conditions['Workers.category_id'] = $dt['search']['category_id'];
            } elseif (!empty($selectedCategoryId)) {
                $conditions['Workers.category_id'] = (int)$selectedCategoryId;
            }

            // Keyword search
            if (!empty($dt['search']['worker_name'])) {
                $conditions['Workers.worker_name LIKE'] = '%' . $dt['search']['worker_name'] . '%';
            } elseif (!empty($searchQuery)) {
                $conditions['OR'] = [
                    'Workers.worker_name LIKE' => '%' . $searchQuery . '%',
                    'Workers.worker_shortdesc LIKE' => '%' . $searchQuery . '%',
                    'Workers.worker_city LIKE' => '%' . $searchQuery . '%',
                    'Workers.worker_cv LIKE' => '%' . $searchQuery . '%',
                ];
            }

            if (!empty($dt['search']['worker_city'])) {
                $conditions['Workers.worker_city LIKE'] = '%' . $dt['search']['worker_city'] . '%';
            } elseif (!empty($city) && $city !== 'All Cities') {
                $conditions['Workers.worker_city LIKE'] = '%' . $city . '%';
            }

            if (isset($dt['search']['rec_state']) && $dt['search']['rec_state'] !== '') {
                $conditions['Workers.rec_state'] = (int)$dt['search']['rec_state'];
            }

            $contain = [
                'Tmplts' => ['fields' => ['id', 'tmplt_name', 'tmplt_photo']],
                'Categories' => ['fields' => ['id', 'category_name', 'category_configs']],
            ];

            $query = $this->Workers->find('all')
                ->where($conditions)
                ->contain($contain)
                ->order(['Workers.' . $_col => $_dir]);

            $data = $this->paginate($query, [
                'limit' => 12
            ]);

            $paging = $this->request->getAttribute('paging')['Workers'] ?? [];

            // Ensure worker_cv is decoded array
            $itemsArray = [];
            foreach ($data as $itm) {
                $itemsArray[] = $this->prepareWorkerData($itm->toArray());
            }

            echo json_encode([
                'status' => 'SUCCESS',
                'data' => $this->Do->convertJson($itemsArray),
                'paging' => $paging
            ], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Standard GET: paginate workers server-side for SEO
        $conditions = ['Workers.rec_state !=' => 2];
        if (!empty($selectedCategoryId)) {
            $conditions['Workers.category_id'] = (int)$selectedCategoryId;
        }
        if (!empty($searchQuery)) {
            $conditions['OR'] = [
                'Workers.worker_name LIKE' => '%' . $searchQuery . '%',
                'Workers.worker_shortdesc LIKE' => '%' . $searchQuery . '%',
                'Workers.worker_city LIKE' => '%' . $searchQuery . '%',
                'Workers.worker_cv LIKE' => '%' . $searchQuery . '%',
            ];
        }
        if (!empty($city) && $city !== 'All Cities') {
            $conditions['Workers.worker_city LIKE'] = '%' . $city . '%';
        }

        $contain = [
            'Tmplts' => ['fields' => ['id', 'tmplt_name', 'tmplt_photo']],
            'Categories' => ['fields' => ['id', 'category_name', 'category_configs']],
        ];

        $_col = $this->request->getQuery('col', 'id');
        $_dir = $this->request->getQuery('direction', 'DESC');

        $query = $this->Workers->find('all')
            ->where($conditions)
            ->contain($contain)
            ->order(['Workers.' . $_col => $_dir]);

        $workers = $this->paginate($query, [
            'limit' => 12
        ]);

        $categories = $this->Workers->Categories->find('all')
            ->where(['Categories.rec_state !=' => 2, 'Categories.parent_id' => 0])
            ->order(['Categories.category_priority' => 'ASC', 'Categories.category_name' => 'ASC'])
            ->toArray();

        $allCategoriesList = $this->Workers->Categories->find('list', [
            'keyField' => 'id',
            'valueField' => 'category_name'
        ])->where(['Categories.rec_state !=' => 2])->toArray();

        $tmplts = $this->Workers->Tmplts->find('list', [
            'keyField' => 'id',
            'valueField' => 'tmplt_name'
        ])->where(['Tmplts.rec_state' => 1])->toArray();

        $allTmplts = $this->Workers->Tmplts->find('all')
            ->where(['Tmplts.rec_state' => 1])
            ->order(['Tmplts.tmplt_name' => 'ASC'])
            ->toArray();

        $defaultCv = self::defaultCvSections();

        $this->set(compact('workers', 'categories', 'allCategoriesList', 'tmplts', 'allTmplts', 'defaultCv', 'selectedCategoryId', 'searchQuery', 'city'));
        $this->set('title', __('Discover Workers & Talents Directory'));
    }

    /**
     * View worker profile and full CV
     */
    public function view($id = null)
    {
        $worker = $this->Workers->get($id, [
            'contain' => ['Categories', 'Tmplts']
        ]);

        $workerData = $this->prepareWorkerData($worker->toArray());
        $this->set('worker', $workerData);
        $this->set('title', $worker->worker_name . ' - ' . __('Talent Profile & CV'));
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
