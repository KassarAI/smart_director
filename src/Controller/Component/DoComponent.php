<?php

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Cache\Cache;

use Cake\ORM\TableRegistry;
use Cake\Utility\Security;
use App\Controller\Component\ImagesComponent;
use Cake\Datasource\ConnectionManager;
use Cake\Utility\Hash;
use Cake\Mailer\Email;
use Cake\Collection\ExtractTrait;
use Cake\Collection\Collection;
use Cake\Http\Client;

// use FeedIo\FeedIo;

class DoComponent extends Component {
	
	public function get($id, $params=null){
        $res='';
        $cache_var = Cache::read($id);
        $res = isset( $cache_var ) ? $cache_var : Configure::read($id);
                
		return $res;
	}
	
    public function apiAuth($key)
	{
		$user = TableRegistry::getTableLocator()->get('Users')
			->find('all')
			->where(['Users.user_token' => $key, 'Users.rec_state'=>1])->toArray();
        if(empty($user)){ return false; }
		return $user[0];
    }

    public function wtsToHtml($text)
    {
        if ($text === '') return '';

        $text = preg_replace('#```(.*?)```#s', '<code>$1</code>', $text);// Code blocks
        $text = preg_replace('/\*(.*?)\*/', '<b>$1</b>', $text);// Bold
        $text = preg_replace('/_(.*?)_/', '<i>$1</i>', $text);// Italic
        $text = preg_replace('/~(.*?)~/', '<s>$1</s>', $text);// Strikethrough
        $text = nl2br($text);// Convert newlines to <br> for HTML
        return $text;
    }
    
    public function CookiesHandler($val, $operation = 'read')
    {
        if ($operation == 'read') {
            if (!isset($_COOKIE[$val])) {
                return false;
            }
            $res = $_COOKIE[$val];
            if ($res[0] == '[' || $res[0] == '{') {
                $res = json_decode($res, true);
            }
            return $res;
        }
        if ($operation == 'delete') {
            if (!isset($_COOKIE[$val])) {
                return false;
            }
            setcookie(
                $val,
                "",
                strtotime('-1 hour'),
                (empty($this->app_folder) ? '/' : $this->app_folder),
                env('SERVER_NAME', ''),
                false,
                (env('SERVER_NAME') == 'localhost' ? true : false)
            );
            return null;
        }
        if ($operation == 'write') {
            if (!is_array($val)) {
                return false;
            }
            $k = array_keys($val)[0];
            $v = array_values($val)[0];
            if (is_object($v) || is_array($v)) {
                $v = json_encode($v, JSON_UNESCAPED_UNICODE);
            }
            if (!isset($_COOKIE[$v])) {
                setcookie(
                    $k,
                    $v . '',
                    strtotime('+1 year'),
                    (empty($this->app_folder) ? '/' : $this->app_folder),
                    env('SERVER_NAME', ''),
                    false,
                    (env('SERVER_NAME') == 'localhost' ? true : false)
                );
            } else {
                $_COOKIE[$k] = $v;
            }
            return $this->CookiesHandler($k);
        }
        return null;
    }

    public function shortText($text, $length = 255)
    {
        if (empty($text) || mb_strlen($text, 'UTF-8') <= $length) {
            return $text;
        }

        $cut = mb_substr($text, 0, $length, 'UTF-8');
        $lastSpace = mb_strrpos($cut, ' ', 0, 'UTF-8');

        if ($lastSpace !== false) {
            $cut = mb_substr($cut, 0, $lastSpace, 'UTF-8');
        }

        return $cut;
    }

    public function htmlToWts($html)
    {
        if ($html === '') return '';
    
        $html = preg_replace('#<br\s*/?>#i', "\n", $html);
        $html = preg_replace('#<code>(.*?)</code>#s', '```$1```', $html);  // Code → ```
        $html = preg_replace('/<b>(.*?)<\/b>/', '*$1*', $html);             // Bold → *text*
        $html = preg_replace('/<i>(.*?)<\/i>/', '_$1_', $html);             // Italic → _text_
        $html = preg_replace('/<s>(.*?)<\/s>/', '~$1~', $html);             // Strike → ~text~
        $html = strip_tags($html);
    
        return $html;
    }
    
