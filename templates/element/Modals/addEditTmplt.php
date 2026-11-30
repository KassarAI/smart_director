<div class="modal fade" id="addEditTmplt_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <span v-if="!rec.tmplt.id"><i class="bi bi-plus-lg"></i>&nbsp;<?= __('Add Template') ?></span>
                    <span v-if="rec.tmplt.id"><i class="bi bi-pencil"></i>&nbsp;<?= __('Edit Template') ?></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>
            <div class="modal-body">

                <button type="button" id="tmplt_btn" class="hideIt" @click="
                    doGet('/admin/tmplts/index?list=1', 'list', 'tmplts');
                    filesInfo.tmplt_photo = [];
                "></button>

                <form class="row" id="tmplt_form" @submit.prevent="
                    rec.tmplt.img = filesInfo.tmplt_photo;
                    doSave(rec.tmplt, 'tmplt', 'tmplts', '#tmplt_btn', '#tmplt_preloader');
                ">
                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Template Name') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_name', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.tmplt.tmplt_name',
                                'placeholder' => __('Template Name'),
                            ]) ?>
                            <span class="bi bi-layout-text-window form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group">
                        <label><?= __('Template Photo') ?></label>
                        <label class="btn btn-light w-100 justify-content-center">
                            <i class="bi bi-image"></i> <?= __('Upload Photo') ?>
                            <?= $this->Form->control('tmplt_photo', [
                                'class' => 'hideIt',
                                'label' => false,
                                'type' => 'file',
                                'v-file-model' => 'files.tmplt_photo',
                                'accept' => '.png,.jpeg,.jpg',
                            ]) ?>
                        </label>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <img
                                class="thumb-md"
                                :src="getPhoto('', rec.tmplt.tmplt_photo, 'tmplts')"
                                alt=""
                                v-if="rec.tmplt.tmplt_photo && !filesInfo.tmplt_photo[0]">
                            <img
                                class="thumb-md"
                                :src="filesInfo.tmplt_photo[0].tmp_name"
                                alt=""
                                v-if="filesInfo.tmplt_photo[0]">
                            <button
                                type="button"
                                class="btn btn-light btn-sm"
                                v-if="filesInfo.tmplt_photo[0]"
                                @click="filesInfo.tmplt_photo = []; files.tmplt_photo = [];">
                                <i class="bi bi-x-lg"></i> <?= __('Remove') ?>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 form-group has-feedback">
                        <label><?= __('Template Code') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_code', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'textarea',
                                'v-model' => 'rec.tmplt.tmplt_code',
                                'placeholder' => __('Template Code'),
                            ]) ?>
                            <span class="bi bi-code-square form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Status') ?></label>
                        <?= $this->Form->control('rec_state', [
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'select',
                            'options' => [1 => __('Active'), 0 => __('Inactive')],
                            'v-model' => 'rec.tmplt.rec_state',
                        ]) ?>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-info" id="tmplt_preloader"><span></span> <i class="bi bi-save"></i> <?= __('Save') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
