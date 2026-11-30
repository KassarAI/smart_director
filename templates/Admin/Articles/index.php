<?php 
    $from = $this->request->getQuery('from');
    $to = $this->request->getQuery('to');
    $k = $this->request->getQuery('k');
    $col = $this->request->getQuery('col');
    $method = $this->request->getQuery('method');
?>
<div class="container-fluid py-4" role="main" v-init="`
        sort = {};
        rec.search = rec.search || {};
        doGet('/admin/articles/index?list=1', 'list', 'articles');
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><?=__('Articles List')?></h3>
            </div>
            <div class="side_div2 mt-3 mt-md-0" >
                <a href="<?=$app_folder?>/<?=$currlang?>/admin/articles/save" class="btn btn-primary px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> <span class="hideMob"><?=__('Add Article')?></span>
                </a>
            </div>
        </div>

        <div class="clearfix"></div>

        
        <div class="row">
            <div class="col-12">
                <div class="admin-card">
                    <div class="admin-card-header d-flex flex-wrap">
                        <div class="d-flex align-items-center  flex-grow-1 header-search-container">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?=__('Search articles...')?>" 
                                    v-model="rec.search.article_title" 
                                    
                                    @change="doGet('/admin/articles/index?list=1', 'list', 'articles', null, rec)">
                                
                                <select class="form-select border-start-0 border-end-0 bg-light header-filter-select" 
                                    v-model="rec.search.category_id" 
                                    @change="doGet('/admin/articles/index?list=1', 'list', 'articles', null, rec)">
                                    <option value=""><?=__('Category')?></option>
                                    <option v-for="(v, k) in DtSetter('ArticlesCategories', 'list')" :key="'article-category-' + k" :value="k">{{ v }}</option>
                                </select>

                                <select class="form-select border-start-0 bg-light header-filter-select" 
                                    v-model="rec.search.rec_state" 
                                    @change="doGet('/admin/articles/index?list=1', 'list', 'articles', null, rec)">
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
                        
                            <?php if(in_array($authUser['user_role'], ['admin.root', 'admin.admin', 'admin.editor'])){?>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle shadow-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-tools"></i>
                                </button>
                                <div class="dropdown-menu <?= $currlang!='ar' ? 'dropdown-menu-end' : ''?> shadow-sm stop-border-0">
                                    <?php if(in_array($authUser['user_role'], ['admin.root', 'admin.admin'])){?>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/articles/delete')" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-trash text-danger me-2"></i> <?=__('Delete Selected')?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <?php }?>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/articles/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?=__('Enable Selected')?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/articles/enable/0')" class="dropdown-item py-2">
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

                                <?php if(in_array($authUser['user_role'], ['admin.root', 'admin.admin'])){?>
                                <div class="col-sm-1 col column-title" @click="
                                    sort['id'] = sort['id'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'id';
                                    rec.search.direction = sort['id'];
                                    doGet('/admin/articles/index/?direction='+sort['id']+'&col=id&list=1', 'list', 'articles');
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
                                    sort['article_title'] = sort['article_title'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'article_title';
                                    rec.search.direction = sort['article_title'];
                                    doGet('/admin/articles/index/?direction='+sort['article_title']+'&col=article_title&list=1', 'list', 'articles');
                                ">
                                    <?=__('Title')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'article_title' && sort['article_title'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'article_title' && sort['article_title'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'article_title'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['category_id'] = sort['category_id'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'category_id';
                                    rec.search.direction = sort['category_id'];
                                    doGet('/admin/articles/index/?direction='+sort['category_id']+'&col=category_id&list=1', 'list', 'articles');
                                ">
                                    <?=__('Category')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'category_id' && sort['category_id'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'category_id' && sort['category_id'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'category_id'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['stat_views'] = sort['stat_views'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'stat_views';
                                    rec.search.direction = sort['stat_views'];
                                    doGet('/admin/articles/index/?direction='+sort['stat_views']+'&col=stat_views&list=1', 'list', 'articles');
                                ">
                                    <?=__('Views')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'stat_views' && sort['stat_views'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'stat_views' && sort['stat_views'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'stat_views'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['rec_state'] = sort['rec_state'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'rec_state';
                                    rec.search.direction = sort['rec_state'];
                                    doGet('/admin/articles/index/?direction='+sort['rec_state']+'&col=rec_state&list=1', 'list', 'articles');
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
                            
                            <div class="grid_row row" v-for="itm in lists.articles">

                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span> {{ itm.id }}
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

                                <div class="col-4 hideWeb grid_header"><?=__('Title')?></div>
                                <div class="col-md-3 col-8">
                                    <div>{{ itm.article_title }}</div>
                                    <i class="grayText">{{ itm.stat_created }}</i>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?=__('Category')?></div>
                                <div class="col-md-2 col-8">{{ DtSetter('ArticlesCategories', itm.category_id) }}</div>

                                <div class="col-4 hideWeb grid_header"><?=__('Views')?></div>
                                <div class="col-md-2 col-8">{{ itm.stat_views }}</div>

                                <div class="col-4 hideWeb grid_header"><?=__('Status')?></div>
                                <div class="col-md-2 col-8">{{ DtSetter('bool', itm.rec_state) }}</div>

                                <div class="col-4 hideWeb grid_header"><?=__('Actions')?></div>
                                <div class="col-md-2 col-8 md">
                                    <a :href="'<?=$app_folder.'/'.$currlang?>/admin/articles/view/' + itm.id" class="inline-btn">
                                        <i class="bi bi-eye"></i> <?=__('View')?>
                                    </a> &nbsp; 
                                    <a :href="'<?=$app_folder.'/'.$currlang?>/admin/articles/save/' + itm.id" class="inline-btn">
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
<?php //echo $this->element('Modals/search')?>
