<?php
/**
 * Single Worker / Talent CV View
 *
 * @var \App\View\AppView $this
 * @var array $worker
 */
$cv = $worker['worker_cv'] ?? [];
$initial = !empty($worker['worker_name']) ? strtoupper(substr($worker['worker_name'], 0, 1)) : 'W';
$location = array_filter([$worker['worker_city'] ?? '', $worker['worker_country'] ?? '']);
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Profile Hero Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <div class="d-flex flex-wrap align-items-center gap-4">
                    <div class="avatar-holder">
                        <?php if (!empty($worker['worker_photo'])): ?>
                            <img src="<?= h($worker['worker_photo']) ?>" alt="<?= h($worker['worker_name']) ?>" class="rounded-circle shadow-sm worker-avatar-lg">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm fw-bold worker-initials-lg">
                                <?= h($initial) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <h2 class="fw-bold mb-0 text-dark"><?= h($worker['worker_name']) ?></h2>
                            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary btn-sm rounded-pill">
                                <i class="fa-solid fa-arrow-left me-1"></i> <?= __('Back to Directory') ?>
                            </a>
                        </div>
                        <p class="text-primary fs-5 mb-2 fw-semibold"><?= h($worker['worker_shortdesc'] ?? __('Professional Talent')) ?></p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small">
                            <?php if (!empty($worker['worker_email'])): ?>
                                <span><i class="fa-solid fa-envelope text-primary me-1"></i> <?= h($worker['worker_email']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($worker['worker_mobile'])): ?>
                                <span><i class="fa-solid fa-phone text-primary me-1"></i> <?= h($worker['worker_mobile']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($location)): ?>
                                <span><i class="fa-solid fa-location-dot text-primary me-1"></i> <?= h(implode(', ', $location)) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($worker['category']['category_name'])): ?>
                                <span class="badge bg-light text-dark border"><i class="fa-solid fa-tag text-primary me-1"></i> <?= h($worker['category']['category_name']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

<?php
$parseCvList = function ($val) {
    if (is_array($val)) return $val;
    if (is_string($val)) {
        $decoded = json_decode($val, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
    }
    return [];
};

$skills = $parseCvList($cv['skills'] ?? []);
$workExp = $parseCvList($cv['work_experience'] ?? []);
$education = $parseCvList($cv['education'] ?? []);
$certifications = $parseCvList($cv['certifications'] ?? []);
$languages = $parseCvList($cv['languages'] ?? []);
?>

            <!-- Structured CV Sections -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h4 class="fw-bold text-dark border-bottom pb-3 mb-4">
                    <i class="fa-solid fa-file-invoice text-primary me-2"></i> <?= __('Curriculum Vitae (CV)') ?>
                </h4>

                <div class="row g-4">
                    <?php if (!empty($cv['personal_summary'])): ?>
                    <div class="col-12">
                        <div class="p-3 rounded-3 bg-light border">
                            <h5 class="fw-bold text-primary mb-2"><i class="fa-solid fa-align-left me-2"></i> <?= __('Personal Summary') ?></h5>
                            <p class="text-secondary mb-0 preline-content"><?= h($cv['personal_summary']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($skills)): ?>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-screwdriver-wrench me-2"></i> <?= __('Skills') ?></h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($skills as $s): ?>
                                    <span class="badge bg-white text-dark border p-2 shadow-xs">
                                        <strong><?= h($s['skill_name'] ?? '') ?></strong>
                                        <?php if (!empty($s['strength'])): ?>
                                            <span class="text-primary ms-1">(<?= h($s['strength']) ?>)</span>
                                        <?php endif; ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($languages)): ?>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-language me-2"></i> <?= __('Languages') ?></h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($languages as $l): ?>
                                    <span class="badge bg-primary-subtle text-primary border p-2 shadow-xs">
                                        <strong><?= h($l['language'] ?? '') ?></strong>: <?= h($l['level'] ?? '') ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($workExp)): ?>
                    <div class="col-12">
                        <div class="p-3 rounded-3 bg-light border">
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-briefcase me-2"></i> <?= __('Work Experience') ?></h5>
                            <?php foreach ($workExp as $exp): ?>
                                <div class="mb-3 pb-3 border-bottom last-border-none">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold mb-0 text-dark"><?= h($exp['role'] ?? '') ?></h6>
                                        <span class="badge bg-white text-secondary border"><?= h($exp['company'] ?? '') ?></span>
                                    </div>
                                    <?php if (!empty($exp['skills'])): ?>
                                        <p class="small text-muted mb-1"><strong><?= __('Skills Used') ?>:</strong> <?= h($exp['skills']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($exp['duty'])): ?>
                                        <p class="small text-secondary mb-0 preline-content"><?= h($exp['duty']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($education)): ?>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-graduation-cap me-2"></i> <?= __('Education') ?></h5>
                            <?php foreach ($education as $edu): ?>
                                <div class="mb-2 pb-2 border-bottom last-border-none">
                                    <h6 class="fw-bold mb-0 text-dark"><?= h($edu['facility_name'] ?? '') ?> <small class="text-muted">(<?= h($edu['facility_type'] ?? '') ?>)</small></h6>
                                    <?php if (!empty($edu['facility_majority'])): ?>
                                        <p class="small text-primary mb-0"><?= h($edu['facility_majority']) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($certifications)): ?>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-certificate me-2"></i> <?= __('Certifications') ?></h5>
                            <?php foreach ($certifications as $cert): ?>
                                <div class="mb-2 pb-2 border-bottom last-border-none">
                                    <h6 class="fw-bold mb-0 text-dark"><?= h($cert['cert_name'] ?? '') ?></h6>
                                    <?php if (!empty($cert['cert_majority'])): ?>
                                        <p class="small text-muted mb-0"><?= h($cert['cert_majority']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($cert['cert'])): ?>
                                        <a href="<?= h($cert['cert']) ?>" target="_blank" class="small text-primary text-decoration-none">
                                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i><?= __('View Credential') ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($cv['projects'])): ?>
                    <div class="col-12">
                        <div class="p-3 rounded-3 bg-light border">
                            <h5 class="fw-bold text-primary mb-2"><i class="fa-solid fa-diagram-project me-2"></i> <?= __('Projects') ?></h5>
                            <p class="text-secondary mb-0 preline-content"><?= h($cv['projects']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