	public function sendWhatsapp($obj){
        
        $http = new Client([
            'headers' => [
                'Authorization' => 'Bearer ' . ($obj['key'] ?? ''),
                'User-Agent'    => 'Mozilla/5.0',
            ],
            'timeout' => 6000
        ]);
        $obj['typing_time'] = 3;
        // $obj['recording_time'] = 3;

        // Use JSON if we're sending to the devzonia API to preserve numeric types
        $url = $obj['url'] ?? 'https://devzonia.com/api/send-whatsapp?debug=1';
        $method = $obj['method'] ?? 'post';
        
        try {
            $response = $http->{$method}(
                $url, 
                json_encode($obj),
                ['headers' => ['Content-Type' => 'application/json']]
            );
            $jsonString = $response->getStringBody();
            $result = json_decode($jsonString, true);
            
            // Log both request and response for tracking
            doLog('sendWhatsapp Request ('. ($obj['type'] ?? 'unknown') .')', $obj);
            doLog('sendWhatsapp Response ('. ($obj['type'] ?? 'unknown') .')', $result);
            
            return $result;
        } catch (\Exception $e) {
            doLog('sendWhatsapp Exception', $e->getMessage());
            return ['status' => 'FAIL', 'msg' => $e->getMessage()];
        }
    }

	public function get_last_rec_number($table, $tar='Auto_increment') {
        $conn = ConnectionManager::get('default');
        $dbName = strlen(Configure::read('app_folder')) > 1 ? 'schoolizer' : 'schooli_schoolizer';
        $q = $conn->execute("SHOW TABLE STATUS FROM `".$dbName."` WHERE `name` LIKE '".$table."' ")->fetchAll('assoc');
        // debug($q);die();
        return $q[0][$tar];
	}
    
	public function lcl($arr, $isObj=false){
		$res=[]; 
		foreach($arr as $k=>$v){
			$res[$k] = __($v, true);
		}
        asort($res);
		return $res;
	}
    
    public function getConf($key='') {
		$model = TableRegistry::getTableLocator()->get('Configs');
        $isLike = strpos($key, '%') !== false;
		$config = $this->convertJson(
            $model->find('all')->where($isLike ? ['config_key like'=>$key] : ['config_key'=>$key])->toArray()
        );
        if(!$config){
            return null;
        }
        return $isLike ? $config : $config[0]->config_value;
	}
    
