<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Offers (Frontend): a signed-in user's own offers, managed from the dashboard tabs.
 *
 * Every action works on the signed-in user's records only. DemandsController extends
 * this class; the shared work lives in ListingsComponent.
 *
 * @property \App\Controller\Component\ListingsComponent $Listings
 */
class OffersController extends AppController
{
    /** Table and column prefix this module manages */
    protected $listing = ['model' => 'Offers', 'field' => 'offer'];

    /** Records per page in the dashboard tab */
    protected const PER_PAGE = 10;

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Listings', $this->listing);
    }

    /**
     * `?id=N` answers with one record, `?list=1` with a page of the user's records (JSON, POST).
     */
    public function index()
    {
        // There is no public listing page yet: the records live in the dashboard
        if (!$this->request->is('post')) {
            return $this->redirect('/dashboard?tab=' . strtolower($this->listing['model']));
        }
        $this->autoRender = false;

        $userId = (int)$this->Auth->user('id');
        $table = $this->Listings->table();
        $dt = $this->request->getData();
        $data = [];

        if ($_id = (int)$this->request->getQuery('id')) {
            $rec = $table->find()
                ->contain($this->Listings->contain())
                ->where([$table->getAlias() . '.id' => $_id, $table->getAlias() . '.user_id' => $userId])
                ->first();

            return $this->json($rec
                ? ['status' => 'SUCCESS', 'data' => $this->Listings->present($rec)]
                : $this->Listings->fail(__('Record not found')));
        }

        if ($this->request->getQuery('list')) {
            $paginated = $this->paginate($table, [
                'contain' => $this->Listings->contain(),
                'order' => $this->Listings->order($this->request->getQuery('col'), $this->request->getQuery('direction')),
                'conditions' => $this->Listings->conditions((array)($dt['search'] ?? []), $userId),
                'limit' => static::PER_PAGE,
            ]);
            foreach ($paginated as $itm) {
                $data[] = $this->Listings->present($itm);
            }
        }

        $paging = (array)$this->request->getAttribute('paging');

        return $this->json(['status' => 'SUCCESS', 'data' => $data, 'paging' => current($paging) ?: []]);
    }

    /**
     * Create or update a record. A post with just `id` and `rec_state` enables / disables it.
     */
    public function save($id = null)
    {
        $this->request->allowMethod(['post', 'patch', 'put']);
        $this->autoRender = false;

        $userId = (int)$this->Auth->user('id');
        $dt = (array)$this->request->getData();

        if (!empty($dt['id']) && isset($dt['rec_state']) && !array_key_exists($this->Listings->col('title'), $dt)) {
            $state = empty($dt['rec_state']) ? 0 : 1;
            if (!$this->Listings->setState($this->Listings->ids($dt['id']), $state, $userId)) {
                return $this->json($this->Listings->fail(__('Record not found')));
            }

            return $this->json([
                'status' => 'SUCCESS',
                'msg' => $state ? __('Published') : __('Paused: hidden until you publish it again'),
                'data' => ['id' => (int)$dt['id'], 'rec_state' => (string)$state],
            ]);
        }

        return $this->json($this->Listings->save($dt, $userId));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender = false;

        if (!$this->Listings->remove($this->Listings->ids($id), (int)$this->Auth->user('id'))) {
            return $this->json($this->Listings->fail(__('Record not found')));
        }

        return $this->json(['status' => 'SUCCESS', 'msg' => __('Deleted successfully')]);
    }

    private function json(array $payload)
    {
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
}
