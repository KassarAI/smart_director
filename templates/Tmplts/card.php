<?php
/**
 * Public business card: the page a card's QR code and share link open.
 *
 * The card is shown alone (the layout drops the header and footer for this
 * action). The action buttons take the place of the template's QR code and a
 * "Created by B2BMates" watermark closes the card.
 *
 * @var \App\View\AppView $this
 * @var array $card card data (name, role, company, phone, email, website, location, bio, logo, url)
 * @var \App\Model\Entity\Tmplt $tmplt
 * @var bool $isOwner
 * @var array|null $authUser
 */
$card['logoUrl'] = $card['logo'] !== '' ? $this->Url->build('/' . \App\Controller\TmpltsController::LOGO_DIR . '/' . $card['logo']) : '';
$isUser = !empty($authUser['id']);

$pageData = [
    'card' => $card,
    'tmplt' => ['id' => $tmplt->id, 'code' => $tmplt->tmplt_code],
    'i18n' => [
        'linkCopied' => __('Card link copied'),
        'imageFail' => __('Could not create the image, please try again'),
    ],
];

$this->Html->script(['purify.min', 'qrcode', 'html2canvas.min', 'vcard'], ['block' => true]);
?>

<script type="application/json" id="publicCardData"><?= json_encode($pageData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>

<section class="public-card hero-banner-navy">

  <h1 class="visually-hidden"><?= h($card['name']) ?><?= $card['role'] !== '' ? ' — ' . h($card['role']) : '' ?></h1>

  <div class="vcard-mount" id="publicCardMount"></div>

  <?php // The script below moves these two into the card: the actions replace the QR code, the watermark goes to the very bottom. ?>
  <div class="public-card-actions" id="publicCardActions">
    <button type="button" class="public-card-btn is-main" id="publicCardContact">
      <i class="fa-solid fa-address-card"></i> <?= __('Save contact') ?>
    </button>
    <button type="button" class="public-card-btn" id="publicCardShare">
      <i class="fa-solid fa-share-nodes"></i> <?= __('Share') ?>
    </button>
    <button type="button" class="public-card-btn" id="publicCardImage">
      <i class="fa-solid fa-image"></i> <?= __('Save as image') ?>
    </button>

    <?php if ($isOwner): ?>
      <a href="<?= $this->Url->build('/dashboard?tab=card') ?>" class="public-card-cta"><?= __('Edit my card') ?></a>
    <?php elseif ($isUser): ?>
      <a href="<?= $this->Url->build('/dashboard?tab=card') ?>" class="public-card-cta"><?= __('Get your card') ?></a>
    <?php else: ?>
      <a href="<?= $this->Url->build('/login') ?>" class="public-card-cta" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="login"><?= __('Get your card') ?></a>
    <?php endif; ?>
  </div>

  <a href="<?= $this->Url->build('/') ?>" class="public-card-mark" id="publicCardMark"><?= __('Created by') ?> <strong>B2BMates</strong></a>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var data = JSON.parse(document.getElementById('publicCardData').textContent || '{}');
    var mount = document.getElementById('publicCardMount');
    var actions = document.getElementById('publicCardActions');
    var mark = document.getElementById('publicCardMark');
    var imageBtn = document.getElementById('publicCardImage');

    VCard.render(mount, data.tmplt.code, data.card);

    var root = mount.querySelector('.vcard');
    var qrImg = mount.querySelector('#vcard_qr');

    /** Is the background painted behind `el` dark? (templates range from white to black) */
    function isDark(el) {
        var rgb = /rgba?\(\s*([\d.]+)[,\s]+([\d.]+)[,\s]+([\d.]+)(?:[,\s\/]+([\d.]+))?/;
        for (var node = el; node && mount.contains(node); node = node.parentElement) {
            var style = getComputedStyle(node);
            var paints = [style.backgroundColor, style.backgroundImage];
            for (var i = 0; i < paints.length; i++) {
                var m = rgb.exec(paints[i]);
                if (m && (m[4] === undefined || parseFloat(m[4]) >= 0.5)) {
                    return (0.299 * m[1] + 0.587 * m[2] + 0.114 * m[3]) < 140;
                }
            }
        }
        return true; // nothing painted: the page's navy backdrop shows through
    }

    // Buttons instead of the QR code. Templates keep the QR in a "*-qr-section" block.
    if (qrImg) {
        var slot = qrImg.closest('[class*="qr-section"]');
        if (slot && slot !== root && !slot.querySelector('#vcard_name, #vcard_logo, #vcard_phone, #vcard_email')) {
            slot.classList.add('public-card-slot');
            slot.classList.toggle('is-tight', parseFloat(getComputedStyle(slot).paddingLeft) < 12);
            slot.appendChild(actions);
        } else {
            qrImg.classList.add('public-card-qr-off');
            qrImg.insertAdjacentElement('afterend', actions);
        }
        actions.classList.toggle('on-light', !isDark(actions.parentElement));
    }

    // Watermark pinned to the very bottom of the card, whatever the template's layout.
    if (root) {
        root.style.setProperty('--pc-pad', getComputedStyle(root).paddingBottom);
        root.classList.add('public-card-root');
        root.appendChild(mark);
        mark.classList.toggle('on-light', !isDark(root));
    }

    // Full screen: grow the card until it fills the width or the height of the screen.
    var fittedWidth = 0;
    function fit() {
        var box = root || mount;
        var section = mount.parentElement;
        var space = getComputedStyle(section);
        mount.style.setProperty('--card-zoom', '1');
        var zoom = Math.min(
            (section.clientWidth - parseFloat(space.paddingLeft) - parseFloat(space.paddingRight)) / box.offsetWidth,
            (window.innerHeight - parseFloat(space.paddingTop) - parseFloat(space.paddingBottom)) / box.offsetHeight,
            1.6
        );
        mount.style.setProperty('--card-zoom', String(Math.max(1, Math.floor(zoom * 100) / 100)));
        fittedWidth = window.innerWidth;
    }
    fit();
    window.addEventListener('load', fit); // template fonts and the logo change the card's height
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(fit);
    }
    window.addEventListener('resize', function () {
        // phones fire "resize" whenever the address bar slides away: only a new width matters
        if (window.innerWidth !== fittedWidth) {
            fit();
        }
    });

    document.getElementById('publicCardContact').addEventListener('click', function () {
        VCard.downloadVcf(data.card);
        VCard.stat(data.tmplt.id, 'download');
    });

    document.getElementById('publicCardShare').addEventListener('click', function () {
        VCard.share(data.card.url, data.card.name).then(function (how) {
            if (how === 'copied') {
                VCard.notify(data.i18n.linkCopied);
            }
            VCard.stat(data.tmplt.id, 'share');
        }).catch(function () { /* share sheet dismissed */ });
    });

    imageBtn.addEventListener('click', function () {
        imageBtn.disabled = true;
        // The saved image is the card as designed: QR code back in place of the buttons.
        VCard.saveImage(mount, VCard.slug(data.card.name) + '.png', function (doc) {
            doc.getElementById('publicCardMount').classList.add('is-capture');
        }).then(function () {
            VCard.stat(data.tmplt.id, 'save');
        }).catch(function () {
            VCard.notify(data.i18n.imageFail, 'danger');
        }).then(function () {
            imageBtn.disabled = false;
        });
    });
});
</script>
