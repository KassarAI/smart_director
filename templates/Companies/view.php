<?php
/**
 * Company Profile View
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Company $company
 */

$catName = !empty($company->category) ? $company->category->category_name : __('Business & Services');
$location = !empty($company->company_city) ? ($company->company_city . (!empty($company->company_country) ? ', ' . $company->company_country : '')) : ($company->company_country ?? __('Global'));

$logoSrc = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=600&auto=format&fit=crop';
if (!empty($company->company_logo)) {
    $logoSrc = $this->Url->build('/img/companies_logos/' . $company->company_logo);
} elseif (!empty($company->company_configs)) {
    $cConf = is_string($company->company_configs) ? json_decode($company->company_configs, true) : $company->company_configs;
    if (!empty($cConf['logo'])) {
        $logoSrc = $this->Url->build('/img/companies_logos/' . $cConf['logo']);
    }
}
?>

<!-- ============ COMPANY HERO ============ -->
<section class="company-detail-hero text-white py-5 hero-banner-company-detail">
  <div class="container py-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-2 col-md-3 text-center text-md-start">
        <div class="rounded-4 overflow-hidden shadow-lg p-2 bg-white d-inline-block company-avatar-box">
          <img src="<?= $logoSrc ?>" alt="<?= h($company->company_name) ?>" class="company-avatar-img">
        </div>
      </div>
      <div class="col-lg-7 col-md-6">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-semibold text-uppercase badge-pill-micro">
            <?= h($catName) ?>
          </span>
          <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill small">
            <i class="fa-solid fa-circle-check me-1"></i> <?= __('Verified Provider') ?>
          </span>
        </div>
        <h1 class="display-6 fw-bold mb-2"><?= h($company->company_name) ?></h1>
        <?php if (!empty($company->company_shortdesc)): ?>
          <p class="text-light mb-2 lead company-shortdesc-lead"><?= h($company->company_shortdesc) ?></p>
        <?php endif; ?>
        <div class="d-flex flex-wrap align-items-center gap-3 text-light small company-meta-strip">
          <span><i class="fa-solid fa-location-dot text-primary me-1"></i> <?= h($location) ?></span>
          <?php if (!empty($company->company_email)): ?>
            <span><i class="fa-solid fa-envelope text-primary me-1"></i> <?= h($company->company_email) ?></span>
          <?php endif; ?>
          <?php if (!empty($company->company_phone)): ?>
            <span><i class="fa-solid fa-phone text-primary me-1"></i> <?= h($company->company_phone) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-3 text-lg-end text-md-end">
        <a href="<?= $this->Url->build('/companies') ?>" class="btn btn-outline-light px-4 rounded-pill">
          <i class="fa-solid fa-arrow-left me-1"></i> <?= __('All Companies') ?>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ============ COMPANY CONTENT ============ -->
<section class="section-pad py-5">
  <div class="container">
    <div class="row g-4">
      
      <!-- Main Column -->
      <div class="col-lg-8">
        <div class="card stop-border-0 shadow-sm rounded-4 p-4 mb-4">
          <h4 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i><?= __('About Company') ?></h4>
          <?php if (!empty($company->company_desc) && !str_starts_with(trim((string)$company->company_desc), '{')): ?>
            <div class="company-description company-desc-text">
              <?= nl2br(h($company->company_desc)) ?>
            </div>
          <?php else: ?>
            <p class="text-muted mb-0">
              <?= h($company->company_name) ?> <?= __('is an established enterprise offering specialized services. Connect via the smart business card channels below to schedule consultations, review portfolios, or inquire directly.') ?>
            </p>
          <?php endif; ?>
        </div>

        <?php if (!empty($company->tmplt)): ?>
        <div class="card stop-border-0 shadow-sm rounded-4 p-4 mb-4">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h4 class="fw-bold mb-0"><i class="fa-solid fa-id-card text-primary me-2"></i><?= __('Digital Business Card') ?></h4>
            <span class="badge bg-light text-primary border"><?= h($company->tmplt->tmplt_name) ?></span>
          </div>
          <p class="text-muted small mb-4"><?= __('Interactive contactless profile powered by B2BMates NFC identity technology.') ?></p>
          <div class="p-3 bg-light rounded-4 text-center">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register" class="btn btn-primary px-5 py-2 fw-semibold rounded-pill shadow-sm">
              <i class="fa-solid fa-wand-magic-sparkles me-2"></i><?= __('Get Similar Card For Your Business') ?>
            </a>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <div class="card stop-border-0 shadow-sm rounded-4 p-4 mb-4 sticky-top company-contact-sidebar">
          <h5 class="fw-bold mb-3"><?= __('Contact Details') ?></h5>
          <ul class="list-unstyled mb-4">
            <?php if (!empty($company->company_email)): ?>
            <li class="d-flex align-items-center gap-3 py-2 border-bottom">
              <div class="btn btn-sm btn-light rounded-circle text-primary"><i class="fa-solid fa-envelope"></i></div>
              <div>
                <small class="text-muted d-block"><?= __('Email') ?></small>
                <a href="mailto:<?= h($company->company_email) ?>" class="text-dark fw-semibold text-decoration-none"><?= h($company->company_email) ?></a>
              </div>
            </li>
            <?php endif; ?>

            <?php if (!empty($company->company_mobile)): ?>
            <li class="d-flex align-items-center gap-3 py-2 border-bottom">
              <div class="btn btn-sm btn-light rounded-circle text-success"><i class="fa-brands fa-whatsapp"></i></div>
              <div>
                <small class="text-muted d-block"><?= __('WhatsApp') ?></small>
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $company->company_mobile) ?>" target="_blank" class="text-dark fw-semibold text-decoration-none">
                  <?= h($company->company_mobile) ?>
                </a>
              </div>
            </li>
            <?php endif; ?>

            <?php if (!empty($company->company_phone)): ?>
            <li class="d-flex align-items-center gap-3 py-2 border-bottom">
              <div class="btn btn-sm btn-light rounded-circle text-primary"><i class="fa-solid fa-phone"></i></div>
              <div>
                <small class="text-muted d-block"><?= __('Phone') ?></small>
                <a href="tel:<?= h($company->company_phone) ?>" class="text-dark fw-semibold text-decoration-none"><?= h($company->company_phone) ?></a>
              </div>
            </li>
            <?php endif; ?>

            <?php if (!empty($company->company_address)): ?>
            <li class="d-flex align-items-center gap-3 py-2">
              <div class="btn btn-sm btn-light rounded-circle text-secondary"><i class="fa-solid fa-location-dot"></i></div>
              <div>
                <small class="text-muted d-block"><?= __('Address') ?></small>
                <span class="text-dark fw-semibold"><?= h($company->company_address) ?></span>
              </div>
            </li>
            <?php endif; ?>
          </ul>

          <div class="d-grid gap-2">
            <?php if (!empty($company->company_mobile)): ?>
            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $company->company_mobile) ?>" target="_blank" class="btn btn-success py-2 fw-semibold rounded-pill">
              <i class="fa-brands fa-whatsapp me-2"></i><?= __('Chat on WhatsApp') ?>
            </a>
            <?php endif; ?>
            <a href="<?= $this->Url->build('/companies') ?>" class="btn btn-outline-secondary py-2 rounded-pill">
              <i class="fa-solid fa-arrow-left me-2"></i><?= __('Back to Directory') ?>
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
