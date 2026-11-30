<?php
/**
 * View modal shared by the admin Offers and Demands modules.
 *
 * @var \App\View\AppView $this
 * @var string $entity 'offer' | 'demand'
 * @var string $ctrl 'offers' | 'demands'
 * @var array $text labels: view
 * @var array $currencies
 */
$f = $entity . '_';
$rec = 'rec.' . $entity;
$currencyJs = h(json_encode($currencies));
?>
<div class="modal fade" id="viewListing_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <i class="bi bi-eye"></i>&nbsp;<?= h($text['view']) ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>

            <div class="modal-body row">
                <div class="col-md-12">
                    <div class="view_page">
                        <div class="grid">
                            <div class="grid_row row">
                                <h4 class="col-12"><b>{{ <?= $rec ?>.<?= $f ?>title }}</b></h4>
                            </div>
                            <div class="grid_row row" v-if="<?= $rec ?>.<?= $f ?>photos.length">
                                <div class="col-md-3 grid_header2"><?= __('Photos') ?></div>
                                <div class="col-md-9">
                                    <div class="listing-photos">
                                        <a class="listing-photo" v-for="photo in <?= $rec ?>.<?= $f ?>photos" :key="photo"
                                            :href="app_folder + '/img/<?= $ctrl ?>_photos/' + photo" target="_blank" rel="noopener">
                                            <img :src="getPhoto('', photo, '<?= $ctrl ?>')" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Owner') ?></div>
                                <div class="col-md-9">{{ <?= $rec ?>.user ? <?= $rec ?>.user.user_fullname + ' (' + <?= $rec ?>.user.email + ')' : '-' }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Company') ?></div>
                                <div class="col-md-9">{{ <?= $rec ?>.company ? <?= $rec ?>.company.company_name : '-' }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Category') ?></div>
                                <div class="col-md-9">{{ <?= $rec ?>.category ? <?= $rec ?>.category.category_name : '-' }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Price') ?></div>
                                <div class="col-md-9">
                                    <span v-if="<?= $rec ?>.<?= $f ?>price !== null && <?= $rec ?>.<?= $f ?>price !== ''">{{ <?= $rec ?>.<?= $f ?>price }} {{ (<?= $currencyJs ?>)[<?= $rec ?>.<?= $f ?>currency] }}</span>
                                    <span v-else>-</span>
                                </div>
                            </div>
                            <div class="grid_row row" v-if="<?= $rec ?>.<?= $f ?>videos">
                                <div class="col-md-3 grid_header2"><?= __('Video link') ?></div>
                                <div class="col-md-9"><a :href="<?= $rec ?>.<?= $f ?>videos" target="_blank" rel="noopener noreferrer">{{ <?= $rec ?>.<?= $f ?>videos }}</a></div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Description') ?></div>
                                <div class="col-md-9 listing-text">{{ <?= $rec ?>.<?= $f ?>desc }}</div>
                            </div>
                            <div class="grid_row row" v-if="<?= $rec ?>.<?= $f ?>configs.specs.length">
                                <div class="col-md-3 grid_header2"><?= __('Specifications') ?></div>
                                <div class="col-md-9">
                                    <div v-for="(spec, i) in <?= $rec ?>.<?= $f ?>configs.specs" :key="'view-spec-' + i"><b>{{ spec.name }}:</b> {{ spec.value }}</div>
                                </div>
                            </div>
                            <div class="grid_row row" v-if="<?= $rec ?>.<?= $f ?>configs.features.length">
                                <div class="col-md-3 grid_header2"><?= __('Features') ?></div>
                                <div class="col-md-9">
                                    <div v-for="(feature, i) in <?= $rec ?>.<?= $f ?>configs.features" :key="'view-feature-' + i"><i class="bi bi-check2 text-success"></i> {{ feature }}</div>
                                </div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Created') ?></div>
                                <div class="col-md-9">{{ <?= $rec ?>.stat_created }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Updated') ?></div>
                                <div class="col-md-9">{{ <?= $rec ?>.stat_updated }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Status') ?></div>
                                <div class="col-md-9" v-html="DtSetter('bool2', <?= $rec ?>.rec_state)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