    public function getTranslation($prompt, $fromTo='translates English to Arabic')
    {
        //deepseek.com [osama.qassar@gmail.com]
        $k = env('DEEPSEEK_KEY');
        $url = "https://api.deepseek.com/chat/completions";
    
        $http = new Client([
            'headers' => [
                'Authorization' => 'Bearer ' . $k,
                'User-Agent'    => 'Mozilla/5.0',
            ],
            'timeout' => 6000
        ]);
        $payload = [
            'model'    => 'deepseek-chat',
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => 'You are a professional translator that '.$fromTo.' with perfect grammar and fluency and return it as valid PHP object.'
                ],
                [
                    'role'    => 'user',
                    'content' => $prompt
                ]
            ]
        ];
        
        try {
            $jsonBody = json_encode($payload);
            $response = $http->post(
                $url,
                $jsonBody, [
                    'headers' => [
                        'Content-Type' => 'application/json'
                    ],
                    'timeout' => 6000
                ]
            );
            $jsonString = $response->getStringBody();
            $result = json_decode($jsonString, true);
            return $result;
        } catch (\RuntimeException $e) {
            return  $e->getMessage();
        }
    }

    public function DeepSeek($messages=null, $model='chat/completions')
    {
        if($messages==null){return false;}
        $k = env('DEEPSEEK_KEY');
        $url = "https://api.deepseek.com/$model";
        
        $http = new Client([
            'headers' => [
                'Authorization' => 'Bearer ' . $k,
                'User-Agent'    => 'Mozilla/5.0',
                'Content-Type'  => 'application/json'
            ],
            'timeout' => 6000
        ]);
        
        $payload = [
            'model'    => 'deepseek-chat',
            'messages' => $messages
        ];
        
        try {
            $response = $http->post($url, json_encode($payload));
            $jsonString = $response->getStringBody();
            $result = json_decode($jsonString, true);
            $aiResponse = $result['choices'][0]['message']['content'] ?? false;
            if (!$aiResponse) {
                doLog('Error DeepSeek', json_encode($result));
                return false;
            }
            return $aiResponse;
        } catch (\Exception $e) {
            doLog('Error DeepSeek', $e->getMessage());
            return false;
        }
    }
    
    public function tempUpload( $url=null )
    {
        
        $http = new Client();

        // Fetch remote file
        if(isset( $url ) && !empty( $url )){
            $response = $http->get($url.'?v='.time(), [], [
                'headers' => [
                    'Cache-Control' => 'no-cache',
                    'Pragma'        => 'no-cache',
                ],
            ]);
        }else{
            return false; 
        }

        if (!$response->isOk()) {
            return false; // failed to fetch
        }

        // Generate unique file name
        $filename = 'temp_' . time() . '.' . $this->getExt($url);
        $filePath = TMP . $filename;

        // Save file
        file_put_contents($filePath, $response->getStringBody());

        return $filePath;
    }
    
    public function transcribe( $url )
    {
        
        if (!$filePath = $this->tempUpload($url)) {
            return false;
        }

        $http = new Client();
        $response = $http->post(
            'https://api.openai.com/v1/audio/transcriptions',
            [
                'file' => fopen($filePath, 'r'),
                'model' => 'whisper-1'
            ],
            [
                'headers' => [
                    'Content-Type' => 'multipart/form-data',
                    'Authorization' => 'Bearer ' . env('OPENAI_KEY')
                ]
            ]
        );
        
        @unlink($filePath);

        if (!$response->isOk()) {
            return false;
        }
        $result = $response->getJson();
        return $result['text'] ?? false;
    }

    public function genImage($desc)
    {
        //https://aistudio.google.com
        $key = env('MODELSLAB_API_KEY'); // Existing key
        $url = 'https://modelslab.com/api/v6/images/text2img';

        $headers = [
            'Content-Type' => 'application/json'
        ];

        $data = [
            "model_id" => "flux",
            "prompt" => $desc,
            "negative_prompt" => "blurry, low quality, distorted, deformed, text, watermark, cartoon, illustration, painting, drawing, anime",
            "width" => 832,
            "height" => 512,
            "samples" => 1,
            "num_inference_steps" => 35,
            "safety_checker" => "no",
            "seed" => null,
            "guidance_scale" => 7.5,
            "clip_skip" => 2,
            "webhook" => null,
            "track_id" => null,
            "key" => env('MODELSLAB_API_KEY')
        ];

        $http = new Client();
        $response = $http->post($url, json_encode($data), ['headers' => $headers]);

        if ($response->isOk()) {
            $json = $response->getJson();
            if ( ($json['status']??'') == 'success' && isset($json['proxy_links'][0]) ) {
                return $json['proxy_links'][0];
            }
        }
        debug('Gemini API request failed. Status: ' . $response->getStatusCode() . '. Body: ' . $response->getStringBody());
        
        return false;
    }

    public function genImageGemini($desc)
    {
        //https://aistudio.google.com
        $key = env('GEMINI_API_KEY'); // Existing key
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/imagen-4.0-fast-generate-001:predict?key=' . $key;

        $headers = [
            'Content-Type' => 'application/json'
        ];

        $data = [
            "instances" => [
                [ "prompt" => $desc.'.  Important: no text, no letters, no numbers, no logos, no signs, no labels, no captions, no watermark, no readable writing anywhere in the image.' ]
            ],
            "parameters" => [
                "sampleCount" => 1,
                "aspectRatio" => "4:3" // 1024x768
            ]
        ];

        $http = new Client();
        $response = $http->post($url, json_encode($data), ['headers' => $headers]);

        if ($response->isOk()) {
            $json = $response->getJson();
            if (isset($json['predictions'][0]['bytesBase64Encoded'])) {
                return [
                    'type' => 'image/png', 
                    'tmp_name' => 'base64,' . $json['predictions'][0]['bytesBase64Encoded']
                ];
            }
        }
        debug('Gemini API request failed. Status: ' . $response->getStatusCode() . '. Body: ' . $response->getStringBody());
        
        return false;
    }
        
    public function getPexelsImage($keyword = null, $size = 'large')
    {
        //pexels.com [osama.qassar@gmail.com]
        $k = "YNyGroG3Kl5oPndklRmWe0sFj6YdKCxsvtwpyu1aVA4UMa81BzLlVaRh";
        $url = "https://api.pexels.com/v1/search?query=$keyword&per_page=1";
        try{
            $http = new Client(['headers'=>['Authorization'=>$k]]);
            $response = $http->get($url, [], [
                'headers' => [ 'User-Agent' => 'Mozilla/5.0' ]
            ]);
            $json = $response->getStringBody();
            $obj = json_decode($json, true);
            return $obj['photos'][0]['src'][$size] ?? false;
        } catch (\RuntimeException $e) {
            return false;
        }
    }

    public function getUnplashImage($keyword=null, $size = 'regular')
    {
        //unsplash.com [osama.qassar@gmail.com]
        $k = "nhDUsGW53RomfXS7DdsMdwxLKgtpHY25M-r7nsfavWQ";
        $url = "https://api.unsplash.com/search/photos?query=$keyword&per_page=1&w=600&h=400&fit=crop&client_id=$k";
        try{
            $http = new Client();
            $response = $http->get($url, [], [
                'headers' => [ 'User-Agent' => 'Mozilla/5.0' ]
            ]);
            $json = $response->getStringBody();
            $obj = json_decode($json, true);
            if ( $size ) {
                return $obj['results'][0]['urls'];
            }
            return $obj;
        } catch (\RuntimeException $e) {
            return false;
        }
    }
    
    public function getCountryByIP($IP=null, $field = null)
    {
        if (!$IP) { $IP = $this->getIP(); }
        if ($IP == '127.0.0.1') { $IP='46.2.205.50'; }
        $url = "https://getcountrybyip.com/api/$IP/?key=GprQUEOpYLe7vIkYvGGSskTSTQKUcq1G";
        try{
            $http = new Client();
            $response = $http->get($url, [], [
                'headers' => [ 'User-Agent' => 'Mozilla/5.0' ]
            ]);
            $json = $response->getStringBody();
            $obj = json_decode($json, true);
            if (!empty( $field )) {
                return @$obj[$field];
            }
            return $obj;
        } catch (\RuntimeException $e) {
            return false;
        }
    }

    public function xml2phpLocal(string $relativePath): array
    {
        // If you keep feeds under webroot/rss/, use WWW_ROOT.
        // Example call: $this->xml2phpLocal('rss/1.rss');
        $path = WWW_ROOT . ltrim($relativePath, '/');
    
        if (!is_file($path) || !is_readable($path)) {
            throw new \RuntimeException("RSS file not found or not readable: {$path}");
        }
    
        $xmlString = file_get_contents($path);
        if ($xmlString === false || trim($xmlString) === '') {
            throw new \RuntimeException("RSS file is empty or could not be read: {$path}");
        }
    
        libxml_use_internal_errors(true);
    
        // Optional: strip XML declaration if you previously needed it
        $xmlString = preg_replace('/<\?xml.*?\?>/','', $xmlString);
    
        $simplexml = simplexml_load_string($xmlString, 'SimpleXMLElement', LIBXML_NOCDATA);
    
        if ($simplexml === false) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            throw new \RuntimeException("Failed to parse XML from {$path}: " . print_r($errors, true));
        }
    
        return json_decode(json_encode($simplexml), true);
    }

    public function xml2php($src)
    {
        $http = new Client();

        try {
            $response = $http->get($src, [], [
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (compatible; CakePHP RSS Reader)'
                ],
                'timeout' => 6000
            ]);
        } catch (\Exception $e) {
            throw new \Exception("Could not fetch URL: {$src}. Error: " . $e->getMessage());
        }

        if (!$response->isOk()) {
            throw new \Exception("HTTP error fetching RSS: {$response->getStatusCode()} from {$src}");
        }

        libxml_use_internal_errors(true);
        $xmlString = $response->getStringBody();

        $xmlString = preg_replace('/<\?xml.*?\?>/', '', $xmlString);

        $simplexml = simplexml_load_string($xmlString, 'SimpleXMLElement', LIBXML_NOCDATA);

        if ($simplexml === false) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            throw new \Exception("Failed to parse XML from {$src}: " . print_r($errors, true));
        }
        
        return json_decode(json_encode($simplexml), true);
    }
    
	private function checkEmail($email, $domainCheck = true){
        if (preg_match('/^[a-zA-Z0-9\._-]+\@(\[?)[a-zA-Z0-9\-\.]+'.'\.([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/', $email)) {
            if ($domainCheck && function_exists('checkdnsrr')) {
                list (, $domain)  = explode('@', $email);
                if (checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A')) {
                    return true;
                }
                return false;
            }
            return true;
        }
        return false;
    }

    public function sendEmail($to=[], $subject='', $dt=[], $tmplt='default') {
        try{
            if(!$this->checkEmail($to[0])){ return false; }

            $email = new Email();
            $email->setFrom( ['noreply@schoolizer.com'=>__('schoolizer')] )
                ->setSubject($subject)
                ->setTo( trim($to[0]) )
                ->setEmailFormat('html')
                ->setViewVars(['content' => $dt])
                ->viewBuilder()
                    ->setLayout('emails')
                    ->setTemplate($tmplt);
            for($i=1; $i<count($to); $i++){
                if(!$this->checkEmail($to[$i])){ continue; }
                $email->addTo( trim( $to[$i] ) );
            }
            if($email->send()){
                return true;
            }
            return false;
        }catch(\Exception $e ){
            debug( $e );
        }
    }

	public function AnswerFilter($txt){
        $txt = trim($txt);
		$txt = preg_replace('/ء|ى|ؤ|ئ|أ|إ|آ/', 'ا', $txt);
        return $txt;
    }

	public function isBrowserSupported($returnObj=false){
        $u_agent = $_SERVER['HTTP_USER_AGENT'];
        $bname = 'Unknown';
        $platform = 'Unknown';
        $version= "";

        //First get the platform?
        if (preg_match('/linux/i', $u_agent)) {
            $platform = 'linux';
        }elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
            $platform = 'mac';
        }elseif (preg_match('/windows|win32/i', $u_agent)) {
            $platform = 'windows';
        }

        // Next get the name of the useragent yes seperately and for good reason
        if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)){
            $bname = 'IE';
            $ub = "MSIE";
        }elseif(preg_match('/Firefox/i',$u_agent)){
            $bname = 'Firefox';
            $ub = "Firefox";
        }elseif(preg_match('/OPR/i',$u_agent)){
            $bname = 'Opera';
            $ub = "Opera";
        }elseif(preg_match('/Chrome/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
            $bname = 'Chrome';
            $ub = "Chrome";
        }elseif(preg_match('/Safari/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
            $bname = 'Safari';
            $ub = "Safari";
        }elseif(preg_match('/Netscape/i',$u_agent)){
            $bname = 'Netscape';
            $ub = "Netscape";
        }elseif(preg_match('/Edge/i',$u_agent)){
            $bname = 'Edge';
            $ub = "Edge";
        }elseif(preg_match('/Trident/i',$u_agent)){
            $bname = 'IE';
            $ub = "MSIE";
        }

        // finally get the correct version number
        $known = array('Version', $ub, 'other');
        $pattern = '#(?<browser>' . join('|', $known) .')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
        if (!preg_match_all($pattern, $u_agent, $matches)) {
        }
        $i = count($matches['browser']);
        if ($i != 1) {
            if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
                $version= @$matches['version'][0];
            }else {
                $version= @$matches['version'][1];
            }
        }else {
            $version= $matches['version'][0];
        }

        // check if we have a number
        if ($version==null || $version=="") {$version="?";}

        $b = array(
        //    'userAgent' => $u_agent,
            'name'      => $bname,
            'version'   => $version,
            'platform'  => $platform,
        //    'pattern'    => $pattern
        );
        if($returnObj){ return $b; }
        $isSupported = true;
        if( $b['name'] == 'IE' ||  $b['name'] == 'Firefox' && $b['version'] < 45  ||  $b['name'] == 'Firefox' && $b['version'] < 53 ){
            $isSupported = false;
        }
        return $isSupported;
    }
    
    public function calcRate($allrats) {
        $totalRates = 0.0;
        foreach($allrats as $itm){
            $totalRates += $itm->hit_answer*1;
        }
        // total Rates / total Hits
        return number_format( $totalRates / count($allrats->toArray()) ,1);
    }
    
    public function getIP() {
        $ip = $_SERVER["REMOTE_ADDR"];
        if( isset( $_SERVER["HTTP_CLIENT_IP"] ) ) {
            $ip = $_SERVER["HTTP_CLIENT_IP"];
        } elseif( isset( $_SERVER["HTTP_X_FORWARDED_FOR"] ) ) {
            $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
        }
        return $ip;
    }
    
    public function convertJson($obj)
    {
        if (is_object($obj)) {
            if (method_exists($obj, 'toArray')) {
                $obj = $obj->toArray();
            } else {
                $obj = (array)$obj;
            }
        }

        if (!is_array($obj)) {
            return $obj;
        }

        foreach ($obj as $k => &$elm) {
            // Convert date objects
            if (is_object($elm) && method_exists($elm, 'format')) {
                $elm = $elm->format('Y-m-d H:i:s');
                continue;
            }

            // Recursion into sub arrays or objects
            if (is_array($elm) || is_object($elm)) {
                $elm = $this->convertJson($elm);
                continue;
            }

            // Convert json string into json obj
            if (is_string($elm)) {
                if (strlen($elm) > 0 && ($elm[0] == '{' || $elm[0] == '[')) {
                    $decoded = json_decode($elm, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $elm = $this->convertJson($decoded);
                    }
                }
            }

            // Convert numbers to strings for Vue/UI consistency
            if (is_numeric($elm)) {
                $elm = $elm . '';
            }
        }
        return $obj;
    }

	public function getExt($file){
        $file_arr = explode(".", $file);
		$fileext = $file_arr[count($file_arr)-1];
		switch($fileext){
			case 'jpeg':
			case 'jpg':
			$res = 'jpg';
			break;
			
			default:
			$res = $fileext;
			break;
		}
        $arr = explode( '?', $res);
        $arr = explode( '#', $arr[0]);
		return $arr[0];
	}

    public function slugger($url){
        $url = trim($url);
        // $text = preg_replace('{(.)\1+}','$2',$url);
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
    
    public function getUinfo($resType='json'){
        $info = [
            "agent"=> $this->isBrowserSupported(true)["name"], 
            "ip"=>$this->getIP(), 
            "lang"=>@$_SERVER['HTTP_ACCEPT_LANGUAGE'], 
            "ref"=>(@$_SERVER['HTTP_REFERER']), 
            // "agent"=>@$_SERVER['HTTP_USER_AGENT'], 
            "redirect"=>@$_SERVER['REDIRECT_REMOTE_USER'], 
            "path"=>@$_SERVER['ORIG_PATH_INFO'], 
            "connection"=>@$_SERVER['HTTP_CONNECTION']
        ];
        if($resType=='json'){ return json_encode($info); }
        if($resType=='line'){ return http_build_query($info, ': ', ' <br/> '); }
        return $info;
    }
    
	public function Num($n){
		$formated = number_format($n, 2, ',', '.');
		return $formated;
	}
	
	public function setPW($length = 8, $type=1){
        $chrs = ["abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789", "0123456789"];
		$pass = array(); 
		$alphaLength = strlen($chrs[$type]) - 1; 
		for ($i = 0; $i < $length; $i++) {
			$n = rand(0, $alphaLength);
			$pass[] = $chrs[$type][$n];
		}
		return implode($pass); 
    }
	
	public function getFolder($dir="img/articles/"){
		$res=array();$inc=0;
		if (is_dir($dir)) {
			if ($dh = opendir($dir)) {
				while (($file = readdir($dh)) !== false) {
					if($file != '..' && $file != '.' && $file != 'thumb'){
						$inc++;
						$stat = stat($dir.$file);
						$res[$stat['mtime']+$inc] = $file;
					}
				}
				closedir($dh);
			}
			krsort($res);
		}else{
			$res = 'not dir';
		}
		return $res;
	}
	
	public function getMachineLang(){
        $langs = Configure::read('languages') ?: ['en'];
        $acceptLang = env('HTTP_ACCEPT_LANGUAGE') ?: '';
		foreach($langs as $lang){
			if(strpos($acceptLang, $lang) !== false){
				return $lang;
			}
		}
        return 'en';
	}
	
    public function adder($dt, $mdl){
		$model = TableRegistry::getTableLocator()->get($mdl);
		$record = $model->newEmptyEntity();

        $newRecs = $saveNewRecs = [];
        $existRecs = $saveExistRecs = [];
        
        if(is_array(@$dt[0])){//save or update multiple records
            
            for($i=0; $i<count($dt); $i++){
                if(isset($dt[$i]['id'])){
                    $record = $model->get($dt[$i]['id']);
                    $existRecs[] = $model->patchEntity($record, $dt[$i]);
                }else{
                    $newRecs[] = $dt[$i];
                }
            }
            // return $newRecs;
            if(!empty($newRecs)){
                $saveNewRecs = $model->saveMany($model->newEntities($newRecs));
            }
            if(!empty($existRecs)){
                $saveExistRecs = $model->saveMany($existRecs);
            }
            if(!empty( $saveExistRecs ) || !empty( $saveNewRecs )){
                return $saveExistRecs + $saveNewRecs;
            }

            return false;
        }else{//save or update one record
            if(!empty($dt['id']) && $dt['id'] > 0){
                $record = $model->get($dt['id']);
            }
            foreach($dt as $k => $v){
                if($v == "--escape"){continue;}
                $record[$k] = $v;
            }
            if($newRec = $model->save($record)){
                return $newRec;
            }
            return false;
        }
	}

	public function captchaCheck($dt){
		$salt=Security::getSalt();
		$code = str_replace(substr($salt, 0, 21),'', $dt['CaptchaCodeSource']);
		$code = str_replace(substr($salt, 21),'', $code);
		if($code == @$dt['CaptchaCode']){
			return true;
		}
		return false;
	}
}
?>








