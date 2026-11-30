<div class="modal fade" id="viewTmplt_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <i class="bi bi-layout-text-window"></i>&nbsp;<?= __('View Template') ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>

            <div class="modal-body row">
                <div class="col-md-12">
                    <div class="view_page">
                        <div class="grid">
                            <div class="grid_row row">
                                <h4 class="col-12"><b>{{ rec.tmplt.tmplt_name }}</b></h4>
                            </div>
                            <div class="grid_row row" v-if="rec.tmplt.tmplt_code">
                                <div class="col-md-3 grid_header2"><?= __('Code') ?></div>
                                <div class="col-md-9 tmplt-rendered-code" v-html="sanitizeHtml(rec.tmplt.tmplt_code)"></div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Photo') ?></div>
                                <div class="col-md-9">
                                    <img
                                        :src="rec.tmplt.tmplt_photo ? '<?= $app_folder ?>/img/tmplts_photos/thumb/' + rec.tmplt.tmplt_photo : '<?= $app_folder ?>/img/no-image.png'"
                                        alt="">
                                </div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Created') ?></div>
                                <div class="col-md-9">{{ rec.tmplt.stat_created }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Status') ?></div>
                                <div class="col-md-9" v-html="DtSetter('bool2', rec.tmplt.rec_state)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
