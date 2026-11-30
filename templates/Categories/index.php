<?php
/**
 * Categories Index & Management View
 *
 * @var \App\View\AppView $this
 * @var array $companies
 * @var array $parentCategories
 * @var array $rootCategories
 * @var int|null $parentId
 */

$iconMap = [
    'Retail & Shopping' => 'fa-bag-shopping',
    'Food & Beverage' => 'fa-utensils',
    'Healthcare & Medical' => 'fa-user-doctor',
    'Beauty, Wellness & Personal Care' => 'fa-spa',
    'Automotive & Transportation' => 'fa-car',
    'Real Estate & Property' => 'fa-building',
    'Construction & Building' => 'fa-hammer',
    'Home Services' => 'fa-house-chimney-window',
    'Technology & IT' => 'fa-laptop-code',
    'Professional & Business Services' => 'fa-briefcase',
    'Marketing, Media & Creative' => 'fa-bullhorn',
    'Education & Training' => 'fa-graduation-cap',
    'Finance, Banking & Insurance' => 'fa-vault',
    'Travel, Tourism & Hospitality' => 'fa-plane',
    'Entertainment, Events & Recreation' => 'fa-ticket',
    'Sports & Fitness' => 'fa-dumbbell',
    'Manufacturing & Industrial' => 'fa-industry',
];
?>

<!-- ============ HERO HEADER ============ -->
<section class="categories-hero py-5 text-white hero-banner-navy">
  <div class="container py-4">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3 badge-eyebrow">
          <i class="fa-solid fa-shapes me-1"></i> <?= __('Business Sectors') ?>
        </span>
        <h1 class="display-5 fw-bold mb-3"><?= __('Explore Industries & Categories') ?></h1>
        <p class="lead text-light mb-0 lead-readable">
          <?= __('Click on any category icon to discover top companies, service providers, and business cards filtered by specialty.') ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ============ MAIN CATEGORIES ICON GRID ============ -->
<section class="section-pad bg-soft">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
        <p class="eyebrow mb-1 text-primary"><?= __('Browse By Industry') ?></p>
        <h3 class="fw-bold mb-0"><?= __('Main Categories') ?></h3>
      </div>
      <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
        <i class="fa-solid fa-layer-group text-primary me-1"></i> <?= count($rootCategories ?? []) ?> <?= __('Sectors') ?>
      </span>
    </div>

    <div class="row g-4">
      <?php if (!empty($rootCategories)): ?>
        <?php foreach ($rootCategories as $cat): 
            $cConf = !empty($cat->category_configs) ? (is_string($cat->category_configs) ? json_decode($cat->category_configs, true) : $cat->category_configs) : [];
            $cIcon = !empty($cConf['icon']) ? $cConf['icon'] : ($iconMap[$cat->category_name] ?? 'fa-shapes');
            $isBi = strpos($cIcon, 'bi-') === 0;
            $filterUrl = $this->Url->build(['controller' => 'Companies', 'action' => 'index', '?' => ['category_id' => $cat->id]]);
        ?>
        <div class="col-xl-3 col-lg-4 col-md-6">
          <a href="<?= $filterUrl ?>" class="cat-card d-block p-4 text-center text-decoration-none h-100 bg-white rounded-4 shadow-sm border position-relative">
            <div class="cat-icon-wrap">
              <?php if ($isBi): ?>
                <i class="bi <?= htmlspecialchars($cIcon) ?>"></i>
              <?php else: ?>
                <i class="fa-solid <?= htmlspecialchars($cIcon) ?>"></i>
              <?php endif; ?>
            </div>
            <h5><?= h($cat->category_name) ?></h5>
            <p><?= __('View Registered Companies') ?> <i class="fa-solid fa-arrow-right ms-1 text-primary"></i></p>
          </a>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5">
          <p class="text-muted"><?= __('No categories found.') ?></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
