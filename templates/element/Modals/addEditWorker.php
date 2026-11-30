<div class="modal fade" id="addEditWorker_mdl" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="listing-modal-1 modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">
                    <span v-if="!rec.worker.id"><i class="bi bi-person-plus"></i>&nbsp;<?= __('Add Worker') ?></span>
                    <span v-if="rec.worker.id"><i class="bi bi-pencil"></i>&nbsp;<?= __('Edit Worker') ?></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
            </div>
            <div class="modal-body">
                <button type="button" id="worker_btn" class="hideIt" @click="
                    doGet('/admin/workers/index?list=1', 'list', 'workers');
                    rec.worker.id > 0 ? '' : newEntity('worker');
                    closeModal('#addEditWorker_mdl');
                "></button>

                <form class="row" id="worker_form" @submit.prevent="
                    rec.worker.img = filesInfo.worker_photo;
                    doSave(rec.worker, 'worker', 'workers', '#worker_btn', '#worker_preloader');
                ">
                    <!-- Nav Tabs for Basic Info vs CV Sections -->
                    <div class="col-12 mb-3">
                        <ul class="nav nav-pills nav-fill bg-light p-1 rounded-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-bold" id="worker-info-tab" data-bs-toggle="pill" data-bs-target="#worker-info-panel" type="button" role="tab">
                                    <i class="bi bi-person me-1"></i> <?= __('Basic Information') ?>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold" id="worker-cv-tab" data-bs-toggle="pill" data-bs-target="#worker-cv-panel" type="button" role="tab">
                                    <i class="bi bi-file-earmark-person me-1"></i> <?= __('CV Details') ?>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content col-12">
                        <!-- TAB 1: BASIC INFORMATION -->
                        <div class="tab-pane fade show active" id="worker-info-panel" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Worker Full Name') ?> <span class="text-danger">*</span></label>
                                    <div class="div">
                                        <?= $this->Form->control('worker_name', [
                                            'class' => 'form-control has-feedback-left',
                                            'label' => false,
                                            'type' => 'text',
                                            'v-model' => 'rec.worker.worker_name',
                                            'placeholder' => __('e.g. John Doe, Senior Engineer'),
                                            'required' => true,
                                        ]) ?>
                                        <span class="bi bi-person form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Email') ?></label>
                                    <div class="div">
                                        <?= $this->Form->control('worker_email', [
                                            'class' => 'form-control has-feedback-left',
                                            'label' => false,
                                            'type' => 'email',
                                            'v-model' => 'rec.worker.worker_email',
                                            'placeholder' => __('worker@company.com'),
                                        ]) ?>
                                        <span class="bi bi-envelope form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Mobile Phone') ?></label>
                                    <div class="div">
                                        <?= $this->Form->control('worker_mobile', [
                                            'class' => 'form-control has-feedback-left',
                                            'label' => false,
                                            'type' => 'text',
                                            'v-model' => 'rec.worker.worker_mobile',
                                            'placeholder' => __('+90 555 123 4567'),
                                        ]) ?>
                                        <span class="bi bi-phone form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Category / Specialization') ?></label>
                                    <div class="div">
                                        <?= $this->Form->control('category_id', [
                                            'class' => 'form-control has-feedback-left',
                                            'label' => false,
                                            'type' => 'select',
                                            'empty' => __('Select Category'),
                                            'options' => $categories ?? [],
                                            'v-model' => 'rec.worker.category_id',
                                        ]) ?>
                                        <span class="bi bi-tags form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Country') ?></label>
                                    <div class="div">
                                        <?= $this->Form->control('worker_country', [
                                            'class' => 'form-control has-feedback-left',
                                            'label' => false,
                                            'type' => 'text',
                                            'v-model' => 'rec.worker.worker_country',
                                            'placeholder' => __('e.g. United Arab Emirates, Turkey'),
                                        ]) ?>
                                        <span class="bi bi-globe form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('City') ?></label>
                                    <div class="div">
                                        <?= $this->Form->control('worker_city', [
                                            'class' => 'form-control has-feedback-left',
                                            'label' => false,
                                            'type' => 'text',
                                            'v-model' => 'rec.worker.worker_city',
                                            'placeholder' => __('e.g. Dubai, Istanbul'),
                                        ]) ?>
                                        <span class="bi bi-geo-alt form-control-feedback left" aria-hidden="true"></span>
                                    </div>
                                </div>

                                <!-- Worker Photo Uploadable -->
                                <div class="col-md-12 form-group mb-3">
                                    <label class="form-label fw-semibold"><?= __('Worker Photo') ?></label>
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <label class="btn btn-outline-primary mb-0">
                                            <i class="bi bi-upload me-1"></i> <?= __('Upload Photo') ?>
                                            <?= $this->Form->control('worker_photo_file', [
                                                'class' => 'hideIt',
                                                'label' => false,
                                                'type' => 'file',
                                                'v-file-model' => 'files.worker_photo',
                                                'accept' => '.png,.jpeg,.jpg,.webp',
                                            ]) ?>
                                        </label>
                                        <div class="d-flex align-items-center gap-2">
                                            <img
                                                class="rounded-circle border shadow-sm worker-avatar-thumb"
                                                :src="getPhoto('', rec.worker.worker_photo, 'workers')"
                                                alt=""
                                                v-if="rec.worker.worker_photo && !filesInfo.worker_photo[0]">
                                            <img
                                                class="rounded-circle border shadow-sm worker-avatar-thumb"
                                                :src="filesInfo.worker_photo[0].tmp_name"
                                                alt=""
                                                v-if="filesInfo.worker_photo[0]">
                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                v-if="filesInfo.worker_photo[0]"
                                                @click="filesInfo.worker_photo = []; files.worker_photo = [];">
                                                <i class="bi bi-x-lg"></i> <?= __('Remove') ?>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Template selection with Thumbnails -->
                                <div class="col-md-12 form-group mb-3">
                                    <label class="form-label fw-semibold d-block mb-2"><?= __('Card Template') ?></label>
                                    <div class="row g-3">
                                        <div class="col-6 col-sm-4 col-md-3" v-for="t in <?= htmlspecialchars(json_encode(array_map(function($t) use ($app_folder) {
                                            return [
                                                'id' => $t->id,
                                                'tmplt_name' => $t->tmplt_name,
                                                'thumb' => !empty($t->tmplt_photo) ? $app_folder . '/img/tmplts_photos/thumb/' . $t->tmplt_photo : $app_folder . '/img/no-image.png'
                                            ];
                                        }, $allTmplts ?? [])), ENT_QUOTES, 'UTF-8') ?>" :key="t.id">
                                            <div class="card h-100 cursor-pointer text-center p-2 border-2 transition-all"
                                                 :class="rec.worker.tmplt_id == t.id ? 'border-primary shadow-sm bg-light' : 'border-light-subtle'"
                                                 @click="rec.worker.tmplt_id = t.id">
                                                <div class="rounded-3 overflow-hidden mb-2 bg-white d-flex align-items-center justify-content-center worker-card-thumb-wrap">
                                                    <img :src="t.thumb" alt="" class="img-fluid worker-card-thumb-img">
                                                </div>
                                                <div class="fw-semibold small text-truncate">{{ t.tmplt_name }}</div>
                                                <div class="mt-1" v-if="rec.worker.tmplt_id == t.id">
                                                    <span class="badge bg-primary rounded-pill"><i class="bi bi-check2"></i> <?= __('Selected') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Short Headline / Bio Full Width Textarea -->
                                <div class="col-md-12 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Short Headline / Bio') ?></label>
                                    <?= $this->Form->textarea('worker_shortdesc', [
                                        'class' => 'form-control',
                                        'rows' => 3,
                                        'v-model' => 'rec.worker.worker_shortdesc',
                                        'placeholder' => __('Brief one-liner or role summary (e.g. Senior Full-Stack CakePHP & Vue Architect)'),
                                    ]) ?>
                                </div>

                                <div class="col-md-12 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Address') ?></label>
                                    <?= $this->Form->textarea('worker_address', [
                                        'class' => 'form-control',
                                        'rows' => 2,
                                        'v-model' => 'rec.worker.worker_address',
                                        'placeholder' => __('Office / Residential Address'),
                                    ]) ?>
                                </div>

                                <div class="col-md-6 form-group has-feedback mb-3">
                                    <label class="form-label fw-semibold"><?= __('Status') ?></label>
                                    <?= $this->Form->control('rec_state', [
                                        'class' => 'form-control',
                                        'label' => false,
                                        'type' => 'select',
                                        'options' => [1 => __('Active'), 0 => __('Inactive')],
                                        'v-model' => 'rec.worker.rec_state',
                                    ]) ?>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: IDEAL CV STRUCTURE (JSON SECTIONS) -->
                        <div class="tab-pane fade" id="worker-cv-panel" role="tabpanel">
                            <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-3">
                                <i class="bi bi-info-circle-fill fs-4 me-2"></i>
                                <div>
                                    <strong><?= __('CV Details') ?>:</strong>
                                    <?= __('The CV is stored as clean JSON sections (Personal Summary, Skills, Work Experience, Education, Certifications, Languages, Projects) for ATS-friendly parsing and modular rendering.') ?>
                                </div>
                            </div>

                            <div class="row" v-if="rec.worker && rec.worker.worker_cv">
                                <!-- 1. Personal Summary (string) -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold text-primary fs-6">
                                        <i class="bi bi-card-text me-1"></i> <?= __('1. Personal Summary') ?>
                                    </label>
                                    <textarea class="form-control" rows="3"
                                        placeholder="<?= __('Concise professional overview, career highlights, strengths...') ?>"
                                        v-model="rec.worker.worker_cv.personal_summary"></textarea>
                                </div>

                                <!-- 2. Skills: [{"skill_name":"", "strength":"8( out of 10)"}] -->
                                <div class="col-md-12 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold text-primary fs-6 mb-0">
                                            <i class="bi bi-tools me-1"></i> <?= __('2. Skills') ?>
                                        </label>
                                    </div>
                                    <div class="border rounded p-3 bg-light">
                                        <div v-for="(item, idx) in rec.worker.worker_cv.skills" :key="'skill-'+idx" class="card p-3 mb-2 border shadow-sm">
                                            <div class="row g-2 align-items-end">
                                                <div class="col-md-7">
                                                    <label class="form-label small fw-semibold"><?= __('Skill Name') ?></label>
                                                    <input type="text" class="form-control" v-model="item.skill_name" placeholder="<?= __('e.g. PHP / CakePHP') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold"><?= __('Strength (1-10)') ?></label>
                                                    <select class="form-select" v-model="item.strength">
                                                        <option value=""><?= __('Select Strength') ?></option>
                                                        <option v-for="n in 10" :key="n" :value="n + '( out of 10)'">{{ n }} / 10</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm w-100" @click="rec.worker.worker_cv.skills.splice(idx, 1)" title="<?= __('Remove Skill') ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!rec.worker.worker_cv.skills || rec.worker.worker_cv.skills.length === 0" class="text-muted small mb-2 text-center py-2">
                                            <?= __('No skills added yet.') ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" @click="rec.worker.worker_cv.skills.push({skill_name: '', strength: ''})">
                                            <i class="bi bi-plus-circle me-1"></i> <?= __('Add Skill') ?>
                                        </button>
                                    </div>
                                </div>

                                <!-- 3. Work Experience: [{"company":"Company name", "role":"Role", "skills":"Skills used", "duty":"Duty"}] -->
                                <div class="col-md-12 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold text-primary fs-6 mb-0">
                                            <i class="bi bi-briefcase me-1"></i> <?= __('3. Work Experience') ?>
                                        </label>
                                    </div>
                                    <div class="border rounded p-3 bg-light">
                                        <div v-for="(item, idx) in rec.worker.worker_cv.work_experience" :key="'exp-'+idx" class="card p-3 mb-2 border shadow-sm">
                                            <div class="row g-2">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold"><?= __('Company Name') ?></label>
                                                    <input type="text" class="form-control" v-model="item.company" placeholder="<?= __('Company name') ?>">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label small fw-semibold"><?= __('Role') ?></label>
                                                    <input type="text" class="form-control" v-model="item.role" placeholder="<?= __('Role') ?>">
                                                </div>
                                                <div class="col-md-1 text-end align-self-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm w-100" @click="rec.worker.worker_cv.work_experience.splice(idx, 1)" title="<?= __('Remove Experience') ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold"><?= __('Skills Used') ?></label>
                                                    <input type="text" class="form-control" v-model="item.skills" placeholder="<?= __('Skills used') ?>">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold"><?= __('Duty') ?></label>
                                                    <input type="text" class="form-control" v-model="item.duty" placeholder="<?= __('Duty / Responsibilities') ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!rec.worker.worker_cv.work_experience || rec.worker.worker_cv.work_experience.length === 0" class="text-muted small mb-2 text-center py-2">
                                            <?= __('No work experience added yet.') ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" @click="rec.worker.worker_cv.work_experience.push({company: '', role: '', skills: '', duty: ''})">
                                            <i class="bi bi-plus-circle me-1"></i> <?= __('Add Experience') ?>
                                        </button>
                                    </div>
                                </div>

                                <!-- 4. Education: [{"facility_type":"school, college", "facility_name":"school name", "facility_majority":"Telecom, IT etc"}] -->
                                <div class="col-md-12 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold text-primary fs-6 mb-0">
                                            <i class="bi bi-mortarboard me-1"></i> <?= __('4. Education') ?>
                                        </label>
                                    </div>
                                    <div class="border rounded p-3 bg-light">
                                        <div v-for="(item, idx) in rec.worker.worker_cv.education" :key="'edu-'+idx" class="card p-3 mb-2 border shadow-sm">
                                            <div class="row g-2 align-items-end">
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-semibold"><?= __('Institution Type') ?></label>
                                                    <select class="form-select" v-model="item.facility_type">
                                                        <option value=""><?= __('Select Type') ?></option>
                                                        <option value="School"><?= __('School') ?></option>
                                                        <option value="Institute"><?= __('Institute') ?></option>
                                                        <option value="University"><?= __('University') ?></option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold"><?= __('Facility Name') ?></label>
                                                    <input type="text" class="form-control" v-model="item.facility_name" placeholder="<?= __('school / university name') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold"><?= __('Major / Specialization') ?></label>
                                                    <input type="text" class="form-control" v-model="item.facility_majority" placeholder="<?= __('Telecom, IT, CS etc') ?>">
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm w-100" @click="rec.worker.worker_cv.education.splice(idx, 1)" title="<?= __('Remove Education') ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!rec.worker.worker_cv.education || rec.worker.worker_cv.education.length === 0" class="text-muted small mb-2 text-center py-2">
                                            <?= __('No education entries added yet.') ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" @click="rec.worker.worker_cv.education.push({facility_type: '', facility_name: '', facility_majority: ''})">
                                            <i class="bi bi-plus-circle me-1"></i> <?= __('Add Education') ?>
                                        </button>
                                    </div>
                                </div>

                                <!-- 5. Certifications: [{"cert_name":"Certficate name", "cert_majority":"", "cert":"cert url"}] -->
                                <div class="col-md-12 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold text-primary fs-6 mb-0">
                                            <i class="bi bi-award me-1"></i> <?= __('5. Certifications') ?>
                                        </label>
                                    </div>
                                    <div class="border rounded p-3 bg-light">
                                        <div v-for="(item, idx) in rec.worker.worker_cv.certifications" :key="'cert-'+idx" class="card p-3 mb-2 border shadow-sm">
                                            <div class="row g-2 align-items-end">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold"><?= __('Certificate Name') ?></label>
                                                    <input type="text" class="form-control" v-model="item.cert_name" placeholder="<?= __('Certificate name') ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-semibold"><?= __('Field / Majority') ?></label>
                                                    <input type="text" class="form-control" v-model="item.cert_majority" placeholder="<?= __('e.g. Cloud Architecture') ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-semibold"><?= __('Certificate URL') ?></label>
                                                    <input type="text" class="form-control" v-model="item.cert" placeholder="<?= __('e.g. https://...') ?>">
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm w-100" @click="rec.worker.worker_cv.certifications.splice(idx, 1)" title="<?= __('Remove Certificate') ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!rec.worker.worker_cv.certifications || rec.worker.worker_cv.certifications.length === 0" class="text-muted small mb-2 text-center py-2">
                                            <?= __('No certifications added yet.') ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" @click="rec.worker.worker_cv.certifications.push({cert_name: '', cert_majority: '', cert: ''})">
                                            <i class="bi bi-plus-circle me-1"></i> <?= __('Add Certification') ?>
                                        </button>
                                    </div>
                                </div>

                                <!-- 6. Languages: [{"language":"Arabic", "level":"Native"}] -->
                                <div class="col-md-12 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold text-primary fs-6 mb-0">
                                            <i class="bi bi-translate me-1"></i> <?= __('6. Languages') ?>
                                        </label>
                                    </div>
                                    <div class="border rounded p-3 bg-light">
                                        <div v-for="(item, idx) in rec.worker.worker_cv.languages" :key="'lang-'+idx" class="card p-3 mb-2 border shadow-sm">
                                            <div class="row g-2 align-items-end">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold"><?= __('Language') ?></label>
                                                    <input type="text" class="form-control" v-model="item.language" placeholder="<?= __('e.g. Arabic, English') ?>">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label small fw-semibold"><?= __('Proficiency Level') ?></label>
                                                    <select class="form-select" v-model="item.level">
                                                        <option value=""><?= __('Select Level') ?></option>
                                                        <option value="Basic"><?= __('Basic') ?></option>
                                                        <option value="Good"><?= __('Good') ?></option>
                                                        <option value="Professional"><?= __('Professional') ?></option>
                                                        <option value="Native"><?= __('Native') ?></option>
                                                    </select>
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm w-100" @click="rec.worker.worker_cv.languages.splice(idx, 1)" title="<?= __('Remove Language') ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="!rec.worker.worker_cv.languages || rec.worker.worker_cv.languages.length === 0" class="text-muted small mb-2 text-center py-2">
                                            <?= __('No languages added yet.') ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" @click="rec.worker.worker_cv.languages.push({language: '', level: ''})">
                                            <i class="bi bi-plus-circle me-1"></i> <?= __('Add Language') ?>
                                        </button>
                                    </div>
                                </div>

                                <!-- 7. Projects (string) -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold text-primary fs-6">
                                        <i class="bi bi-folder-check me-1"></i> <?= __('7. Projects') ?>
                                    </label>
                                    <textarea class="form-control" rows="3"
                                        placeholder="<?= __('Notable projects, portfolio links, or key case studies...') ?>"
                                        v-model="rec.worker.worker_cv.projects"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-3 pt-3 border-top d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i> <?= __('Cancel') ?>
                        </button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" id="worker_preloader">
                            <span></span> <i class="bi bi-save me-1"></i> <?= __('Save Worker') ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
