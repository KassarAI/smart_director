<div class="container-fluid py-4" v-init="`doGet('/admin/users/dashboard', 'rec', 'dashboard')`">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?= __('Dashboard') ?></h1>
            <p><?= __('Quick overview of your system and modules.') ?></p>
        </div>
        <div>
            <a href="<?= $app_folder ?>/dashboard" class="btn btn-outline-primary">
                <i class="bi bi-person-workspace me-1"></i> <?= __('My Account Workspace') ?>
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/users" class="dash-stat-card dash-accent-danger">
                <div class="dash-stat-icon"><i class="bi bi-people"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Users') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_active_users')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span class="ds-active"><?= __('Active') ?></span>
                        <span class="ds-inactive">{{dashNumber('total_inactive_users')}} <?= __('Inactive') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/companies" class="dash-stat-card dash-accent-cyan">
                <div class="dash-stat-icon"><i class="bi bi-building"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Companies') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_active_companies')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span class="ds-active"><?= __('Active') ?></span>
                        <span class="ds-inactive">{{dashNumber('total_inactive_companies')}} <?= __('Inactive') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/tmplts" class="dash-stat-card dash-accent-teal">
                <div class="dash-stat-icon"><i class="bi bi-layout-text-window"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Templates') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_active_tmplts')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span class="ds-active"><?= __('Active') ?></span>
                        <span class="ds-inactive">{{dashNumber('total_inactive_tmplts')}} <?= __('Inactive') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/articles" class="dash-stat-card dash-accent-info">
                <div class="dash-stat-icon"><i class="bi bi-newspaper"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Articles') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_active_articles')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span class="ds-active"><?= __('Active') ?></span>
                        <span class="ds-inactive">{{dashNumber('total_inactive_articles')}} <?= __('Inactive') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/categories" class="dash-stat-card dash-accent-success">
                <div class="dash-stat-icon"><i class="bi bi-tags"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Categories') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_active_categories')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span class="ds-active"><?= __('Active') ?></span>
                        <span class="ds-inactive">{{dashNumber('total_inactive_categories')}} <?= __('Inactive') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/configs" class="dash-stat-card dash-accent-warning">
                <div class="dash-stat-icon"><i class="bi bi-sliders"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Configs') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_configs')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span><?= __('Configuration records') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/logs" class="dash-stat-card dash-accent-purple">
                <div class="dash-stat-icon"><i class="bi bi-clock-history"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Logs') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_logs')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span><?= __('System log records') ?></span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="<?= $app_folder ?>/admin/workers" class="dash-stat-card dash-accent-primary">
                <div class="dash-stat-icon"><i class="bi bi-person-badge"></i></div>
                <div class="dash-stat-body">
                    <div class="dash-stat-label"><?= __('Workers') ?></div>
                    <div class="dash-stat-total">
                        {{dashNumber('total_active_workers')}}
                    </div>
                    <div class="dash-stat-sub">
                        <span class="ds-active"><?= __('Active') ?></span>
                        <span class="ds-inactive">{{dashNumber('total_inactive_workers')}} <?= __('Inactive') ?></span>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
