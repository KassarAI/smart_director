<?php
/**
 * Add / edit form of the dashboard's "My Offers" and "My Demands" tabs (one modal for both).
 * The Vue side is webroot/js/listings.js.
 *
 * @var \App\View\AppView $this
 * @var array $categories id => name
 * @var array $currencies id => code
 * @var int $maxPhotos
 */
?>
<div class="modal fade" id="listingModal" ref="listingModal" tabindex="-1" aria-labelledby="listingModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <form class="modal-content" @submit.prevent="saveListing">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="listingModalTitle">{{ listingModalTitle }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= h(__('Close')) ?>"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold" for="listing_title"><?= __('Title') ?> *</label>
            <input type="text" class="form-control" id="listing_title" v-model="listingForm.title" maxlength="255" required placeholder="<?= h(__('A short, clear headline')) ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold" for="listing_category"><?= __('Category') ?></label>
            <select class="form-select" id="listing_category" v-model="listingForm.category_id">
              <option value=""><?= __('Select Category') ?></option>
              <?php foreach ($categories as $catId => $catName): ?>
                <option value="<?= (int)$catId ?>"><?= h($catName) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4 col-7">
            <label class="form-label fw-semibold" for="listing_price"><?= __('Price') ?></label>
            <input type="number" class="form-control" id="listing_price" v-model="listingForm.price" min="0" step="1" placeholder="<?= h(__('Leave empty for no price')) ?>">
          </div>
          <div class="col-md-4 col-5">
            <label class="form-label fw-semibold" for="listing_currency"><?= __('Currency') ?></label>
            <select class="form-select" id="listing_currency" v-model="listingForm.currency">
              <?php foreach ($currencies as $currencyId => $currencyCode): ?>
                <option value="<?= (int)$currencyId ?>"><?= h($currencyCode) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold" for="listing_desc"><?= __('Description') ?></label>
            <textarea class="form-control" id="listing_desc" rows="4" v-model="listingForm.desc" maxlength="5000" placeholder="<?= h(__('Details, quantities, delivery, conditions...')) ?>"></textarea>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold"><?= __('Photos') ?></label>
            <div class="listing-form-photos">
              <div class="listing-form-photo" v-for="(photo, i) in listingForm.photos" :key="'stored-' + photo">
                <img :src="listingThumb(listingKind, photo)" alt="">
                <button type="button" @click="listingForm.photos.splice(i, 1)" title="<?= h(__('Remove')) ?>" aria-label="<?= h(__('Remove')) ?>"><i class="fa-solid fa-xmark"></i></button>
              </div>
              <div class="listing-form-photo" v-for="(photo, i) in listingForm.newPhotos" :key="'new-' + i">
                <img :src="photo.tmp_name" alt="">
                <button type="button" @click="listingForm.newPhotos.splice(i, 1)" title="<?= h(__('Remove')) ?>" aria-label="<?= h(__('Remove')) ?>"><i class="fa-solid fa-xmark"></i></button>
              </div>
              <label class="listing-form-photo is-add" v-if="listingPhotoCount < listingMaxPhotos">
                <i class="fa-solid fa-plus"></i>
                <span><?= __('Add photo') ?></span>
                <input type="file" class="d-none" accept="image/png,image/jpeg,image/webp" multiple @change="onListingPhotos">
              </label>
            </div>
            <small class="text-muted d-block mt-2"><?= __('Up to {0} photos: PNG, JPG or WebP, 3 MB each.', (int)$maxPhotos) ?></small>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold" for="listing_video"><?= __('Video link') ?></label>
            <input type="url" class="form-control" id="listing_video" v-model="listingForm.video" maxlength="255" placeholder="https://">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold"><?= __('Specifications') ?></label>
            <div class="listing-form-row" v-for="(spec, i) in listingForm.specs" :key="'spec-' + i">
              <input type="text" class="form-control form-control-sm" v-model="spec.name" maxlength="60" placeholder="<?= h(__('Name')) ?>" aria-label="<?= h(__('Name')) ?>">
              <input type="text" class="form-control form-control-sm" v-model="spec.value" maxlength="160" placeholder="<?= h(__('Value')) ?>" aria-label="<?= h(__('Value')) ?>">
              <button type="button" class="btn btn-sm btn-light text-danger" @click="listingForm.specs.splice(i, 1)" title="<?= h(__('Remove')) ?>" aria-label="<?= h(__('Remove')) ?>"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <button type="button" class="btn btn-sm btn-light" @click="listingForm.specs.push({name: '', value: ''})">
              <i class="fa-solid fa-plus me-1"></i> <?= __('Add specification') ?>
            </button>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold"><?= __('Features') ?></label>
            <div class="listing-form-row" v-for="(feature, i) in listingForm.features" :key="'feature-' + i">
              <input type="text" class="form-control form-control-sm" v-model="listingForm.features[i]" maxlength="160" placeholder="<?= h(__('Feature')) ?>" aria-label="<?= h(__('Feature')) ?>">
              <button type="button" class="btn btn-sm btn-light text-danger" @click="listingForm.features.splice(i, 1)" title="<?= h(__('Remove')) ?>" aria-label="<?= h(__('Remove')) ?>"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <button type="button" class="btn btn-sm btn-light" @click="listingForm.features.push('')">
              <i class="fa-solid fa-plus me-1"></i> <?= __('Add feature') ?>
            </button>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal"><?= __('Cancel') ?></button>
        <button type="submit" class="btn btn-primary px-4" :disabled="listingBusy">
          <span v-if="listingBusy" class="spinner-border spinner-border-sm me-1"></span>
          <i class="fa-solid fa-floppy-disk me-1" v-else></i> <?= __('Save') ?>
        </button>
      </div>
    </form>
  </div>
</div>
