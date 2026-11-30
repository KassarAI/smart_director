<?php
    $parent_id = isset($this->request->getParam('pass')[0]) ? $this->request->getParam('pass')[0] : 0;
?>

<div class="modal fade" id="addEditCategory_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <span v-if="!rec.category.id"><i class="bi bi-plus-lg"></i>&nbsp;<?= __('Add Category') ?></span>
                    <span v-if="rec.category.id"><i class="bi bi-pencil"></i>&nbsp;<?= __('Edit Category') ?></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>

            <div class="modal-body">
                <button type="button" id="category_btn" class="hideIt" @click="
                    doGet('/admin/categories/index/<?=$parent_id?>?list=1', 'list', 'categories');
                    newEntity('category');
                "></button>

                <form class="row" id="category_form" enctype="multipart/form-data" novalidate="novalidate" 
                    @submit.prevent="doSave(rec.category, 'category', 'categories', '#category_btn', '#category_preloader');">

                    <div class="col-12 form-group mb-3" v-if="rec.category.parent_name">
                        <div class="alert alert-info py-2 px-3 mb-0">
                            <i class="bi bi-info-circle me-2"></i><strong><?= __('Parent') ?>:</strong> {{rec.category.parent_name}}
                        </div>
                    </div>

                    <div class="col-12 form-group has-feedback mb-3">
                        <label><?= __('Category Name') ?></label>
                        <div class="div position-relative">
                            <?= $this->Form->control('category_name', [
                                'type' => 'text',
                                'class' => 'form-control has-feedback-left',
                                'v-model' => 'rec.category.category_name',
                                'label' => false,
                                'placeholder' => __('Category Name')
                            ]) ?>
                            <span class="bi bi-tag form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label><?= __('Language') ?></label>
                        <div class="div position-relative">
                            <?= $this->Form->control('language_id', [
                                'type' => 'select',
                                'options' => $this->Do->lcl($this->Do->get('langs')),
                                'class' => 'form-control has-feedback-left',
                                'v-model' => 'rec.category.language_id',
                                'label' => false
                            ]) ?>
                            <span class="bi bi-translate form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>
                    
                    <div class="col-md-4 form-group mb-3">
                        <label><?= __('Priority') ?></label>
                        <div class="div position-relative">
                            <?= $this->Form->control('category_priority', [
                                'type' => 'text',
                                'class' => 'form-control has-feedback-left',
                                'v-model' => 'rec.category.category_priority',
                                'label' => false,
                                'placeholder' => __('Priority')
                            ]) ?>
                            <span class="bi bi-sort-numeric-down form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-4 form-group mb-3">
                        <label><?= __('Status') ?></label>
                        <?= $this->Form->control('rec_state', [
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'select',
                            'options' => [1 => __('Active'), 0 => __('Inactive')],
                            'v-model' => 'rec.category.rec_state',
                        ]) ?>
                    </div>

                    <div class="col-12 form-group has-feedback mb-3">
                        <label><?= __('Icon') ?></label>
                        <div class="div position-relative">
                            <?= $this->Form->control('category_configs.icon', [
                                'type' => 'text',
                                'class' => 'form-control has-feedback-left',
                                'v-model' => 'rec.category.category_configs.icon',
                                'fa-icons' => '',
                                'label' => false,
                                'placeholder' => __('Icon name (e.g. bi-tag)')
                            ]) ?>
                            <span :class="'bi ' + (rec.category.category_configs.icon || 'bi-tag') + ' form-control-feedback left'" aria-hidden="true"></span>
                        </div>
                        <div class="icons_div"></div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <button type="submit" class="btn btn-info" id="category_preloader">
                            <span></span> <i class="bi bi-save"></i> <?= __('Save') ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
