<?php
/**
 * Workers / Talents Directory View (Frontend for Users)
 *
 * @var \App\View\AppView $this
 * @var array $categories
 * @var array $allCategoriesList
 * @var array $tmplts
 * @var array $defaultCv
 * @var int|null $selectedCategoryId
 * @var string|null $searchQuery
 * @var string|null $city
 */
?>

<!-- ============ HERO HEADER ============ -->
<section class="workers-hero py-5 text-white hero-banner-workers">
  <div class="container py-4">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3 badge-eyebrow">
          <i class="fa-solid fa-user-tie me-1"></i> <?= __('Verified Talents & Workers Directory') ?>
        </span>
        <h1 class="display-5 fw-bold mb-3"><?= __('Find Verified Workers & Professional CVs') ?></h1>
        <p class="lead text-light mb-0 lead-readable">
          <?= __('Explore accredited workers, specialized experts, and verified talent profiles with comprehensive, structured CVs.') ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ============ SEARCH & FILTER BAR ============ -->
<div class="container mt-n4 overlap-filter-bar">
  <div class="card stop-border-0 shadow-lg rounded-4 p-3 bg-white">
    <form id="workersFilterForm" method="GET" action="<?= $this->Url->build(['controller' => 'Workers', 'action' => 'index']) ?>">
      <div class="row g-2 align-items-center">
        <div class="col-lg-4 col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-light stop-border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" name="q" id="filterWorkerKeyword" class="form-control bg-light stop-border-0 py-2" placeholder="<?= __('Search worker name, skills, title...') ?>" value="<?= h($searchQuery ?? '') ?>">
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-light stop-border-0"><i class="fa-solid fa-tags text-muted"></i></span>
            <select name="category_id" id="filterWorkerCategory" class="form-select bg-light stop-border-0 py-2">
              <option value=""><?= __('All Categories') ?></option>
              <?php foreach ($allCategoriesList as $catId => $catName): ?>
                <option value="<?= $catId ?>" <?= (isset($selectedCategoryId) && (int)$selectedCategoryId === (int)$catId) ? 'selected' : '' ?>>
                  <?= h($catName) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-light stop-border-0"><i class="fa-solid fa-location-dot text-muted"></i></span>
            <input type="text" name="city" id="filterWorkerCity" class="form-control bg-light stop-border-0 py-2" placeholder="<?= __('City or Country...') ?>" value="<?= h($city ?? '') ?>">
          </div>
        </div>
        <div class="col-lg-2 col-md-6 d-grid">
          <button type="submit" class="btn btn-primary py-2 fw-semibold shadow-sm">
            <i class="fa-solid fa-sliders me-1"></i> <?= __('Filter') ?>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ============ MAIN LISTING CONTAINER ============ -->
<section class="section-pad section-listing-bg">
  <div class="container">
    <!-- Active filters info -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold mb-0 text-dark"><?= __('Talent Profiles') ?></h4>
        <span class="text-muted small" id="workersCountLabel"><?= __('Explore registered professionals and verified resumes.') ?></span>
      </div>
      <div>
        <a href="<?= $this->Url->build(['controller' => 'Workers', 'action' => 'index']) ?>" class="btn btn-outline-secondary btn-sm">
          <i class="fa-solid fa-rotate-right me-1"></i> <?= __('Reset Filters') ?>
        </a>
      </div>
    </div>

    <!-- Workers Grid (Server-rendered for SEO) -->
    <div class="row g-4" id="workersGrid">
      <?php if (!empty($workers) && $workers->count() > 0): ?>
        <?php foreach ($workers as $w): 
          $catName = (!empty($w->category) && !empty($w->category->category_name)) ? $w->category->category_name : __('General Talent');
          $cityStr = !empty($w->worker_city) ? (!empty($w->worker_country) ? $w->worker_city . ', ' . $w->worker_country : $w->worker_city) : (!empty($w->worker_country) ? $w->worker_country : __('Global'));
          $shortDesc = !empty($w->worker_shortdesc) ? $w->worker_shortdesc : __('Verified talent profile with comprehensive resume, skillset, and portfolio highlights.');
          
          $photoSrc = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=300&auto=format&fit=crop';
          if (!empty($w->worker_photo)) {
              $photoSrc = $this->Url->build('/img/workers_photos/' . $w->worker_photo);
          }
          $viewUrl = $this->Url->build(['controller' => 'Workers', 'action' => 'view', $w->id]);
        ?>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 rounded-4 border-0 shadow-sm overflow-hidden d-flex flex-column hover-lift">
            <div class="p-4 text-center border-bottom bg-light bg-opacity-50">
              <div class="position-relative d-inline-block mb-3">
                <img src="<?= h($photoSrc) ?>" alt="<?= h($w->worker_name) ?>" class="rounded-circle shadow-sm worker-avatar-md">
                <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-1 worker-online-badge" title="<?= __('Available') ?>"></span>
              </div>
              <h5 class="fw-bold mb-1">
                <a href="<?= $viewUrl ?>" class="text-dark text-decoration-none hover-primary"><?= h($w->worker_name) ?></a>
              </h5>
              <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-semibold small">
                <?= h($catName) ?>
              </span>
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
              <div>
                <div class="d-flex align-items-center text-muted small mb-3">
                  <i class="fa-solid fa-location-dot me-2 text-danger"></i>
                  <span><?= h($cityStr) ?></span>
                </div>
                <p class="text-muted small mb-4 card-desc-clamp"><?= h(mb_substr($shortDesc, 0, 110)) ?><?= mb_strlen($shortDesc) > 110 ? '...' : '' ?></p>
              </div>
              <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-outline-info px-2" onclick="viewWorkerDetails(<?= (int)$w->id ?>)" title="<?= __('Quick View') ?>">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </div>
                <a href="<?= $viewUrl ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                  <?= __('Full Profile') ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5">
          <div class="card rounded-4 border-0 shadow-sm p-5 text-center">
            <i class="fa-solid fa-user-slash text-muted fa-3x mb-3"></i>
            <h5 class="fw-bold"><?= __('No talents found') ?></h5>
            <p class="text-muted small mb-0"><?= __('Try broadening your search or adjusting filters.') ?></p>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Pagination (Server-rendered for SEO) -->
    <?php if (!empty($workers) && $this->Paginator->total() > 1): ?>
      <nav class="mt-5 d-flex justify-content-center" id="workersPagination">
        <ul class="pagination pagination-rounded gap-1">
          <?= $this->Paginator->prev('<i class="fa-solid fa-chevron-left"></i>', ['escape' => false]) ?>
          <?= $this->Paginator->numbers(['modulus' => 4]) ?>
          <?= $this->Paginator->next('<i class="fa-solid fa-chevron-right"></i>', ['escape' => false]) ?>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>

<!-- ============ VIEW WORKER MODAL (FRONTEND) ============ -->
<div class="modal fade" id="workerFrontViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-bottom px-4 py-3 bg-light rounded-top-4">
        <h5 class="modal-title fw-bold text-primary">
          <i class="fa-solid fa-id-badge me-2"></i> <?= __('Worker Profile & CV') ?>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= __('Close') ?>"></button>
      </div>
      <div class="modal-body p-4" id="workerFrontViewBody">
        <!-- Rendered dynamically via JavaScript -->
      </div>
      <div class="modal-footer px-4 py-3 bg-light rounded-bottom-4">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal"><?= __('Close') ?></button>
      </div>
    </div>
  </div>
</div>


