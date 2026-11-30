<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Event\EventInterface;

/**
 * Offers (Admin): every user's offers. Owners manage their own from the dashboard
 * (App\Controller\OffersController).
 *
 * DemandsController extends this class: demands are handled exactly like offers,
 * only the table and the column prefix differ. The shared work lives in ListingsComponent.
 *
 * @property \App\Controller\Component\ListingsComponent $Listings
 */
class OffersController extends AppController
{
    /** Table and column prefix this module manages */
    protected $listing = ['model' => 'Offers', 'field' => 'offer'];

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Listings', $this->listing);
    }

    public function index()
    {
        $table = $this->Listings->table();

        if ($this->request->is('post')) {
            $this->autoRender = false;

            $dt = $this->request->getData();
            $_id = (int)$this->request->getQuery('id');
            $_list = $this->request->getQuery('list');
            $data = [];

            if (!empty($_id)) {
                $rec = $table->find()->contain($this->Listings->contain())->where([$table->getAlias() . '.id' => $_id])->first();

                return $this->json($rec
                    ? ['status' => 'SUCCESS', 'data' => $this->Listings->present($rec)]
                    : $this->Listings->fail(__('Record not found')));
            }

            if (!empty($_list)) {
                $paginated = $this->paginate($table, [
                    'contain' => $this->Listings->contain(),
                    'order' => $this->Listings->order($this->request->getQuery('col'), $this->request->getQuery('direction')),
                    'conditions' => $this->Listings->conditions((array)($dt['search'] ?? [])),
                ]);
                foreach ($paginated as $itm) {
                    $data[] = $this->Listings->present($itm);
                }
            }

            return $this->json(['status' => 'SUCCESS', 'data' => $data, 'paging' => $this->request->getAttribute('paging')]);
        }

        $categories = $table->Categories->find('list', ['order' => ['Categories.category_name' => 'ASC']])
            ->where(['Categories.rec_state !=' => 2])
            ->toArray();

        // Only users with a company can own a record (company_id is required)
        $owners = $table->Users->find()
            ->select(['Users.id', 'Users.user_fullname', 'Users.email'])
            ->where(['Users.company_id IS NOT' => null, 'Users.rec_state !=' => 2])
            ->order(['Users.user_fullname' => 'ASC'])
            ->all()
            ->combine('id', function ($user) {
                return trim($user->user_fullname . ' (' . $user->email . ')');
            })
            ->toArray();

        $currencies = (array)Configure::read('currencies');
        $maxPhotos = $this->Listings::MAX_PHOTOS;
        $this->set(compact('categories', 'owners', 'currencies', 'maxPhotos'));
    }

    public function save($id = -1)
    {
        $this->request->allowMethod(['post', 'patch', 'put']);
        $this->autoRender = false;

        if (!$this->_isAuthorized(true)) {
            return $this->json(['status' => 'FAIL', 'msg' => __('no-auth'), 'data' => []]);
        }

        return $this->json($this->Listings->save((array)$this->request->getData()));
    }

    public function delete($id = null)
    {
        if (!$id) {
            return $this->json(['status' => 'FAIL', 'msg' => __('is-selected-empty-msg'), 'data' => []]);
        }
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender = false;

        if (!$this->_isAuthorized(true)) {
            return $this->json(['status' => 'FAIL', 'msg' => __('no-auth'), 'data' => []]);
        }

        $deleted = $this->Listings->remove($this->Listings->ids($id));

        return $this->json(['status' => $deleted ? 'SUCCESS' : 'FAIL', 'data' => $deleted]);
    }

    public function enable($val = 1, $ids = null)
    {
        if (!$ids) {
            return $this->json(['status' => 'FAIL', 'msg' => __('is-selected-empty-msg'), 'data' => []]);
        }
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender = false;

        if (!$this->_isAuthorized(true, 'update')) {
            return $this->json(['status' => 'FAIL', 'msg' => __('no-auth'), 'data' => []]);
        }

        $updated = $this->Listings->setState($this->Listings->ids($ids), (int)$val);

        return $this->json(['status' => $updated ? 'SUCCESS' : 'FAIL', 'data' => $updated]);
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        if ($this->request->is(['post', 'patch', 'put', 'delete'])) {
            if (!$this->_isAuthorized(true, 'read')) {
                return $this->json(['status' => 'FAIL', 'redirect' => $this->app_folder . '/?login=1']);
            }
        }
    }

    private function json(array $payload)
    {
        return $this->response
            ->withType('application/json')
            ->withStringBody(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
}
