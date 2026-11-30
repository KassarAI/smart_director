<?php
/**
 * Companies Directory & CRUD View
 *
 * @var \App\View\AppView $this
 * @var array $categories
 * @var array $allCategoriesList
 * @var array $tmplts
 * @var int|null $selectedCategoryId
 * @var string|null $searchQuery
 * @var string|null $city
 */
?>

<!-- ============ HERO HEADER ============ -->
<section class="companies-hero py-5 text-white hero-banner-navy">
  <div class="container py-4">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3 badge-eyebrow">
          <i class="fa-solid fa-building me-1"></i> <?= __('Verified Directory') ?>
        </span>
        <h1 class="display-5 fw-bold mb-3"><?= __('Find Elite Companies & Services') ?></h1>
        <p class="lead text-light mb-0 lead-readable">
          <?= __('Explore high-end businesses, accredited providers, and digital corporate profiles curated across various industries.') ?>
        </p>
      </div>
      <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
        <button type="button" class="btn btn-primary btn-lg px-4 shadow-sm" onclick="openCompanyModal()">
          <i class="fa-solid fa-plus me-2"></i> <?= __('ADD YOUR BUSINESS') ?>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ============ SEARCH & FILTER BAR ============ -->
<div class="container mt-n4 overlap-filter-bar">
  <div class="card stop-border-0 shadow-lg rounded-4 p-3 bg-white">
    <form id="companiesFilterForm" method="GET" action="<?= $this->Url->build(['controller' => 'Companies', 'action' => 'index']) ?>">
      <div class="row g-2 align-items-center">
        <div class="col-lg-4 col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-light stop-border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
            <input type="text" name="q" id="filterKeyword" class="form-control bg-light stop-border-0 py-2" placeholder="<?= __('Search company name, keyword...') ?>" value="<?= h($searchQuery ?? '') ?>">
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-light stop-border-0"><i class="fa-solid fa-tags text-muted"></i></span>
            <select name="category_id" id="filterCategory" class="form-select bg-light stop-border-0 py-2">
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
            <input type="text" name="city" id="filterCity" class="form-control bg-light stop-border-0 py-2" placeholder="<?= __('City (e.g. New York, Dubai)') ?>" value="<?= h($city ?? '') ?>">
          </div>
        </div>
        <div class="col-lg-2 col-md-6">
          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="fa-solid fa-filter me-1"></i> <?= __('Filter') ?>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ============ MAIN CONTENT ============ -->
