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

                                <div class="col-sm-6  form-group has-feedback">
                                    <label><?=__('article_fullname')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('article_fullname', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'text'
                                        ])?>
                                        <span class="bi bi-file-text form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                <div class="col-sm-6  form-group has-feedback">
                                    <label><?=__('email')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('email', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'text'
                                        ])?>
                                        <span class="bi bi-at form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                <div class="col-sm-6  form-group has-feedback">
                                    <label><?=__('Password')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('password', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'password'
                                        ])?>
                                        <span class="bi bi-lock form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                <div class="col-sm-6  form-group has-feedback">
                                    <label><?=__('article_role')?></label>
                                    <div class="div">
                                        <?=$this->Form->control('article_role', [
                                            'class'=>'form-control has-feedback-left',
                                            'label'=>false,
                                            'type'=>'select',
                                            'options'=>$this->Do->get('roles')
                                        ])?>
                                        <span class="bi bi-shield-check form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>
                                
                                <div class="clearfix"></div>

                                <div class="form-group ">
                                    <div class="col-12  col-sm-12 form-group has-feedback ">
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