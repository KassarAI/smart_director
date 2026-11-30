<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\Datasource\ConnectionManager;

class UsersController extends AppController
{
    
    public function dashboard()
    {
        if ($this->request->is(['post'])) {
            
            $this->autoRender = false;
            echo json_encode([ "status"=>"SUCCESS", "data"=>[
                    'stats' => $this->statistics(), 
                    'notifications' => [],//$this->notifications()
                ] 
            ]); die();

        }
    }

    private function statistics()
    {
        if ($this->authUser["id"]) {

            $Users = $this->getTableLocator()->get('Users');
            $Articles = $this->getTableLocator()->get('Articles');
            $Categories = $this->getTableLocator()->get('Categories');
            $Configs = $this->getTableLocator()->get('Configs');
            $Logs = $this->getTableLocator()->get('Logs');
            $Tmplts = $this->getTableLocator()->get('Tmplts');
            $Companies = $this->getTableLocator()->get('Companies');
            $Workers = $this->getTableLocator()->get('Workers');

            $condArticles = [];
            if(!in_array( $this->authUser['user_role'], ['admin.admin', 'admin.root'])){
                $condArticles['user_id'] = $this->authUser['id'];
            }

            // NUMBERS
            $q_numbers = [
                'total_active_users' => $Users->find('all')->where(['rec_state' => 1])->count(),
                'total_inactive_users' => $Users->find('all')->where(['rec_state' => 0])->count(),
                'total_active_articles' => $Articles->find('all')->where(array_merge(['rec_state' => 1], $condArticles))->count(),
                'total_inactive_articles' => $Articles->find('all')->where(array_merge(['rec_state' => 0], $condArticles))->count(),
                'total_active_categories' => $Categories->find('all')->where(['rec_state' => 1])->count(),
                'total_inactive_categories' => $Categories->find('all')->where(['rec_state' => 0])->count(),
                'total_configs' => $Configs->find('all')->count(),
                'total_logs' => $Logs->find('all')->count(),
                'total_active_tmplts' => $Tmplts->find('all')->where(['rec_state' => 1])->count(),
                'total_inactive_tmplts' => $Tmplts->find('all')->where(['rec_state' => 0])->count(),
                'total_active_companies' => $Companies->find('all')->where(['rec_state' => 1])->count(),
                'total_inactive_companies' => $Companies->find('all')->where(['rec_state' => 0])->count(),
                'total_active_workers' => $Workers->find('all')->where(['rec_state' => 1])->count(),
                'total_inactive_workers' => $Workers->find('all')->where(['rec_state' => 0])->count(),
            ];
            
            return [
                "numbers" => $q_numbers,
            ];
        }
    }

