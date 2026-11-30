<?php
/**
 * Add / edit modal shared by the admin Offers and Demands modules.
 *
 * @var \App\View\AppView $this
 * @var string $entity 'offer' | 'demand'
 * @var string $ctrl 'offers' | 'demands'
 * @var array $text labels: add, edit
 * @var array $categories
 * @var array $owners
 * @var array $currencies
 * @var int $maxPhotos
 */
$f = $entity . '_';
$rec = 'rec.' . $entity;
$photos = $f . 'photos';
?>
<div class="modal fade" id="addEditListing_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <span v-if="!<?= $rec ?>.id"><i class="bi bi-plus-lg"></i>&nbsp;<?= h($text['add']) ?></span>
                    <span v-if="<?= $rec ?>.id"><i class="bi bi-pencil"></i>&nbsp;<?= h($text['edit']) ?></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>
            <div class="modal-body">
                <button type="button" id="<?= $entity ?>_btn" class="hideIt" @click="
                    doGet('/admin/<?= $ctrl ?>/index?list=1', 'list', '<?= $ctrl ?>');
                    filesInfo.<?= $photos ?> = [];
                    files.<?= $photos ?> = [];
                    <?= $rec ?>.id > 0 ? '' : newEntity('<?= $entity ?>');
                    closeModal('#addEditListing_mdl');
                "></button>

                <form class="row" id="<?= $entity ?>_form" @submit.prevent="
                    <?= $rec ?>.img = filesInfo.<?= $photos ?>;
                    doSave(<?= $rec ?>, '<?= $entity ?>', '<?= $ctrl ?>', '#<?= $entity ?>_btn', '#<?= $entity ?>_preloader');
                ">
                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Title') ?></label>
                        <div class="div">
                            <?= $this->Form->control($f . 'title', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'text',
                                'maxlength' => 255,
                                'v-model' => $rec . '.' . $f . 'title',
                                'placeholder' => __('Title'),
                            ]) ?>
                            <span class="bi bi-card-heading form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-6 form-group has-feedback">
                        <label><?= __('Owner') ?></label>
                        <div class="div">
                            <?= $this->Form->control('user_id', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'select',
                                'empty' => __('Select Owner'),
                                'options' => $owners ?? [],
                                'v-model' => $rec . '.user_id',
                            ]) ?>
                            <span class="bi bi-person form-control-feedback left" aria-hidden="true"></span>
                        </div>
                        <small class="text-muted"><?= __('Only users with a company profile are listed. The record is saved under their company.') ?></small>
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
                                'v-model' => $rec . '.category_id',
                            ]) ?>
                            <span class="bi bi-tags form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-4 form-group has-feedback">
                        <label><?= __('Price') ?></label>
                        <div class="div">
                            <?= $this->Form->control($f . 'price', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'number',
                                'min' => 0,
                                'step' => 1,
                                'v-model' => $rec . '.' . $f . 'price',
                                'placeholder' => __('Leave empty for no price'),
                            ]) ?>
                            <span class="bi bi-cash-coin form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-4 form-group has-feedback">
                        <label><?= __('Currency') ?></label>
                        <?= $this->Form->control($f . 'currency', [
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'select',
                            'options' => $currencies ?? [],
                            'v-model' => $rec . '.' . $f . 'currency',
                        ]) ?>
                    </div>

                    <div class="col-md-4 form-group has-feedback">
                        <label><?= __('Status') ?></label>
                        <?= $this->Form->control('rec_state', [
                            'class' => 'form-control',
                            'label' => false,
                            'type' => 'select',
                            'options' => [1 => __('Active'), 0 => __('Inactive')],
                            'v-model' => $rec . '.rec_state',
                        ]) ?>
                    </div>

                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Video link') ?></label>
                        <div class="div">
                            <?= $this->Form->control($f . 'videos', [
                                'class' => 'form-control has-feedback-left',
                                'label' => false,
                                'type' => 'url',
                                'maxlength' => 255,
                                'v-model' => $rec . '.' . $f . 'videos',
                                'placeholder' => 'https://',
                            ]) ?>
                            <span class="bi bi-play-btn form-control-feedback left" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="col-md-12 form-group has-feedback">
                        <label><?= __('Description') ?></label>
                        <?= $this->Form->textarea($f . 'desc', [
                            'class' => 'form-control',
                            'rows' => 4,
                            'maxlength' => 5000,
                            'v-model' => $rec . '.' . $f . 'desc',
                            'placeholder' => __('Description'),
                        ]) ?>
                    </div>

                    <!-- Photos: stored ones (removable) + new uploads -->
                    <div class="col-md-12 form-group mb-3">
                        <label class="form-label fw-semibold"><?= __('Photos') ?></label>
                        <div class="listing-photos">
                            <div class="listing-photo" v-for="(photo, i) in <?= $rec ?>.<?= $photos ?>" :key="'stored-' + photo">
                                <img :src="getPhoto('', photo, '<?= $ctrl ?>')" alt="">
                                <button type="button" class="listing-photo-remove" title="<?= h(__('Remove')) ?>" @click="<?= $rec ?>.<?= $photos ?>.splice(i, 1)">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <div class="listing-photo is-new" v-for="(photo, i) in filesInfo.<?= $photos ?>" :key="'new-' + i">
                                <img :src="photo.tmp_name" alt="">
                                <button type="button" class="listing-photo-remove" title="<?= h(__('Remove')) ?>" @click="filesInfo.<?= $photos ?>.splice(i, 1)">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <label class="btn btn-outline-primary mb-0 listing-photo-add">
                                <i class="bi bi-upload me-1"></i> <?= __('Upload Photos') ?>
                                <?= $this->Form->control($photos . '_file', [
                                    'class' => 'hideIt',
                                    'label' => false,
                                    'type' => 'file',
                                    'name' => $photos,
                                    'multiple' => true,
                                    'v-file-model' => 'files.' . $photos,
                                    'accept' => '.png,.jpeg,.jpg,.webp',
                                ]) ?>
                            </label>
                        </div>
                        <small class="text-muted d-block mt-2"><?= __('Up to {0} photos: PNG, JPG or WebP, 3 MB each.', (int)$maxPhotos) ?></small>
                    </div>

                    <!-- Specs: name / value rows -->
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label fw-semibold"><?= __('Specifications') ?></label>
                        <div class="listing-row" v-for="(spec, i) in <?= $rec ?>.<?= $f ?>configs.specs" :key="'spec-' + i">
                            <input type="text" class="form-control" maxlength="60" v-model="spec.name" placeholder="<?= h(__('Name')) ?>">
                            <input type="text" class="form-control" maxlength="160" v-model="spec.value" placeholder="<?= h(__('Value')) ?>">
                            <button type="button" class="btn btn-outline-danger btn-sm" title="<?= h(__('Remove')) ?>" @click="<?= $rec ?>.<?= $f ?>configs.specs.splice(i, 1)">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <button type="button" class="btn btn-light btn-sm border" @click="<?= $rec ?>.<?= $f ?>configs.specs.push({name: '', value: ''})">
                            <i class="bi bi-plus-lg"></i> <?= __('Add specification') ?>
                        </button>
                    </div>

                    <!-- Features: one line each -->
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label fw-semibold"><?= __('Features') ?></label>
                        <div class="listing-row" v-for="(feature, i) in <?= $rec ?>.<?= $f ?>configs.features" :key="'feature-' + i">
                            <input type="text" class="form-control" maxlength="160" v-model="<?= $rec ?>.<?= $f ?>configs.features[i]" placeholder="<?= h(__('Feature')) ?>">
                            <button type="button" class="btn btn-outline-danger btn-sm" title="<?= h(__('Remove')) ?>" @click="<?= $rec ?>.<?= $f ?>configs.features.splice(i, 1)">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <button type="button" class="btn btn-light btn-sm border" @click="<?= $rec ?>.<?= $f ?>configs.features.push('')">
                            <i class="bi bi-plus-lg"></i> <?= __('Add feature') ?>
                        </button>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-info" id="<?= $entity ?>_preloader"><span></span> <i class="bi bi-save"></i> <?= __('Save') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
