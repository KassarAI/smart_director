<!-- ============ HEADER ============ -->
<header class="site-header" id="siteHeader">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="<?= $this->Url->build('/') ?>" class="logo">
        <?= $this->Html->image('/img/logo.png', ['alt' => 'B2BMates', 'height'=>'46', 'class'=>'']) ?>
    </a>

    <nav class="d-none d-lg-flex align-items-center">
      <a href="<?= $this->Url->build('/') ?>" class="nav-link-main"><?= __('Home') ?></a>
      <a href="<?= $this->Url->build('/companies') ?>" class="nav-link-main"><?= __('Companies') ?></a>
      <a href="<?= $this->Url->build('/tmplts') ?>" class="nav-link-main"><?= __('Business Card') ?></a>
      <a href="<?= $this->Url->build('/categories') ?>" class="nav-link-main"><?= __('Categories') ?></a>
      <a href="<?= $this->Url->build('/talents') ?>" class="nav-link-main"><?= __('Talents') ?></a>
      <a href="<?= $this->Url->build('/contact') ?>" class="nav-link-main"><?= __('Contact') ?></a>
    </nav>

    <div class="d-flex align-items-center gap-2">
      <?php if (!empty($authUser['id'])): ?>
        <a href="<?= $this->Url->build('/dashboard') ?>" class="btn btn-primary d-none d-md-inline-flex align-items-center gap-2">
          <i class="fa-solid fa-gauge-high"></i> <?= __('Dashboard') ?>
        </a>
        <div class="dropdown d-none d-md-inline-block">
          <button class="btn btn-outline-light-navy dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-circle-user"></i>
            <span><?= h($authUser['user_fullname'] ?? __('Account')) ?></span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
            <li class="px-3 py-2 border-bottom">
              <div class="fw-bold text-dark"><?= h($authUser['user_fullname'] ?? '') ?></div>
              <small class="text-muted"><?= h($authUser['email'] ?? '') ?></small>
            </li>
            <li><a class="dropdown-item py-2" href="<?= $this->Url->build('/dashboard') ?>"><i class="fa-solid fa-table-columns me-2 text-primary"></i> <?= __('My Dashboard') ?></a></li>
            <?php if (strpos((string)($authUser['user_role'] ?? ''), 'admin.') !== false): ?>
              <li><a class="dropdown-item py-2" href="<?= $this->Url->build('/admin') ?>"><i class="fa-solid fa-sliders me-2 text-info"></i> <?= __('Admin Panel') ?></a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider my-1"></li>
            <li><a class="dropdown-item py-2 text-danger" href="<?= $this->Url->build('/logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i> <?= __('Sign Out') ?></a></li>
          </ul>
        </div>
      <?php else: ?>
        <a href="<?= $this->Url->build('/login') ?>" class="btn btn-primary d-none d-md-inline-flex" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register"><?= __('ADD YOUR BUSINESS') ?></a>
        <button type="button" class="btn btn-outline-light-navy d-none d-md-inline-flex" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="login"><?= __('Sign In') ?></button>
      <?php endif; ?>
      <button class="header-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start mobile-offcanvas-bg text-white" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header border-bottom border-secondary">
    <a href="<?= $this->Url->build('/') ?>" class="logo">
      <?= $this->Html->image('/img/logo.png', ['alt' => 'B2BMates', 'height'=>'36', 'class'=>'']) ?>
    </a>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="<?= $this->Url->build('/') ?>" class="d-block py-2 text-white fw-semibold"><?= __('Home') ?></a>
    <a href="<?= $this->Url->build('/companies') ?>" class="d-block py-2 text-white fw-semibold"><?= __('Companies') ?></a>
    <a href="<?= $this->Url->build('/tmplts') ?>" class="d-block py-2 text-white fw-semibold"><?= __('Business Card') ?></a>
    <a href="<?= $this->Url->build('/categories') ?>" class="d-block py-2 text-white fw-semibold"><?= __('Categories') ?></a>
    <a href="<?= $this->Url->build('/talents') ?>" class="d-block py-2 text-white fw-semibold"><?= __('Talents') ?></a>
    <a href="<?= $this->Url->build('/contact') ?>" class="d-block py-2 text-white fw-semibold"><?= __('Contact') ?></a>
    <?php if (!empty($authUser['id'])): ?>
      <div class="pt-3 border-top border-secondary mt-3">
        <div class="text-white fw-bold mb-2"><?= h($authUser['user_fullname'] ?? __('Account')) ?></div>
        <a href="<?= $this->Url->build('/dashboard') ?>" class="btn btn-primary w-100 mb-2"><?= __('My Dashboard') ?></a>
        <?php if (strpos((string)($authUser['user_role'] ?? ''), 'admin.') !== false): ?>
          <a href="<?= $this->Url->build('/admin') ?>" class="btn btn-outline-light-navy w-100 mb-2"><?= __('Admin Panel') ?></a>
        <?php endif; ?>
        <a href="<?= $this->Url->build('/logout') ?>" class="btn btn-danger w-100"><?= __('Sign Out') ?></a>
      </div>
    <?php else: ?>
      <a href="<?= $this->Url->build('/login') ?>" class="btn btn-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register"><?= __('ADD YOUR BUSINESS') ?></a>
      <button type="button" class="btn btn-outline-light-navy w-100 mt-2" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="login"><?= __('Sign In') ?></button>
    <?php endif; ?>
  </div>
</div>
