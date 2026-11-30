<div class="modal fade" id="addEditConfig_mdl" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold text-primary">
            <span><i class="bi bi-pencil"></i>&nbsp;<?= __('Edit config') ?></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
      </div>
      <div class="modal-body">

        <button type="button" id="config_btn" class="hideIt" @click="
            doGet('/admin/configs/index?list=1', 'list', 'configs');
            rec.config.id>0 ? '' : rec.config = {};
            doClick('.close');
          "></button>

        <form class="row" id="config_form" @submit.prevent="
            rec.config.img = filesInfo.config_photos;
            doSave(rec.config, 'config', 'configs', '#config_btn', '#config_preloader');">
            
            <div class="col-md-6 col-sm-6  form-group has-feedback">
                <label><?=__('Key')?></label>
                <div class="div">
                    <?=$this->Form->control('config_key', [
                        'class'=>'form-control has-feedback-left',
                        'label'=>false,
                        'type'=>'text',
                        'disabled'=>true,
                        'v-model'=>'rec.config.config_key',
                        'placeholder'=>__('Key'),
                    ])?>
                    <span class="bi bi-type-h1 form-control-feedback left" aria-hidden="true"></span>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 form-group has-feedback" v-if="!rec.config.config_key || rec.config.config_key.indexOf('LEVELS_SETTINGS_') !== 0">
                <label><?=__('Value')?></label>
                <div class="div">
                    <?=$this->Form->control('config_value', [
                        'class'=>'form-control has-feedback-left',
                        'label'=>false,
                        'type'=>'text',
                        'v-model'=>'rec.config.config_value',
                        'placeholder'=>__('Value'),
                    ])?>
                    <span class="bi bi-gear form-control-feedback left" aria-hidden="true"></span>
                </div>
            </div>

            <div class="col-12 px-4 form-group" v-if="rec.config.config_key && rec.config.config_key.indexOf('LEVELS_SETTINGS_') === 0">
                <label class="fw-bold mb-3 d-block"><i class="bi bi-list"></i> <?=__('Settings Items')?></label>
                
                <div class=" mb-3 row shadow-sm stop-border-0 bg-light" v-for="(item, index) in rec.config.config_value" :key="'config-item-' + index">
                        <div class="col-sm-5 p-1">
                            <label class="small text-muted mb-1"><?=__('Name')?></label>
                            <input type="text" class="form-control" v-model="item.name" placeholder="<?=__('e.g. theme1')?>">
                        </div>
                        <div class="col-sm-6 p-1">
                            <label class="small text-muted mb-1"><?=__('Preview Image')?></label>
                            <input type="text" class="form-control" v-model="item.preview_img" placeholder="<?=__('e.g. img.jpg')?>">
                        </div>
                        <div class="col-sm-1 p-1">
                            <label class="small text-muted mb-1 d-block"><?=__('Actions')?></label>
                            <button type="button" class="btn btn-danger m-0 px-3" title="<?=__('Remove')?>" @click="rec.config.config_value.splice(index, 1)">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                </div>

                <div class="text-center mt-3">
                    <button type="button" class="btn btn-success px-4 rounded-pill" @click="
                        rec.config.config_value = (rec.config.config_value && rec.config.config_value.length !== undefined) ? rec.config.config_value : [];
                        rec.config.config_value.push({name:'', preview_img:''});
                    "><i class="bi bi-plus-lg me-1"></i> <?=__('Add New Item')?></button>
                </div>
            </div>

            <div class="clearfix"></div>

            <div class="col-md-12 col-sm-12">
                <button type="submit" class="btn btn-info" id="config_preloader"><span></span> <i class="bi bi-save"></i> <?=__('Save')?></button>
            </div>

        </form>

      </div>
    </div>
  </div>
</div>
