<div class="right_col" role="main" 
     v-init="`
        isAffiliationTab = false;
        doGet('/admin/users?id=<?=$authUser['id']?>', 'rec', 'user');
    `">
    <button type="button" id="user_btn" class="hideIt" @click="
        filesInfo.user_photos=[];
        doGet('/admin/users?id=<?=$authUser['id']?>', 'rec', 'user');
        "></button>
    
    <div class="container">
        <div class="clearfix p-3"></div>

        <form class="row pb-5" @submit.prevent="
            rec.user.img = filesInfo.user_photos;
            doSave(rec.user, 'user', 'users', '#user_btn', '#user_preloader'); ">
            
            <div class="col-sm-10 mx-auto">
                <div class="x_title">
                    <h2><i class="bi bi-person"></i> <?=__('User Info & Settings')?></h2>
                    <div class="clearfix"></div>
                </div>

                        
                <ul class="nav nav-tabs bar_tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button href="#account" class="nav-link active" id="account-tab" data-bs-toggle="tab" data-bs-target="#account-tab-pane" type="button" role="tab" aria-controls="account-tab-pane" aria-selected="true" ><?=__('Account Info')?></button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button href="#settings" class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings-tab-pane" type="button" role="tab" aria-controls="settings-tab-pane" aria-selected="false" ><?=__('Settings')?></button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button href="#affiliation" class="nav-link" id="affiliation-tab" data-bs-toggle="tab" data-bs-target="#affiliation-tab-pane" type="button" role="tab" aria-controls="affiliation-tab-pane" aria-selected="false" @click="doGet('/admin/users/index?list=1', 'list', 'affiliates', null, {search:{user_ref: rec.user.id || <?=$authUser['id']?>}})"><?=__('Affiliation')?></button>
                    </li>
                </ul>
                
                <div class="tab-content p-4" id="myTabContent">

                    <!-- INFO TAB -->
                    <div class="tab-pane fade show active mt-3" id="account-tab-pane" role="tabpanel" aria-labelledby="account-tab" tabindex="0">
                        <div class="row">
                        <div class="col-md-6 col-sm-6  form-group has-feedback mb-4">
                            <label><?=__('Full Name')?></label>
                            <div class="div">
                                <?=$this->Form->control('user_fullname', [
                                    'class'=>'form-control has-feedback-left',
                                    'label'=>false,
                                    'type'=>'text',
                                    'v-model'=>'rec.user.user_fullname',
                                    'placeholder'=>__('Full Name')
                                ])?>
                                <span class="bi bi-person form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-sm-6  form-group has-feedback mb-4">
                            <label><?=__('Password')?></label>
                            <div class="div">
                                <?=$this->Form->control('password', [
                                    'class'=>'form-control has-feedback-left',
                                    'label'=>false,
                                    'type'=>'password',
                                    'v-model'=>'rec.user.password',
                                    'placeholder'=>__('Password'),
                                ])?>
                                <span class="bi bi-lock form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6  form-group has-feedback mb-4">
                            <label><?=__('WhatsApp')?></label>
                            <div class="div">
                                <?=$this->Form->control('user_whatsapp', [
                                    'class'=>'form-control has-feedback-left',
                                    'label'=>false,
                                    'type'=>'text',
                                    'v-model'=>'rec.user.user_whatsapp',
                                    'placeholder'=>__('WhatsApp')
                                ])?>
                                <span class="bi bi-whatsapp form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6  form-group has-feedback mb-4">
                            <label><?=__('Mobile')?></label>
                            <div class="div">
                                <?=$this->Form->control('mobile', [
                                    'class'=>'form-control has-feedback-left',
                                    'label'=>false,
                                    'type'=>'text',
                                    'v-model'=>'rec.user.user_configs.mobile',
                                    'placeholder'=>__('Mobile')
                                ])?>
                                <span class="bi bi-phone form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-12 col-sm-12  form-group has-feedback mb-4">
                            <label><?=__('Address')?></label>
                            <div class="div">
                                <?=$this->Form->control('adrs', [
                                    'class'=>'form-control has-feedback-left',
                                    'label'=>false,
                                    'type'=>'text',
                                    'v-model'=>'rec.user.user_configs.adrs',
                                    'placeholder'=>__('Address')
                                ])?>
                                <span class="bi bi-geo-alt form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-12 col-sm-12  form-group has-feedback mb-4">
                            <label><?=__('Info')?></label>
                            <div class="div">
                                <?=$this->Form->control('info', [
                                    'class'=>'form-control has-feedback-left',
                                    'label'=>false,
                                    'type'=>'textarea',
                                    'rows'=>3,
                                    'v-model'=>'rec.user.user_configs.info',
                                    'placeholder'=>__('Info')
                                ])?>
                                <span class="bi bi-info-circle form-control-feedback left" aria-hidden="true"></span>
                            </div>
                        </div>

                        <div class="col-md-6 col-12 mt-5 mb-5">
                            <label class="big-icon">
                                <span>
                                    <i class="bi bi-camera"></i> <?=__("Upload Logo")?>
                                    <?=$this->Form->control('logo', [
                                        'class'=>'form-control hideIt', 'type'=>'file',
                                        'v-file-model'=>'files.user_photos', 
                                        'v-model'=>'rec.user.user_configs.logo', 
                                        'label'=>false,
                                        'accept'=>'.png,.jpeg,.jpg',
                                    ])?>
                                </span>
                            </label>
                            <div class="img_thumb">
                                <span class="img">
                                    <a href="javascript:void(0);" class="overly_btn" v-if="rec.user.user_configs.logo" @click="
                                            delImage('/admin/users/delimage/'+rec.user.id,{image: rec.user.user_configs.logo, id: rec.user.id}, '#user_btn')">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                    <img
                                        :src="getPhoto( img.tmp_name, rec.user.user_configs.logo, 'users')" 
                                        alt=""
                                        show-img="">
                                </span>

                                <span class="img" v-if="filesInfo.user_photos[0]">
                                    <a href="javascript:void(0);" class="overly_btn" @click="
                                            filesInfo.user_photos = null;">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                    <img
                                        :src="getPhoto( filesInfo.user_photos[0].tmp_name, filesInfo.user_photos, 'users')" 
                                        alt=""
                                        show-img=""
                                        class="newImg">
                                </span>
                            </div>
                        </div>
                        </div>
                    </div>
                    


                    <!-- SETTINGS TAB -->
                    <div class="tab-pane fade mt-3 settings_div" id="settings-tab-pane" role="tabpanel" aria-labelledby="settings-tab" tabindex="0">
                        <div class="row">
                        <div class="col-12  form-group mb-4">
                            <label><i class="bi bi-palette"></i> <?=__('Theme')?></label>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                <?php 
                                $themes = json_decode( $this->Do->getConf('LEVELS_SETTINGS_theme'), JSON_UNESCAPED_UNICODE); 
                                foreach($themes as $theme): 
                                ?>
                                <label class="d-flex align-items-center gap-2 border p-2 rounded" style="cursor:pointer;">
                                    <input type="radio" v-model="rec.user.user_configs.theme" value="<?=h($theme['name'])?>" class="form-check-input m-0">
                                    <img show-img="" src="<?= $app_folder.'/img/configs_photos/thumb/'.h($theme['preview_img']) ?>" width="400" height="100" alt="" class="rounded" style="object-fit: cover;">
                                    <span><?=h($theme['name'])?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-12  form-group mb-4">
                            <label><i class="bi bi-music-note-beamed"></i> <?=__('Music for Win')?></label>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                <?php 
                                $musics = json_decode( $this->Do->getConf('LEVELS_SETTINGS_music_win'), JSON_UNESCAPED_UNICODE); 
                                foreach($musics as $music): 
                                ?>
                                <label class="d-flex flex-column align-items-center gap-2 border p-3 rounded" style="cursor:pointer; min-width:200px;">
                                    <div class="d-flex align-items-center gap-2 w-100">
                                        <input type="radio" v-model="rec.user.user_configs.win_music" value="<?=h($music['name'])?>" class="form-check-input m-0">
                                        <span class="fw-semibold"><?=h($music['name'])?></span>
                                    </div>
                                    <?php if(!empty($music['preview_img'])): ?>
                                    <audio controls class="w-100" style="height:36px;">
                                        <source src="<?= $app_folder.'/img/configs_photos/'.h($music['preview_img']) ?>" type="audio/mpeg">
                                    </audio>
                                    <?php endif; ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <?php /*
                        
                        <div class="col-12  form-group mb-4">
                            <label><i class="bi bi-person-circle"></i> <?=__('Character')?></label>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                <?php 
                                $characters = json_decode( $this->Do->getConf('LEVELS_SETTINGS_character'), JSON_UNESCAPED_UNICODE); 
                                foreach($characters as $character): 
                                ?>
                                <label class="d-flex align-items-center gap-2 border p-2 rounded" style="cursor:pointer;">
                                    <input type="radio" v-model="rec.user.user_settings.character" value="<?=h($character['name'])?>" class="form-check-input m-0">
                                    <img show-img="" src="<?= $app_folder.'/img/configs_photos/thumb/'.h($character['preview_img']) ?>" width="100" height="100" alt="" class="rounded" style="object-fit: cover;">
                                    <span><?=h($character['name'])?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12  form-group mb-4">
                            <label><i class="bi bi-images"></i> <?=__('Memory Cards Icons Pack')?></label>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                <?php 
                                $packs = json_decode( $this->Do->getConf('LEVELS_SETTINGS_icons_pack'), JSON_UNESCAPED_UNICODE); 
                                foreach($packs as $pack): 
                                ?>
                                <label class="d-flex align-items-center gap-2 border p-2 rounded" style="cursor:pointer;">
                                    <input type="radio" v-model="rec.user.user_settings.icons_pack_memory" value="<?=h($pack['name'])?>" class="form-check-input m-0">
                                    <img src="<?= $pack['preview_img'] ? $this->request->getAttribute('webroot').'img/configs_photos/thumb/'.h($pack['preview_img']) : 'https://placehold.co/40x40/eeeeee/999999?text=IMG' ?>" width="40" height="40" alt="" class="rounded" style="object-fit: cover;">
                                    <span><?=h($pack['name'])?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-12  form-group mb-4">
                            <label><i class="bi bi-controller"></i> <?=__('Maze Game Theme')?></label>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                <?php 
                                $maze_themes = json_decode( $this->Do->getConf('LEVELS_SETTINGS_theme_maze'), JSON_UNESCAPED_UNICODE); 
                                foreach($maze_themes as $maze_theme): 
                                ?>
                                <label class="d-flex align-items-center gap-2 border p-2 rounded" style="cursor:pointer;">
                                    <input type="radio" v-model="rec.user.user_settings.theme_maze" value="<?=h($maze_theme['name'])?>" class="form-check-input m-0">
                                    <img src="<?= $maze_theme['preview_img'] ? $this->request->getAttribute('webroot').'img/configs_photos/thumb/'.h($maze_theme['preview_img']) : 'https://placehold.co/40x40/eeeeee/999999?text=IMG' ?>" width="40" height="40" alt="" class="rounded" style="object-fit: cover;">
                                    <span><?=h($maze_theme['name'])?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        */?>
                    </div><!-- /settings row -->
                    </div><!-- /settings-tab-pane -->


                    <!-- AFFILIATION TAB -->
                    <div class="tab-pane fade mt-3" id="affiliation-tab-pane" role="tabpanel" aria-labelledby="affiliation-tab" tabindex="0">
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info bg-light border-info text-dark">
                                    <h5 class="text-info"><i class="bi bi-info-circle"></i> <?=__('Affiliate Program')?></h5>
                                    <p><?=__('Invite your friends to join using your unique referral link. When they register, they will appear in your affiliation list below.')?></p>
                                    <div class="input-group mt-3">
                                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-link-45deg text-muted"></i></span>
                                        <input type="text" class="form-control border-start-0" readonly :value="'<?= \Cake\Routing\Router::url('/', true) ?>?r=' + rec.user.id" id="refLink">
                                        <button class="btn btn-info text-white" type="button" onclick="
                                            var copyText = document.getElementById('refLink');
                                            copyText.select();
                                            copyText.setSelectionRange(0, 99999);
                                            navigator.clipboard.writeText(copyText.value);
                                            alert('<?=__('Copied the link: ')?>' + copyText.value);
                                        "><i class="bi bi-copy"></i> <?=__('Copy')?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th><?=__('ID')?></th>
                                            <th><?=__('Full Name')?></th>
                                            <th><?=__('Email')?></th>
                                            <th><?=__('Registration Date')?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="itm in lists.affiliates">
                                            <td>{{itm.id}}</td>
                                            <td>{{itm.user_fullname}}</td>
                                            <td>{{itm.email}}</td>
                                            <td>{{ itm.stat_created }}</td>
                                        </tr>
                                        <tr v-if="!lists.affiliates || lists.affiliates.length == 0">
                                            <td colspan="4" class="text-center"><?=__('No users found')?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group text-center mt-4" v-show="!(isAffiliationTab)">
                    <div class="col-md-12 col-sm-12 form-group has-feedback">
                        <hr class="mb-4" />
                        <button type="submit" id="user_preloader" class="btn btn-info px-5"><span></span> <i class="bi bi-save"></i> <?=__('Save Changes')?></button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>


<?php $this->Html->scriptBlock(<<<'JS'
document.addEventListener("DOMContentLoaded", function () {
    $('.nav-tabs a, [data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var targetHash = $(e.target).attr('href') || $(e.target).attr('data-bs-target');
        if (targetHash) {
            history.pushState(null, null, targetHash);
        }
    });
    doClick(window.location.hash.replace('#!', '') + '-tab');
});
JS, ['block' => true]); ?>
