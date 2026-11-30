<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\Component\ListingsComponent;
use Cake\Core\Configure;
use Cake\Routing\Router;

class UsersController extends AppController
{

    public function login() 
    {
        
        // dd($this->Users->find('all')->toArray());
        $this->autoRender = false;
        
        $dt = $this->request->getData();
        
		if (!$this->request->is('post')) {
            return $this->redirect($this->app_folder . '/?login=1');
        }

		if ($this->request->is('post')) {

            // login using remember_me user id
            if(!empty( $this->Do->CookiesHandler('RMMBRME_ID') ) ){
                $user = $this->Users->get( $this->Do->CookiesHandler('RMMBRME_ID') )->toArray();// handling needed

            // login from email AUTOLOGIN for activation and change password
            }elseif(isset($dt['autologin'])){
                $code = base64_decode( $dt['autologin'] );
                $id = substr($code , 3, -3);
                $user = $this->Users->get($id)->toArray();
                
            // login normally
            }else{
                $user = $this->Auth->identify();
            }

            // if auth fail 
            if (!$user) { 
                echo json_encode(['status'=>'FAIL', 'data'=>$user, 'msg'=>__('Login failed, correct your entries and try again')]); die(); 
            }else{
                
                // check if account activated  
                // if ($user['rec_state'] == 0 && !isset($dt['autologin'])) {
                //     echo json_encode(['status'=>'NOT_ACTIVE', 'data'=>$user]); die();
                // }

                // update and activate record then do log user in 
                $updt = [
                    'id'=>$user['id'], 
                    'stat_lastlogin'=>date('Y-m-d H:i:s'), 
                    'stat_logins'=>(int)($user['stat_logins'] ?? 0)+1,
                ];

                // Check for autologin activation
                if ($user['rec_state'] == 0 && isset($dt['autologin'])) {
                    $updt['rec_state'] = 1;
                }

                if( $this->Do->adder( $updt, 'Users') ){
                    // Update user in session with new state
                    $user['rec_state'] = $updt['rec_state'] ?? $user['rec_state'];
                    $this->Auth->setUser($this->Do->convertJson( $user ));

                    // save remember me id variable into cookie
                    if( isset( $dt['remember_me'] ) && $dt['remember_me']=='on' ){
                        $this->Do->CookiesHandler(['RMMBRME_ID'=>$user['id']], 'write');
                    }
                    
                    // check if there is redirect value
                    if ( !empty( $dt['changePassword'] ) ) {
                        echo json_encode(['status'=>'SUCCESS', 'data'=>$user, 'redirect'=>$this->app_folder.'/admin/myaccount?msg='.__('Please, change your password')]); die();
                    }

                    // Check if it's an autologin
                    if (isset($dt['autologin'])) {
                        echo json_encode(['status'=>'SUCCESS', 'data'=>$user, 'redirect'=>$this->app_folder.'/admin']); die();
                    }

                    // refresh user (hoster) to access competition dashboard
                    if ( strpos( $user['user_role'] , 'admin.' ) === false ) {
                        echo json_encode(['status'=>'SUCCESS', 'data'=>$user, 'redirect'=>$this->app_folder.'/admin']); die();
                    }
                    echo json_encode(['status'=>'SUCCESS', 'data'=>$user, 'redirect'=>$this->app_folder.'/admin']); die();
                }else{
                    echo json_encode(['status'=>'FAIL', 'data'=>$user, 'updt'=>$updt]); die();
                }
            }
		}
    }
	
