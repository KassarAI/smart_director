<?php
/**
 * User Dashboard Template
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var array $categories
 * @var array $tmplts
 */
$userInitials = strtoupper(substr((string)($user->user_fullname ?: 'U'), 0, 1));
$configs = is_string($user->user_configs) ? json_decode($user->user_configs, true) : (array)($user->user_configs ?? []);
$companyConfigs = !empty($user->company) ? (is_string($user->company->company_configs) ? json_decode($user->company->company_configs, true) : (array)($user->company->company_configs ?? [])) : [];

$dashboardInitialData = [
    'user' => [
        'user_fullname' => $user->user_fullname ?? '',
        'email' => $user->email ?? '',
        'user_job' => $user->user_job ?? '',
        'user_mobile' => $user->user_mobile ?? '',
        'user_phone' => $user->user_phone ?? '',
        'user_country' => $user->user_country ?? '',
        'user_city' => $user->user_city ?? '',
        'user_address' => $user->user_address ?? '',
        'user_shortdesc' => $user->user_shortdesc ?? '',
        'user_desc' => $user->user_desc ?? '',
        'password' => '',
        'user_configs' => $configs ?: new \stdClass()
    ],
    'company' => [
        'id' => $user->company->id ?? null,
        'company_name' => $user->company->company_name ?? '',
        'category_id' => $user->company->category_id ?? '',
        'tmplt_id' => $user->company->tmplt_id ?? '',
        'company_email' => $user->company->company_email ?? '',
        'company_mobile' => $user->company->company_mobile ?? '',
        'company_phone' => $user->company->company_phone ?? '',
        'company_country' => $user->company->company_country ?? '',
        'company_city' => $user->company->company_city ?? '',
        'company_address' => $user->company->company_address ?? '',
        'company_shortdesc' => $user->company->company_shortdesc ?? '',
        'company_desc' => $user->company->company_desc ?? '',
        'company_configs' => $companyConfigs ?: new \stdClass()
    ],
];

