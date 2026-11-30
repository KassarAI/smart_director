
<div class="modal fade" id="addEditUser_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-bs-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">
                    <div v-if="!rec.user.id"><?= __('Add User') ?></div>
                    <div v-if="rec.user.id"><?= __('Edit User') ?></div>
                </h4>
            </div>
            <div class="modal-body" id="accordion" class="accordion">
                
                <button type="button" id="user_btn" class="hideIt" @click="
                    doGet('/admin/users/index?list=1', 'list', 'users');
                    doGet('/admin/users/index?id='+rec.user.id, 'rec', 'user');
                    rec.user.id>0 ? '' : rec.user = {};
                "></button>

                <form class="row" id="user_form" @submit.prevent="
                    rec.user.img = filesInfo.user_photos;
                    doSave(rec.user, 'user', 'users', '#user_btn', '#user_preloader');">


                    <div class="col-md-6 col-sm-6  form-group has-feedback">
                        <label v-set-required><?= __('Full Name') ?></label>
                        <div class="div">
                            <?= $this->Form->control('user_fullname', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.user.user_fullname',
                                'placeholder' => __('Full Name'),
                            ]) ?>
                            <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6  form-group has-feedback">
                        <label v-set-required><?= __('email') ?></label>
                        <div class="div">
                            <?= $this->Form->control('email', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'email',
                                'v-model' => 'rec.user.email',
                                'placeholder' => __('email'),
                            ]) ?>
                            <span class="fa fa-at form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6  form-group has-feedback">
                        <label v-set-required><?= __('Password') ?></label>
                        <div class="div">
                            <?= $this->Form->control('password', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'password',
                                'v-model' => 'rec.user.password',
                                'placeholder' => __('Password'),
                            ]) ?>
                            <span class="fa fa-lock form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6  form-group has-feedback">
                        <label><?= __('mobile') ?></label>
                        <div class="div">
                            <?= $this->Form->control('user_configs[mobile]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'tel',
                                'v-only-numbers' => '',
                                'v-model' => 'rec.user.user_configs.mobile',
                                'placeholder' => __('mobile'),
                            ]) ?>
                            <span class="fa fa-mobile form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-12 col-sm-12  form-group has-feedback">
                        <label><?= __('address') ?></label>
                        <div class="div">
                            <?= $this->Form->control('user_configs[address]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.user.user_configs.address',
                                'placeholder' => __('address'),
                            ]) ?>
                            <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-12 col-sm-12  form-group has-feedback">
                        <label><?= __('Domains') ?></label>
                        <div class="div">
                            <?= $this->Form->control('user_domains', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'textarea',
                                'tag-input' => '',
                                'v-model' => 'rec.user.user_domains',
                                'placeholder' => __('Domains'),
                            ]) ?>
                            <span class="fa fa-internet-explorer form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <div class="blueText">
                            <?= __('domains_desc') ?>
                        </div>
                    </div>

                    <?php if (in_array($authUser['user_role'], ['admin.root', 'admin.admin'])) { ?>
                        <div class="col-md-6 col-sm-6  form-group has-feedback">
                            <label v-set-required><?= __('Role') ?></label>
                            <div class="div">
                                <?= $this->Form->control('user_role', [
                                    'class' => 'form-control has-feedback-left',
                                    'label' => false,
                                    'type' => 'select',
                                    'v-model' => 'rec.user.user_role',
                                    'options' => $this->Do->lcl($this->Do->get('AdminRoles')),
                                    'empty' => __('select_role'),
                                ]) ?>
                                <span class="fa fa-flash form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="clearfix"></div>

                    <div class="col-md-12 col-sm-12  form-group has-feedback ">
                        <button type="submit" class="btn btn-info" id="user_preloader"><span></span> <i class="fa fa-save"></i> <?= __('Save') ?></button>
                    </div>

                </form>








                <?php /// TEMPLATES
                ?>
                <div class="row" data-bs-toggle="collapse" data-bs-target="#tmplts_sec">
                    <div class="col-md-12 col-sm-12 card-header btn">
                        <h3><?= __('Whatsapp Messages Templates') ?> ({{rec.user.tmplts.length}})</h3>
                    </div>
                </div>

                <form id="tmplts_sec" class="collapse" data-parent="#accordion" v-if="rec.user.id>0" class="row" id="tmplt_form" @submit.prevent="
                    rec.tmplt.user_id = rec.user.id;
                    doSave(rec.tmplt, 'tmplt', 'tmplts', '#user_btn', '#tmplt_preloader');">

                    <?php /// list added templates?>
                    <div class="row grid">
                        <div class="col-12 grid_row " v-for="itm in rec.user.tmplts">
                            <div class="col-md-3 col-sm-3 col-4"> {{itm.tmplt_name}} </div>
                            <div class="col-md-7 col-sm-7 col-6 hideText"> <?=__('stat_sents')?> [{{itm.stat_sents }}] <i class="grayText">{{itm.stat_created }}</i></div>
                            <div class="col-md-2 col-sm-2 col-2">
                                <a href="" class="inline-btn" @click="doDelete('/admin/tmplts/delete/'+itm.id, '#user_btn');"><i class="fa fa-trash"></i></a>
                                <a href="" class="inline-btn" @click="rec.tmplt = itm"><i class="fa fa-pencil"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6  form-group has-feedback">
                        <label v-set-required><?= __('tmplt_name') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_name', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.tmplt.tmplt_name',
                                'placeholder' => __('tmplt_name'),
                            ]) ?>
                            <span class="fa fa-header form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-12 col-sm-12  form-group has-feedback">
                        <label v-set-required><?= __('tmplt_message') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_content[message]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'textarea',
                                'v-model' => 'rec.tmplt.tmplt_content.message',
                                'placeholder' => __('tmplt_message'),
                            ]) ?>
                            <span class="fa fa-comment form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <div class="blueText">
                            <?= __('message_params_desc') ?>
                        </div>
                    </div>

                    <div class="col-md-12 col-sm-12  form-group has-feedback" v-if="rec.tmplt.tmplt_content.type != 'text'">
                        <label><?= __('caption') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_content[caption]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.tmplt.tmplt_content.caption',
                                'placeholder' => __('caption'),
                            ]) ?>
                            <span class="fa fa-header form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <div class="blueText">
                            <?= __('caption_desc') ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-3 col-6  form-group has-feedback">
                        <label v-set-required><?= __('message_type') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_content[type]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'select',
                                'options' => ['text' => 'text', 'photo' => 'photo', 'video' => 'video',  'link_preview' => 'link_preview'],
                                'v-model' => 'rec.tmplt.tmplt_content.type',
                                'placeholder' => __('message_type'),
                            ]) ?>
                            <span class="fa fa-bars form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <div class="blueText">
                            <?= __('message_type_desc') ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-3 col-6  form-group has-feedback" v-if="rec.tmplt.tmplt_content.type != 'text'">
                        <label><?= __('width') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_content[width]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.tmplt.tmplt_content.width',
                                'placeholder' => __('width'),
                            ]) ?>
                            <span class="fa fa-arrows-h form-control-feedback left" aria-hidden="true"></s>
                        </div>
                        <div class="blueText">
                            <?= __('width_desc') ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-3 col-6  form-group has-feedback" v-if="rec.tmplt.tmplt_content.type != 'text'">
                        <label><?= __('height') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_content[height]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.tmplt.tmplt_content.height',
                                'placeholder' => __('height'),
                            ]) ?>
                            <span class="fa fa-arrows-v form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <div class="blueText">
                            <?= __('height_desc') ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-3 col-6  form-group has-feedback" v-if="rec.tmplt.tmplt_content.type != 'text'">
                        <label><?= __('mime_type') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_content[mime_type]', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.tmplt.tmplt_content.mime_type',
                                'placeholder' => __('mime_type'),
                            ]) ?>
                            <span class="fa fa-file-image-o form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <div class="blueText">
                            <?= __('mime_type_desc') ?>
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="col-md-12 col-sm-12  form-group has-feedback ">
                        <button type="submit" class="btn btn-info" id="tmplt_preloader"><span></span> <i class="fa fa-save"></i> <?= __('Save') ?></button>
                        <button type="button" v-if="rec.tmplt.id" class="btn btn-default" @click="newEntity('tmplt')"><i class="fa fa-times"></i></button>
                    </div>

                </form>














                <?php /// ADD SENDER WHATSAPP NUMBER
                ?>
                <?php if ($authUser['user_role'] == 'admin.root') { ?>
                    <div class="row" data-bs-toggle="collapse" data-bs-target="#sender_sec">
                        <div class="col-md-12 col-sm-12 card-header btn">
                            <h3><?= __('Whatsapp Numbers') ?> ({{rec.user.whatsapps.length}})</h3>
                        </div>
                    </div>
                    
                    <form id="sender_sec" class="collapse" data-parent="#accordion" v-if="rec.user.id>0" class="row" id="whatsapp_form" @submit.prevent="
                        rec.whatsapp.user_id = rec.user.id;
                        doSave(rec.whatsapp, 'whatsapp', 'whatsapps', '#user_btn', '#whatsapp_preloader');">

                        <?php /// list of added number?>
                        <div class="row grid">
                            <div class="col-12 grid_row " v-for="itm in rec.user.whatsapps">
                                <div class="col-md-3 col-sm-3 col-4"> {{itm.whatsapp_number}} </div>
                                <div class="col-md-7 col-sm-7 col-6 hideText"> {{itm.whatsapp_apikey}} </div>
                                <div class="col-md-2 col-sm-2 col-12">
                                    <a href="" @click="doDelete('/admin/whatsapps/delete/'+itm.id, '#user_btn');" class="inline-btn"><i class="fa fa-trash"></i></a>
                                    <a href="" @click="rec.whatsapp = itm" class="inline-btn"><i class="fa fa-pencil"></i></a>
                                    <a href="" class="inline-btn" @click="
                                        itm.sender = itm.whatsapp_number;
                                        itm.to = itm.whatsapp_number;
                                        itm.message = 'test';
                                        itm.key = rec.user.user_token;
                                        doRequest( '/api/send-whatsapp', itm, 'post');
                                        "><i class="fa fa-paper-plane"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6  form-group has-feedback">
                            <label v-set-required><?= __('whatsapp_number') ?></label>
                            <div class="div">
                                <?= $this->Form->control('whatsapp_number', [
                                    'class' => 'form-control has-feedback-left',
                                    'label' => false,
                                    'type' => 'text',
                                    'v-model' => 'rec.whatsapp.whatsapp_number',
                                    'placeholder' => __('whatsapp_number'),
                                ]) ?>
                                <span class="fa fa-whatsapp form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6  form-group has-feedback">
                            <label v-set-required><?= __('whatsapp_apikey') ?></label>
                            <div class="div">
                                <?= $this->Form->control('whatsapp_apikey', [
                                    'class' => 'form-control has-feedback-left',
                                    'label' => false,
                                    'type' => 'whatsapp_apikey',
                                    'v-model' => 'rec.whatsapp.whatsapp_apikey',
                                    'placeholder' => __('whatsapp_apikey'),
                                ]) ?>
                                <span class="fa fa-lock form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-12 col-sm-12  form-group has-feedback">
                            <label><?= __('tmplts_ids') ?></label>
                            <div class="div">
                                <?= $this->element('tagInput-ng', ['ng'=>'rec.whatsapp.tmplts_ids', 'url'=>'/admin/tmplts/index?taglist=1'])?>
                                <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="blueText">
                                <?= __('tmplts_ids_desc') ?>
                            </div>
                        </div>

                        <div class="col-md-12 col-sm-12  form-group has-feedback ">
                            <button type="submit" class="btn btn-info" id="whatsapp_preloader">
                                <span></span> 
                                <m v-if="rec.whatsapp.id"><i class="fa fa-pencil"></i> <?= __('Edit') ?></m> 
                                <m v-if="!rec.whatsapp.id"><i class="fa fa-plus"></i> <?= __('add') ?></m>
                            </button>
                            <button type="button" v-if="rec.whatsapp.id" class="btn btn-default" @click="newEntity('whatsapp')"><i class="fa fa-times"></i></button>
                        </div>

                    </form>

                    <div class="mb-5">&nbsp;</div>

                <?php } ?>

            </div>
        </div>
    </div>
</div>