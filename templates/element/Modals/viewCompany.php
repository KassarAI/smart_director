<div class="modal fade" id="viewCompany_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <i class="bi bi-building"></i>&nbsp;<?= __('View Company') ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>

            <div class="modal-body row">
                <div class="col-md-12">
                    <div class="view_page">
                        <div class="grid">
                            <div class="grid_row row">
                                <h4 class="col-12"><b>{{ rec.company.company_name }}</b></h4>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Template') ?></div>
                                <div class="col-md-9">{{ rec.company.tmplt ? rec.company.tmplt.tmplt_name : '-' }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Category') ?></div>
                                <div class="col-md-9">{{ rec.company.category ? rec.company.category.category_name : '-' }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Email') ?></div>
                                <div class="col-md-9">{{ rec.company.company_email }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Mobile') ?></div>
                                <div class="col-md-9">{{ rec.company.company_mobile }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Phone') ?></div>
                                <div class="col-md-9">{{ rec.company.company_phone }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Location') ?></div>
                                <div class="col-md-9">{{ rec.company.company_country }} {{ rec.company.company_city }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Address') ?></div>
                                <div class="col-md-9">{{ rec.company.company_address }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Description') ?></div>
                                <div class="col-md-9">{{ rec.company.company_desc }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Updated') ?></div>
                                <div class="col-md-9">{{ rec.company.stat_updated }}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?= __('Status') ?></div>
                                <div class="col-md-9" v-html="DtSetter('bool2', rec.company.rec_state)"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
