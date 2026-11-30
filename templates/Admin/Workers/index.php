<div class="container-fluid py-4" v-init="`
        sort = {};
        rec.search = rec.search || {};
        doGet('/admin/workers/index?list=1', 'list', 'workers');
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><i class="bi bi-person-badge text-primary me-2"></i><?= __('Workers & Talents Management') ?></h3>
                <span class="text-muted small"><?= __('Manage workers, profile information, and structured CVs') ?></span>
            </div>
            <div class="side_div2 mt-3 mt-md-0">
                <a href="javascript:void(0);" @click="newEntity('worker')" data-bs-toggle="modal" data-bs-target="#addEditWorker_mdl" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-person-plus me-1"></i> <span class="hideMob"><?= __('Add Worker') ?></span>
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
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?= __('Search by worker name, role, email...') ?>"
                                    v-model="rec.search.worker_name"
                                    @change="doGet('/admin/workers/index?list=1', 'list', 'workers', null, rec)">
                                <select class="form-select border-start-0 bg-light header-filter-select"
                                    v-model="rec.search.rec_state"
                                    @change="doGet('/admin/workers/index?list=1', 'list', 'workers', null, rec)">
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
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/workers/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?= __('Enable Selected') ?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/workers/enable/0')" class="dropdown-item py-2">
                                        <i class="bi bi-x-lg text-warning me-2"></i> <?= __('Disable Selected') ?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/workers/delete')" class="dropdown-item py-2 text-danger">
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
                                    doGet('/admin/workers/index/?direction='+sort['id']+'&col=id&list=1', 'list', 'workers');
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

                                <div class="col-sm-3 col column-title" @click="
                                    sort['worker_name'] = sort['worker_name'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'worker_name';
                                    rec.search.direction = sort['worker_name'];
                                    doGet('/admin/workers/index/?direction='+sort['worker_name']+'&col=worker_name&list=1', 'list', 'workers');
                                ">
                                    <?= __('Worker') ?>
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'worker_name' && sort['worker_name'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'worker_name' && sort['worker_name'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'worker_name'"></i>
                                </div>

                                <div class="col-sm-2 col column-title"><?= __('Category') ?></div>
                                <div class="col-sm-2 col column-title"><?= __('Contact') ?></div>
                                <div class="col-sm-2 col column-title"><?= __('CV Status') ?></div>
                                <div class="col-sm-1 col column-title"><?= __('Status') ?></div>
                                <div class="col-sm-1 col column-title hideMob text-end"><?= __('Actions') ?></div>
                            </div>

                            <div class="grid_row row" v-for="itm in lists.workers" :key="itm.id">
                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span>
                                        <a href="javascript:void(0);" @click="doGet('/admin/workers?id='+itm.id, 'rec', 'worker'); openModal('#viewWorker_mdl')">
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
                                    <a href="javascript:void(0);" @click="doGet('/admin/workers?id='+itm.id, 'rec', 'worker'); openModal('#viewWorker_mdl')">
                                        <i class="bi bi-eye"></i> {{ itm.id }}
                                    </a>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Worker') ?></div>
                                <div class="col-md-3 col-8">
                                    <div class="d-flex align-items-center gap-2">
                                        <img v-if="itm.worker_photo" :src="itm.worker_photo" class="rounded-circle" style="width:34px;height:34px;object-fit:cover;">
                                        <div v-else class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:34px;height:34px;font-size:13px;">
                                            {{ itm.worker_name ? itm.worker_name.substring(0, 1).toUpperCase() : 'W' }}
                                        </div>
                                        <div>
                                            <b class="d-block">{{ itm.worker_name }}</b>
                                            <span class="small text-muted text-truncate d-inline-block" style="max-width:180px;">{{ itm.worker_shortdesc || '-' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Category') ?></div>
                                <div class="col-md-2 col-8">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-tag text-primary me-1"></i>
                                        {{ itm.category ? itm.category.category_name : '<?= __('Unassigned') ?>' }}
                                    </span>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Contact') ?></div>
                                <div class="col-md-2 col-8">
                                    <div class="small"><i class="bi bi-envelope text-muted me-1"></i> {{ itm.worker_email || '-' }}</div>
                                    <div class="small"><i class="bi bi-phone text-muted me-1"></i> {{ itm.worker_mobile || '-' }}</div>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('CV Status') ?></div>
                                <div class="col-md-2 col-8">
                                    <span v-if="itm.worker_cv && Object.keys(itm.worker_cv).length > 0" class="badge bg-info-subtle text-info border border-info-subtle">
                                        <i class="bi bi-file-earmark-check me-1"></i> <?= __('Structured CV') ?> ({{ Object.keys(itm.worker_cv).length }})
                                    </span>
                                    <span v-else class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                        <i class="bi bi-exclamation-circle me-1"></i> <?= __('Pending CV') ?>
                                    </span>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Status') ?></div>
                                <div class="col-md-1 col-8" v-html="DtSetter('bool', itm.rec_state)"></div>

                                <div class="col-4 hideWeb grid_header"><?= __('Actions') ?></div>
                                <div class="col-md-1 col-8 notwrapped text-end">
                                    <a href="javascript:void(0);" @click="doGet('/admin/workers?id='+itm.id, 'rec', 'worker'); openModal('#viewWorker_mdl')" class="badge bg-secondary me-1" title="<?= __('View CV') ?>">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="javascript:void(0);" @click="doGet('/admin/workers?id='+itm.id, 'rec', 'worker'); openModal('#addEditWorker_mdl')" class="badge badge-success" title="<?= __('Edit Worker') ?>">
                                        <i class="bi bi-pencil"></i> <?= __('Edit') ?>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div v-if="lists.workers && lists.workers.length === 0" class="text-center py-5 text-muted">
                            <i class="bi bi-people display-4 text-secondary mb-3 d-block"></i>
                            <h5><?= __('No workers found') ?></h5>
                            <p class="text-muted"><?= __('Start by clicking "Add Worker" to build your talent directory.') ?></p>
                        </div>

                        <?php echo $this->element('paginator-ng') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->element('Modals/addEditWorker', ['categories' => $categories, 'tmplts' => $tmplts, 'allTmplts' => $allTmplts ?? [], 'defaultCv' => $defaultCv]) ?>
<?php echo $this->element('Modals/viewWorker') ?>
