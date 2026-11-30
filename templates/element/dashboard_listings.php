<?php
/**
 * One tab of the user dashboard listing the user's own offers or demands.
 * Rendered twice (My Offers / My Demands); the Vue side is webroot/js/listings.js.
 *
 * @var \App\View\AppView $this
 * @var string $kind 'offers' | 'demands' (tab name, Vue list key, controller)
 * @var string $icon Font Awesome icon class
 * @var array $text labels: title, hint, add, column, empty, empty_hint
 */
$list = 'listings.' . $kind;
?>
<div v-show="activeTab === '<?= $kind ?>'" class="dash-panel-card">
  <div class="dash-panel-header">
    <div>
      <h4 class="dash-panel-title">
        <i class="<?= h($icon) ?> text-primary"></i> <?= h($text['title']) ?>
      </h4>
      <small class="text-muted"><?= h($text['hint']) ?></small>
    </div>
    <button type="button" class="btn btn-primary btn-sm px-3" v-cloak v-if="hasCompany" @click="openListing('<?= $kind ?>')">
      <i class="fa-solid fa-plus me-1"></i> <?= h($text['add']) ?>
    </button>
  </div>

  <div class="dash-panel-body" v-cloak>

    <!-- A record is saved under the user's company -->
    <div class="dash-empty" v-if="!hasCompany">
      <i class="fa-solid fa-building-circle-exclamation"></i>
      <h5><?= __('Add your company profile first') ?></h5>
      <p><?= __('Offers and demands are published under your company, so we need its details before you can add one.') ?></p>
      <button type="button" class="btn btn-warning fw-semibold px-4" @click="activeTab = 'company'">
        <i class="fa-solid fa-building-flag me-1"></i> <?= __('Complete company profile') ?>
      </button>
    </div>

    <div class="dash-empty" v-else-if="!<?= $list ?>.loaded">
      <span class="spinner-border text-primary" role="status" aria-label="<?= h(__('Loading')) ?>"></span>
    </div>

    <div class="dash-empty" v-else-if="!<?= $list ?>.items.length">
      <i class="<?= h($icon) ?>"></i>
      <h5><?= h($text['empty']) ?></h5>
      <p><?= h($text['empty_hint']) ?></p>
      <button type="button" class="btn btn-primary px-4" @click="openListing('<?= $kind ?>')">
        <i class="fa-solid fa-plus me-1"></i> <?= h($text['add']) ?>
      </button>
    </div>

    <template v-else>
      <div class="dash-table-wrap" :class="{'is-loading': <?= $list ?>.loading}">
        <table class="table dash-table dash-listing-table">
          <thead>
            <tr>
              <th><?= h($text['column']) ?></th>
              <th><?= __('Category') ?></th>
              <th><?= __('Price') ?></th>
              <th><?= __('Status') ?></th>
              <th class="text-end"><?= __('Actions') ?></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in <?= $list ?>.items" :key="'<?= $kind ?>-' + item.id">
              <td>
                <div class="dash-listing-cell">
                  <img v-if="item.photos.length" class="dash-listing-thumb" :src="listingThumb('<?= $kind ?>', item.photos[0])" alt="">
                  <span v-else class="dash-listing-thumb is-empty"><i class="fa-regular fa-image"></i></span>
                  <div class="dash-listing-text">
                    <div class="fw-semibold text-truncate">{{ item.title }}</div>
                    <small class="text-muted"><?= __('Updated') ?> {{ item.updated }}</small>
                  </div>
                </div>
              </td>
              <td>{{ item.category || '—' }}</td>
              <td class="text-nowrap">{{ listingPrice(item) || '—' }}</td>
              <td>
                <span class="dash-badge active" v-if="item.active"><i class="fa-solid fa-circle-check"></i> <?= __('Live') ?></span>
                <span class="dash-badge inactive" v-else><i class="fa-solid fa-circle-pause"></i> <?= __('Paused') ?></span>
              </td>
              <td>
                <div class="dash-listing-actions">
                  <button type="button" class="btn btn-sm btn-light" @click="openListing('<?= $kind ?>', item)" title="<?= h(__('Edit')) ?>" aria-label="<?= h(__('Edit')) ?>">
                    <i class="fa-solid fa-pen"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-light" v-if="item.active" @click="toggleListing('<?= $kind ?>', item)" title="<?= h(__('Pause')) ?>" aria-label="<?= h(__('Pause')) ?>">
                    <i class="fa-solid fa-pause"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-light text-success" v-else @click="toggleListing('<?= $kind ?>', item)" title="<?= h(__('Publish')) ?>" aria-label="<?= h(__('Publish')) ?>">
                    <i class="fa-solid fa-play"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-light text-danger" @click="deleteListing('<?= $kind ?>', item)" title="<?= h(__('Delete')) ?>" aria-label="<?= h(__('Delete')) ?>">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <nav class="dash-pager" v-if="<?= $list ?>.pageCount > 1" aria-label="<?= h(__('pagination')) ?>">
        <button type="button" class="btn btn-sm btn-light" :disabled="<?= $list ?>.page <= 1 || <?= $list ?>.loading" @click="loadListings('<?= $kind ?>', <?= $list ?>.page - 1)">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <span>{{ <?= $list ?>.page }} / {{ <?= $list ?>.pageCount }}</span>
        <button type="button" class="btn btn-sm btn-light" :disabled="<?= $list ?>.page >= <?= $list ?>.pageCount || <?= $list ?>.loading" @click="loadListings('<?= $kind ?>', <?= $list ?>.page + 1)">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </nav>
    </template>

  </div>
</div>
