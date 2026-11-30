<?php

namespace App\View\Helper;

use Cake\View\Helper;
use Cake\ORM\TableRegistry;
use Cake\Utility\Security;
//use Cake\I18n\I18n;
use Cake\Core\Configure;
use Cake\Cache\Cache;
// use Cake\View\Helper\HtmlHelper;

class DoHelper extends Helper{
	
	public function get($id, $params=null){
        $res='';
        $cache_var = Cache::read($id);
        $res = isset( $cache_var ) ? $cache_var : Configure::read($id);
                
		return $res;
	}

	public function cat($pid, $tbl = 'Categories')
	{
		$in = is_array($pid) ? '' : ' IN ';
		$cats = TableRegistry::getTableLocator()->get($tbl)
			->find('list')
			->where([$tbl . '.parent_id'.$in => $pid])->toArray();
		return ($cats);
	}

    public function getConf($key)
    {
		$model = TableRegistry::getTableLocator()->get('Configs');
        $isSearch = strpos($key, '%') === false ? '' : ' LIKE';
		$config = $model->find('all')->where([
            'Configs.config_key'.$isSearch=>$key,
        ])->toArray();
        if( !(strpos($key, '%') === false) ){
            return $config;
        }
		return !empty($config[0]->config_value) ? $config[0]->config_value : null;
	}

	public function lcl($arr, $isComplex=false, $isKey=true){
		$res=[];
		foreach($arr as $k=>$v){
            if(is_array($v)){
                if($isComplex){
                    $res[$k] = $this->lcl( $v ); 
                }else{
                    foreach($v as $k2=>$v2){
                        $res[$isKey ? $k2 : $v2] = __($v2.'', true);
                    }
                }
                continue;
            }
			$res[$isKey ? $k : $v] = __($v.'', true);
		}
        // asort($res);
		return $res;
	}
	
	public function getMachineLang(){
        $langs = $this->get('langs') ?: ['en'];
        $acceptLang = env('HTTP_ACCEPT_LANGUAGE') ?: '';
		foreach($langs as $lang){
			if(strpos($acceptLang, $lang) !== false){
				return $lang;
			}
		}
        return 'en';
	}

    public function slugger($url)
    {
        $url = trim($url);
        // $text = preg_replace('{(.)\1+}','$1',$url);
		$text = preg_replace('/ /', '-', $url);
		$text = preg_replace('/أ|إ|آ/', 'ا', $text);
		$text = preg_replace('/~/', '-', $text);
		$text = preg_replace('/`|\!|\@|\#|\^|\&|\(|\)|\|/', '', $text);
		$text = preg_replace('/{|}|\[|\]/', '', $text);
		$text = preg_replace('/\+|\*|\/|\=|\%|\$|×/', '', $text);
		$text = preg_replace('/,|\.|\'|;|\?|\؟|\<|\>|"|:/', '', $text);
		$text = preg_replace('/^_/', '', $text);
		$text = preg_replace('/_$/', '', $text);
		$text = preg_replace('/_/', '', $text);

        return (mb_strtolower($text, 'UTF-8'));
    }
	
	public function appendURL($var, $cond=false){
		$url_arr = @explode('?', $_SERVER['REQUEST_URI']);
		$url = @explode('&', $url_arr[1]) ;
		if (empty($url)) {  return false;  }
		if($cond == 'array'){
			return $url;
		}
		if($cond == 'remove'){
			$ind = array_search($var, $url);
			unset($url[$ind]);
		}else{
			array_push($url, $var);
		}
		$newurl=[]; $complex_arr=[];
		foreach($url as $uVal){
			$ind = @explode('=',$uVal);
			if(!empty($ind[0])){
				$complex_arr[$ind[0]] = [ $ind[0], $ind[1] ];
			}
		}
		
		foreach($complex_arr as $itm){
			$newurl[]= $itm[0].'='.$itm[1] ;
		}
		
		if($cond == 'params'){
			return '?'.implode('&',$newurl);
		}
		return $url_arr[0].'?'.implode('&',$newurl);
	}
    
