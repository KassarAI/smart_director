<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use App\Trait\ChatbotTrait;
use Cake\Event\EventInterface;
use Cake\Core\Configure;
use Cake\Validation\Validation;
use Cake\Http\Client;
// use Cake\Datasource\ConnectionManager;

// use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ConfigsController extends AppController
{
    use ChatbotTrait;

    public function beforeFilter(EventInterface $event) 
    {
        parent::beforeFilter($event);
        $this->Auth->allow([
            'cronSaveArticle',
            'refresher', 'listenWhatsapp', 'exectest', 'chatbot', 'aiAnalyze'
        ]);
    }

    public function refresher()
    {
        $this->autoRender = false;
        Configure::write('Session', [
            'defaults' => 'php',
            'Session.timeout' => 0
        ]);
        echo json_encode([ "status"=>"SUCCESS", "data"=>['date'=>date('Y-m-d H:i:s')]]);die();
    }

    public function sitemap()
    {
        $this->viewBuilder()->setLayout('sitemap');
        $articles_conds = ["rec_state"=>1];
        if(in_array($this->request->getParam('lang'), $this->Do->get('langs'))){
            $articles_conds['language_id'] = $this->Do->get('langs_ids')[$this->request->getParam('lang')];
        }
        $articles = $this->getTableLocator->get("Articles")
            ->find("all", ["fields"=>["id", "language_id", "article_title", "seo_keywords"]])
            ->where($articles_conds);

        $tags = explode(',', implode(',', array_values(array_column($articles->toArray(),"seo_keywords"))));

        $categories = $this->Do->get('ArticlesCategories');

        $this->set(compact("articles", "categories", "tags"));
        // $this->RequestHandler->respondAs('xml');
        // $this->set("_serialize", false);
    }

    public function cronSaveArticle() 
    {
        
        // set_time_limit(0);
        // ini_set('max_execution_time', '0');
        // ini_set('set_time_limit', '0');
        // ini_set('memory_limit', '-1');
        
        $this->autoRender = false;
        // dd( ini_get('allow_url_fopen') ); // should output 1);
        // Configure::write('DebugKit.forceEnable', true);
        // Configure::write('debug', true);

        $lng = $this->request->getQuery('lng', 'en');
        $frm = $this->request->getQuery('from', 'English');
        $type = $this->request->getQuery('type', '4');

        $fromTo = 'paraphrases';
        if($lng == 'ar'){
            $fromTo = "translates $frm to Arabic";
            $language = 'Arabic';
        }
        if($lng == 'ru'){
            $fromTo = "translates $frm to Russian";
            $language = 'Russian';
        }
        if($lng == 'en'){
            $fromTo = "translates $frm to English";
            $language = 'English';
        }

        $langs = array_flip( $this->Do->get('langs') );
        $lng_id = $langs[$lng];

        $schedulesTable = $this->getTableLocator()->get('Schedules');
        $list = $schedulesTable->find('all')
            ->where(['rec_state' => 0])
            ->order(["id"=>"ASC"])
            ->toArray();
        
        foreach($list as $schedule){
            $translatedTo = empty($schedule->schedule_translated_to) ? [] : json_decode($schedule->schedule_translated_to, true);
            if (!is_array($translatedTo)) {
                $translatedTo = [];
            }
            
            if (in_array($lng, $translatedTo)) {
                echo("Already translated to [$lng]: {$schedule->schedule_link} ------ ");
                continue;
            }
            
            $isExist = $this->getTableLocator()->get("Articles")->exists([ 'article_src'=>$schedule->schedule_link , 'language_id'=>$lng_id, 'company_id'=>8 ]);
            if( $isExist ){ 
                echo "Exist:{$schedule->schedule_link} \n";
                
                // Add to schedule_translated_to if it exists but wasn't in the list
                $translatedTo[] = $lng;
                $schedule->schedule_translated_to = json_encode(array_values(array_unique($translatedTo)));
                $schedulesTable->save($schedule);
                
                continue;
            }
            
            $prompt = 
            
            'Write a full-length (minimum 1000 word) article based on the following URL as the main source of content and topic: '.$schedule->schedule_link.'.
            
            Follow these instructions carefully:
            
            1. The article must be written in **Modern Standard '.$language.'**.
            2. Word count must be **at least 1000 words**. Do not return the result unless this is met.
            3. Use proper HTML formatting:
               - `<h1>` for the article title
               - `<h2>` for main sections
               - `<h3>` for sub-sections
               - `<p>` for paragraphs
               - `<b>` for highlighting important words
               - `<li>` for list items
            
            4. Start the article by asking questions like: What? Why? How?
            
            5. Divide the article into **5 to 6 well-structured sections**, each section must include:
               - A descriptive heading
               - Deep explanation
               - Real-world example or practical application (if possible)
            
            6. At the end of **each section**, insert an English keyword between double square brackets like this: `[[keyword]]` — this is for finding a related image for that section.
            
            7. Select the **most appropriate category** for the article from the following list:
               - "skills"
               - "techniques"
               - "advices"
               - "info"
               - "stats"
               - "tutorials"
            
            8. Set the `category_id` field by mapping the chosen `category` to its ID using this list:
            
            ```josn
            {
              "skills": 1,
              "techniques": 2,
              "advices": 3,
              "info": 4,
              "stats": 5,
              "tutorials": 6
            }
            
            9. Make sure to return the result as valid json object like below:
            
            ```json
            {
                article_photo: "it should be key phrase to search for photo suitable for the article, it MUST be in English",
                article_body: "the body of the article",
                article_title: "attractive title suitable for the article content",
                category_id: "choose number from the list above suitable for the content",
                seo_desc: "generate catchy paragraph up to 250 characters summarize the article content",
                seo_keywords: "generate text up to 250 characters has hot and trendy keywords from the content and seperate them by comma",
            }
            ';

            $AITrans = $this->Do->getTranslation($prompt, $fromTo);
            if($AITrans){
                $json = str_replace('```', '', str_replace('```json', '', $AITrans['choices'][0]['message']['content']));
                $objTranslated = json_decode($json, true); 
                if(!$objTranslated){
                    echo json_encode(['status' => 'FAIL', 'data'=>'$objTranslated', 'msg' => __('getTranslation fail')], JSON_UNESCAPED_UNICODE );
                    die();
                }
            }else{
                $this->Do->sendEmail(['osama.qassar@gmail.com'], 'AI Translation failed', ['url'=>$schedule->schedule_link, 'fromTo'=>$fromTo]);
                dd('AI Translation faild');
            }
    
            $thumb_params = [
                ['doThumb'=>true, 'w'=>350, 'h'=>350, 'dst'=>'thumb']
            ];
    
            if(isset($objTranslated['article_photo'])){
                $main = $this->Do->getPexelsImage($objTranslated['article_photo']);
                if( $main ){
                    $uplded_main_img = $this->Images->url_uploader2('img/articles_photos', explode( '?', (string)$main )[0], time(), $thumb_params);
                }
                // Gemeni generator
                // $main = $this->Do->genImage($objTranslated['article_photo']);
                // if( $main ){
                //     $uplded_main_img = $this->Images->url_uploader('img/articles_photos', $main, time().'.png', $thumb_params);
                // }
            }
    
            // extract all photos keywords
            $article_body = isset($objTranslated['article_body']) ? (string)$objTranslated['article_body'] : '';
            preg_match_all('/\[\[(.*?)\]\]/', $article_body, $matches); 

            $uplded_body_imgs = [];
            foreach($matches[1] as $k=>$body_img){
                $body = $this->Do->getPexelsImage($body_img);
                if( $body ){
                    $uplded_body_imgs[] = $this->Images->url_uploader2('img/media_photos', explode( '?', (string)$body )[0] , $this->Do->slugger($body_img).time(), $thumb_params);
                }
                
                // $body = $this->Do->genImage($body_img);
                // if( $body ){
                //     $uplded_body_imgs[] = $this->Images->url_uploader('img/media_photos', $body, (time().$k).'.png', $thumb_params);
                // }
            }
    
            $index = 0;
    
            $objTranslated['article_body'] = preg_replace_callback(
                '/\[\[(.*?)\]\]/',
                function(array $m) use ($uplded_body_imgs, &$index) {
                    $imgName = $uplded_body_imgs[$index++] ?? null;
                    $filename = $imgName ? '/img/media_photos/'.$imgName : '/img/think'.rand(0,4).'.jpg';
    
                    $alt = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
                    return sprintf('<img src="%s" alt="%s">', $filename, $alt);
                },
                $article_body
            );

            $internal_photos_urls = [];
            foreach($uplded_body_imgs as $img) {
                if ($img) {
                    $internal_photos_urls[$img] = \Cake\Routing\Router::url('/img/media_photos/' . $img, true);
                }
            }

            $article_obj = [
                'company_id' => 8,
                'language_id' => $lng_id,
                'category_id' => $objTranslated['category_id'] ?? 1,
                'article_title' => $objTranslated['article_title'] ?? '',
                'article_photo' => $uplded_main_img,
                'internal_photos' => $internal_photos_urls,
                'article_type' => $type, // 3=blog 4=news
                'article_src' => $schedule->schedule_link,
                'article_body' => $objTranslated['article_body'] ?? '',
                'seo_keywords' => $this->Do->shortText( $objTranslated['seo_keywords'] ?? '' ),
                'seo_desc' => $this->Do->shortText( $objTranslated['seo_desc'] ?? '' , 200), 
                'stat_created' => date('Y-m-d H:i:s'), 
                'key' => 'a52fa5718a417d935008125338502ccf'//'aW5mb0BuYXphaGEyNC5jb20tMTIzMTIzMTIz', 
            ];
            
            if( $newRec = $this->Do->adder( $article_obj, 'Articles' ) ){
                // Update schedule with translated language
                $translatedTo[] = $lng;
                $schedule->schedule_translated_to = json_encode(array_values(array_unique($translatedTo)));
                $schedulesTable->save($schedule);

                try {
                    $http = new Client([
                        'timeout' => 320,
                        'connect_timeout' => 180
                    ]);
                    $url = env('SERVER_NAME') == 'localhost' ? 
                        'http://localhost/devzonia2/api/articles/save' : 
                        'https://devzonia.com/api/articles/save';
                
                    $article_obj['article_photo'] = !empty($uplded_main_img) ? \Cake\Routing\Router::url('/img/articles_photos/' . $uplded_main_img, true) : null;
                    
                    debug($article_obj);
                    $send = $http->post($url, $article_obj );
                    debug($send);
                    debug('send status: ' . $send->getStatusCode());
                    debug('send body: ' . $send->getStringBody());
                    debug('ARTICLE CREATE AND SENT TO COMPANY SUCCESS');
                } catch (\Exception $e) {
                    debug('Article Devzonia API Sync failed: '.$e->getMessage());
                    debug($article_obj);
                    $this->Do->sendEmail(['osama.qassar@gmail.com'], 'Article Devzonia API Sync failed', ['error' => $e->getMessage(), 'url' => $url]);
                }

                echo json_encode(["status" => "SUCCESS", 'data'=>'$newRec', "msg" => __('Article added successfully')], JSON_UNESCAPED_UNICODE ); 
                die();
                // $this->Do->sendEmail(['osama.qassar@gmail.com'], 'Artcile Added: '.$article_obj['article_title'],  $article_obj );
                // die();
            }
            echo json_encode(['status' => 'FAIL', 'data'=>'$newRec', 'msg' => __('Article adding fail')], JSON_UNESCAPED_UNICODE );
            $this->Do->sendEmail(['osama.qassar@gmail.com'], 'Artcile Failed: '.$article_obj['article_title'],  $article_obj );
            die();

        }
    }

    public function exectest()
    {
        $output = [];
        $returnCode = null;
        $phpBin = '/usr/bin/php';
        $cakePath = ROOT . DS . 'bin' . DS . 'cake.php';

        exec('cd ' . escapeshellarg(ROOT) . ' && ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor 2>&1', $output, $returnCode);

        var_dump($output, $returnCode);
        die();

    }

    public function aiAnalyze()
    {
        
        
        set_time_limit(0);
        ini_set('max_execution_time', '0');
        ini_set('set_time_limit', '0');
        ini_set('memory_limit', '-1');

        
        $this->autoRender = false;
        $this->response = $this->response->withType('application/json');
        
        $dt = $this->request->getData();
        $client_id = $dt['client_id'];
        $key = $dt['key'];

        // ── 1. Authenticate API Key ─────────────────────────────────────────────
        if(!$user = $this->Do->apiAuth($key)){ 
            echo json_encode(['status' => 'FAIL', 'data'=>$user, 'msg' => __('aiAnalyzer: Invalid API Key').' '.substr($key, 0, 5).'...']); die(); 
        }
        
        // ── 2. Validate client_id ─────────────────────────────────────────────
        if (empty($client_id) || !is_numeric($client_id)) {
            $this->response->getBody()->write(json_encode([
                'status' => 'FAIL',
                'msg'    => 'Missing or invalid client_id',
            ], JSON_UNESCAPED_UNICODE));
            return $this->response;
        }

        // ── 2. Load client record ─────────────────────────────────────────────
        $clientsTable = $this->getTableLocator()->get('Crmclients');
        try {
            $client = $clientsTable->get((int)$client_id);
        } catch (\Cake\Datasource\Exception\RecordNotFoundException $e) {
            $this->response->getBody()->write(json_encode([
                'status' => 'FAIL',
                'msg'    => 'Client not found',
            ], JSON_UNESCAPED_UNICODE));
            return $this->response;
        }

        // ── 3. Load all reports for this client ───────────────────────────────
        $reportsTable = $this->getTableLocator()->get('Crmreports');
        $reports = $reportsTable->find('all')
            ->where(['client_id' => (int)$client_id])
            ->order(['stat_created' => 'ASC'])
            ->all()
            ->toArray();

        // ── 4. Build client profile block ─────────────────────────────────────
        $clientBlock = implode("\n", array_filter([
            'Name: '        . ($client->client_name       ?? ''),
            'Phone: '       . ($client->client_phone      ?? ''),
            'Mobile: '      . ($client->client_mobile     ?? ''),
            'Email: '       . ($client->client_email      ?? ''),
            'Nationality: ' . ($client->client_nationality ?? ''),
            'Budget: '      . ($client->client_budget     ?? ''),
            'Address: '     . ($client->client_address    ?? ''),
            'City: '        . ($client->adrs_city         ?? ''),
            'Country: '     . ($client->adrs_country      ?? ''),
            'Priority: '    . ($client->client_priority   ?? ''),
            'Tags: '        . ($client->client_tags       ?? ''),
            'Notes/Configs: ' . ($client->client_configs  ?? ''),
            'Is New Lead: ' . ($client->client_isnew      ?? ''),
            'Next Call: '   . ($client->client_nextcall   ?? ''),
        ]));

        // ── 5. Build reports block + crawl any URLs found ─────────────────────
        $http = new Client(['timeout' => 10]);
        $reportsText = '';
        foreach ($reports as $i => $report) {
            $text = trim((string)($report->report_text ?? ''));
            $reportsText .= sprintf(
                "\n[Report %d | Type: %s | Priority: %s | Date: %s]\n%s\n",
                $i + 1,
                $report->report_type     ?? 'N/A',
                $report->report_priority ?? 'N/A',
                $report->stat_created    ?? 'N/A',
                $text
            );

            // Extract and fetch any URLs embedded inside the report text
            preg_match_all('/https?:\/\/[^\s"<>]+/', $text, $urlMatches);
            foreach (array_unique($urlMatches[0] ?? []) as $url) {
                // Force HTTPS
                $url = str_replace('http://', 'https://', $url);
                
                try {
                    $urlRes = $http->get($url, [], [
                        'redirect' => 5, // Follow up to 5 redirects (e.g. 301)
                        'headers' => [
                            'User-Agent'      => 'Mozilla/5.0',
                            'Accept-Encoding' => 'gzip, deflate',
                        ]
                    ]);
                    if ($urlRes->isOk()) {
                        // Skip non-text responses (images, PDFs, binaries, etc.)
                        $contentType = $urlRes->getHeaderLine('Content-Type');
                        if (!empty($contentType) && !str_contains($contentType, 'text/') && !str_contains($contentType, 'html') && !str_contains($contentType, 'json')) {
                            continue;
                        }
                        $rawBody = $urlRes->getStringBody();
                        // Decompress gzip response if the server sent it compressed
                        $encoding = $urlRes->getHeaderLine('Content-Encoding');
                        if (str_contains($encoding, 'gzip')) {
                            $decompressed = @gzdecode($rawBody);
                            if ($decompressed !== false) {
                                $rawBody = $decompressed;
                            }
                        } elseif (str_contains($encoding, 'deflate')) {
                            $decompressed = @gzinflate($rawBody);
                            if ($decompressed !== false) {
                                $rawBody = $decompressed;
                            }
                        }
                        // Strip HTML tags to keep only readable text
                        $pageText = strip_tags($rawBody);
                        $pageText = preg_replace('/\s+/', ' ', trim($pageText));
                        // Skip if still looks like binary (high ratio of non-printable chars)
                        $printable = preg_replace('/[^\x09\x0A\x0D\x20-\x7E\xA0-\xFF]/', '', $pageText);
                        if (strlen($pageText) > 0 && (strlen($printable) / strlen($pageText)) < 0.8) {
                            continue; // binary content, skip
                        }
                        // Limit per URL to avoid token overflow
                        if (strlen($pageText) > 3000) {
                            $pageText = substr($pageText, 0, 3000) . '...';
                        }
                        $reportsText .= "\n[Linked URL content: $url]\n$pageText\n";
                    }
                } catch (\Exception $e) {
                    // silently skip unreachable links
                }
            }
        }

        // ── 6. Build AI prompt ────────────────────────────────────────────────
        $servicesTable = $this->getTableLocator()->get('Aiservices');
        $services = $servicesTable->find()
            ->select(['service_name', 'description'])
            ->where(['is_active' => 1])
            ->toArray();
            
        $knowledgeText = "";
        if (!empty($services)) {
            $knowledgeText .= "OUR AVAILABLE SERVICES:\n";
            foreach ($services as $s) {
                $knowledgeText .= "- {$s->service_name}: {$s->description}\n";
            }
        }

        $reportLanguage = 'Arabic';
        // 2. intention — Describe in a short phrase (max 255 chars) what the client needs. From analyzing the client record and reports, what is this client looking for, what gaps do they have, etc.
        // 3. follow_message — An extra follow-up message to send if the client doesn't respond to the initial engage_message. IMPORTANT: Generate this message in the client's Preferable Language.

        $systemPrompt = <<<PROMPT
You are a senior sales consultant AI. Your task is to analyze a CRM client profile and
all of their associated activity reports, including any linked content from URLs inside those reports, always replace http:// with https:// for urls.
Based on everything you find, produce a sharp sales intelligence brief with exactly three fields:
1. summary  — A concise analysis of who this client is, what they prefer, their estimated budget, urgency level, and any other signals that help a sales agent close a deal. Format the summary as an HTML unordered list <ul> with <li> tags. Use <b> tags to highlight key labels. IMPORTANT: Output this summary in $reportLanguage.
At the end of the summary, you MUST add exactly this line based on your analysis of the client's information: <b>Preferable Language: [Language Name]</b><br>
2. next_action — A clear, specific follow-up instruction for the sales agent toward this specific client (e.g. call them, offer them a specific service we have, if they lack website quality offer them website dev, etc.). DO NOT provide a general next action. It MUST be tailored to this client's profile and needs. Carefully review the "OUR AVAILABLE SERVICES" provided in the prompt to match their gaps with a service we offer. Format the next action as an HTML unordered list <ul> with <li> tags, and use <b> tags to highlight key actions or points to be more readable. IMPORTANT: Output this next action in $reportLanguage.
3. engage_message — A personalized, warm WhatsApp or email opening message ready to be sent to the client. It should reference relevant details you detected to feel human and tailored — NOT generic. IMPORTANT: Generate this message in the client's Preferable Language.
Return ONLY a valid JSON object with these three keys (summary, next_action, engage_message). Do NOT include markdown fences, explanations, or any extra text. The JSON must be parseable directly.
PROMPT;
        // dd($systemPrompt);
        $userContent = "$knowledgeText\n\nCLIENT PROFILE:\n$clientBlock\n\nREPORTS & LINKED CONTENT:\n$reportsText";
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user',   'content' => $userContent],
        ];

        // ── 7. Call DeepSeek ──────────────────────────────────────────────────
        $aiRaw = $this->Do->DeepSeek($messages);
        if (!$aiRaw) {
            $this->response->getBody()->write(json_encode([
                'status' => 'FAIL',
                'msg'    => 'AI service unavailable',
            ], JSON_UNESCAPED_UNICODE));
            return $this->response;
        }

        // ── 8. Parse & sanitise AI output ─────────────────────────────────────
        // Strip potential markdown code fences just in case
        $cleaned = trim(preg_replace('/^```(?:json)?\s*/i', '', preg_replace('/```\s*$/i', '', trim($aiRaw))));
        $result  = json_decode($cleaned, true);

        if (!is_array($result) || !isset($result['summary'])) {
            // Return raw string wrapped so the caller still gets something useful
            $result = [
                'summary'           => $aiRaw,
                'intention'  => '',
                'follow_message' => '',
                'next_action'       => '',
                'engage_message'    => '',
            ];
        }

        $this->response->getBody()->write(json_encode([
            'status' => 'SUCCESS',
            'data'   => [
                'summary'           => $result['summary']           ?? '',
                'intention'  => $result['intention']  ?? '',
                'follow_message' => $result['follow_message'] ?? '',
                'next_action'       => $result['next_action']       ?? '',
                'engage_message'    => $result['engage_message']    ?? '',
            ],
        ], JSON_UNESCAPED_UNICODE));

        return $this->response;
    }

    public function listenWhatsapp($key = null)
    {
        
        $this->autoRender = false;

        doLog('START listenWhatsapp', date('Y-m-d H:i:s'));

        // ── 0. Key check ─────────────────────────────────────────────────────
        if (empty($key)) {
            echo json_encode(["status" => "FAIL", "data" => [], "msg" => __('Request failed')], JSON_UNESCAPED_UNICODE);
            die;
        }

        // ── 1. Raw body ───────────────────────────────────────────────────────
        $raw = (string)$this->request->getBody();
        // doLog('--- RAW', $raw);die;
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            $data = $this->request->getData();
            if (!is_array($data) || empty($data)) {
                doLog('--- FAIL 1: Invalid JSON', $raw);
                throw new \Cake\Http\Exception\BadRequestException('Fail Invalid JSON');
            }
        }

        // ── 3. Process the payload ────────────────────────────────────────────
        $messages   = $data['messages']  ?? [];

        $chatsTable = $this->getTableLocator()->get('Chats');
        $companiesTable = $this->getTableLocator()->get('Companies');

        $companyId = 8;
        $company = $companiesTable->get($companyId);
        doLog('--- COMPANY', $company);

        foreach ($messages as $message) {

            if($message['from'] == $company->company_wts) continue;

            $type       = $message['type']     ?? '';
            $body       = $message['text']['body'] ?? '';
            $message_id = $message['id'] ?? '';

            // Skip echoed outbound messages immediately
            // if ($from_me) {
            //     doLog('--- SKIP: from_me', $company->company_wts);
            //     continue;
            // }

            // Skip non-person (group, broadcast, etc.) — groups use @g.us not @s.whatsapp.net
            if (strpos($message['chat_id']??'na', '@s.whatsapp.net') === false) {
                doLog('--- SKIP: Non-person message', $message);
                continue;
            }
            // Use clean numbers for storage (strip @s.whatsapp.net if present)
            $from = str_replace('@s.whatsapp.net', '', $message['chat_id']);

            if ($body && in_array($type, ['chat', 'text'])) {

                // Check if message_id exists to avoid duplicate tasks
                if (!empty($message_id)) {
                    if ($chatsTable->exists(['message_id' => $message_id])) {
                        doLog('--- SKIP: Duplicate message_id', $message_id);
                        continue;
                    }
                }

                $newChat = $chatsTable->newEntity([
                    'company_id' => $companyId,
                    'chat_id' => $message['chat_id'],
                    'message_id' => $message_id,
                    'chat_message_type' => $type,
                    'chat_message' => $body,
                    'chat_client_number' => $from,  // client's number
                    'rec_state' => 0,
                    'stat_created' => date('Y-m-d H:i:s')
                ]);
                doLog( 'newChat', $newChat );
                if ($chatsTable->save($newChat)) {
                    
                    // Trigger background AI processing queue
                    $phpBin = '/usr/bin/php';
                    $cakePath = ROOT . DS . 'bin' . DS . 'cake.php';

                    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                        $cmd = 'set SERVER_NAME=localhost&& start /B "" ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor > NUL 2>&1';
                        @exec($cmd);
                    } else {
                        $cmd = 'cd ' . escapeshellarg(ROOT) . ' && ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor > /dev/null 2>&1 &';
                        @exec($cmd);
                    }
                } else {
                    doLog('--- SAVE FAIL: Could not save to Chats 1', $newChat->getErrors());
                }

            } elseif ($type === 'voice' || $type === 'audio') {

                // ── Handle voice messages ─────────────────────────────────────
                
                // Avoid duplicate processing
                if (!empty($message_id) && $chatsTable->exists(['message_id' => $message_id])) {
                    doLog('--- SKIP: Duplicate voice message_id', $message_id);
                    continue;
                }

                // Extract direct audio URL from Whapi payload
                $audioUrl = $message['voice']['link'] ?? $message['audio']['link'] ?? '';
                if (empty($audioUrl)) {
                    doLog('--- VOICE FAIL: No audio link in payload', $message_id);
                    continue;
                }

                // ── Transcribe via OpenAI Whisper ─────────────────────────────
                $transcript = $this->Do->transcribe($audioUrl);

                if (!$transcript) {
                    doLog('--- VOICE FAIL: Transcription failed', $message_id);
                    continue;
                }

                // ── Save transcript exactly like a text message ───────────────
                // rec_state=0 → ChatProcessorCommand picks it up and replies
                // via DeepSeek in the same language as the transcript
                $newChat = $chatsTable->newEntity([
                    'company_id'        => $companyId,
                    'chat_id'           => $message['chat_id'],
                    'message_id'        => $message_id,
                    'chat_message_type' => 'voice',
                    'chat_message'      => $transcript,
                    'chat_client_number' => $from,  // client's number
                    'rec_state'         => 0,
                    'stat_created'      => date('Y-m-d H:i:s')
                ]);

                if ($chatsTable->save($newChat)) {

                    // Trigger background AI processing queue
                    $phpBin   = '/usr/bin/php';
                    $cakePath = ROOT . DS . 'bin' . DS . 'cake.php';

                    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                        $cmd = 'set SERVER_NAME=localhost&& start /B "" ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor > NUL 2>&1';
                        @exec($cmd);
                    } else {
                        $cmd = 'cd ' . escapeshellarg(ROOT) . ' && ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor > /dev/null 2>&1 &';
                        @exec($cmd);
                    }
                } else {
                    doLog('--- VOICE FAIL SAVE', $newChat->getErrors());
                }

            } elseif (in_array($type, ['button_reply', 'interactive', 'reply'])) {

                // ── Handle button/interactive reply ───────────────────────────
                $buttonId    = $message['button_reply']['id']    ?? $message['interactive']['button_reply']['id']    ?? $message['reply']['id'] ?? $message['reply']['buttons_reply']['id'] ?? '';
                $buttonTitle = $message['button_reply']['title'] ?? $message['interactive']['button_reply']['title'] ?? $message['reply']['title'] ?? $message['reply']['buttons_reply']['title'] ?? '';

                if (!empty($buttonTitle)) {
                    $buttonId = $buttonTitle; // Use title for easier matching in ChatProcessorCommand
                }

                if (empty($buttonId)) {
                    // Fallback to text body if Whapi sends 'reply' type with text body as the button value
                    if ($type === 'reply' && !empty($message['text']['body'])) {
                        $buttonId = $message['text']['body'];
                    } else {
                        doLog('--- SKIP: button_reply with no id or title', $message);
                        continue;
                    }
                }

                if (!empty($message_id) && $chatsTable->exists(['message_id' => $message_id])) {
                    doLog('--- SKIP: Duplicate button_reply message_id', $message_id);
                    continue;
                }

                $newChat = $chatsTable->newEntity([
                    'company_id'        => $companyId,
                    'chat_id'           => $message['chat_id'],
                    'message_id'        => $message_id,
                    'chat_message_type' => 'button_reply',
                    'chat_message'      => $buttonId,
                    'chat_client_number' => $from,  // client's number
                    'rec_state'         => 0,
                    'stat_created'      => date('Y-m-d H:i:s')
                ]);

                if ($chatsTable->save($newChat)) {
                    $phpBin   = '/usr/bin/php';
                    $cakePath = ROOT . DS . 'bin' . DS . 'cake.php';

                    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                        $cmd = 'start /B "" ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor > NUL 2>&1';
                        @exec($cmd);
                    } else {
                        $cmd = 'cd ' . escapeshellarg(ROOT) . ' && ' . escapeshellarg($phpBin) . ' ' . escapeshellarg($cakePath) . ' chat_processor > /dev/null 2>&1 &';
                        @exec($cmd);
                    }
                } else {
                    doLog('--- BUTTON REPLY FAIL SAVE', $newChat->getErrors());
                }

            } else {
                doLog('--- SAVE FAIL: Could not save to Chats 2', $type);
            }

        }

        // ── 4. Success ────────────────────────────────────────────────────────
        doLog('--- DONE', $data);

        $this->response = $this->response->withType('application/json');
        $this->response->getBody()->write(json_encode(['status' => 'ok']));
        return $this->response;
    }
    
    // ─── WEB CHATBOT ──────────────────────────────────────────────────────────
    // All AI pipeline methods (detectIntent, getRelevantKnowledge, cleanResponse,
    // isChatPaused, pauseChat, notifyAgent, autoLearnFromExchange) come from ChatbotTrait.

    // public function chatbot()
    // {
    //     $this->autoRender = false;
    //     $this->response = $this->response->withType('application/json');

    //     $message   = trim((string)$this->request->getData('message', ''));
    //     $visitorId = trim((string)$this->request->getData('visitor_id', ''));

    //     if (empty($message) || empty($visitorId)) {
    //         $this->response->getBody()->write(json_encode(['status' => 'FAIL', 'msg' => 'Missing message or visitor_id']));
    //         return $this->response;
    //     }

    //     // Use visitor_id as the chat_id for web conversations
    //     $chatId = 'web_' . $visitorId;

    //     // Check if paused (from ChatbotTrait)
    //     if ($this->isChatPaused($chatId)) {
    //         $this->response->getBody()->write(json_encode(['status' => 'PAUSED', 'msg' => 'A human agent will contact you shortly.']));
    //         return $this->response;
    //     }

    //     $chatsTable = $this->getTableLocator()->get('Chats');

    //     // Save incoming user message
    //     $userChat = $chatsTable->newEntity([
    //         'chat_id'           => $chatId,
    //         'chat_message_type' => 'user',
    //         'chat_message'      => $message,
    //         'chat_bot_number'       => $visitorId,
    //         'chat_client_number'     => 'bot',
    //         'rec_state'         => 1,
    //         'stat_created'      => date('Y-m-d H:i:s')
    //     ]);
    //     $chatsTable->save($userChat);

    //     // Load Hudhud system prompt
    //     $Hudhud = file_get_contents(ROOT . DS . 'src' . DS . 'Command' . DS . 'Hudhud');
    //     if ($Hudhud === false) {
    //         doLog('ERROR: Could not load Hudhud prompt file');
    //         $Hudhud = '';
    //     }

    //     // Detect intent (from ChatbotTrait)
    //     $intent            = $this->detectIntent($message);
    //     $intentInstruction = $this->getIntentInstruction($intent);

    //     // Escalation trigger
    //     if (in_array($intent, ['escalation_needed', 'complaint'])) {
    //         $this->pauseChat($chatId);
    //         $this->notifyAgent($chatId, $message, $intent);
    //         $intentInstruction .= "\nThis is your final message to this user before a human takes over.
    //             Be warm, apologetic, and assure them someone will contact them very shortly.
    //             Do not ask any more questions.";
    //     }

    //     // Fetch knowledge (from ChatbotTrait)
    //     $knowledge = $this->getRelevantKnowledge($message);

    //     // Build grounded system prompt
    //     $groundedSystem  = $Hudhud;
    //     $groundedSystem .= "\n\n## CURRENT MESSAGE INTENT: " . strtoupper($intent);
    //     $groundedSystem .= "\n## INTENT INSTRUCTION — FOLLOW THIS FOR THIS MESSAGE:\n" . $intentInstruction;

    //     if (!empty($knowledge)) {
    //         $groundedSystem .= "\n\n## CONTEXT — USE THIS TO ANSWER:\n" . $knowledge;
    //         $groundedSystem .= "\n\nUse the above context as your primary source of truth. Do not contradict it.";
    //         $groundedSystem .= "\n\nKNOWLEDGE STATUS: FOUND — answer based on the context above only.";
    //     } else {
    //         $groundedSystem .= "\n\nKNOWLEDGE STATUS: NOT FOUND — you have NO confirmed information about this topic.";
    //         $groundedSystem .= "\nDo NOT guess or infer. Ask 2–3 qualifying questions, then close with 'I'll make sure the right person follows up with you on this.'";
    //     }

    //     // Fetch conversation history (last 10 messages)
    //     $history = $chatsTable->find()
    //         ->where(['chat_id' => $chatId, 'id !=' => $userChat->id])
    //         ->order(['id' => 'DESC'])
    //         ->limit(10)
    //         ->all()
    //         ->toArray();
    //     $history = array_reverse($history);

    //     // Build messages array
    //     $messages = [['role' => 'system', 'content' => $groundedSystem]];
    //     foreach ($history as $prev) {
    //         $role       = ($prev->chat_message_type === 'assistant') ? 'assistant' : 'user';
    //         $messages[] = ['role' => $role, 'content' => $prev->chat_message];
    //     }
    //     $messages[] = ['role' => 'user', 'content' => $message];

    //     // Call AI
    //     $aiResponse = $this->Do->DeepSeek($messages);
    //     if (!$aiResponse) {
    //         $aiResponse = "Sorry, I couldn't process your request at this moment. Please try again.";
    //         doLog('chatbot: DeepSeek returned empty', $chatId);
    //     }

    //     // Clean response (from ChatbotTrait)
    //     $aiResponse = $this->cleanResponse($aiResponse);

    //     // Save AI response
    //     $botChat = $chatsTable->newEntity([
    //         'chat_id'           => $chatId,
    //         'chat_message_type' => 'assistant',
    //         'chat_message'      => $aiResponse,
    //         'chat_bot_number'       => 'bot',
    //         'chat_client_number'     => $visitorId,
    //         'rec_state'         => 1,
    //         'stat_created'      => date('Y-m-d H:i:s')
    //     ]);
    //     $chatsTable->save($botChat);

    //     // Auto-learn from this exchange (from ChatbotTrait)
    //     $this->autoLearnFromExchange($message, $aiResponse);

    //     $this->response->getBody()->write(json_encode([
    //         'status'  => 'ok',
    //         'reply'   => $aiResponse,
    //         'intent'  => $intent,
    //     ], JSON_UNESCAPED_UNICODE));
    //     return $this->response;
    // }
}