    public function autologin() 
    {
        $this->autoRender = false;
        
        $code = $this->request->getQuery('code');
        if(!$code){
            $this->Flash->error(__('invalid_link'));
            return $this->redirect('/');
        }

        $decoded = base64_decode( $code );
        if(strlen($decoded) < 17){
            $this->Flash->error(__('invalid_link'));
            return $this->redirect('/');
        }

        $id = substr($decoded , 3, -13);
        $timestamp = substr($decoded , -10);
        
        $user = $this->Users->find('all', ['conditions'=>['id'=>$id]])->first();

        // if auth fail 
        if (!$user) { 
            $this->Flash->error(__('Login failed, correct your entries and try again'));
            return $this->redirect('/');
        }else{
            
            $userArray = $user->toArray();
            $dbTimestamp = is_object($userArray['stat_lastlogin']) ? $userArray['stat_lastlogin']->getTimestamp() : strtotime((string)$userArray['stat_lastlogin']);
            
            if($timestamp != $dbTimestamp){
                $this->Flash->error(__('expired_link'));
                return $this->redirect('/');
            }

            // update and activate record then do log user in 
            $updt = [
                'id'=>$userArray['id'], 
                'stat_lastlogin'=>date('Y-m-d H:i:s'), 
                'stat_logins'=>(int)($userArray['stat_logins'] ?? 0)+1,
            ];

            // Check for autologin activation
            if ($userArray['rec_state'] == 0) {
                $updt['rec_state'] = 1;
            }

            if( $this->Do->adder( $updt, 'Users') ){
                // Update user in session with new state
                $userArray['rec_state'] = $updt['rec_state'] ?? $userArray['rec_state'];
                $this->Auth->setUser($this->Do->convertJson( $userArray ));

                // check if there is redirect value
                if ( $this->request->getQuery('changePassword') ) {
                    return $this->redirect($this->app_folder.'/admin/myaccount?msg='.__('Please, change your password'));
                }

                // refresh user (hoster) to access competition dashboard
                if ( strpos( $userArray['user_role'] , 'admin.' ) === false ) {
                    return $this->redirect($this->app_folder.'/admin?msg='.__('Welcome back, your account activated successfully'));
                }
                return $this->redirect($this->app_folder.'/admin?msg='.__('Welcome back'));
            }else{
                $this->Flash->error(__('Login failed, correct your entries and try again'));
                return $this->redirect('/');
            }
        }
    }


    public function logout() 
    {
        $this->autoRender = false;
        // if( !empty( $this->Auth->User("id") ) ){
            $this->Do->CookiesHandler('RMMBRME_ID', 'delete');
            return $this->redirect($this->Auth->logout());
        // }
    }
    
    public function register() 
    {
		// if(!empty($this->Auth->User('id')) && $this->Auth->User('role') !== 'root'){
		// 	$this->Flash->error(__('one_account_allowed'));
		// 	$this->redirect(['controller'=>'Users', 'action'=>'dashboard']);
		// }
		// ;
        if (!$this->request->is('post')) {
            return $this->redirect($this->app_folder . '/?login=1');
        }

        if ($this->request->is('post')) {
            
            $this->autoRender = false;
            $userDT = $this->request->getData();
            if (empty($userDT)) {
                $userDT = json_decode(file_get_contents('php://input'), true);
            }

            $userDT['stat_created'] = date("Y-m-d H:i:s");
			$userDT['stat_lastlogin'] = date("Y-m-d H:i:s");
			$userDT['user_role'] = 'user.admin';
			$userDT['stat_ip'] = $this->Do->getIP();
			$userDT['rec_state'] = 0;
			$userDT['user_token'] = bin2hex(random_bytes(32));
			$userDT['user_ref'] = !empty($this->Do->CookiesHandler('r', 'read')) ? $this->Do->CookiesHandler('r', 'read') : null;
            $userDT['stat_logins'] = 1;
            
			$user = $this->Users->newEntity($userDT);
            
            if ($newRec = $this->Users->save($user )) {
				$this->Do->sendEmail([$newRec->email], __('New account'), $newRec, 'register');
                $this->Auth->setUser($this->Do->convertJson($newRec->toArray()));
                echo json_encode(["status"=>"SUCCESS", "redirect"=>$this->app_folder.'/admin']); die ;
            }else{
				echo json_encode(["status"=>"FAIL", "data"=>$user->getErrors()]); die ;
			}
        }
    }
	
