<footer class="site-footer">
  <form class="container">
    <div class="newsletter-box" data-aos="fade-up">
      <div>
        <h4><?= __('Subscribe For a Newsletter') ?></h4>
        <p class="mb-0 footer-notice-text"><?= __('Want to be notified about elite new providers? Just sign up.') ?></p>
      </div>
      <div class="newsletter-form">
        <input type="email" placeholder="<?= h(__('Your email address')) ?>">
        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
      </div>
    </div>

    <div class="row g-4 py-5">
      <div class="col-lg-3 col-md-6">
        <a href="index.php" class="logo d-inline-block mb-3">
          <?=$this->Html->image('/img/logo.png', ['alt'=>'B2BMates', 'height'=>'40'])?>
        </a>
        <p class="footer-desc-text"><?= __('Sophisticated business directory providing direct pathways to premium international providers, services, and industrial entities.') ?></p>
        <p class="mb-1 footer-meta-item"><i class="fa-solid fa-envelope me-2 text-primary"></i>yourmail@domain.com</p>
        <p class="mb-1 footer-meta-item"><i class="fa-solid fa-location-dot me-2 text-primary"></i><?= __('USA 27TH Brooklyn NY') ?></p>
        <p class="mb-3 footer-meta-item"><i class="fa-solid fa-phone me-2 text-primary"></i>+7 (111) 123456789</p>
        <div class="footer-social">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6><?= __('Helpful Links') ?></h6>
        <ul class="list-unstyled footer-links-list">
          <li class="mb-2"><a href="#"><?= __('About Our Company') ?></a></li>
          <li class="mb-2"><a href="#"><?= __('Our Last News') ?></a></li>
          <li class="mb-2"><a href="#"><?= __('Pricing Plans') ?></a></li>
          <li class="mb-2"><a href="#"><?= __('Help Center') ?></a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6><?= __('Our Last News') ?></h6>
        <div class="footer-news-item">
          <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=200&auto=format&fit=crop" alt="">
          <div>
            <a href="#">Vivamus dapibus rutrum</a>
            <div><small>21 Mar 09:05</small></div>
          </div>
        </div>
        <div class="footer-news-item">
          <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=200&auto=format&fit=crop" alt="">
          <div>
            <a href="#">In hac habitasse platea</a>
            <div><small>7 Mar 18:21</small></div>
          </div>
        </div>
        <a href="#" class="fw-semibold footer-readmore-link"><?= __('Read all') ?> <i class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6><?= __('Get Our App') ?></h6>
        <p class="footer-app-desc"><?= __('Download the application for streamlined booking and exclusive offers.') ?></p>
        <a href="#" class="store-badge d-flex mb-2"><i class="fa-brands fa-apple"></i><span><small><?= __('Download on the') ?></small><strong>Apple Store</strong></span></a>
        <a href="#" class="store-badge d-flex"><i class="fa-brands fa-google-play"></i><span><small><?= __('Get it on') ?></small><strong>Google Play</strong></span></a>
      </div>
    </div>

    <div class="footer-bottom d-flex flex-wrap align-items-center justify-content-between">
      <p class="mb-0">&copy; <?= date('Y') ?> BizDir. <?= __('All rights reserved.') ?></p>
      <div>
        <a href="#" class="me-3"><?= __('Terms of use') ?></a>
        <a href="#" class="me-3"><?= __('Privacy Policy') ?></a>
        <a href="#"><?= __('Blog') ?></a>
      </div>
    </div>
  </form>
</footer>