    private function notifications()
    {
        if($this->authUser["id"]){
            $conn = ConnectionManager::get('default');
            $lastlogin = $this->authUser['stat_lastlogin'];

            // SYSTEM ADMIN 
            if(in_array( $this->authUser['user_role'], ['admin.admin', 'admin.root'])){
                $q = $conn->execute("
                    SELECT 
                        u.id, u.user_fullname, 
                        
                        ( SELECT COUNT(*) FROM properties pp 
                            WHERE pp.stat_created >= \"$lastlogin\" ) AS 'new_properties', 
                        
                        ( SELECT COUNT(*) FROM projects pj 
                            WHERE pj.stat_created >= \"$lastlogin\" ) AS 'new_projects', 
                        
                        ( SELECT COUNT(*) FROM properties pp 
                            WHERE pp.stat_updated <= DATE_SUB('".date('Y-m-d')."', INTERVAL 1 MONTH) ) AS 'new_outdated_properties'
                        
                        FROM users u")->fetchAll('assoc');
                    
            }

            // PORTFOLIO OWNER
            if(in_array( $this->authUser['user_role'], ['admin.portfolio', 'admin.callcenter'])){
                $q = $conn->execute("
                    SELECT 
                        u.id, u.user_fullname, 
                        
                        ( SELECT COUNT(*) FROM properties pp 
                            WHERE pp.stat_updated <= DATE_SUB('".date('Y-m-d')."', INTERVAL 1 MONTH) AND 
                            pp.user_id = '".$this->authUser['id']."') AS 'new_outdated_properties'
                        
                        FROM users u")->fetchAll('assoc');
            }

            // SUPERVISOR
            if(in_array( $this->authUser['user_role'], ['admin.supervisor'])){
                
                $office_members_ids = $this->getTableLocator()->get('Users')->find('list', ['conditions'=>[
                    'office_id' => $this->authUser['office_id'],
                ]])->toArray();
                
                $q = $conn->execute("
                    SELECT 
                        u.id, u.user_fullname, 
                        
                        ( SELECT COUNT(*) FROM properties pp 
                            WHERE pp.stat_updated <= DATE_SUB('".date('Y-m-d')."', INTERVAL 1 MONTH) AND 
                            pp.user_id IN ( ".implode( ',', array_keys( $office_members_ids ) )." )) AS 'new_outdated_properties'
                        
                        FROM users u")->fetchAll('assoc');
                        
            }
            
            // CONTENT
            if(in_array( $this->authUser['user_role'], ['admin.content'])){
                $uid = $this->authUser['id'];
                // dd($uid);
                $q = $conn->execute("
                    SELECT 
                        u.id, u.user_fullname, 
                        
                        ( SELECT COUNT(*) FROM user_property up 
                            WHERE up.user_id = $uid AND up.rec_state = '1' ) AS 'new_properties', 
                        
                        ( SELECT COUNT(*) FROM user_project uj 
                            WHERE uj.user_id = $uid AND uj.rec_state = '1' ) AS 'new_projects'
                        
                        FROM users u")->fetchAll('assoc');
                        
            }
            
            $notifications = $q[0];
            
            // $notifications["total"]=0;
            // foreach($notifications as $k=>$itm){
            //     if(strpos($k, "new_")!==false){
            //         $notifications["total"]+=($itm*1);
            //     }
            // }
            // return $notifications;
            if(count($notifications)>2){
                return $notifications;
            }else{
                debug($q);
            }
        }else{
            return [];
        }
    }
    
    public function index( )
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
            $likeFields = ['user_fullname', 'email'];
            $exactFields = ['id', 'rec_state', 'user_role', 'user_ref'];

            // SEARCH
            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    
                    if ((empty($val) && $val !== '0') || in_array($col, $noneSearchable)) {
                        continue; // Skip this column if input is empty
                    }
                    if ($col == 'from') {
                        $conditions['Users.stat_created > '] = $val;
                    }
                    if ($col == 'to') {
                        $conditions['Users.stat_created < '] = $val;
                    }
                    if (in_array($col, $likeFields)) {
                        $conditions['Users.' . $col . ' LIKE '] = '%' . $val . '%';
                    }
                    if (in_array($col, $exactFields)) {
                        $conditions['Users.' . $col] = $val;
                    }
                }
            }
            
            // ONE RECORD
            if(!empty($_id)){
                $data = $this->Users->get( $_id, [
                    'contain' => ['Companies'=>['fields'=>['id', 'company_name']]]
                ])->toArray();
                echo json_encode(["status"=>"SUCCESS",  "data"=>$this->Do->convertJson( $data )], JSON_UNESCAPED_UNICODE); die();
            }

            // LIST
            if(!empty($_list)){ 
                $data = $this->paginate($this->Users, [
                    "contain"=>['Companies'=>['fields'=>['id', 'company_name']]],
                    "order"=>[ 'Users.' . $_col => $_dir ],
                    "conditions"=>$conditions,
                ]);

            }

            echo json_encode( 
                [ "status"=>"SUCCESS",  "data"=>$this->Do->convertJson( $data ), "paging"=>$this->request->getAttribute('paging') ], 
                JSON_UNESCAPED_UNICODE); die();
        }
    }

    public function view($id = null)
    {
        $rec = $this->Users->get($id,[
            'contain' => ['Companies'=>['fields'=>['id', 'company_name']]]
        ]);
        $this->set(compact('rec'));
    }

    public function save($id = -1) 
    {
        
        $dt = $this->request->getData();

        // edit mode
        if ($this->request->is(['patch', 'put'])) {
            $rec = $this->Users->get($dt['id']);
            $oldEmail = $rec->email;
        }

        // add mode
        if ($this->request->is(['post'])) {
            $rec = $this->Users->newEmptyEntity();
            $dt['id'] = null;
            $dt['stat_created'] = date('Y-m-d H:i:s');
			$dt['stat_lastlogin'] = date("Y-m-d H:i:s");
			$dt['stat_ip'] = $this->Do->getIP();
			$dt['rec_state'] = 0;
			$dt['user_token'] = bin2hex(random_bytes(32));
			$dt['user_configs']['whatsapp_message'] = $dt['user_configs']['whatsapp_message'] ?? 'How may I help you?';
        }

        if ($this->request->is(['post', 'patch', 'put'])) {
            
            $this->autoRender  = false;

            $dt['user_configs'] = json_encode($dt['user_configs'] ?? []);
            $dt['user_settings'] = json_encode($dt['user_settings'] ?? []);
            
            $rec = $this->Users->patchEntity($rec, $dt);
            
            if ($newRec = $this->Users->save($rec)) {
                // send activation email in case email change or new account created
                if(!$dt['id'] || strtolower(trim($newRec->email)) != strtolower(trim($oldEmail))){
                    $this->Do->sendEmail([$newRec->email], __('New account'), $newRec, 'register');
                } 
                echo json_encode(["status"=>"SUCCESS", "data"=>$this->Do->convertJson( $newRec )]);
                die();
            }

            echo json_encode(["status"=>"FAIL", "data"=>$rec->getErrors()]); die();
        }
    }

	public function delimage() 
    {
        $this->request->allowMethod(['delete']);
        $ctrl = $this->request->getParam('controller');
        $this->autoRender  = false;
        $dt = json_decode( file_get_contents('php://input'), true);
        

		if( $this->Images->deleteFile('img/'.strtolower( $ctrl ).'_photos', $dt['image'])){
            $rec = $this->$ctrl->get($dt['id']);
            
			$imgsArray = explode(",", $rec->user_photos);
            $key = array_search($dt['image'], $imgsArray);
			unset($imgsArray[$key]);
			$update = ["id"=>$dt['id'], "user_photos"=>implode(",",$imgsArray)];
        	$updated_rec = $this->$ctrl->patchEntity($rec, $update);
			$saved = $this->$ctrl->save($updated_rec);
            echo json_encode(["status"=>"SUCCESS", "data"=>$saved]);  die();
		}else{
            echo json_encode(["status"=>"FAIL", "data"=>$dt]); die();
		}
	}

    public function delete($id = null)
    {
        if(!$id){
            echo json_encode( ["status"=>"FAIL", "msg"=>__("is-selected-empty-msg"), "data"=>[]] ); die();
        }
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender  = false;

        if(!$this->_isAuthorized(true)){
            echo json_encode( ["status"=>"FAIL", "msg"=>__("no-auth"), "data"=>[]] ); die();
        }

        $delRec=[];
        foreach(explode(",", $id) as $k=>$rec_id){
            $rec = $this->Users->get($rec_id);
            $delRec[$k] = $this->Users->delete($rec);
        }
        
        $res = (!empty(array_filter($delRec))) ? ["status"=>"SUCCESS", "data"=>$delRec] : ["status"=>"FAIL", "data"=>$delRec];

        echo json_encode($res);die();

    }
    
    public function enable($val=1, $ids=null)
    {
        if(!$ids){
            echo json_encode( ["status"=>"FAIL", "msg"=>__("is-selected-empty-msg"), "data"=>[]] ); die();
        }
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender  = false;

        if(!$this->_isAuthorized(true)){
            echo json_encode( ["status"=>"FAIL", "msg"=>__("no-auth"), "data"=>[]] ); die();
        }

        $updateRec=[];
        foreach(explode(',', $ids) as $k=>$id){
            $rec = $this->Users->newEmptyEntity();
            $rec['id'] = $id;
            $rec['rec_state'] = $val;
            $updateRec[$k] = $this->Users->save($rec);
        }
        
        $res = (!empty(array_filter($updateRec))) ? ["status"=>"SUCCESS", "data"=>$updateRec] : ["status"=>"FAIL", "data"=>$updateRec];

        echo json_encode($res);die();
    }
    
    function beforeFilter(EventInterface $event) 
    {
        parent::beforeFilter($event);
        
        if ($this->request->is(['post', 'patch', 'put', 'delete'])) {
            if(!$this->_isAuthorized(true, 'read')){
                echo json_encode(["status" => "FAIL", "redirect" => $this->app_folder.'/?login=1']); die();
            }
        }
    }
}
