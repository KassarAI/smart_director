<?php
/**
 * Business card template gallery
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tmplt[] $tmplts
 * @var array $categories category id => name (only categories that have templates)
 * @var int $categoryId
 * @var string $search
 * @var int|null $selectedTmpltId
 * @var array|null $previewCard the signed-in user's card data, null for guests
 */
$isUser = !empty($authUser['id']);

// What the live preview is filled with: the visitor's own card, or sample details
if ($previewCard) {
    $preview = $previewCard;
    $preview['logoUrl'] = $preview['logo'] !== '' ? $this->Url->build('/' . \App\Controller\TmpltsController::LOGO_DIR . '/' . $preview['logo']) : '';
} else {
    $preview = [
        'name' => 'John Doe',
        'role' => __('Your Job Title'),
        'company' => __('Your Company'),
        'phone' => '+90 555 123 45 67',
        'email' => 'you@company.com',
        'website' => 'company.com',
        'location' => __('City, Country'),
        'bio' => __('Your tagline goes here'),
        'logoUrl' => $this->Url->build('/img/logo.png'),
        'url' => $this->Url->build('/tmplts', ['fullBase' => true]),
    ];
}

$galleryData = [
    'isUser' => $isUser,
    'card' => $preview,
    'i18n' => [
        'loadFail' => __('Could not load this template, please try again'),
    ],
];

$this->Html->script(['purify.min', 'qrcode', 'vcard'], ['block' => true]);

$filterUrl = function (array $query) {
    return $this->Url->build(['controller' => 'Tmplts', 'action' => 'index', '?' => array_filter($query)]);
};
?>

