<div class="modal fade" id="viewWorker_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <i class="bi bi-person-badge"></i>&nbsp;<?= __('Worker Profile & CV') ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>

            <div class="modal-body" v-if="rec.worker">
                <!-- Header Card with Avatar & Basic Info -->
                <div class="card border-0 bg-light rounded-4 p-4 mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <div class="worker-avatar-box">
                            <img v-if="rec.worker.worker_photo" :src="rec.worker.worker_photo" alt="<?= h(__('Photo')) ?>" class="rounded-circle shadow-sm worker-avatar-modal">
                            <div v-else class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm fw-bold worker-initials-modal">
                                {{ rec.worker.worker_name ? rec.worker.worker_name.substring(0, 1).toUpperCase() : 'W' }}
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h3 class="mb-0 fw-bold">{{ rec.worker.worker_name }}</h3>
                                <span v-html="DtSetter('bool3', rec.worker.rec_state)"></span>
                            </div>
                            <p class="text-muted mb-2 fs-6">{{ rec.worker.worker_shortdesc || '<?= __('No headline provided') ?>' }}</p>
                            <div class="d-flex flex-wrap gap-3 text-secondary small">
                                <span v-if="rec.worker.worker_email"><i class="bi bi-envelope text-primary me-1"></i> {{ rec.worker.worker_email }}</span>
                                <span v-if="rec.worker.worker_mobile"><i class="bi bi-phone text-primary me-1"></i> {{ rec.worker.worker_mobile }}</span>
                                <span v-if="rec.worker.worker_city || rec.worker.worker_country"><i class="bi bi-geo-alt text-primary me-1"></i> {{ rec.worker.worker_city }} {{ rec.worker.worker_country }}</span>
                                <span v-if="rec.worker.category"><i class="bi bi-tags text-primary me-1"></i> {{ rec.worker.category.category_name }}</span>
                                <span v-if="rec.worker.tmplt"><i class="bi bi-layout-text-window text-primary me-1"></i> {{ rec.worker.tmplt.tmplt_name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Structured CV Sections -->
                <div class="cv-structured-view">
                    <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">
                        <i class="bi bi-file-earmark-person-fill text-primary me-2"></i><?= __('Structured Curriculum Vitae (CV)') ?>
                    </h5>

                    <div class="row g-3">
                        <!-- Summary -->
                        <div class="col-12" v-if="rec.worker.worker_cv && rec.worker.worker_cv.personal_summary">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-card-text me-1"></i> <?= __('Personal Summary') ?></h6>
                                <p class="mb-0 text-secondary preline-content">{{ rec.worker.worker_cv.personal_summary }}</p>
                            </div>
                        </div>

                        <!-- Skills -->
                        <div class="col-md-6" v-if="rec.worker.worker_cv && rec.worker.worker_cv.skills && rec.worker.worker_cv.skills.length">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-tools me-1"></i> <?= __('Skills') ?></h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <span v-for="(s, sIdx) in rec.worker.worker_cv.skills" :key="'s-'+sIdx" class="badge bg-light text-dark border p-2">
                                        <strong>{{ s.skill_name }}</strong>
                                        <span v-if="s.strength" class="text-primary ms-1">({{ s.strength }})</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Languages -->
                        <div class="col-md-6" v-if="rec.worker.worker_cv && rec.worker.worker_cv.languages && rec.worker.worker_cv.languages.length">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-translate me-1"></i> <?= __('Languages') ?></h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <span v-for="(l, lIdx) in rec.worker.worker_cv.languages" :key="'l-'+lIdx" class="badge bg-primary-subtle text-primary border p-2">
                                        <strong>{{ l.language }}</strong>: {{ l.level }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Experience -->
                        <div class="col-12" v-if="rec.worker.worker_cv && rec.worker.worker_cv.work_experience && rec.worker.worker_cv.work_experience.length">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-briefcase me-1"></i> <?= __('Work Experience') ?></h6>
                                <div v-for="(e, eIdx) in rec.worker.worker_cv.work_experience" :key="'e-'+eIdx" class="mb-3 pb-3 border-bottom last-border-none">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold mb-0 text-dark">{{ e.role }}</h6>
                                        <span class="badge bg-light text-secondary border">{{ e.company }}</span>
                                    </div>
                                    <p v-if="e.skills" class="small text-muted mb-1"><strong><?= __('Skills Used') ?>:</strong> {{ e.skills }}</p>
                                    <p v-if="e.duty" class="small text-secondary mb-0 preline-content">{{ e.duty }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Education -->
                        <div class="col-md-6" v-if="rec.worker.worker_cv && rec.worker.worker_cv.education && rec.worker.worker_cv.education.length">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-mortarboard me-1"></i> <?= __('Education') ?></h6>
                                <div v-for="(ed, edIdx) in rec.worker.worker_cv.education" :key="'ed-'+edIdx" class="mb-2 pb-2 border-bottom last-border-none">
                                    <h6 class="fw-bold mb-0 text-dark">{{ ed.facility_name }} <small class="text-muted">({{ ed.facility_type }})</small></h6>
                                    <p v-if="ed.facility_majority" class="small text-primary mb-0">{{ ed.facility_majority }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Certifications -->
                        <div class="col-md-6" v-if="rec.worker.worker_cv && rec.worker.worker_cv.certifications && rec.worker.worker_cv.certifications.length">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-award me-1"></i> <?= __('Certifications') ?></h6>
                                <div v-for="(c, cIdx) in rec.worker.worker_cv.certifications" :key="'c-'+cIdx" class="mb-2 pb-2 border-bottom last-border-none">
                                    <h6 class="fw-bold mb-0 text-dark">{{ c.cert_name }}</h6>
                                    <p v-if="c.cert_majority" class="small text-muted mb-0">{{ c.cert_majority }}</p>
                                    <a v-if="c.cert" :href="c.cert" target="_blank" class="small text-primary text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right me-1"></i><?= __('View Credential') ?>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Projects -->
                        <div class="col-12" v-if="rec.worker.worker_cv && rec.worker.worker_cv.projects">
                            <div class="card border rounded-3 p-3 h-100 shadow-sm">
                                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-folder-check me-1"></i> <?= __('Projects') ?></h6>
                                <p class="mb-0 text-secondary preline-content">{{ rec.worker.worker_cv.projects }}</p>
                            </div>
                        </div>

                        <!-- Fallback for custom or empty keys -->
                        <div class="col-12" v-if="!rec.worker.worker_cv || Object.keys(rec.worker.worker_cv).length === 0">
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-file-earmark-x fs-1 text-secondary mb-2"></i>
                                <p><?= __('No CV content currently recorded for this worker.') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <?= __('Close') ?>
                </button>
            </div>
        </div>
    </div>
</div>