<section class="section-pad">
  <div class="container">
    
    <!-- Category Quick Pills (SEO friendly GET links) -->
    <div class="d-flex align-items-center gap-2 overflow-auto horizontal-scroll-pills">
      <a href="<?= $this->Url->build(['controller' => 'Companies', 'action' => 'index']) ?>" class="quick-pill filter-quick-pill <?= empty($selectedCategoryId) ? 'active' : '' ?>">
        <i class="fa-solid fa-border-all me-1"></i> <?= __('All') ?>
      </a>
      <?php foreach ($categories as $c): 
          $cConf = !empty($c->category_configs) ? json_decode($c->category_configs, true) : [];
          $cIcon = !empty($cConf['icon']) ? $cConf['icon'] : 'fa-shapes';
          $cIconHtml = strpos($cIcon, 'bi-') === 0 
              ? '<i class="bi ' . htmlspecialchars($cIcon) . ' me-1"></i>' 
              : '<i class="fa-solid ' . htmlspecialchars($cIcon) . ' me-1"></i>';
          $isActive = (isset($selectedCategoryId) && (int)$selectedCategoryId === (int)$c->id);
          $pillUrl = $this->Url->build(['controller' => 'Companies', 'action' => 'index', '?' => ['category_id' => $c->id]]);
      ?>
      <a href="<?= $pillUrl ?>" class="quick-pill filter-quick-pill <?= $isActive ? 'active' : '' ?>">
        <?= $cIconHtml ?> <?= h($c->category_name) ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Results Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="fw-bold mb-1" id="resultsCount"><?= __('Registered Companies') ?></h4>
        <p class="text-muted small mb-0"><?= __('Discover trusted enterprises with verified profiles and smart contact cards.') ?></p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <label class="small text-muted mb-0 d-none d-sm-inline"><?= __('Sort by:') ?></label>
        <select id="sortField" class="form-select form-select-sm sort-select-auto" onchange="loadCompaniesList()">
          <option value="id-DESC"><?= __('Newest First') ?></option>
          <option value="company_name-ASC"><?= __('Name (A-Z)') ?></option>
          <option value="company_city-ASC"><?= __('City') ?></option>
        </select>
      </div>
    </div>

    <!-- Companies Grid (Server-rendered for SEO) -->
    <div class="row g-4" id="companiesGrid">
      <?php if (!empty($companies) && $companies->count() > 0): ?>
        <?php foreach ($companies as $c): 
          $catName = (!empty($c->category) && !empty($c->category->category_name)) ? $c->category->category_name : __('Business & Services');
          $cityStr = !empty($c->company_city) ? (!empty($c->company_country) ? $c->company_city . ', ' . $c->company_country : $c->company_city) : (!empty($c->company_country) ? $c->company_country : __('Global'));
          
          $descStr = $c->company_shortdesc ?? '';
          if (empty($descStr) && !empty($c->company_desc)) {
              if (is_string($c->company_desc) && strpos($c->company_desc, '{') !== 0) {
                  $descStr = mb_substr($c->company_desc, 0, 90) . '...';
              } elseif (is_array($c->company_desc)) {
                  $vals = array_values($c->company_desc);
                  $descStr = !empty($vals[0]) && is_string($vals[0]) ? mb_substr($vals[0], 0, 90) . '...' : '';
              }
          }
          if (empty($descStr)) {
              $descStr = __('Verified business profile on B2BMates. Digital identity and corporate directory listing.');
          }

          $logoSrc = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=600&auto=format&fit=crop';
          if (!empty($c->company_logo)) {
              $logoSrc = $this->Url->build('/img/companies_logos/' . $c->company_logo);
          } elseif (!empty($c->company_configs)) {
              $conf = is_string($c->company_configs) ? json_decode($c->company_configs, true) : $c->company_configs;
              if (!empty($conf['logo'])) {
                  $logoSrc = $this->Url->build('/img/companies_logos/' . $conf['logo']);
              }
          }
          $viewUrl = $this->Url->build(['controller' => 'Companies', 'action' => 'view', $c->id]);
        ?>
        <div class="col-lg-4 col-md-6">
          <div class="detail-card h-100 d-flex flex-column shadow-sm stop-border-0 rounded-4 overflow-hidden">
            <div class="detail-thumb position-relative card-thumbnail-container">
              <img src="<?= h($logoSrc) ?>" alt="<?= h($c->company_name) ?>" class="card-thumbnail-image">
              <span class="listing-save" title="<?= __('Favorite') ?>"><i class="fa-regular fa-heart"></i></span>
              <div class="position-absolute bottom-0 start-0 m-3">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-semibold text-uppercase badge-pill-micro">
                  <?= h($catName) ?>
                </span>
              </div>
            </div>
            <div class="detail-body p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <small class="text-muted"><i class="fa-solid fa-location-dot text-primary me-1"></i><?= h($cityStr) ?></small>
                <span class="rating-badge"><i class="fa-solid fa-star"></i> 5.0</span>
              </div>
              <h5 class="fw-bold mb-2">
                <a href="<?= $viewUrl ?>" class="text-navy text-decoration-none hover-primary"><?= h($c->company_name) ?></a>
              </h5>
              <p class="text-muted small mb-3 flex-grow-1 card-desc-clamp"><?= h($descStr) ?></p>
              
              <div class="facilities pt-2 border-top d-flex align-items-center justify-content-between">
                <div class="d-flex gap-2">
                  <?php if (!empty($c->company_phone)): ?>
                    <a href="tel:<?= h($c->company_phone) ?>" class="btn btn-sm btn-light rounded-circle text-primary" title="<?= h($c->company_phone) ?>"><i class="fa-solid fa-phone"></i></a>
                  <?php endif; ?>
                  <?php if (!empty($c->company_email)): ?>
                    <a href="mailto:<?= h($c->company_email) ?>" class="btn btn-sm btn-light rounded-circle text-primary" title="<?= h($c->company_email) ?>"><i class="fa-solid fa-envelope"></i></a>
                  <?php endif; ?>
                  <?php if (!empty($c->company_mobile)): ?>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $c->company_mobile) ?>" target="_blank" class="btn btn-sm btn-light rounded-circle text-success" title="<?= h(__('WhatsApp')) ?>"><i class="fa-brands fa-whatsapp"></i></a>
                  <?php endif; ?>
                </div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 card-btn-action" onclick="editCompanyRecord(<?= (int)$c->id ?>)" title="<?= __('Edit') ?>">
                    <i class="fa-solid fa-pencil"></i>
                  </button>
                  <a href="<?= $viewUrl ?>" class="btn btn-sm btn-primary px-3 py-1 fw-semibold card-btn-pill">
                    <?= __('View Profile') ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5 card stop-border-0 shadow-sm rounded-4 p-5" id="companiesEmpty">
          <div class="mb-3 text-muted">
            <i class="fa-regular fa-building fa-3x empty-state-icon"></i>
          </div>
          <h5 class="fw-bold"><?= __('No companies found') ?></h5>
          <p class="text-muted small"><?= __('Try adjusting your filter or search keywords.') ?></p>
          <div>
            <button type="button" class="btn btn-outline-primary btn-sm px-4" onclick="resetFilters()">
              <i class="fa-solid fa-rotate-left me-1"></i> <?= __('Reset Filters') ?>
            </button>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Pagination (Server-rendered for SEO) -->
    <?php if (!empty($companies) && $this->Paginator->total() > 1): ?>
      <nav class="mt-5 d-flex justify-content-center" id="companiesPagination">
        <ul class="pagination pagination-rounded gap-1">
          <?= $this->Paginator->prev('<i class="fa-solid fa-chevron-left"></i>', ['escape' => false]) ?>
          <?= $this->Paginator->numbers(['modulus' => 4]) ?>
          <?= $this->Paginator->next('<i class="fa-solid fa-chevron-right"></i>', ['escape' => false]) ?>
        </ul>
      </nav>
    <?php endif; ?>

  </div>