<script type="application/json" id="tmpltGalleryData"><?= json_encode($galleryData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>

<!-- ============ HERO ============ -->
<section class="tmplt-hero hero-banner-navy text-white">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3 badge-eyebrow">
          <i class="fa-solid fa-id-card me-1"></i> <?= __('Digital Business Cards') ?>
        </span>
        <h1 class="display-5 fw-bold mb-3"><?= __('Pick a template, get your business card') ?></h1>
        <p class="lead text-light mb-0 lead-readable">
          <?= __('Choose a design made for your line of work, add your details and logo, and share it with a link or a QR code.') ?>
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <?php if ($isUser): ?>
          <a href="<?= $this->Url->build('/dashboard?tab=card') ?>" class="btn btn-primary btn-lg px-4">
            <i class="fa-solid fa-pen-to-square me-2"></i> <?= __('Edit My Card') ?>
          </a>
        <?php else: ?>
          <button type="button" class="btn btn-primary btn-lg px-4" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register">
            <i class="fa-solid fa-user-plus me-2"></i> <?= __('Create Free Account') ?>
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ============ FILTERS ============ -->
<section class="tmplt-gallery">
  <div class="container">

    <div class="tmplt-toolbar">
      <form method="get" action="<?= $this->Url->build(['controller' => 'Tmplts', 'action' => 'index']) ?>" class="tmplt-search" role="search">
        <?php if ($categoryId): ?><input type="hidden" name="category_id" value="<?= (int)$categoryId ?>"><?php endif; ?>
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" name="q" value="<?= h($search) ?>" class="form-control" placeholder="<?= __('Search templates') ?>" aria-label="<?= __('Search templates') ?>">
        <button type="submit" class="btn btn-primary btn-sm"><?= __('Search') ?></button>
      </form>
      <div class="tmplt-count"><?= __n('{0} template', '{0} templates', count($tmplts), count($tmplts)) ?></div>
    </div>

    <?php if ($categories): ?>
    <nav class="tmplt-cats" aria-label="<?= __('Template categories') ?>">
      <a href="<?= $filterUrl(['q' => $search]) ?>" class="tmplt-cat <?= !$categoryId ? 'active' : '' ?>"><?= __('All') ?></a>
      <?php foreach ($categories as $catId => $catName): ?>
        <a href="<?= $filterUrl(['category_id' => $catId, 'q' => $search]) ?>" class="tmplt-cat <?= (int)$categoryId === (int)$catId ? 'active' : '' ?>"><?= h($catName) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <!-- ============ GRID ============ -->
    <?php if (!$tmplts): ?>
      <div class="tmplt-empty">
        <i class="fa-regular fa-folder-open"></i>
        <h2><?= __('No templates match') ?></h2>
        <p><?= __('Try another search or category.') ?></p>
        <a href="<?= $this->Url->build(['controller' => 'Tmplts', 'action' => 'index']) ?>" class="btn btn-outline-primary btn-sm"><?= __('Show all templates') ?></a>
      </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($tmplts as $t):
          $catName = $t->category->category_name ?? '';
          $name = (string)$t->tmplt_name;
          // "Category · Style" → show the style as the title, the category above it
          if ($catName !== '' && strpos($name, $catName . ' · ') === 0) {
              $name = substr($name, strlen($catName . ' · '));
          }
          $thumb = !empty($t->tmplt_photo) ? '/img/tmplts_photos/thumb/' . $t->tmplt_photo : '/img/no-image.png';
          $isCurrent = $selectedTmpltId && (int)$selectedTmpltId === (int)$t->id;
      ?>
      <div class="col-xl-3 col-lg-4 col-sm-6">
        <article class="tmplt-card <?= $isCurrent ? 'is-current' : '' ?>">
          <button type="button" class="tmplt-card-thumb" data-tmplt-preview="<?= (int)$t->id ?>" data-tmplt-name="<?= h($name) ?>" aria-label="<?= __('Preview {0}', h($name)) ?>">
            <img src="<?= $this->Url->build($thumb) ?>" alt="" width="350" height="263" loading="lazy">
            <span class="tmplt-card-zoom"><i class="fa-solid fa-eye me-1"></i> <?= __('Preview') ?></span>
            <?php if ($isCurrent): ?>
              <span class="tmplt-card-current"><i class="fa-solid fa-check me-1"></i> <?= __('Your template') ?></span>
            <?php endif; ?>
          </button>
          <div class="tmplt-card-body">
            <div class="tmplt-card-cat"><?= h($catName ?: __('General')) ?></div>
            <h2 class="tmplt-card-name"><?= h($name) ?></h2>
            <div class="tmplt-card-actions">
              <button type="button" class="btn btn-sm btn-light" data-tmplt-preview="<?= (int)$t->id ?>" data-tmplt-name="<?= h($name) ?>">
                <?= __('Preview') ?>
              </button>
              <button type="button" class="btn btn-sm btn-primary" data-tmplt-use="<?= (int)$t->id ?>"
                <?= $isUser ? '' : 'data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register"' ?>>
                <?= $isCurrent ? __('Edit card') : __('Use template') ?>
              </button>
            </div>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
</section>

<!-- ============ LIVE PREVIEW MODAL ============ -->
<div class="modal fade" id="tmpltPreviewModal" tabindex="-1" aria-labelledby="tmpltPreviewTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable tmplt-preview-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5 fw-bold text-dark" id="tmpltPreviewTitle"><?= __('Template preview') ?></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= __('Close') ?>"></button>
      </div>
      <div class="modal-body">
        <div class="vcard-stage">
          <div class="vcard-mount" id="tmpltPreviewMount"></div>
        </div>
        <p class="text-muted small text-center mt-3 mb-0">
          <?= $isUser ? __('Shown with your saved details.') : __('Shown with sample details. Yours go in after you sign up.') ?>
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= __('Close') ?></button>
        <button type="button" class="btn btn-primary" id="tmpltPreviewUse">
          <i class="fa-solid fa-wand-magic-sparkles me-1"></i> <?= __('Use this template') ?>
        </button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var data = JSON.parse(document.getElementById('tmpltGalleryData').textContent || '{}');
    var modalEl = document.getElementById('tmpltPreviewModal');
    var mount = document.getElementById('tmpltPreviewMount');
    var titleEl = document.getElementById('tmpltPreviewTitle');
    var defaultTitle = titleEl.textContent;
    var previewId = null;

    function useTemplate(id) {
        if (data.isUser) {
            doRequest('tmplts/select', 'POST', { id: id }); // answers with a redirect to the card builder
            return;
        }
        // Guests: remember the pick; the card builder applies it after sign-in
        try { localStorage.setItem(VCard.PENDING_KEY, String(id)); } catch (e) {}
    }

    document.querySelectorAll('[data-tmplt-use]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            useTemplate(parseInt(btn.getAttribute('data-tmplt-use'), 10));
        });
    });

    document.querySelectorAll('[data-tmplt-preview]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            previewId = parseInt(btn.getAttribute('data-tmplt-preview'), 10);
            titleEl.textContent = btn.getAttribute('data-tmplt-name') || defaultTitle;
            mount.innerHTML = '';
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
            var id = previewId;
            VCard.fetchTemplate(id).then(function (tmplt) {
                if (id === previewId) {
                    VCard.render(mount, tmplt.tmplt_code, data.card);
                }
            }).catch(function () {
                VCard.notify(data.i18n.loadFail, 'danger');
            });
        });
    });

    document.getElementById('tmpltPreviewUse').addEventListener('click', function () {
        if (!previewId) {
            return;
        }
        useTemplate(previewId);
        if (!data.isUser) {
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            switchTab('register');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('authModal')).show();
        }
    });
});
</script>
