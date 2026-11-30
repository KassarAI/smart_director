<div class="modal fade" id="viewLog_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-bs-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">
                    <?= __('View') ?>
                </h4>
            </div>

            <div class="modal-body row">
                <div class="col-md-12 col-sm-12">
                    <div class="view_page">
                        <div class="grid">

                            <div class="grid_row row">
                                <h4 class="col-12">
                                    <b><?=__('User')?>: </b>{{rec.log.user.user_fullname}}
                                </h4>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('URL')?></div>
                                <div class="col-md-9 notwrapped">
                                    <b><?=__('Section')?>:</b> {{rec.log.log_url[5]}} / 
                                    <b><?=__('Action')?>:</b> 
                                    <span :class="'badge bg-' + (actionsClr[rec.log.log_url[6]] || 'secondary')">{{DtSetter( 'actionsName', rec.log.log_url[6] )}}</span> / 
                                    <b><?=__('ID')?>:</b> {{rec.log.log_url[7]}}
                                </div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Log Changes')?></div>
                                <div class="col-md-9 notwrapped">
                                    
                                    <div v-if="rec.log.log_changes.length > 1">

                                        <h5 class="badge badge-info"><?=__('Before')?></h5>
                                        <div v-for="(v, k) in rec.log.log_changes[1]">
                                            <b>{{k}}</b>: {{v}}
                                        </div>

                                        <h5 class="badge badge-warning"><?=__('After')?></h5>
                                        <div v-for="(v, k) in rec.log.log_changes[0]">
                                            <b>{{k}}</b>: {{v}}
                                        </div>
                                    </div>
                                    
                                    <div v-if="rec.log.log_changes.length < 2">
                                        <div v-for="(v, k) in rec.log.log_changes[0]">
                                            <b>{{k}}</b>: {{v}}
                                        </div>
                                    </div>

                                </div>
                            </div>
                            
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Created')?></div>
                                <div class="col-md-9 notwrapped">{{rec.log.stat_created}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Status')?></div>
                                <div class="col-md-9 notwrapped" v-html="DtSetter( 'bool2', rec.log.rec_state )"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
