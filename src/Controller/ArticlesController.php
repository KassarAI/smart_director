<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Articles Controller
 *
 * @property \App\Model\Table\ArticlesTable $Articles
 */
class ArticlesController extends AppController
{
    public function index()
    {
        if ($this->request->is('post') || $this->request->getQuery('list') || $this->request->getQuery('id')) {
            $this->autoRender = false;
            
            if ($id = $this->request->getQuery('id')) {
                $item = $this->Articles->get($id);
                echo json_encode([
                    'status' => 'SUCCESS',
                    'data' => $this->Do->convertJson($item)
                ]);
                die();
            }

            $dt = $this->request->getData();
            // Merge query params: JS sends sort, direction, page as URL query params
            if ($this->request->getQuery('sort'))      $dt['sort']      = $this->request->getQuery('sort');
            if ($this->request->getQuery('direction')) $dt['direction'] = $this->request->getQuery('direction');
            if ($this->request->getQuery('page'))      $dt['page']      = $this->request->getQuery('page');

            $conditions = ['Articles.rec_state !=' => 2];
            
            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    if ($val !== '' && $val !== null) {
                        if (in_array($col, ['article_title'])) {
                            $conditions['Articles.' . $col . ' LIKE'] = '%' . $val . '%';
                        } else {
                            $conditions['Articles.' . $col] = $val;
                        }
                    }
                }
            }

            $query = $this->Articles->find('all')
                ->contain(['Companies'])
                ->where($conditions);

            if (!empty($dt['sort'])) {
                $direction = !empty($dt['direction']) ? $dt['direction'] : 'asc';
                $query->order(['Articles.' . $dt['sort'] => $direction]);
            } else {
                $query->order(['Articles.id' => 'DESC']);
            }

            $list = $this->paginate($query, [
                'limit' => 10,
                'page' => $dt['page'] ?? 1
            ]);

            echo json_encode([
                'status' => 'SUCCESS',
                'data' => $this->Do->convertJson($list),
                'paging' => $this->request->getAttribute('paging')['Articles']
            ]);
            die();
        }

        $this->set('langs', $this->Do->get('langs'));
        $this->set('title', __('Articles Management'));
    }

    public function view($id = null, $slug = null)
    {
        $article = $this->Articles->get($id, [
            'contain' => ['Companies']
        ]);
        
        $this->set(compact('article'));
        $this->set('title', $article->article_title);
    }
}
