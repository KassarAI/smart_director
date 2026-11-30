<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\EventInterface;
// use Cake\Event\Event;
use Cake\Event\EventManager;



class ArticlesController extends AppController
{
    
	public function uploadphoto(){
        
        $this->autoRender = false;
		if(!empty($_FILES['upload']['name'])){
			$phname = substr($_FILES['upload']['name'], 0, -5).time();
			$res = ["fileName"=>$phname, "uploaded"=>0, "error"=>"", "url"=>""];
			$img = $_FILES['upload'];
			$thumb_params = array(
				//array('doThumb'=>true, 'w'=>650, 'h'=>650, 'dst'=>'middle'),
				array('doThumb'=>true, 'w'=>300, 'h'=>400, 'dst'=>'thumb')
				);
			if($this->Images->uploader('img/media_photos', $img, $phname, $thumb_params)){
				$res['uploaded'] = 1;
				$res['fileName'] = $this->Images->photosname[0];
				$res['url'] = $this->app_folder."/webroot/img/media_photos/thumb/".$res['fileName'];
			}else{
				$res['error'] = ["number"=>203, "message"=>"upload fail"];
			}
		}
		echo json_encode($res); die();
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
            $likeFields = ['article_title', 'seo_keywords'];
            $exactFields = ['id', 'rec_state', 'category_id'];

            // SEARCH
            if (!empty($dt['search'])) {
                foreach ($dt['search'] as $col => $val) {
                    
                    if ((empty($val) && $val !== '0') || in_array($col, $noneSearchable)) {
                        continue; // Skip this column if input is empty
                    }
                    if ($col == 'from') {
                        $conditions['Articles.stat_created > '] = $val;
                    }
                    if ($col == 'to') {
                        $conditions['Articles.stat_created < '] = $val;
                    }
                    if (in_array($col, $likeFields)) {
                        $conditions['Articles.' . $col . ' LIKE '] = '%' . $val . '%';
                    }
                    if (in_array($col, $exactFields)) {
                        $conditions['Articles.' . $col] = $val;
                    }
                }
            }
            
            // ONE RECORD
            if(!empty($_id)){
                $data = $this->Articles->get( $_id )->toArray();
                echo json_encode( [ "status"=>"SUCCESS",  "data"=>$this->Do->convertJson( $data )], JSON_UNESCAPED_UNICODE); die();
            }

            // LIST
            if(!empty($_list)){ 
                if(!$this->_isAuthorized(true, 'allids')){
                    $conditions['user_id'] = $this->authUser['id'];
                };
                $data =  $this->paginate($this->Articles, [                  
                    "order"=>[ 'Articles.' . $_col => $_dir ],
                    "conditions"=>$conditions
                ]);
                echo json_encode( 
                    [ 
                        "status"=>"SUCCESS",  
                        "data"=>$this->Do->convertJson( $data ), 
                        "paging"=>$this->Paginator->getPagingParams()["Articles"]], 
                    JSON_UNESCAPED_UNICODE); die();
            }

        }

    }

    public function view($id = null)
    {
        $rec = $this->Articles->get($id);
        $rec->param_deliverdate = !empty($rec->param_deliverdate) ? $rec->param_deliverdate->format("Y-m-d") : null;
        $this->set(compact('rec'));
    }

    public function save($id = -1) 
    {
        
        $dt = json_decode( file_get_contents('php://input'), true);

        // edit mode
        if ($this->request->is(['patch', 'put'])) {
            $rec = $this->Articles->get($dt['id']);
        }

        // add mode
        if ($this->request->is(['post'])) {
            $rec = $this->Articles->newEntity();
            $dt['id'] = null;
            $dt['stat_created'] = date('Y-m-d H:i:s');
        }
        
        if ($this->request->is(['post', 'patch', 'put'])) {
            
            $this->autoRender  = false;

            // Upload photos
            if(!empty($dt['img'])){
                if(!empty($rec->article_photo)){
                    $this->Images->deleteFile('img/articles_photos', $rec->article_photo);
                }
                $fname = time();
                $thumb_params = [
                    ['doThumb'=>true, 'w'=>350, 'h'=>350, 'dst'=>'thumb']
                ];
                foreach( $dt['img'] as $k=>$img){
                    $this->Images->uploader('img/articles_photos', $img, $fname.$k, $thumb_params);
                }
                // $sep = empty($rec->article_photo) ? '' : ',';
                $dt['article_photo'] = $this->Images->getPhotosNames();//$rec->article_photo.$sep.$this->Images->getPhotosNames();
            }else{
                unset($dt['article_photo']);
            }
            $dt['seo_keywords'] = (!empty($dt['seo_keywords']) && is_array($dt['seo_keywords'])) ? implode(',', $dt['seo_keywords'] ) : '';
            $dt['user_id'] = $this->authUser['id'];

            $rec = $this->Articles->patchEntity($rec, $dt);
            
            if ($newRec = $this->Articles->save($rec)) {
                echo json_encode(["status"=>"SUCCESS", "data"=>$newRec]); die();
            }

            echo json_encode(["status"=>"FAIL", "data"=>$rec->getErrors()]); die();
        }
        
    }

    public function duplicate($id = null)
    {
        $this->autoRender = false;
        
        if ($this->request->is('post')) {
            
            $masterArticle = $this->Articles->get( $id );
            $lng = $this->request->getQuery('l');
            $article = $masterArticle;
            $article->article_title = $article->article_title.'_'.strtoupper($lng).'_copy';
            $article->stat_created = date("Y-m-d H:i:s");
            $article->rec_state = 0;
            $article->state_views = 0;
            $article->state_shares = 0;
            $article->language_id = $this->Do->get('langs_ids')[$lng];
            
            $articleCopy = $this->Articles->newEntity();
            $articleCopy = $this->Articles->patchEntity($articleCopy, $article->toArray());
            
            if( $newArticle = $this->Articles->save( $articleCopy ) ){
                $this->Flash->success(__('duplicate-success'));
                $this->redirect(['action'=>'index']);
            }else{
                $this->Flash->error(__('duplicate-fail'));
                debug($articleCopy->getErrors());
            }   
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
            
			$imgsArray = explode(",", $rec->article_photo);
            $key = array_search($dt['image'], $imgsArray);
			unset($imgsArray[$key]);
			$update = ["id"=>$dt['id'], "article_photo"=>implode(",",$imgsArray)];
        	$updated_rec = $this->$ctrl->patchEntity($rec, $update);
			$saved = $this->$ctrl->save($updated_rec);
            echo json_encode(["status"=>"SUCCESS", "data"=>$saved]);  die();
		}else{
            echo json_encode(["status"=>"FAIL", "data"=>$dt]); die();
		}
	}

    
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender  = false;

        if(!$this->_isAuthorized(true)){
            echo json_encode( ["status"=>"FAIL", "msg"=>__("no-auth"), "data"=>[]] ); die();
        }

        $delRec=[];
        foreach(explode(",", $id) as $k=>$rec_id){
            $rec = $this->Articles->get($rec_id);
            $delRec[$k] = $this->Articles->delete($rec);
        }
        
        $res = (!empty(array_filter($delRec))) ? ["status"=>"SUCCESS", "data"=>$delRec] : ["status"=>"FAIL", "data"=>$delRec];

        echo json_encode($res);die();

    }
    
    public function enable($val=1, $ids='')
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->autoRender  = false;

        if(!$this->_isAuthorized(true)){
            echo json_encode( ["status"=>"FAIL", "msg"=>__("no-auth"), "data"=>[]] ); die();
        }

        $updateRec=[];
        foreach(explode(',', $ids) as $k=>$id){
            $rec = $this->Articles->newEntity();
            $rec['id'] = $id;
            $rec['rec_state'] = $val;
            $updateRec[$k] = $this->Articles->save($rec);
        }
        
        $res = (!empty(array_filter($updateRec))) ? ["status"=>"SUCCESS", "data"=>$updateRec] : ["status"=>"FAIL", "data"=>$updateRec];

        echo json_encode($res);die();
    }
    
	// public function uploadphoto(){
    //     $this->autoRender = false;
	// 	if(!empty($_FILES['upload']['name'])){
	// 		$phname = substr($_FILES['upload']['name'], 0, -5).time();
	// 		$res = ["fileName"=>$phname, "uploaded"=>0, "error"=>"", "url"=>""];
	// 		$img = $_FILES['upload'];
	// 		$thumb_params = array(
	// 			//array('doThumb'=>true, 'w'=>650, 'h'=>650, 'dst'=>'middle'),
	// 			array('doThumb'=>true, 'w'=>300, 'h'=>400, 'dst'=>'thumb')
	// 			);
	// 		if($this->Images->uploader('img/articles_photos', $img, $phname, $thumb_params)){
	// 			$res['uploaded'] = 1;
	// 			$res['fileName'] = $this->Images->photosname[0];
	// 			$res['url'] = $this->app_folder."/webroot/img/articles_photos/thumb/".$res['fileName'];
	// 		}else{
	// 			$res['error'] = ["number"=>203, "message"=>"upload fail"];
	// 		}
	// 	}
	// 	echo json_encode($res); die();
	// }

    function beforeFilter(EventInterface $event) 
    {
        parent::beforeFilter($event);
        
        // if (in_array($this->request->getParam('action'), ['uploadphoto'])) {
        //     dd($this->Csrf);
        //     $this->getEventManager()->off($this->Security);
        //     $this->getEventManager()->off($this->Csrf);
        // }
        if ($this->request->is(['post', 'patch', 'put', 'delete'])) {
            if(!$this->_isAuthorized(true, 'read')){
                echo json_encode(["status" => "FAIL", "redirect" => $this->app_folder.'/?login=1']); die();
            }
        }
        $this->Auth->allow(['uploadphoto']);

    }


}
