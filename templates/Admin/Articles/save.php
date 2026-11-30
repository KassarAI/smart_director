<?php $articleId = (int)($this->request->getParam('pass')[0] ?? -1); ?>
<div class="right_col" role="main" 
     v-init="(<?= $articleId ?> > 0) ? doGet('/admin/articles?id=<?= $articleId ?>', 'rec', 'article') : ''">

    <button type="button" id="article_btn" class="hideIt" @click="
            doGet('/admin/articles?id=<?= $articleId ?>', 'rec', 'article');
            filesInfo.article_photo=[];
        "></button>
    <div class="">
        <div class="page-title">
            <div class="">
                <h3><?=__('article_info_sec')?></h3>
            </div>
            <div class="title_right">
                
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12  ">
                <form class="row" id="article_form" @submit.prevent="
                
                    rec.article.img = filesInfo.article_photo;
                    doSave(rec.article, 'article', 'articles', (<?= $articleId ?> > 0) ? '#article_btn' : false, '#article_preloader', '#article_form'); ">
                    
                    <!-- PROJECT INFO SECTION -->
                    <div class="col-md-12 col-sm-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2><i class="bi bi-file-earmark-text"></i> <?=__('article_info')?></h2>
                                <div class="clearfix"></div>
                            </div>

                            <div class="x_content" >

                                <div class="col-md-6 col-sm-6  form-group has-feedback">
                                    <label><?=__('Language')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('language_id', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'select',
                                            'v-model'=>'rec.article.language_id',
                                            'options'=>$this->Do->lcl( $this->Do->get('langs') )
                                        ])?>
                                        <span class="bi bi-globe form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-sm-6  form-group has-feedback">
                                    <label><?=__('category_id')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('category_id', [
                                            'options'=>$this->Do->get('ArticlesCategories'), 
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'select',
                                            'v-model'=>'rec.article.category_id'
                                        ])?>
                                        <span class="bi bi-list form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                
                                
                                <div class="col-md-8 col-sm-8  form-group has-feedback">
                                    <label><?=__('Title')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('article_title', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'text',
                                            'v-model'=>'rec.article.article_title'
                                        ])?>
                                        <span class="bi bi-type-h1 form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                
                                <div class="clearfix"></div>
                                
                                <div class="col-md-12 col-sm-12  form-group has-feedback">
                                    <label><?=__('article_body')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('article_body', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'textarea',
                                            'ckeditor'=>'ckoptions_articles',
                                            'v-model'=>'rec.article.article_body'
                                        ])?>
                                        <span class="bi bi-info-circle form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-12 mt-5 mb-5">
                                    <label class="big-icon">
                                        <span>
                                            <i class="bi bi-camera"></i> <?=__("add_photos")?>
                                            <?=$this->Form->control('article_photo', [
                                                'class'=>'form-control hideIt', 'type'=>'file',
                                                'v-file-model'=>'files.article_photo', 
                                                // 'multiple'=>true,
                                                'v-model'=>'rec.article.article_photo', 
                                                'label'=>false,
                                                'accept'=>'.png,.jpeg,.jpg',
                                            ])?>
                                        </span>
                                    </label>
                                    <div class="img_thumb">
                                        <span  class="img">
                                            <a href="javascript:void(0);" class="overly_btn" v-if="rec.article.article_photo" @click="
                                                    delImage('/admin/articles/delimage/<?= $articleId ?>',{image: rec.article.article_photo, id: <?= $articleId ?>}, '#article_btn')">
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                            <img
                                                :src="getPhoto( img.tmp_name, rec.article.article_photo, 'articles')" 
                                                alt=""
                                                show-img="">
                                        </span>

                                        <span class="img" v-if="filesInfo.article_photo[0]">
                                            <a href="javascript:void(0);" class="overly_btn" @click="
                                                    filesInfo.article_photo = null;">
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                            <img
                                                :src="getPhoto( filesInfo.article_photo[0].tmp_name, filesInfo.article_photo, 'articles')" 
                                                alt=""
                                                show-img=""
                                                class="newImg">
                                        </span>
                                    </div>

                                </div>
                                
                                <div class="col-md-12 col-sm-12  form-group has-feedback">
                                    <label><?=__('seo_keywords')?></label>
                                    <div class="div form-control">
                                        <?=$this->element("tagInput-ng", ["ng"=>"rec.article.seo_keywords", "placeholder"=>__("seo_keywords_ph")]);?>
                                    </div>
                                </div>

                                <div class="col-md-12 col-sm-12  form-group has-feedback">
                                    <label><?=__('seo_desc')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('seo_desc', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'textarea',
                                            'rows'=>2,
                                            'placeholder'=>__('seo_desc_ph'),
                                            // 'ckeditor'=>'ckoptions',
                                            'v-model'=>'rec.article.seo_desc'
                                        ])?>
                                        <span class="bi bi-info-circle form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                
                                <?php if($authUser['user_role'] == 'admin.root'){
                                    //echo $this->element('root_zone');
                                }?>

                                <div class="clearfix"></div>

                                <div class="form-group ">
                                    <div class="col-md-6 col-sm-6  form-group has-feedback ">
                                        <button type="submit" id="article_preloader" class="btn btn-info"><span></span> <i class="bi bi-save"></i> <?=__('Save')?></button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </form>
            </div>
        
        </div>
    </div>
</div>
