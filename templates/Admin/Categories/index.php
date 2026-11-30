<?php
    $pid = !isset($this->request->getParam('pass')[0]) ? null : $this->request->getParam('pass')[0];
?>

<div class="container-fluid py-4" role="main" v-init="`
        sort = {};
        rec.search = rec.search || {};
        doGet('/admin/categories/index/<?=$pid?>?list=1', 'list', 'categories');
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><?=__('Categories List')?></h3>
            </div>
            <div class="side_div2 mt-3 mt-md-0" >
                <a href="javascript:void(0);" @click="
                        newEntity('category');
                        openModal('#addEditCategory_mdl');
                    " class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> <span class="hideMob"><?=__('Add Category')?></span>
                </a>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    
                    <div class="admin-card-header d-flex flex-wrap">
                        <div class="d-flex align-items-center flex-grow-1 header-search-container">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?=__('Search categories...')?>" 
                                    v-model="rec.search.category_name" 
                                    @change="doGet('/admin/categories/index/<?=$pid?>?list=1', 'list', 'categories', null, rec)">

                                <select class="form-select border-start-0 bg-light header-filter-select" 
                                    v-model="rec.search.rec_state" 
                                    @change="doGet('/admin/categories/index/<?=$pid?>?list=1', 'list', 'categories', null, rec)">
                                    <option value=""><?=__('Status')?></option>
                                    <option value="1"><?=__('Active')?></option>
                                    <option value="0"><?=__('Inactive')?></option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex align-items-center header-actions-container">
                            <span class="mx-3 text-muted paging-info-text"> 
                                <?=__('Show').' '.__('from')?> {{ paging.start  }} <?=__('to')?> {{ paging.end }} <?=__('of')?> {{ paging.count }} 
                            </span>
                        
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle shadow-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tools"></i>
                                </button>
                                <div class="dropdown-menu <?= $currlang!='ar' ? 'dropdown-menu-end' : ''?> shadow-sm stop-border-0">
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/categories/delete')" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-trash text-danger me-2"></i> <?=__('Delete Selected')?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/categories/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?=__('Enable Selected')?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/categories/enable/0')" class="dropdown-item py-2">
                                        <i class="bi bi-x-lg text-warning me-2"></i> <?=__('Disable Selected')?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="admin-card-body">
                        <div class="admin-grid">

                            <div class="grid_header row">

                                <div class="col-sm-1 col column-title" @click="
                                    sort['id'] = sort['id'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'id';
                                    rec.search.direction = sort['id'];
                                    doGet('/admin/categories/index/<?=$pid?>/?direction='+sort['id']+'&col=id&list=1', 'list', 'categories');
                                ">
                                    <label class="mycheckbox" @click="$event.stopPropagation()">
                                        <input type="checkbox" @click="chkAll('.chkb', !selectAll)" v-model="selectAll">
                                        <span></span> 
                                    </label> 
                                    <?=__('ID')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'id' && sort['id'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'id' && sort['id'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'id'"></i>
                                </div>
                                
                                <div class="col-sm-5 col column-title" @click="
                                    sort['category_name'] = sort['category_name'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'category_name';
                                    rec.search.direction = sort['category_name'];
                                    doGet('/admin/categories/index/<?=$pid?>/?direction='+sort['category_name']+'&col=category_name&list=1', 'list', 'categories');
                                ">
                                    <?=__('Name')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'category_name' && sort['category_name'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'category_name' && sort['category_name'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'category_name'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['parent_id'] = sort['parent_id'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'parent_id';
                                    rec.search.direction = sort['parent_id'];
                                    doGet('/admin/categories/index/<?=$pid?>/?direction='+sort['parent_id']+'&col=parent_id&list=1', 'list', 'categories');
                                ">
                                    <?=__('Parent')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'parent_id' && sort['parent_id'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'parent_id' && sort['parent_id'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'parent_id'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['rec_state'] = sort['rec_state'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'rec_state';
                                    rec.search.direction = sort['rec_state'];
                                    doGet('/admin/categories/index/<?=$pid?>/?direction='+sort['rec_state']+'&col=rec_state&list=1', 'list', 'categories');
                                ">
                                    <?=__('Status')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'rec_state' && sort['rec_state'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'rec_state' && sort['rec_state'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'rec_state'"></i>
                                </div>

                                <div class="col-sm-2 col column-title hideMob"><span
                                        class="nobr"><?=__('Action')?></span>
                                </div>
                            </div>
                            
                            <div class="grid_row row" v-for="itm in lists.categories">
                                
                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span> {{ itm.id }} <a :href="'<?=$app_folder?>/admin/categories/index/' + itm.id"><i class="bi bi-box-arrow-up-right"></i></a>
                                    </label>
                                </div>
                                <div class="col-4 hideWeb grid_header">
                                    <?=__('ID')?> 
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span>
                                    </label>
                                </div>
                                <div class="col-md-1 col-8 hideWeb">{{ itm.id }}</div>

                                <div class="col-4 hideWeb grid_header"><?=__('Name')?></div>
                                <div class="col-md-5 col-8">
                                    <i class="bi bi-tag"></i> {{ itm.category_name }} 
                                </div>
                                
                                <div class="col-4 hideWeb grid_header"><?=__('Parent')?></div>
                                <div class="col-md-2 col-8">
                                    <a v-if="itm.parent_category" :href="'<?=$app_folder?>/admin/categories/index/' + itm.parent_id">[{{ itm.parent_id }}] {{ itm.parent_category.category_name }}</a>
                                    <span v-else>--</span>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?=__('Status')?></div>
                                <div class="col-md-2 col-8" v-html="DtSetter('bool2', itm.rec_state)"></div>

                                <div class="col-4 hideWeb grid_header"><?=__('Actions')?></div>
                                <div class="col-md-2 col-8 action notwrapped">
                                    <a href="javascript:void(0);" @click=" 
                                        rec.category = itm; 
                                        openModal('#addEditCategory_mdl');
                                        " class="badge badge-success">
                                        <i class="bi bi-pencil"></i> <?=__('Edit')?>
                                    </a>
                                    <a href="javascript:void(0);" @click=" 
                                        newEntity('category'); 
                                        rec.category.parent_id = itm.id; 
                                        rec.category.parent_name = itm.category_name; 
                                        openModal('#addEditCategory_mdl'); " class="badge badge-info">
                                        <i class="bi bi-plus-lg"></i> <?=__('Add Child')?>
                                    </a>
                                </div>
                            </div>

                        </div>
                        <?php echo $this->element('paginator-ng')?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->element('Modals/addEditCategory')?>
