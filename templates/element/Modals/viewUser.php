<div class="modal fade" id="viewUser_mdl" tabindex="-1" role="dialog" aria-hidden="true">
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
                                    #{{rec.user.id}}-{{rec.user.user_fullname}}
                                </h4>
                            </div>
                            
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('email')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.email}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Role')?></div>
                                <div class="col-md-9 notwrapped">
                                    {{DtSetter( 'roles', rec.user.user_role )}}
                                </div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Configs')?></div>
                                <div class="col-md-9 notwrapped">
                                    <div> <i class="bi bi-phone w20px"></i> {{rec.user.user_configs.mobile}} </div>
                                    <div> <i class="bi bi-geo-alt w20px"></i> {{rec.user.user_configs.address}} </div>
                                    <div> <i class="bi bi-chat-left-text w20px"></i> {{rec.user.user_configs.whatsapp_message}} </div>
                                    <div> <i class="bi bi-type-h1 w20px"></i> {{rec.user.user_configs.caption}} </div>
                                    <div> <i class="bi bi-arrows-vertical w20px"></i> {{rec.user.user_configs.width}} </div>
                                    <div> <i class="bi bi-arrows w20px"></i> {{rec.user.user_configs.height}} </div>
                                    <div> <i class="bi bi-file-text w20px"></i> {{rec.user.user_configs.mime_type}} </div>
                                </div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Domains')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.user_domains}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('WhatsApp')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.user_whatsapp}}</div>
                            </div>
                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Token')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.user_token}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Remote Token')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.user_remote_token}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Last Login')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.stat_lastlogin}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Created')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.stat_created}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Logins')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.stat_logins}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('IP Address')?></div>
                                <div class="col-md-9 notwrapped">{{rec.user.stat_ip}}</div>
                            </div>

                            <div class="grid_row row">
                                <div class="col-md-3 grid_header2"><?=__('Status')?></div>
                                <div class="col-md-9 notwrapped" v-html="DtSetter( 'bool2', rec.user.rec_state )"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
