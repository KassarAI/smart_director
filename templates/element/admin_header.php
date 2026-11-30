<?php
$adminHeaderLinks = [
    // ['label' => __('Dashboard'), 'icon' => 'bi-speedometer2', 'url' => ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'dashboard']],
    // ['label' => __('Users'), 'icon' => 'bi-people', 'url' => ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'index']],
    // ['label' => __('Companies'), 'icon' => 'bi-building', 'url' => ['prefix' => 'Admin', 'controller' => 'Companies', 'action' => 'index']],
    // ['label' => __('Templates'), 'icon' => 'bi-layout-text-window', 'url' => ['prefix' => 'Admin', 'controller' => 'Tmplts', 'action' => 'index']],
    // ['label' => __('Articles'), 'icon' => 'bi-newspaper', 'url' => ['prefix' => 'Admin', 'controller' => 'Articles', 'action' => 'index']],
    // ['label' => __('Categories'), 'icon' => 'bi-tags', 'url' => ['prefix' => 'Admin', 'controller' => 'Categories', 'action' => 'index']],
    // ['label' => __('Configs'), 'icon' => 'bi-sliders', 'url' => ['prefix' => 'Admin', 'controller' => 'Configs', 'action' => 'index']],
    // ['label' => __('Logs'), 'icon' => 'bi-clock-history', 'url' => ['prefix' => 'Admin', 'controller' => 'Logs', 'action' => 'index']],
];
$currentCtrl = strtolower((string)$this->request->getParam('controller'));
$currentAction = strtolower((string)$this->request->getParam('action'));
$userName = $authUser['user_fullname'] ?? __('User');
$userInitial = strtoupper(substr((string)$userName, 0, 1));
?>

<header class="admin-header">
    <div class="header-left">
        <button type="button" class="menu-toggle" @click="showMenu()" aria-label="<?= h(__('Toggle menu')) ?>">
            <i class="bi bi-list"></i>
        </button>
        <div class="admin-page-title">
            <strong><?= __(ucfirst($currentCtrl ?: 'Dashboard')) ?></strong>
            <span><?= __(ucfirst($currentAction ?: 'index')) ?></span>
        </div>
    </div>

    <nav class="admin-module-links" aria-label="<?= h(__('Admin modules')) ?>">
        <?php foreach ($adminHeaderLinks as $link): 
            $linkCtrl = strtolower((string)$link['url']['controller']);
            $isActive = $currentCtrl === $linkCtrl;
        ?>
            <?= $this->Html->link(
                '<i class="bi ' . h($link['icon']) . '"></i><span>' . h($link['label']) . '</span>',
                $link['url'],
                ['escape' => false, 'class' => 'admin-module-link' . ($isActive ? ' active' : '')]
            ) ?>
        <?php endforeach; ?>
    </nav>
    
    <div class="header-right">
        <?php if (($authUser['rec_state'] ?? '1') != '1'): ?>
            <div class="alertIncativeUser" role="alert">
                <strong><?= __('Warning') ?>!</strong>
                <?= __('You are not activated yet. Check your email.') ?>
                <a href="javascript:void(0);" id="sendActivationEmail"
                   @click="doGet('/users/sendActivationEmail', 'post', false, 'sendActivationEmail', false)">
                    <span></span><?= __('Send activation again') ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="dropdown">
            <a class="admin-user-menu dropdown-toggle" href="javascript:void(0)" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar-initials"><?= h($userInitial) ?></span>
                <span class="admin-user-name"><?= h($userName) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm stop-border-0" aria-labelledby="userDropdown">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold"><?= h($userName) ?></div>
                    <div class="text-muted small"><?= h($authUser['email'] ?? '') ?></div>
                    <span class="badge badge-gray mt-1"><?= __($authUser['user_role'] ?? '') ?></span>
                </li>
                <li>
                    <?= $this->Html->link(
                        '<i class="bi bi-speedometer2"></i> ' . __('My Dashboard'),
                        ['prefix' => false, 'controller' => 'Users', 'action' => 'dashboard'],
                        ['escape' => false, 'class' => 'dropdown-item']
                    ) ?>
                </li>
                <li>
                    <?= $this->Html->link(
                        '<i class="bi bi-person"></i> ' . __('My Account'),
                        ['prefix' => 'Admin', 'controller' => 'Users', 'action' => 'save'],
                        ['escape' => false, 'class' => 'dropdown-item']
                    ) ?>
                </li>
                <li>
                    <?= $this->Html->link(
                        '<i class="bi bi-house"></i> ' . __('Public Site'),
                        ['prefix' => false, 'controller' => 'Pages', 'action' => 'display', 'home'],
                        ['escape' => false, 'class' => 'dropdown-item']
                    ) ?>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <?= $this->Html->link(
                        '<i class="bi bi-box-arrow-right text-danger"></i><span class="text-danger fw-semibold">' . __('Logout') . '</span>',
                        ['prefix' => false, 'controller' => 'Users', 'action' => 'logout'],
                        ['escape' => false, 'class' => 'dropdown-item']
                    ) ?>
                </li>
            </ul>
        </div>
    </div>
</header>