// Business card builder data (read by webroot/js/vcard.js)
$cardData = $cardData ?? [];
$cardData['i18n'] = [
    'loadFail' => __('Could not load this template, please try again'),
    'logoInvalid' => __('The logo must be a PNG, JPG or WebP image of up to 2 MB'),
    'imageFail' => __('Could not create the image, please try again'),
    'linkCopied' => __('Card link copied'),
    'copyFail' => __('Could not copy the link'),
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE;

// "My Offers" / "My Demands" tabs (read by webroot/js/listings.js)
$listingData = $listingData ?? [];
$listingData['i18n'] = [
    'add_offers' => __('Add Offer'),
    'edit_offers' => __('Edit Offer'),
    'add_demands' => __('Add Demand'),
    'edit_demands' => __('Edit Demand'),
    'delete_offers' => __('Delete the offer "{0}"? Its photos are deleted too.'),
    'delete_demands' => __('Delete the demand "{0}"? Its photos are deleted too.'),
    'photo_invalid' => __('Photos must be PNG, JPG or WebP images of up to 3 MB each'),
    'photo_max' => __('You can add up to {0} photos', (int)($listingData['max_photos'] ?? 5)),
];

// The dashboard is a Vue app; none of these are part of the site-wide bundle
$this->Html->script(['vue.min', 'purify.min', 'qrcode', 'html2canvas.min', 'vcard', 'listings'], ['block' => true]);
?>

<script type="application/json" id="userDashboardData"><?= json_encode($dashboardInitialData, $jsonFlags) ?></script>
<script type="application/json" id="userCardData"><?= json_encode($cardData, $jsonFlags) ?></script>
<script type="application/json" id="userListingsData"><?= json_encode($listingData, $jsonFlags) ?></script>

<div class="user-dash-wrapper" id="userDashboardApp">
  <div class="container">
    
    <!-- Hero Banner with User Quick Summary -->
    <div class="user-hero-card">
      <div class="row align-items-center g-4">
        <div class="col-lg-8 d-flex align-items-center gap-3 flex-wrap">
          <div class="user-avatar-circle">
            <?= h($userInitials) ?>
          </div>
          <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <h2 class="mb-0 fw-bold text-white"><?= h($user->user_fullname ?: __('User')) ?></h2>
              <span class="badge bg-warning text-dark fw-bold text-uppercase px-2 py-1"><?= h($user->user_role ?: 'user') ?></span>
            </div>
            <p class="mb-0 text-white-50 mt-1">
              <i class="fa-solid fa-envelope me-1"></i> <?= h($user->email) ?>
              <?php if (!empty($user->user_job)): ?>
                <span class="mx-2">•</span> <i class="fa-solid fa-briefcase me-1"></i> <?= h($user->user_job) ?>
              <?php endif; ?>
              <?php if (!empty($user->user_city) || !empty($user->user_country)): ?>
                <span class="mx-2">•</span> <i class="fa-solid fa-location-dot me-1"></i> <?= h(trim(($user->user_city ?? '') . ' ' . ($user->user_country ?? ''))) ?>
              <?php endif; ?>
            </p>
          </div>
        </div>
        <div class="col-lg-4 text-lg-end" v-cloak>
          <a v-if="cardSaved" :href="cardUrl" target="_blank" rel="noopener" class="btn btn-warning fw-semibold px-3 py-2">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> <?= __('View My Public Card') ?>
          </a>
          <button v-else type="button" class="btn btn-warning fw-semibold px-3 py-2" @click="activeTab = 'card'">
            <i class="fa-solid fa-id-card me-1"></i> <?= __('Create My Business Card') ?>
          </button>
        </div>
      </div>
    </div>

    <!-- Metric Counters -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="dash-metric-card">
          <div class="dash-metric-icon gold">
            <i class="fa-solid fa-building"></i>
          </div>
          <div>
            <div class="dash-metric-number"><?= !empty($user->company_id) ? '1' : '0' ?></div>
            <div class="dash-metric-label"><?= __('Linked Business Profile') ?></div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="dash-metric-card">
          <div class="dash-metric-icon purple">
            <i class="fa-solid fa-id-badge"></i>
          </div>
          <div>
            <div class="dash-metric-number">{{ stats.workers_count || 0 }}</div>
            <div class="dash-metric-label"><?= __('Verified Talents Directory') ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="mb-4">
      <nav class="dash-nav-pills">
        <button class="nav-link" :class="{active: activeTab === 'card'}" @click="activeTab = 'card'">
          <i class="fa-solid fa-id-card"></i> <?= __('My Business Card') ?>
        </button>
        <button class="nav-link" :class="{active: activeTab === 'profile'}" @click="activeTab = 'profile'">
          <i class="fa-solid fa-user-pen"></i> <?= __('My Profile & Info') ?>
        </button>
        <button class="nav-link" :class="{active: activeTab === 'company'}" @click="activeTab = 'company'">
          <i class="fa-solid fa-building-flag"></i> <?= __('Company & vCard') ?>
        </button>
        <button class="nav-link" :class="{active: activeTab === 'offers'}" @click="activeTab = 'offers'">
          <i class="fa-solid fa-bullhorn"></i> <?= __('My Offers') ?>
          <span class="dash-tab-count" v-cloak v-if="listings.offers.total">{{ listings.offers.total }}</span>
        </button>
        <button class="nav-link" :class="{active: activeTab === 'demands'}" @click="activeTab = 'demands'">
          <i class="fa-solid fa-clipboard-question"></i> <?= __('My Demands') ?>
          <span class="dash-tab-count" v-cloak v-if="listings.demands.total">{{ listings.demands.total }}</span>
        </button>
      </nav>
    </div>

    <!-- TAB 0: MY BUSINESS CARD -->
    <div v-show="activeTab === 'card'" class="dash-panel-card">
      <div class="dash-panel-header">
        <h4 class="dash-panel-title">
          <i class="fa-solid fa-id-card text-primary"></i> <?= __('My Digital Business Card') ?>
        </h4>
        <div v-cloak>
          <span class="dash-badge active" v-if="cardIsLive"><i class="fa-solid fa-circle-check"></i> <?= __('Live') ?></span>
          <span class="dash-badge inactive" v-else-if="cardSaved"><i class="fa-solid fa-pen"></i> <?= __('Unsaved changes') ?></span>
          <span class="dash-badge inactive" v-else><i class="fa-solid fa-eye-slash"></i> <?= __('Not published yet') ?></span>
        </div>
      </div>
      <div class="dash-panel-body">
        <div class="row g-4">

          <!-- Card details -->
          <div class="col-lg-7">

            <!-- Template -->
            <div class="card-builder-tmplt" v-cloak>
              <img v-if="cardTemplate && cardTemplate.photo" :src="cardPhotoBase + cardTemplate.photo" :alt="cardTemplate.name" class="card-builder-tmplt-thumb">
              <div class="flex-grow-1 min-w-0">
                <div class="card-builder-label"><?= __('Template') ?></div>
                <div class="fw-semibold text-dark text-truncate">
                  <span v-if="cardTemplate">{{ cardTemplate.name }}</span>
                  <span v-else><?= __('No template selected') ?></span>
                </div>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary" @click="cardPicker = !cardPicker">
                <i class="fa-solid fa-swatchbook me-1"></i>
                <span v-if="cardPicker"><?= __('Close') ?></span><span v-else><?= __('Change') ?></span>
              </button>
            </div>

            <div class="card-builder-picker" v-if="cardPicker">
              <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-3">
                <select class="form-select form-select-sm w-auto" v-model="cardPickerCategory" aria-label="<?= __('Category') ?>">
                  <option value=""><?= __('All categories') ?></option>
                  <option v-for="cat in cardCategories" :key="cat" :value="cat">{{ cat }}</option>
                </select>
                <a href="<?= $this->Url->build('/tmplts') ?>" class="small fw-semibold text-decoration-underline"><?= __('Browse the full gallery') ?></a>
              </div>
              <div class="card-builder-picker-grid">
                <button type="button" class="card-builder-pick" v-for="t in cardPickerList" :key="'pick-' + t.id"
                        :class="{active: t.id === cardTmpltId}" @click="pickCardTemplate(t.id)" :title="t.name">
                  <img :src="cardPhotoBase + t.photo" :alt="t.name" loading="lazy">
                  <span>{{ t.style }}</span>
                </button>
              </div>
            </div>

            <form @submit.prevent="saveCard" class="mt-4">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_name"><?= __('Name on card') ?> *</label>
                  <input type="text" class="form-control" id="card_name" v-model="cardForm.name" maxlength="160" required placeholder="<?= h(__('John Doe')) ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_role"><?= __('Job title') ?></label>
                  <input type="text" class="form-control" id="card_role" v-model="cardForm.role" maxlength="160" placeholder="<?= __('e.g. Sales Manager') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_company"><?= __('Company') ?></label>
                  <input type="text" class="form-control" id="card_company" v-model="cardForm.company" maxlength="160" placeholder="<?= __('Company / Brand Name') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_phone"><?= __('Phone') ?></label>
                  <input type="tel" class="form-control" id="card_phone" v-model="cardForm.phone" maxlength="160" placeholder="+90 555 123 45 67">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_email"><?= __('Email') ?></label>
                  <input type="email" class="form-control" id="card_email" v-model="cardForm.email" maxlength="160" placeholder="name@company.com">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_website"><?= __('Website') ?></label>
                  <input type="text" class="form-control" id="card_website" v-model="cardForm.website" maxlength="160" placeholder="company.com">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_location"><?= __('Location') ?></label>
                  <input type="text" class="form-control" id="card_location" v-model="cardForm.location" maxlength="160" placeholder="<?= __('City, Country') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="card_bio"><?= __('Tagline') ?></label>
                  <input type="text" class="form-control" id="card_bio" v-model="cardForm.bio" maxlength="160" placeholder="<?= __('A short line about what you do') ?>">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold"><?= __('Logo') ?></label>
                  <div class="card-builder-logo" v-cloak>
                    <div class="card-builder-logo-box">
                      <img v-if="cardLogoUrl" :src="cardLogoUrl" alt="<?= __('Logo') ?>">
                      <i v-else class="fa-regular fa-image"></i>
                    </div>
                    <label class="btn btn-sm btn-light mb-0">
                      <i class="fa-solid fa-upload me-1"></i>
                      <span v-if="cardLogoUrl"><?= __('Replace logo') ?></span><span v-else><?= __('Upload logo') ?></span>
                      <input type="file" class="d-none" accept="image/png,image/jpeg,image/webp" @change="onCardLogo">
                    </label>
                    <button type="button" class="btn btn-sm btn-light text-danger" v-if="cardLogoUrl" @click="removeCardLogo">
                      <i class="fa-solid fa-trash-can me-1"></i> <?= __('Remove') ?>
                    </button>
                    <small class="text-muted"><?= __('PNG, JPG or WebP, up to 2 MB. Without a logo the card shows your initials.') ?></small>
                  </div>
                </div>
              </div>
              <p class="text-muted small mt-3 mb-0"><?= __('Empty fields are left off the card. Everything you save here is visible to anyone who opens your card link or scans its QR code.') ?></p>
              <div class="text-end mt-3 pt-3 border-top">
                <button type="submit" class="btn btn-primary px-4 py-2" :disabled="cardBusy.save">
                  <span v-if="cardBusy.save" class="spinner-border spinner-border-sm me-1"></span>
                  <i class="fa-solid fa-floppy-disk me-1" v-else></i> <?= __('Save & Publish Card') ?>
                </button>
              </div>
            </form>
          </div>

          <!-- Live preview -->
          <div class="col-lg-5">
            <div class="card-builder-preview">
              <div class="card-builder-label mb-2"><?= __('Live preview') ?></div>
              <div class="vcard-stage" :class="{'is-loading': cardBusy.load}">
                <div ref="cardPreview" class="vcard-mount"></div>
              </div>

              <div class="card-builder-actions" v-cloak>
                <button type="button" class="btn btn-sm btn-light" @click="downloadCardImage" :disabled="cardBusy.image">
                  <span v-if="cardBusy.image" class="spinner-border spinner-border-sm me-1"></span>
                  <i class="fa-solid fa-image me-1" v-else></i> <?= __('Save as image') ?>
                </button>
                <button type="button" class="btn btn-sm btn-light" @click="downloadCardContact">
                  <i class="fa-solid fa-address-card me-1"></i> <?= __('Save contact') ?>
                </button>
                <button type="button" class="btn btn-sm btn-light" @click="shareCard" :disabled="!cardSaved">
                  <i class="fa-solid fa-share-nodes me-1"></i> <?= __('Share') ?>
                </button>
              </div>

              <div class="card-builder-link" v-cloak v-if="cardSaved">
                <input type="text" class="form-control form-control-sm" :value="cardUrl" readonly aria-label="<?= __('Public card link') ?>" @focus="$event.target.select()">
                <button type="button" class="btn btn-sm btn-outline-primary" @click="copyCardLink" title="<?= __('Copy link') ?>"><i class="fa-solid fa-copy"></i></button>
                <a :href="cardUrl" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" title="<?= __('Open public card') ?>"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
              </div>
              <p class="text-muted small mb-0 mt-2" v-cloak v-if="cardSaved && cardDirty"><?= __('The public card still shows your last saved version.') ?></p>
              <p class="text-muted small mb-0 mt-2" v-cloak v-if="!cardSaved"><?= __('Save the card to get its public link. The QR code on the card opens that link.') ?></p>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- TAB 1: USER PROFILE -->
    <div v-show="activeTab === 'profile'" class="dash-panel-card">
      <div class="dash-panel-header">
        <h4 class="dash-panel-title">
          <i class="fa-solid fa-user-gear text-primary"></i> <?= __('Edit Personal & Contact Profile') ?>
        </h4>
        <small class="text-muted"><?= __('Update your public presence, vCard links, and contact channels') ?></small>
      </div>
      <div class="dash-panel-body">
        <form @submit.prevent="saveProfile">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Full Name') ?> *</label>
              <input type="text" class="form-control" v-model="profileForm.user_fullname" required placeholder="<?= h(__('John Doe')) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Email Address') ?> *</label>
              <input type="email" class="form-control" v-model="profileForm.email" required placeholder="name@company.com">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Job Title / Profession') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_job" placeholder="<?= __('e.g. Senior Business Consultant') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold"><?= __('Mobile Number') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_mobile" placeholder="+1234567890">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold"><?= __('Office / Phone') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_phone" placeholder="+1234567890">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold"><?= __('Country') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_country" placeholder="<?= __('Country') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold"><?= __('City') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_city" placeholder="<?= __('City') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold"><?= __('Address') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_address" placeholder="<?= __('Street, Office No.') ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold"><?= __('Short Bio / Tagline') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_shortdesc" placeholder="<?= __('A concise one-line presentation') ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold"><?= __('About & Detailed Description') ?></label>
              <textarea class="form-control" rows="4" v-model="profileForm.user_desc" placeholder="<?= __('Describe your expertise, background, and services...') ?>"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('WhatsApp Pre-filled Message') ?></label>
              <input type="text" class="form-control" v-model="profileForm.user_configs.whatsapp_message" placeholder="<?= __('Hello, I would like to inquire about...') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Change Password (leave blank to keep current)') ?></label>
              <input type="password" class="form-control" v-model="profileForm.password" placeholder="••••••••">
            </div>
          </div>
          <div class="text-end mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary px-4 py-2" :disabled="loading.profile">
              <span v-if="loading.profile" class="spinner-border spinner-border-sm me-1"></span>
              <i class="fa-solid fa-floppy-disk me-1" v-else></i> <?= __('Save Profile Changes') ?>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- TAB 2: MY BUSINESS / COMPANY -->
    <div v-show="activeTab === 'company'" class="dash-panel-card">
      <div class="dash-panel-header">
        <h4 class="dash-panel-title">
          <i class="fa-solid fa-building-shield text-warning"></i> <?= __('Company Profile & Business vCard') ?>
        </h4>
        <div>
          <?php if (!empty($user->company_id)): ?>
            <a href="<?= $this->Url->build('/companies/view/' . $user->company_id) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
              <i class="fa-solid fa-eye me-1"></i> <?= __('View Live Card') ?>
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="dash-panel-body">
        <form @submit.prevent="saveCompany">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Company Name') ?> *</label>
              <input type="text" class="form-control" v-model="companyForm.company_name" required placeholder="<?= __('Company / Brand Name') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Business Category') ?></label>
              <select class="form-select" v-model="companyForm.category_id">
                <option value=""><?= __('Select Category') ?></option>
                <?php foreach ($categories as $catId => $catName): ?>
                  <option :value="<?= (int)$catId ?>"><?= h($catName) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('vCard Theme Template') ?></label>
              <select class="form-select" v-model="companyForm.tmplt_id">
                <option value=""><?= __('Default Template') ?></option>
                <?php foreach ($tmplts as $tId => $tName): ?>
                  <option :value="<?= (int)$tId ?>"><?= h($tName) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Company Official Email') ?></label>
              <input type="email" class="form-control" v-model="companyForm.company_email" placeholder="contact@company.com">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Primary Mobile') ?></label>
              <input type="text" class="form-control" v-model="companyForm.company_mobile" placeholder="+1234567890">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Landline / Office Phone') ?></label>
              <input type="text" class="form-control" v-model="companyForm.company_phone" placeholder="+1234567890">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('Country') ?></label>
              <input type="text" class="form-control" v-model="companyForm.company_country" placeholder="<?= __('Country') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold"><?= __('City') ?></label>
              <input type="text" class="form-control" v-model="companyForm.company_city" placeholder="<?= __('City') ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold"><?= __('Address') ?></label>
              <input type="text" class="form-control" v-model="companyForm.company_address" placeholder="<?= __('Physical Office Address') ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold"><?= __('Company Tagline / Headline') ?></label>
              <input type="text" class="form-control" v-model="companyForm.company_shortdesc" placeholder="<?= __('Brief tagline highlighting your value proposition') ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold"><?= __('About The Company') ?></label>
              <textarea class="form-control" rows="4" v-model="companyForm.company_desc" placeholder="<?= __('Detailed company profile, history, core competencies and products...') ?>"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold"><?= __('Website URL') ?></label>
              <input type="url" class="form-control" v-model="companyForm.company_configs.website" placeholder="https://example.com">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold"><?= __('LinkedIn URL') ?></label>
              <input type="url" class="form-control" v-model="companyForm.company_configs.linkedin" placeholder="https://linkedin.com/company/...">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold"><?= __('Facebook / Social Page') ?></label>
              <input type="url" class="form-control" v-model="companyForm.company_configs.facebook" placeholder="https://facebook.com/...">
            </div>
          </div>
          <div class="text-end mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-warning fw-bold px-4 py-2" :disabled="loading.company">
              <span v-if="loading.company" class="spinner-border spinner-border-sm me-1"></span>
              <i class="fa-solid fa-floppy-disk me-1" v-else></i> <?= __('Save Business Profile') ?>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- TAB 3: MY OFFERS -->
    <?= $this->element('dashboard_listings', [
        'kind' => 'offers',
        'icon' => 'fa-solid fa-bullhorn',
        'text' => [
            'title' => __('My Offers'),
            'hint' => __('Products and services your company provides'),
            'add' => __('Add Offer'),
            'column' => __('Offer'),
            'empty' => __('No offers yet'),
            'empty_hint' => __('Tell other businesses what you sell or provide.'),
        ],
    ]) ?>

    <!-- TAB 4: MY DEMANDS -->
    <?= $this->element('dashboard_listings', [
        'kind' => 'demands',
        'icon' => 'fa-solid fa-clipboard-question',
        'text' => [
            'title' => __('My Demands'),
            'hint' => __('Products and services your company is looking for'),
            'add' => __('Add Demand'),
            'column' => __('Demand'),
            'empty' => __('No demands yet'),
            'empty_hint' => __('Tell other businesses what you need, and let them come to you.'),
        ],
    ]) ?>

  </div>

  <?= $this->element('Modals/addEditUserListing', [
      'categories' => $categories,
      'currencies' => $listingData['currencies'] ?? [],
      'maxPhotos' => (int)($listingData['max_photos'] ?? 5),
  ]) ?>

</div>


