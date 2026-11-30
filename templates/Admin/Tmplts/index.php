<div class="container-fluid py-4" v-init="`
        sort = {};
        rec.search = rec.search || {};
        doGet('/admin/tmplts/index?list=1', 'list', 'tmplts');
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><?= __('Templates List') ?></h3>
            </div>
            <div class="side_div2 mt-3 mt-md-0">
                <a href="javascript:void(0);" @click="newEntity('tmplt')" data-bs-toggle="modal" data-bs-target="#addEditTmplt_mdl" data-bs-dismiss="modal" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> <span class="hideMob"><?= __('Add Template') ?></span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header d-flex flex-wrap">
                        <div class="d-flex align-items-center flex-grow-1 header-search-container">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?= __('Search templates...') ?>"
                                    v-model="rec.search.tmplt_name"
                                    @change="doGet('/admin/tmplts/index?list=1', 'list', 'tmplts', null, rec)">
                                <select class="form-select border-start-0 bg-light header-filter-select"
                                    v-model="rec.search.rec_state"
                                    @change="doGet('/admin/tmplts/index?list=1', 'list', 'tmplts', null, rec)">
                                    <option value=""><?= __('Status') ?></option>
                                    <option value="1"><?= __('Active') ?></option>
                                    <option value="0"><?= __('Inactive') ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex align-items-center header-actions-container">
                            <span class="mx-3 text-muted paging-info-text">
                                <?= __('Show') . ' ' . __('from') ?> {{ paging.start }} <?= __('to') ?> {{ paging.end }} <?= __('of') ?> {{ paging.count }}
                            </span>

                            <?php if (in_array($authUser['user_role'], ['admin.root', 'admin.admin'])) { ?>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle shadow-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tools"></i>
                                </button>
                                <div class="dropdown-menu <?= $currlang != 'ar' ? 'dropdown-menu-end' : '' ?> shadow-sm stop-border-0">
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/tmplts/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?= __('Enable Selected') ?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/tmplts/enable/0')" class="dropdown-item py-2">
                                        <i class="bi bi-x-lg text-warning me-2"></i> <?= __('Disable Selected') ?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/tmplts/delete')" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-trash text-danger me-2"></i> <?= __('Delete Selected') ?>
                                    </a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="admin-card-body">
                        <div class="admin-grid">
                            <div class="grid_header row">
                                <div class="col-sm-1 col column-title" @click="
                                    sort['id'] = sort['id'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'id';
                                    rec.search.direction = sort['id'];
                                    doGet('/admin/tmplts/index/?direction='+sort['id']+'&col=id&list=1', 'list', 'tmplts');
                                ">
                                    <label class="mycheckbox" @click="$event.stopPropagation()">
                                        <input type="checkbox" @click="chkAll('.chkb', !selectAll)" v-model="selectAll">
                                        <span></span>
                                    </label>
                                    <?= __('ID') ?>
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'id' && sort['id'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'id' && sort['id'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'id'"></i>
                                </div>

                                <div class="col-sm-4 col column-title" @click="
                                    sort['tmplt_name'] = sort['tmplt_name'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'tmplt_name';
                                    rec.search.direction = sort['tmplt_name'];
                                    doGet('/admin/tmplts/index/?direction='+sort['tmplt_name']+'&col=tmplt_name&list=1', 'list', 'tmplts');
                                ">
                                    <?= __('Template') ?>
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'tmplt_name' && sort['tmplt_name'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'tmplt_name' && sort['tmplt_name'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'tmplt_name'"></i>
                                </div>

                                <div class="col-sm-4 col column-title"><?= __('Preview') ?></div>
                                <div class="col-sm-2 col column-title"><?= __('Status') ?></div>
                                <div class="col-sm-1 col column-title hideMob"><?= __('Edit') ?></div>
                            </div>

                            <div class="grid_row row" v-for="itm in lists.tmplts">
                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span>
                                        <a href="javascript:void(0);" @click="doGet('/admin/tmplts?id='+itm.id, 'rec', 'tmplt'); openModal('#viewTmplt_mdl')">
                                            <i class="bi bi-eye"></i> {{ itm.id }}
                                        </a>
                                    </label>
                                </div>

                                <div class="col-4 hideWeb grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span>
                                    </label>
                                    <?= __('ID') ?>
                                </div>
                                <div class="col-md-1 col-8 notwrapped hideWeb">
                                    <a href="javascript:void(0);" @click="doGet('/admin/tmplts?id='+itm.id, 'rec', 'tmplt'); openModal('#viewTmplt_mdl')">
                                        <i class="bi bi-eye"></i> {{ itm.id }}
                                    </a>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Template') ?></div>
                                <div class="col-md-4 col-8"><b>{{ itm.tmplt_name }}</b></div>

                                <div class="col-4 hideWeb grid_header"><?= __('Preview') ?></div>
                                <div class="col-md-4 col-8">
                                    <img
                                        class="thumb-md"
                                        :src="'<?= $app_folder ?>/img/tmplts_photos/thumb/' + itm.tmplt_photo || 'no-image.png'" >
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Status') ?></div>
                                <div class="col-md-2 col-8" v-html="DtSetter('bool', itm.rec_state)"></div>

                                <div class="col-4 hideWeb grid_header"><?= __('Edit') ?></div>
                                <div class="col-md-1 col-8 notwrapped">
                                    <a href="javascript:void(0);" @click="doGet('/admin/tmplts?id='+itm.id, 'rec', 'tmplt'); openModal('#addEditTmplt_mdl')" class="badge badge-success">
                                        <i class="bi bi-pencil"></i> <?= __('Edit') ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php echo $this->element('paginator-ng') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->element('Modals/addEditTmplt') ?>
<?php echo $this->element('Modals/viewTmplt') ?>
