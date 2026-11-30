<?php 
$searchKey = $this->request->getQuery('search.config_key', '');
?>
<div class="container-fluid py-4" role="main" v-init="`
        sort = {};
        rec.search = rec.search || {};
        rec.search.config_key = '<?= h($searchKey) ?>';
        doGet('/admin/configs/index?list=1', 'list', 'configs', null, rec);
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><?=__('Configs List')?></h3>
            </div>
            <!-- <div class="side_div2 mt-3 mt-md-0" >
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#addEditConfig_mdl" data-bs-dismiss="modal" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> <span class="hideMob"><?=__('search')?></span>
                </a>
            </div> -->
        </div>

        <div class="clearfix"></div>

        
        <div class="row">
            <div class="col-12">
                <div class="admin-card">

                    <div class="admin-card-header d-flex flex-wrap">
                        <div class="d-flex align-items-center  flex-grow-1 header-search-container">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?=__('Search configs...')?>" 
                                    v-model="rec.search.config_key" 
                                    
                                    @change="doGet('/admin/configs/index?list=1', 'list', 'configs', null, rec)">
                            </div>
                        </div>
                        <div class="d-flex align-items-center header-actions-container">
                            <span class="mx-3 text-muted paging-info-text"> 
                                <?=__('Show').' '.__('from')?> {{ paging.start  }} <?=__('to')?> {{ paging.end }} <?=__('of')?> {{ paging.count }} 
                            </span>
                        
                            <?php if(in_array($authUser['user_role'], ['admin.root'])){?>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle shadow-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tools"></i>
                                </button>
                                <div class="dropdown-menu <?= $currlang!='ar' ? 'dropdown-menu-end' : ''?> shadow-sm stop-border-0">
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/configs/delete')" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-trash text-danger me-2"></i> <?=__('Delete Selected')?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/configs/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?=__('Enable Selected')?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/configs/enable/0')" class="dropdown-item py-2">
                                        <i class="bi bi-x-lg text-warning me-2"></i> <?=__('Disable Selected')?>
                                    </a>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                    </div>

                    <div class="admin-card-body">

                        <div class="admin-grid">

                            <div class="grid_header row">

                                <?php if(in_array($authUser['user_role'], ['admin.root', 'admin.admin', 'admin.supervisor'])){?>
                                <div class="col-sm-1 col column-title" @click="
                                    sort['id'] = sort['id'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'id';
                                    rec.search.direction = sort['id'];
                                    doGet('/admin/configs/index/?direction='+sort['id']+'&col=id&list=1', 'list', 'configs');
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
                                <?php }?>
                                
                                <div class="col-sm-3 col column-title" @click="
                                    sort['config_key'] = sort['config_key'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'config_key';
                                    rec.search.direction = sort['config_key'];
                                    doGet('/admin/configs/index/?direction='+sort['config_key']+'&col=config_key&list=1', 'list', 'configs');
                                ">
                                    <?=__('Key')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'config_key' && sort['config_key'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'config_key' && sort['config_key'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'config_key'"></i>
                                </div>

                                <div class="col-sm-5 col column-title" @click="
                                    sort['config_value'] = sort['config_value'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'config_value';
                                    rec.search.direction = sort['config_value'];
                                    doGet('/admin/configs/index/?direction='+sort['config_value']+'&col=config_value&list=1', 'list', 'configs');
                                ">
                                    <?=__('Value')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'config_value' && sort['config_value'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'config_value' && sort['config_value'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'config_value'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['stat_updated'] = sort['stat_updated'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'stat_updated';
                                    rec.search.direction = sort['stat_updated'];
                                    doGet('/admin/configs/index/?direction='+sort['stat_updated']+'&col=stat_updated&list=1', 'list', 'configs');
                                ">
                                    <?=__('Updated')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'stat_updated' && sort['stat_updated'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'stat_updated' && sort['stat_updated'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'stat_updated'"></i>
                                </div>

                                <div class="col-sm-1 col column-title hideMob">
                                    <?=__('Edit')?> 
                                </div>
                            </div>
                            
                            <div class="grid_row row" v-for="itm in lists.configs">

                                <?php if(in_array($authUser['user_role'], ['admin.root', 'admin.admin', 'admin.supervisor'])){?>
                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span> 
                                        <a href="javascript:void(0);" @click="doGet('/admin/configs?id='+itm.id, 'rec', 'config'); openModal('#viewConfig_mdl')">
                                            <i class="bi bi-eye"></i> {{ itm.id }} 
                                        </a>
                                    </label>
                                </div>

                                <div class="col-4 hideWeb grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span>
                                    </label>
                                    <?=__('ID')?> 
                                </div>
                                
                                <div class="col-md-1 col-8 notwrapped hideWeb"> 
                                    <a href="javascript:void(0);" @click="doGet('/admin/configs?id='+itm.id, 'rec', 'config'); openModal('#viewConfig_mdl')">
                                        <i class="bi bi-eye"></i> {{ itm.id }} 
                                    </a>
                                </div>
                                <?php }?>

                                <div class="col-4 hideWeb grid_header"><?=__('Key')?></div>
                                <div class="col-md-3 col-8">{{ itm.config_key }}</div>

                                <div class="col-4 hideWeb grid_header"><?=__('Value')?></div>
                                <div class="col-md-5 col-8">{{ itm.config_value }}</div>

                                <div class="col-4 hideWeb grid_header"><?=__('Updated')?></div>
                                <div class="col-md-2 col-8">{{ itm.stat_updated }} </div>

                                <div class="col-4 hideWeb grid_header"><?=__('Edit')?></div>
                                <div class="col-md-1 col-8 notwrapped">
                                    <a href="javascript:void(0);" @click="rec.config = itm; openModal('#addEditConfig_mdl')" class="badge badge-success">
                                        <i class="bi bi-pencil"></i> <?=__('Edit')?>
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
<?php echo $this->element('Modals/addEditConfig')?>
