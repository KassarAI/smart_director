<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3><?=__('Add Article')?></h3>
            </div>

            <div class="title_right">
                <div class="col-md-5 col-sm-5   form-group pull-right top_search">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="<?=__('searchfor')?>">
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button"><?=__('go')?></button>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-9 col-sm-9  ">

                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <ul class="nav navbar-right panel_toolbox">
                                    <li class="icon2right"><a class="collapse-link"><i class="bi bi-eye"></i></a></li>
                                </ul>
                                <div class="clearfix"></div>
                            </div>

                            <div class="x_content">

                                <!-- <p>Add class <code>bulk_action</code> to table for bulk actions options on row select</p> -->
                                <?= $this->Form->create($article, ['class'=>'form-label-left input_mask', "enctype"=>"multipart/form-data"]) ?>

                                <div class="col-sm-8  form-group has-feedback">
                                    <label><?=__('Title')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('article_title', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'text'
                                        ])?>
                                        <span class="bi bi-type-h1 form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-sm-12  form-group has-feedback">
                                    <label><?=__('article_body')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('article_body', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'textarea',
                                            'ckeditor'=>'ckoptions'
                                        ])?>
                                        <span class="bi bi-at form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-2  form-group has-feedback">
                                    <label >
                                        <i class="bi bi-camera"></i> <?=__("add_change")?>
                                        <?=$this->Form->control("article_photo", [
                                            "class"=>"form-control hideIt", 'type'=>'file',
                                            "v-file-model"=>"files.articles", 
                                            "v-model"=>"rec.article.article_photo", 
                                            "id"=>"article", 'label'=>false,
                                            "accept"=>"image/png, image/jpg, image/jpeg",
                                        ])?>
                                    </label>
                                    <div class="double_images" style="height:120px">
                                        <a href="javascript:void(0);" @click="
                                            filesInfo['article_photo'].tmp_name=null;
                                            rec.article.article_photo=null;">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                        <img src="<?=$app_folder.'/img/articles_photos/thumb/'. (!empty($article->article_photo)?$article->article_photo:'image-placeholder.jpg')?>" class="img" style="height:120px;"> 
                                        <img v-if="filesInfo['article_photo'].tmp_name" :src="filesInfo['article_photo'].tmp_name" 
                                            alt="" class="img" style="height:120px;">
                                    </div>
                                </div>
                                
                                
                                <div class="form-group ">
                                    <div class="col-12 col-sm-12  form-group has-feedback ">
                                        <button type="submit" class="btn btn-info"><?=__('submit')?></button>
                                    </div>
                                </div>

                                <?=$this->Form->end();?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="col-sm-3">
                <div class="x_panel">
                    <div class="x_title">
                        <h2><?=__('filters')?> <small><?=__('Articles')?></small></h2>


                        <div class="clearfix"></div>
                        <div class="x_content">

                            <div class="clearfix"></div>
                            <div>
                                sidebar
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>