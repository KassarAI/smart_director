<?php
/**
 * Admin list page shared by the Offers and Demands modules (same table shape, different column prefix).
 *
 * @var \App\View\AppView $this
 * @var string $entity 'offer' | 'demand' (Vue record key and column prefix)
 * @var string $ctrl 'offers' | 'demands' (controller, Vue list key and photo folder)
 * @var array $text labels: list, add, edit, view, search
 * @var array $categories
 * @var array $owners
 * @var array $currencies
 * @var int $maxPhotos
 */
$f = $entity . '_';
$url = '/admin/' . $ctrl;
$listCall = "doGet('{$url}/index?list=1', 'list', '{$ctrl}', null, rec)";
$sortCall = function (string $col) use ($url, $ctrl): string {
    return "sort['{$col}'] = sort['{$col}'] == 'ASC' ? 'DESC' : 'ASC';
            rec.search.col = '{$col}';
            rec.search.direction = sort['{$col}'];
            doGet('{$url}/index/?direction='+sort['{$col}']+'&col={$col}&list=1', 'list', '{$ctrl}');";
};
$currencyJs = h(json_encode($currencies));
$canManage = in_array($authUser['user_role'] ?? '', ['admin.root', 'admin.admin'], true);
?>
<div class="container-fluid py-4" v-init="`
        sort = {};
        rec.search = rec.search || {};
        doGet('<?= $url ?>/index?list=1', 'list', '<?= $ctrl ?>');
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><?= h($text['list']) ?></h3>
            </div>
            <?php if ($canManage) { ?>
            <div class="side_div2 mt-3 mt-md-0">
                <a href="javascript:void(0);" @click="newEntity('<?= $entity ?>')" data-bs-toggle="modal" data-bs-target="#addEditListing_mdl" data-bs-dismiss="modal" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> <span class="hideMob"><?= h($text['add']) ?></span>
                </a>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header d-flex flex-wrap">
                        <div class="d-flex align-items-center flex-grow-1 header-search-container">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?= h($text['search']) ?>"
                                    v-model="rec.search.<?= $f ?>title"
                                    @change="<?= $listCall ?>">
                                <select class="form-select border-start-0 bg-light header-filter-select"
                                    v-model="rec.search.category_id"
                                    @change="<?= $listCall ?>">
                                    <option value=""><?= __('Category') ?></option>
                                    <?php foreach ($categories as $catId => $catName) { ?>
                                        <option value="<?= (int)$catId ?>"><?= h($catName) ?></option>
                                    <?php } ?>
                                </select>
                                <select class="form-select border-start-0 bg-light header-filter-select"
                                    v-model="rec.search.rec_state"
                                    @change="<?= $listCall ?>">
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

                            <?php if ($canManage) { ?>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle shadow-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tools"></i>
                                </button>
                                <div class="dropdown-menu <?= $currlang != 'ar' ? 'dropdown-menu-end' : '' ?> shadow-sm stop-border-0">
                                    <a href="javascript:void(0);" @click="multiHandle('<?= $url ?>/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?= __('Enable Selected') ?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('<?= $url ?>/enable/0')" class="dropdown-item py-2">
                                        <i class="bi bi-x-lg text-warning me-2"></i> <?= __('Disable Selected') ?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" @click="multiHandle('<?= $url ?>/delete')" class="dropdown-item py-2 text-danger">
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
                                <div class="col-sm-1 col column-title" @click="<?= $sortCall('id') ?>">
                                    <label class="mycheckbox" @click="$event.stopPropagation()">
                                        <input type="checkbox" @click="chkAll('.chkb', !selectAll)" v-model="selectAll">
                                        <span></span>
                                    </label>
                                    <?= __('ID') ?>
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'id' && sort['id'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'id' && sort['id'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'id'"></i>
                                </div>

                                <div class="col-sm-4 col column-title" @click="<?= $sortCall($f . 'title') ?>">
                                    <?= __('Title') ?>
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == '<?= $f ?>title' && sort['<?= $f ?>title'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == '<?= $f ?>title' && sort['<?= $f ?>title'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != '<?= $f ?>title'"></i>
                                </div>

                                <div class="col-sm-3 col column-title"><?= __('Owner') ?></div>

                                <div class="col-sm-2 col column-title" @click="<?= $sortCall($f . 'price') ?>">
                                    <?= __('Price') ?>
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == '<?= $f ?>price' && sort['<?= $f ?>price'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == '<?= $f ?>price' && sort['<?= $f ?>price'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != '<?= $f ?>price'"></i>
                                </div>

                                <div class="col-sm-1 col column-title"><?= __('Status') ?></div>
                                <div class="col-sm-1 col column-title hideMob"><?= __('Edit') ?></div>
                            </div>

                            <div class="grid_row row" v-for="itm in lists.<?= $ctrl ?>" :key="'<?= $entity ?>-' + itm.id">
                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span>
                                        <a href="javascript:void(0);" @click="doGet('<?= $url ?>?id='+itm.id, 'rec', '<?= $entity ?>'); openModal('#viewListing_mdl')">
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
                                    <a href="javascript:void(0);" @click="doGet('<?= $url ?>?id='+itm.id, 'rec', '<?= $entity ?>'); openModal('#viewListing_mdl')">
                                        <i class="bi bi-eye"></i> {{ itm.id }}
                                    </a>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Title') ?></div>
                                <div class="col-md-4 col-8">
                                    <div class="listing-cell">
                                        <img class="listing-thumb" :src="getPhoto('', itm.<?= $f ?>photos[0], '<?= $ctrl ?>')" alt="">
                                        <div>
                                            <b>{{ itm.<?= $f ?>title }}</b>
                                            <div class="small text-muted">{{ itm.category ? itm.category.category_name : '-' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Owner') ?></div>
                                <div class="col-md-3 col-8">
                                    {{ itm.user ? itm.user.user_fullname : '-' }}
                                    <div class="small text-muted">{{ itm.company ? itm.company.company_name : '' }}</div>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Price') ?></div>
                                <div class="col-md-2 col-8">
                                    <span v-if="itm.<?= $f ?>price !== null && itm.<?= $f ?>price !== ''">{{ itm.<?= $f ?>price }} {{ (<?= $currencyJs ?>)[itm.<?= $f ?>currency] }}</span>
                                    <span v-else>-</span>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?= __('Status') ?></div>
                                <div class="col-md-1 col-8" v-html="DtSetter('bool', itm.rec_state)"></div>

                                <div class="col-4 hideWeb grid_header"><?= __('Edit') ?></div>
                                <div class="col-md-1 col-8 notwrapped">
                                    <a href="javascript:void(0);" @click="doGet('<?= $url ?>?id='+itm.id, 'rec', '<?= $entity ?>'); openModal('#addEditListing_mdl')" class="badge badge-success">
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

<?php
$modalVars = compact('entity', 'ctrl', 'text', 'categories', 'owners', 'currencies', 'maxPhotos');
echo $this->element('Modals/addEditListing', $modalVars);
echo $this->element('Modals/viewListing', $modalVars);
