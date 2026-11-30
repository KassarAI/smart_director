<?php
$role = $authUser['user_role'] ?? '';
$adminMenu = [
    [
        'name' => __('Dashboard'),
        'icon' => 'bi-speedometer2',
        'roles' => ['admin.root', 'admin.admin', 'admin.editor', 'user.admin'],
        'controller' => 'Users',
        'actions' => ['dashboard'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'dashboard'],
    ],
    [
        'name' => __('Users'),
        'icon' => 'bi-people',
        'roles' => ['admin.root'],
        'controller' => 'Users',
        'actions' => ['index', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'index'],
    ],
    [
        'name' => __('Companies'),
        'icon' => 'bi-building',
        'roles' => ['admin.root'],
        'controller' => 'Companies',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Companies', 'action' => 'index'],
    ],
    [
        'name' => __('Workers'),
        'icon' => 'bi-person-badge',
        'roles' => ['admin.root', 'admin.admin', 'admin.editor', 'user.admin'],
        'controller' => 'Workers',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Workers', 'action' => 'index'],
    ],
    [
        'name' => __('Offers'),
        'icon' => 'bi-megaphone',
        'roles' => ['admin.root', 'admin.admin', 'admin.editor'],
        'controller' => 'Offers',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Offers', 'action' => 'index'],
    ],
    [
        'name' => __('Demands'),
        'icon' => 'bi-search-heart',
        'roles' => ['admin.root', 'admin.admin', 'admin.editor'],
        'controller' => 'Demands',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Demands', 'action' => 'index'],
    ],
    [
        'name' => __('Templates'),
        'icon' => 'bi-layout-text-window',
        'roles' => ['admin.root'],
        'controller' => 'Tmplts',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Tmplts', 'action' => 'index'],
    ],
    [
        'name' => __('Articles'),
        'icon' => 'bi-newspaper',
        'roles' => ['admin.root', 'admin.admin', 'admin.editor', 'user.admin'],
        'controller' => 'Articles',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Articles', 'action' => 'index'],
    ],
    [
        'name' => __('Categories'),
        'icon' => 'bi-tags',
        'roles' => ['admin.root', 'admin.admin', 'admin.editor', 'user.admin'],
        'controller' => 'Categories',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Categories', 'action' => 'index'],
    ],
    [
        'name' => __('Configs'),
        'icon' => 'bi-sliders',
        'roles' => ['admin.root'],
        'controller' => 'Configs',
        'actions' => ['index', 'save', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Configs', 'action' => 'index'],
    ],
    [
        'name' => __('Logs'),
        'icon' => 'bi-clock-history',
        'roles' => ['admin.root'],
        'controller' => 'Logs',
        'actions' => ['index', 'view'],
        'url' => ['prefix' => 'Admin', 'controller' => 'Logs', 'action' => 'index'],
    ],
];

$currentCtrl = (string)$this->request->getParam('controller');
$currentAction = (string)$this->request->getParam('action');
$userName = $authUser['user_fullname'] ?? __('User');
$userInitial = strtoupper(substr((string)$userName, 0, 1));
?>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <?= $this->Html->link(
            $this->Html->image('logo.png', ['alt' => 'B2BMates', 'class' => 'sidebar-brand-logo']) .
            '<span>B2BMates</span>',
            ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'dashboard'],
            ['escape' => false]
        ) ?>
        <button type="button" class="sidebar-close d-lg-none" @click="showMenu('hide')" aria-label="<?= h(__('Close menu')) ?>">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="sidebar-profile">
        <span class="avatar-initials"><?= h($userInitial) ?></span>
        <div class="profile-info">
            <span class="profile-name"><?= h($userName) ?></span>
            <span class="profile-role"><?= __($role ?: 'Admin') ?></span>
        </div>
    </div>

    <nav class="sidebar-menu" aria-label="<?= h(__('Admin navigation')) ?>">
        <div class="sidebar-section"><?= __('Project Modules') ?></div>
        <ul>
            <?php foreach ($adminMenu as $item):
                if (!in_array($role, $item['roles'], true)) {
                    continue;
                }
                $isActive = $currentCtrl === $item['controller'] && in_array($currentAction, $item['actions'], true);
            ?>
                <li>
                    <?= $this->Html->link(
                        '<i class="bi ' . h($item['icon']) . '"></i><span>' . h($item['name']) . '</span>',
                        $item['url'],
                        ['escape' => false, 'class' => $isActive ? 'active' : '']
                    ) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <?= $this->Html->link(
            '<i class="bi bi-speedometer2"></i>',
            ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'dashboard'],
            ['escape' => false, 'title' => __('Dashboard')]
        ) ?>
        <?= $this->Html->link(
            '<i class="bi bi-house"></i>',
            ['prefix' => false, 'controller' => 'Pages', 'action' => 'display', 'home'],
            ['escape' => false, 'title' => __('Home')]
        ) ?>
        <a href="javascript:void(0);" @click="toggleFullscreen()" title="<?= h(__('Full Screen')) ?>">
            <i class="bi bi-arrows-fullscreen"></i>
        </a>
        <?= $this->Html->link(
            '<i class="bi bi-box-arrow-right"></i>',
            ['prefix' => false, 'controller' => 'Users', 'action' => 'logout'],
            ['escape' => false, 'title' => __('Logout')]
        ) ?>
    </div>
</aside>
