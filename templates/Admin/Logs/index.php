
<div class="container-fluid py-4" role="main" v-init="`
        sort = {};
        rec.search = rec.search || {};
        doGet('/admin/logs/index?list=1', 'list', 'logs');
    `">
    <div class="">
        <div class="page-title d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div class="side_div1">
                <h3 class="mb-0 fw-bold"><?=__('Logs List')?></h3>
            </div>
            <div class="side_div2 mt-3 mt-md-0" >
            </div>
        </div>

        <div class="clearfix"></div>

        
        <div class="row">
            <div class="col-12">
                <div class="admin-card">

                <!-- <iframe src="https://drive.google.com/file/d/1PN3DgVrwYfiqXAvLG_Q1C7EONaWMMci3/preview" width="640" height="480" allow="autoplay"></iframe> -->

                    <div class="admin-card-header d-flex flex-wrap">
                        <div class="d-flex align-items-center  flex-grow-1 header-search-container">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="<?=__('Search logs...')?>" 
                                    v-model="rec.search.log_url" 
                                    
                                    @change="doGet('/admin/logs/index?list=1', 'list', 'logs', null, rec)">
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
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/logs/delete')" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-trash text-danger me-2"></i> <?=__('Delete Selected')?>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/logs/enable/1')" class="dropdown-item py-2">
                                        <i class="bi bi-check-lg text-success me-2"></i> <?=__('Enable Selected')?>
                                    </a>
                                    <a href="javascript:void(0);" @click="multiHandle('/admin/logs/enable/0')" class="dropdown-item py-2">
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
                                    doGet('/admin/logs/index/?direction='+sort['id']+'&col=id&list=1', 'list', 'logs');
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
                                
                                <div class="col-sm-2 col column-title" @click="
                                    sort['user_fullname'] = sort['user_fullname'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'user_fullname';
                                    rec.search.direction = sort['user_fullname'];
                                    doGet('/admin/logs/index/?direction='+sort['user_fullname']+'&col=user_fullname&list=1', 'list', 'logs');
                                ">
                                    <?=__('Full Name')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'user_fullname' && sort['user_fullname'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'user_fullname' && sort['user_fullname'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'user_fullname'"></i>
                                </div>
                                
                                <div class="col-sm-7 col column-title" @click="
                                    sort['log_url'] = sort['log_url'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'log_url';
                                    rec.search.direction = sort['log_url'];
                                    doGet('/admin/logs/index/?direction='+sort['log_url']+'&col=log_url&list=1', 'list', 'logs');
                                ">
                                    <?=__('URL')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'log_url' && sort['log_url'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'log_url' && sort['log_url'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'log_url'"></i>
                                </div>

                                <div class="col-sm-2 col column-title" @click="
                                    sort['stat_created'] = sort['stat_created'] == 'ASC' ? 'DESC' : 'ASC';
                                    rec.search.col = 'stat_created';
                                    rec.search.direction = sort['stat_created'];
                                    doGet('/admin/logs/index/?direction='+sort['stat_created']+'&col=stat_created&list=1', 'list', 'logs');
                                ">
                                    <?=__('Created')?> 
                                    <i class="bi bi-sort-down text-primary ms-1" v-show="rec.search.col == 'stat_created' && sort['stat_created'] == 'ASC'"></i>
                                    <i class="bi bi-sort-up text-primary ms-1" v-show="rec.search.col == 'stat_created' && sort['stat_created'] == 'DESC'"></i>
                                    <i class="bi bi-arrow-down-up text-muted ms-1" v-show="rec.search.col != 'stat_created'"></i>
                                </div>

                            </div>
                            
                            <div class="grid_row row" v-for="itm in lists.logs">

                                <?php if(in_array($authUser['user_role'], ['admin.root', 'admin.admin', 'admin.supervisor'])){?>
                                <div class="col-sm-1 hideMobSm grid_header">
                                    <label class="mycheckbox chkb">
                                        <input type="checkbox" v-model="selected[itm.id]" :value="itm.id">
                                        <span></span> 
                                        <a href="javascript:void(0);" @click="doGet('/admin/logs?id='+itm.id, 'rec', 'log'); openModal('#viewLog_mdl')">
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
                                    <a href="javascript:void(0);" @click="doGet('/admin/logs?id='+itm.id, 'rec', 'log'); openModal('#viewLog_mdl')">
                                        <i class="bi bi-eye"></i> {{ itm.id }} 
                                    </a>
                                </div>
                                <?php }?>

                                <div class="col-4 hideWeb grid_header"><?=__('Full Name')?></div>
                                <div class="col-md-2 col-8">
                                    {{ itm.user.user_fullname }} 
                                </div>
                                
                                <div class="col-4 hideWeb grid_header"><?=__('URL')?></div>
                                <div class="col-md-7 col-8">
                                    <span>{{ itm.log_url[5] }}</span>/
                                    <span :class="'badge bg-' + (actionsClr[itm.log_url[6]] || 'secondary')"> {{ DtSetter('actionsName',  itm.log_url[6]) }} </span>/
                                    <span>{{ itm.log_url[7] }}</span>
                                </div>

                                <div class="col-4 hideWeb grid_header"><?=__('Created')?></div>
                                <div class="col-md-2 col-8">{{ itm.stat_created }} </div>
                            </div>

                        </div>

                        <?Php /*?>
                        <div class="table-responsive">
                            <table class="table jambo_table bulk_action">
                                <thead>
                                    <tr class="headings">

                                        <?php if(in_array($authUser['user_role'], ['admin.root'])){?>
                                        <th>
                                            <label class="mycheckbox">
                                                <input type="checkbox" @click="chkAll('.chkb', !selectAll)" v-model="selectAll">
                                                <span></span>
                                            </label>
                                        </th>
                                        <th class="column-title">
                                            <?=$this->element('colActions', ['url'=>'logs/index/', 'col'=>'id'])?>
                                            <?=__('ID')?> </th>
                                        <?php }?>

                                        <th class="column-title">
                                            <?=$this->element('colActions', ['url'=>'logs/index/', 'col'=>'user_fullname', 'search'=>'user_fullname'])?> 
                                            <?=__('Full Name')?> </th>

                                        <th class="column-title"> <?=__('URL')?> </th>

                                        <th class="column-title">
                                            <?=$this->element('colActions', ['url'=>'logs/index/', 'col'=>'stat_created'])?> 
                                            <?=__('Created')?> </th>

                                        <th class="column-title no-link last"><span
                                                class="nobr"><?=__('Action')?></span>
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="itm in lists.logs">

                                        <?php if(in_array($authUser['user_role'], ['admin.root'])){?>
                                        <td class="">
                                            <label class="mycheckbox chkb">
                                                <input type="checkbox" v-model="selected[itm.id]" 
                                                    :value="itm.id">
                                                <span></span>
                                            </label>
                                        </td>
                                        <td class=" ">{{ itm.id }}</td>
                                        <?php }?>

                                        <td class=" ">
                                            {{ itm.user.user_fullname }} 
                                        </td>
                                        <td class=" ">
                                            <span>{{ itm.log_url[5] }}</span>/
                                            <span :class="'badge bg-' + (actionsClr[itm.log_url[6]] || 'secondary')"> {{ DtSetter('actionsName',  itm.log_url[6]) }} </span>/
                                            <span>{{ itm.log_url[7] }}</span>
                                        </td>
                                        <td class=" " >{{ itm.stat_created }} </td>
                                        <td class=" last ">
                                            <a :href="'<?=$app_folder.'/'.$currlang?>/admin/logs/view/' + itm.id">
                                                <i class="bi bi-eye"></i> <?=__('View')?>
                                            </a> &nbsp;
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <?php */?>

                        <?php echo $this->element('paginator-ng')?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo $this->element('Modals/viewLog')?>