</section>

<!-- ============ ADD / EDIT COMPANY MODAL ============ -->
<div class="modal fade" id="companyModal" tabindex="-1" aria-labelledby="companyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content stop-border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header text-white modal-header-navy">
        <h5 class="modal-title fw-bold" id="companyModalLabel">
          <i class="fa-solid fa-building me-2 text-primary"></i> <span id="modalModeTitle"><?= __('Add Your Business') ?></span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
      </div>
      <form id="companySaveForm" onsubmit="saveCompanyRecord(event)">
        <div class="modal-body p-4">
          <input type="hidden" id="company_id" name="id" value="">
          <input type="hidden" id="company_logo_data" name="company_logo" value="">

          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Company Name') ?> <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="form_company_name" name="company_name" required placeholder="<?= __('e.g. Acme Corporation') ?>">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Category') ?> <span class="text-danger">*</span></label>
              <select class="form-select" id="form_category_id" name="category_id" required>
                <option value=""><?= __('Select Category') ?></option>
                <?php foreach ($allCategoriesList as $catId => $catName): ?>
                  <option value="<?= $catId ?>"><?= h($catName) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Short Tagline / Summary') ?></label>
              <input type="text" class="form-control" id="form_company_shortdesc" name="company_shortdesc" placeholder="<?= __('e.g. Pioneering digital transformation & corporate IT solutions') ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Email') ?></label>
              <input type="email" class="form-control" id="form_company_email" name="company_email" placeholder="contact@example.com">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Mobile / WhatsApp') ?></label>
              <input type="text" class="form-control" id="form_company_mobile" name="company_mobile" placeholder="+1 (555) 000-0000">
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Country') ?></label>
              <input type="text" class="form-control" id="form_company_country" name="company_country" placeholder="<?= __('e.g. United States') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small text-uppercase"><?= __('City') ?></label>
              <input type="text" class="form-control" id="form_company_city" name="company_city" placeholder="<?= __('e.g. New York') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Business Card Template') ?></label>
              <select class="form-select" id="form_tmplt_id" name="tmplt_id">
                <option value=""><?= __('Default Template') ?></option>
                <?php foreach ($tmplts as $tId => $tName): ?>
                  <option value="<?= $tId ?>"><?= h($tName) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-uppercase"><?= __('Full Address') ?></label>
              <input type="text" class="form-control" id="form_company_address" name="company_address" placeholder="<?= __('e.g. 500 5th Ave, Suite 1200, New York, NY') ?>">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small text-uppercase"><?= __('About Company') ?></label>
              <textarea class="form-control" id="form_company_desc" name="company_desc" rows="3" placeholder="<?= __('Describe your enterprise, services, and core specialties...') ?>"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light p-3">
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal"><?= __('Cancel') ?></button>
          <button type="submit" class="btn btn-primary px-5 fw-semibold" id="companySaveBtn">
            <i class="fa-solid fa-check me-1"></i> <?= __('Save Business') ?>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


