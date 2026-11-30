<div class="modal fade" id="addEditCompany_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <span v-if="!rec.company.id"><i class="bi bi-plus-lg"></i>&nbsp;<?= __('Add Company') ?></span>
                    <span v-if="rec.company.id"><i class="bi bi-pencil"></i>&nbsp;<?= __('Edit Company') ?></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>
            <div class="modal-body">
                <button type="button" id="company_btn" class="hideIt" @click="
                    doGet('/admin/companies/index?list=1', 'list', 'companies');
                    rec.company.id > 0 ? '' : newEntity('company');
                    closeModal('#addEditCompany_mdl');
                "></button>

                <form class="row" id="company_form" @submit.prevent="
                    doSave(rec.company, 'company', 'companies', '#company_btn', '#company_preloader');
                ">
                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Company Name') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_name', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.company.company_name',
                                'placeholder' => __('Company Name'),
                            ]) ?>
                            <span class="bi bi-building form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Template') ?></label>
                        <div class="div">
                            <?= $this->Form->control('tmplt_id', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'select',
                                'empty' => __('Select Template'),
                                'options' => $tmplts ?? [],
                                'v-model' => 'rec.company.tmplt_id',
                            ]) ?>
                            <span class="bi bi-layout-text-window form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Category') ?></label>
                        <div class="div">
                            <?= $this->Form->control('category_id', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'select',
                                'empty' => __('Select Category'),
                                'options' => $categories ?? [],
                                'v-model' => 'rec.company.category_id',
                            ]) ?>
                            <span class="bi bi-tags form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Email') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_email', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'email',
                                'v-model' => 'rec.company.company_email',
                                'placeholder' => __('Email'),
                            ]) ?>
                            <span class="bi bi-envelope form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Mobile') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_mobile', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.company.company_mobile',
                                'placeholder' => __('Mobile'),
                            ]) ?>
                            <span class="bi bi-phone form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Phone') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_phone', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.company.company_phone',
                                'placeholder' => __('Phone'),
                            ]) ?>
                            <span class="bi bi-telephone form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Country') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_country', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.company.company_country',
                                'placeholder' => __('Country'),
                            ]) ?>
                            <span class="bi bi-globe form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('City') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_city', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.company.company_city',
                                'placeholder' => __('City'),
                            ]) ?>
                            <span class="bi bi-geo-alt form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Logo') ?></label>
                        <div class="div">
                            <?= $this->Form->control('company_logo', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'v-model' => 'rec.company.company_logo',
                                'placeholder' => __('Logo'),
                            ]) ?>
                            <span class="bi bi-image form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Short Description') ?></label>
                        <?= $this->Form->textarea('company_shortdesc', [
                            'class' => 'form-control',
                            'rows' => 2,
                            'v-model' => 'rec.company.company_shortdesc',
                            'placeholder' => __('Short Description'),
                        ]) ?>
                    </div>

                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Description') ?></label>
                        <?= $this->Form->textarea('company_desc', [
                            'class' => 'form-control',
                            'rows' => 4,
                            'v-model' => 'rec.company.company_desc',
                            'placeholder' => __('Description'),
                        ]) ?>
                    </div>

                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Address') ?></label>
                        <?= $this->Form->textarea('company_address', [
                            'class' => 'form-control',
                            'rows' => 2,
                            'v-model' => 'rec.company.company_address',
                            'placeholder' => __('Address'),
                        ]) ?>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Status') ?></label>
                        <?= $this->Form->control('rec_state', [
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'select',
                            'options' => [1 => __('Active'), 0 => __('Inactive')],
                            'v-model' => 'rec.company.rec_state',
                        ]) ?>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-info" id="company_preloader"><span></span> <i class="bi bi-save"></i> <?= __('Save') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