	public function activate($code=null, $changePassword=null)
    {
		$this->autoRender = false;
        
        $id = substr( base64_decode( $code ), 3,  -3);

		$checkUser = $this->Users->find('all',['conditions'=>['id'=>$id]])->first();

		if(!$checkUser){
			$this->Flash->error(__('expired_link'));
			return $this->redirect('/');
		}else{
			$user = $this->Users->newEntity();
			$user->id = $checkUser->id;
			$user->rec_state = '1';
			$user->user_token = '1';
			$user->stat_lastlogin = date('Y-m-d H:i:s');
			if($this->Users->save($user)){
				$this->Flash->success(__('account_activated'));
                if($changePassword){
                    $this->redirect(["controller"=>"Users", "action"=>"edit", $checkUser->id]);
                }
			}else{
				$this->Flash->error(__('error_activated_msg'));
			}
			$this->redirect("/?login=1");
		}
	}
	
	public function sendActivationEmail()
    {
        $this->autoRender = false;

		if ($this->request->is('post')) {
            if($this->Do->sendEmail([$this->authUser['email']], __('Reset your password'), $this->authUser, 'getpassword')){
                echo json_encode(['status'=>'SUCCESS', 'data'=>$this->authUser, 'msg'=>__('Email sent successfully')]); die();
            }else{
                echo json_encode(['status'=>'FAIL', 'data'=>$this->authUser, 'msg'=>__('Wrong Email')]); die();
            }
        }
	}

	public function getpassword($code = null)
    {
        $this->autoRender = false;

		if ($this->request->is('post')) {

            $dt = $this->request->getData();
            // if(!filter_var($dt['email'], FILTER_VALIDATE_EMAIL)){
            //     echo json_encode(['status'=>'FAIL', 'msg'=>__('is-email-msg'), 'data'=>[]]); die();
            // }
            $checkUser = $this->Users->findByEmail( $dt['email'] )->first();
            if(empty($checkUser)){
                // $this->Flash->error(__('email_not_found'));
                echo json_encode(['status'=>'FAIL', 'data'=>$checkUser, 'msg'=>__('Wrong Email')]); die();
            }
            
            $checkUser['user_token'] = $this->Do->setPW(32,0);
            $checkUser['app_folder'] = $this->app_folder;
            
            $user = $this->Users->newEmptyEntity();
            $user->id = $checkUser['id'];
            $user->user_token = $checkUser['user_token'];
            if( $this->Users->save($user) ){
                if($this->Do->sendEmail([$dt['email']], __('New Password'), $checkUser, 'getpassword')){
                    echo json_encode(['status'=>'SUCCESS', 'data'=>$user, 'msg'=>__('Email sent successfully')]); die();
                }else{
                    echo json_encode(['status'=>'FAIL', 'data'=>$user, 'msg'=>__('Wrong Email')]); die();
                }
            }
        }

        $this->set('user', $user);
	}
    
    
    public function edit() 
    {
        if($this->request->getQuery('changepw')==1){
            $this->Flash->default(__('please_change_your_password'));
        }
    }

