<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Cache\Cache;
use Cake\Event\EventInterface;
use Cake\I18n\I18n;
use Cake\Core\Configure;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->app_folder = Cache::read('app_folder');
        $this->isLocal = Cache::read('isLocal');
        $this->protocol = Cache::read('protocol');
        $this->path = Cache::read('path');

        // $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
        $this->loadComponent('Images');
        $this->loadComponent('Do');
        $this->loadComponent('Auth', [
            // 'authorize' => ['Controller'],
            'storage' => 'Session',
            'unauthorizedRedirect' => $this->referer(),
            'authenticate' => [
                'Form' => [
                    'userModel' => 'Users',
                    'fields' => [
                        'username' => 'email',
                        'password' => 'password',
                    ]
                ]
            ],
            'loginAction' => '/login',
            'logoutRedirect' => '/',
            'authError' => __('not_allowed'),
        ]);

        $this->Auth->allow(['display', 'home', 'login', 'logout', 'register', 'activate', 'autologin', 'getpassword']);
        $this->authUser = null;
        if($this->Auth->user()){
            $this->authUser = $this->Auth->user();
        }
        
		if(!empty($this->request->getParam('prefix'))){
            if(empty($this->Auth->User('id'))){
                $this->Auth->deny();
            }else{
                $this->paginate = [ 'limit' => 20 ];
                $this->viewBuilder()->setLayout('admin');
                $this->Auth->deny();
                $this->Auth->allow(['index', 'view', 'logout', 'dashboard']);
            }
		}

		//check and set language
        $langval='en';
        $cookieLang = $this->Do->CookiesHandler('lang', 'read');
        if(!in_array($cookieLang, $this->Do->get('langs'))){
            $cookieLang='';
        }
        $urlLang = $this->request->getParam('lang');
        // if( empty( $this->request->getParam('prefix') ) ){
            if( empty($urlLang) ){
                if( empty($cookieLang) ){
                    $langval = $this->Do->getMachineLang(env('HTTP_ACCEPT_LANGUAGE')) ?: 'en';
                    $this->Do->CookiesHandler(['lang'=>$langval], 'write');
                }else{
                    $langval =  $this->Do->CookiesHandler('lang', 'read') ?: 'en';
                }
            }else{
                $langval = $urlLang ?: 'en';
                $this->Do->CookiesHandler(['lang'=>$langval], 'write');
            }
        // }

        $langval = $langval ?: 'en';
		I18n::setLocale($langval);
		$this->currlang = $langval ;
		$this->currlangid = @$this->Do->get('langs_ids')[$langval] ;
        
		//check and set currency
        $currencyval=1;
        $cookieCurrency = $this->Do->CookiesHandler('currency', 'read');
        if( empty($cookieCurrency) ){
            $this->Do->CookiesHandler(['currency'=>$currencyval], 'write');
        }else{
            $currencyval =  $this->Do->CookiesHandler('currency', 'read');
        }
    }

    private function _getAction()
    {
        $act = $this->request->getParam('action');
        $crud = 'read';
        switch ($act) {
            case strpos($act, 'login') !== false:
            case strpos($act, 'logout') !== false:
            case strpos($act, 'register') !== false:
                $crud = 'public';
                break;
            case strpos($act, 'index') !== false:
            case strpos($act, 'view') !== false:
                $crud = 'read';
                break;
            case strpos($act, 'add') !== false:
                $crud = 'create';
                break;
            case strpos($act, 'edit') !== false:
            case strpos($act, 'save') !== false:
            case strpos($act, 'wizard') !== false:
                $crud = 'update';
                break;
            case strpos($act, 'delete') !== false:
                $crud = 'delete';
                break;
            default:
                $crud = 'public';
        }

        return $crud;
    }

    public function _isAuthorized($bool = false, $action = false)
    {

        $crud = !$action ? $this->_getAction() : $action;
        if (!empty($this->Auth->User())) {
            $_role = $this->Auth->User('user_role');
            $_roles = $this->Do->get('ROLES');
            $_ctrl = strtolower($this->request->getParam('controller'));
            $isAllowed = @$_roles[$_role][$_ctrl][$crud];

            // if($this->request->getParam('prefix') == 'admin'){
            // 	$isAllowed = 0;
            // }

            if ($isAllowed == 0 && $crud !== 'public') {
                if ($bool) {
                    return false;
                }
                $this->redirect($this->app_folder . "/");
            }
            if ($bool) {
                return true;
            }
        }
    }


    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $_Token =  $this->request->getAttribute('csrfToken');
        $this->set("_Token", $_Token);

        $this->honeyBot = $this->Do->getConf('honeyBot') ?? 'category';
        $this->set("honeyBot", $this->honeyBot);
        
        $this->set("ctrl", $this->request->getParam('controller'));
        $this->set("actn", $this->request->getParam('action'));
        $this->set("param1", $this->request->getParam('pass')[0] ?? null);
        $this->set("param2", $this->request->getParam('pass')[1] ?? null);
		$this->set('isLocal', $this->isLocal);
		$this->set('protocol', $this->protocol);
		$this->set('path', $this->path);
		$this->set('currlang', $this->currlang);
		$this->set('currlangid', $this->currlangid);
		$this->set('authUrl', $this->app_folder.$this->Auth->redirectUrl());
		$this->set('app_folder', $this->app_folder);
        $this->set("authUser", $this->authUser);
        $this->set("isRememberMe", $this->Do->CookiesHandler('RMMBRME_ID'));
        $this->set("authUser", $this->Auth->user());
        $this->set("app_folder", $this->app_folder);
    }
}