	public function tags($txt){
		$txtArr = explode(',',$txt);
		echo '<div class="tags">';
		foreach($txtArr as $val){
			echo '<div>'.$this->_View->Html->link('#'.str_replace(' ', '_', $val),
				["controller"=>"Articles", "action"=>"index", "keyword"=>$val],
				["escape"=>false]).'</div> ';
		}
		echo '</div>';
	}
    public function captcha($tar, $lbl=false, $type='numeric', $chars = 4){
		$salt=Security::getSalt();
//		$secretSource = $this->gen_secret('','','source');
//		$secret = $this->gen_secret();
		$canvas_w = $chars * 20;
		
		echo "
        <table style='width:auto;'>
            <tr>
                <td>
                    <div id='inp".$tar."'></div>".
            
                        $this->_View->Form->control('CaptchaCode'.$tar, 
                             ['id'=>'CaptchaCode'.$tar, 
                              'name'=>'CaptchaCode'.$tar,
                              'ng-model'=>'CaptchaCode'.$tar,
//                              'dt-src'=>$secretSource, 
                              
                              'style'=>'width:120px;display:block-inline;', 
                              'label'=>false,  
                              'maxlength'=>$chars, 
                              'placeholder'=>__('CaptchaCode'), 
                              'class'=>'form-control text-center'])."
                </td>
                <td style='vertical-align: top; padding: 3px'>
                    <a href=\"javascript:void(0);\" onclick=\"setCaptcha('".$salt."', '".$tar."','".$type."', ".$chars.");\" title='".__('click_to_refresh')."' id='captcha_btn_".$tar."' style='height:28px; display:block'>
                        <canvas width='".$canvas_w."' height='30' id='can".$tar."' style='direction:ltr; display:block-inline;'></canvas>
                    </a>
                </td>
            </tr>
        </table>
        
        <script> 
            $( document ).ready(function() {
              setCaptcha('".$salt."', '".$tar."','".$type."', ".$chars.");
            });
        </script>";
	}

	public function readFolder($dir, $page=0){
		if(!empty($_GET['p'])){
			$page = (int)$_GET['p']; // Always cast to int for safety
		}
		
		// FIX: Prepend the document root so it looks in the website folder, not the hard drive root
		$absoluteDir = rtrim(WWW_ROOT . $dir, DS) . DS;
		
		$appf = Cache::read('app_folder');
		$res=[]; $inc=0; $offset=50;
		
		// FIX: Check the absolute path
		if (is_dir($absoluteDir)) {
			
			// FIX: Pass the absolute path to glob instead of using chdir()
			$files = glob($absoluteDir . "*.*");
			
			if ($files) {
				array_multisort(array_map('filemtime', $files), SORT_DESC, $files);
				
				for ($i=($page*$offset); $i<($page+1)*$offset; $i++) {
					if(!empty($files[$i])){
						// FIX: Because we used an absolute path in glob, $files[$i] is now a full path.
						// We must use basename() to get just the filename.
						$filename = basename($files[$i]);
						
						if($filename != '..' && $filename != '.' && $filename != 'thumb'){
							$inc++;
							$res[] = $filename;
						}
					}
				}
				
				$pages = ceil(count($files) / $offset);
				echo "<div class='photoPaginator'>";
				for($j=0; $j<$pages; $j++){
					if($j == $page){
						echo '<a class="active">'.($j+1).'</a>';
					}else{
						echo '<a href="?p='.$j.'">'.($j+1).'</a>';
					}
				}
				echo "</div>";
				
				echo '<div>';
				foreach($res as $photo){
					// Note: added htmlspecialchars() to prevent breaking HTML if a filename has a quote in it
					$safePhoto = htmlspecialchars($photo);
					$urlDir = str_replace(DS, '/', rtrim($dir, DS) . DS);
					$fullPath = htmlspecialchars($appf . '/' . $urlDir . $photo);
					
					echo '
					<span>
						<a href="javascript:setLink(\''.$fullPath.'\');">
							<img src="'.$fullPath.'">
						</a>'.$safePhoto.'
					</span>';
				}
				echo '</div>';
			}
		}else{
			echo 'Wrong folder path: '.$absoluteDir;
		}
	}
	
	public function num($num){
		return number_format(floor($num),0,".",".");
	}
	
}

?>