    public function dashboard()
    {
        $userId = $this->Auth->user('id');
        if (empty($userId)) {
            return $this->redirect('/?login=1');
        }

        $CompaniesTable = $this->getTableLocator()->get('Companies');
        $CategoriesTable = $this->getTableLocator()->get('Categories');
        $TmpltsTable = $this->getTableLocator()->get('Tmplts');
        $WorkersTable = $this->getTableLocator()->get('Workers');

        if ($this->request->is(['post', 'put', 'patch', 'delete']) || $this->request->getQuery('ajax')) {
            $this->autoRender = false;
            $dt = $this->request->getData();
            $actionType = $this->request->getQuery('type') ?: ($dt['type'] ?? 'stats');

            // 1. UPDATE USER PROFILE
            if ($actionType === 'profile') {
                $user = $this->Users->get($userId);
                $oldEmail = $user->email;
                $userUpdate = [
                    'user_fullname' => $dt['user_fullname'] ?? $user->user_fullname,
                    'user_job' => $dt['user_job'] ?? $user->user_job,
                    'user_mobile' => $dt['user_mobile'] ?? $user->user_mobile,
                    'user_phone' => $dt['user_phone'] ?? $user->user_phone,
                    'user_country' => $dt['user_country'] ?? $user->user_country,
                    'user_city' => $dt['user_city'] ?? $user->user_city,
                    'user_address' => $dt['user_address'] ?? $user->user_address,
                    'user_shortdesc' => $dt['user_shortdesc'] ?? $user->user_shortdesc,
                    'user_desc' => $dt['user_desc'] ?? $user->user_desc,
                    'tmplt_id' => !empty($dt['tmplt_id']) ? (int)$dt['tmplt_id'] : $user->tmplt_id,
                ];

                if (!empty($dt['email'])) {
                    $userUpdate['email'] = $dt['email'];
                }

                if (!empty($dt['password'])) {
                    $userUpdate['password'] = $dt['password'];
                }

                if (isset($dt['user_configs'])) {
                    $configs = is_array($dt['user_configs']) ? $dt['user_configs'] : (json_decode((string)$dt['user_configs'], true) ?: []);
                    // The business card is saved on its own (type=card): a profile save must never drop or overwrite it
                    $existingConfigs = json_decode((string)$user->user_configs, true) ?: [];
                    unset($configs['card']);
                    if (isset($existingConfigs['card'])) {
                        $configs['card'] = $existingConfigs['card'];
                    }
                    $userUpdate['user_configs'] = json_encode($configs);
                }

                $user = $this->Users->patchEntity($user, $userUpdate);
                if ($savedUser = $this->Users->save($user)) {
                    $userData = $this->Do->convertJson($savedUser->toArray());
                    $this->Auth->setUser($userData);
                    echo json_encode([
                        'status' => 'SUCCESS',
                        'msg' => __('Profile updated successfully'),
                        'data' => $userData
                    ]);
                    die();
                } else {
                    echo json_encode([
                        'status' => 'FAIL',
                        'msg' => __('Failed to update profile'),
                        'data' => $user->getErrors()
                    ]);
                    die();
                }
            }

            // 2. SAVE OR UPDATE COMPANY
            if ($actionType === 'company') {
                $user = $this->Users->get($userId);
                $companyId = !empty($dt['id']) ? (int)$dt['id'] : (!empty($user->company_id) ? (int)$user->company_id : null);
                
                if ($companyId) {
                    $company = $CompaniesTable->get($companyId);
                    $dt['stat_updated'] = date('Y-m-d H:i:s');
                } else {
                    $company = $CompaniesTable->newEmptyEntity();
                    $dt['stat_created'] = date('Y-m-d H:i:s');
                    $dt['rec_state'] = 1;
                }

                if (isset($dt['company_configs']) && is_array($dt['company_configs'])) {
                    $dt['company_configs'] = json_encode($dt['company_configs']);
                }

                $company = $CompaniesTable->patchEntity($company, $dt);
                if ($savedCompany = $CompaniesTable->save($company)) {
                    // Link company to user if not linked
                    if (empty($user->company_id) || $user->company_id != $savedCompany->id) {
                        $user->company_id = $savedCompany->id;
                        $this->Users->save($user);
                        $this->Auth->setUser($this->Do->convertJson($user->toArray()));
                    }
                    echo json_encode([
                        'status' => 'SUCCESS',
                        'msg' => __('Company profile saved successfully'),
                        'data' => $this->Do->convertJson($savedCompany->toArray())
                    ]);
                    die();
                } else {
                    echo json_encode([
                        'status' => 'FAIL',
                        'msg' => __('Failed to save company profile'),
                        'data' => $company->getErrors()
                    ]);
                    die();
                }
            }

            // 2b. SAVE BUSINESS CARD (card fields + template + logo)
            if ($actionType === 'card') {
                $user = $this->Users->get($userId, ['contain' => ['Companies']]);
                $configs = json_decode((string)$user->user_configs, true) ?: [];
                $card = is_array($configs['card'] ?? null) ? $configs['card'] : [];
                $input = is_array($dt['card'] ?? null) ? $dt['card'] : [];

                foreach (TmpltsController::CARD_FIELDS as $field) {
                    $card[$field] = mb_substr(trim((string)($input[$field] ?? '')), 0, 160);
                }
                if ($card['name'] === '') {
                    echo json_encode(['status' => 'FAIL', 'msg' => __('Please enter the name shown on your card')]);
                    die();
                }

                $tmpltId = (int)($dt['tmplt_id'] ?? 0);
                if (!$tmpltId || !$TmpltsTable->exists(['id' => $tmpltId, 'rec_state' => 1])) {
                    echo json_encode(['status' => 'FAIL', 'msg' => __('Please choose a template for your card')]);
                    die();
                }

                if (!empty($dt['logo_data'])) {
                    $newLogo = $this->saveCardLogo((string)$dt['logo_data'], (int)$userId);
                    if ($newLogo === null) {
                        echo json_encode(['status' => 'FAIL', 'msg' => __('The logo must be a PNG, JPG or WebP image of up to 2 MB')]);
                        die();
                    }
                    $this->deleteCardLogo((string)($card['logo'] ?? ''));
                    $card['logo'] = $newLogo;
                } elseif (!empty($dt['remove_logo'])) {
                    $this->deleteCardLogo((string)($card['logo'] ?? ''));
                    $card['logo'] = '';
                } else {
                    $card['logo'] = (string)($card['logo'] ?? '');
                }

                $templateChanged = (int)$user->tmplt_id !== $tmpltId;
                $configs['card'] = $card;
                $user->user_configs = json_encode($configs, JSON_UNESCAPED_UNICODE);
                $user->tmplt_id = $tmpltId;

                if (!$this->Users->save($user)) {
                    echo json_encode(['status' => 'FAIL', 'msg' => __('Failed to save your business card'), 'data' => $user->getErrors()]);
                    die();
                }
                if ($templateChanged) {
                    $TmpltsTable->updateAll(['stat_selects = COALESCE(stat_selects, 0) + 1'], ['id' => $tmpltId]);
                }
                $this->Auth->setUser($this->Do->convertJson($user->toArray()));

                echo json_encode([
                    'status' => 'SUCCESS',
                    'msg' => __('Your business card is saved and live'),
                    'data' => [
                        'card' => TmpltsController::buildCardData($user),
                        'tmplt_id' => $tmpltId,
                        'card_url' => Router::url('/card/' . $user->id, true),
                    ],
                ], JSON_UNESCAPED_UNICODE);
                die();
            }

            // DEFAULT: FETCH USER DATA & STATS
            $user = $this->Users->get($userId, [
                'contain' => ['Companies']
            ]);
            $userData = $this->Do->convertJson($user->toArray());

            $categoryCount = $CategoriesTable->find()->where(['rec_state' => 1])->count();
            $workerCount = $WorkersTable->find()->where(['rec_state' => 1])->count();

            echo json_encode([
                'status' => 'SUCCESS',
                'data' => [
                    'user' => $userData,
                    'company' => !empty($user->company) ? $this->Do->convertJson($user->company->toArray()) : null,
                    'stats' => [
                        'categories_count' => $categoryCount,
                        'workers_count' => $workerCount,
                    ]
                ]
            ], JSON_UNESCAPED_UNICODE);
            die();
        }

        // Render HTML view
        $user = $this->Users->get($userId, [
            'contain' => ['Companies']
        ]);
        // Flat list, as on the companies/workers pages (the categories table has no tree behavior)
        $categories = $CategoriesTable->find('list', [
            'keyField' => 'id',
            'valueField' => 'category_name',
        ])->where(['rec_state !=' => 2])->order(['category_name' => 'ASC'])->toArray();
        $tmplts = $TmpltsTable->find('list', [
            'keyPath' => 'id',
            'valuePath' => 'tmplt_name'
        ])->where(['rec_state' => 1])->toArray();

        // Business card builder: current card, chosen template, and the templates to pick from
        $cardTemplates = $TmpltsTable->find()
            ->select(['Tmplts.id', 'Tmplts.category_id', 'Tmplts.tmplt_name', 'Tmplts.tmplt_photo'])
            ->contain(['Categories' => ['fields' => ['Categories.id', 'Categories.category_name']]])
            ->where(['Tmplts.rec_state' => 1])
            ->order(['Tmplts.category_id IS NULL' => 'ASC', 'Tmplts.category_id' => 'ASC', 'Tmplts.id' => 'ASC'])
            ->all()
            ->map(function ($t) {
                $category = (string)($t->category->category_name ?? '');
                $name = (string)$t->tmplt_name;

                return [
                    'id' => $t->id,
                    'name' => $name,
                    // "Category · Style" → just the style, for the compact picker
                    'style' => ($category !== '' && strpos($name, $category . ' · ') === 0) ? substr($name, strlen($category . ' · ')) : $name,
                    'category' => $category,
                    'photo' => $t->tmplt_photo,
                ];
            })
            ->toList();

        $cardData = [
            'card' => TmpltsController::buildCardData($user),
            'tmplt_id' => $user->tmplt_id,
            'card_url' => Router::url('/card/' . $user->id, true),
            'logo_base' => Router::url('/' . TmpltsController::LOGO_DIR . '/'),
            'photo_base' => Router::url('/img/tmplts_photos/thumb/'),
            'templates' => $cardTemplates,
        ];

        // "My Offers" / "My Demands" tabs: the records themselves come from OffersController / DemandsController
        $listingData = [
            'currencies' => (array)Configure::read('currencies'),
            'max_photos' => ListingsComponent::MAX_PHOTOS,
            'photo_base' => [
                'offers' => Router::url('/img/offers_photos/'),
                'demands' => Router::url('/img/demands_photos/'),
            ],
        ];

        $this->set('title', __('User Dashboard'));
        $this->set(compact('user', 'categories', 'tmplts', 'cardData', 'listingData'));
    }

    /**
     * Store an uploaded card logo (base64 data URL) as WebP, keeping transparency.
     *
     * @return string|null Stored file name, or null when the upload is not an acceptable image
     */
    private function saveCardLogo(string $dataUrl, int $userId): ?string
    {
        if (!preg_match('#^data:image/(png|jpe?g|webp);base64,#i', $dataUrl, $m)) {
            return null;
        }
        $binary = base64_decode(substr($dataUrl, strlen($m[0])), true);
        if ($binary === false || strlen($binary) > 2 * 1024 * 1024) {
            return null;
        }
        $src = @imagecreatefromstring($binary);
        if (!$src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $scale = min(1, 600 / max($w, $h));
        $nw = max(1, (int)round($w * $scale));
        $nh = max(1, (int)round($h * $scale));

        $out = imagecreatetruecolor($nw, $nh);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopyresampled($out, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $dir = WWW_ROOT . TmpltsController::LOGO_DIR;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = 'card_' . $userId . '_' . time() . '.webp';
        $saved = imagewebp($out, $dir . DS . $name, 90);
        imagedestroy($src);
        imagedestroy($out);

        return $saved ? $name : null;
    }

    private function deleteCardLogo(string $name): void
    {
        if (preg_match('/^card_\d+_\d+\.webp$/', $name)) {
            $file = WWW_ROOT . TmpltsController::LOGO_DIR . DS . $name;
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
