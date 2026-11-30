<footer class="main-footer py-5 mt-auto border-top bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-4 mb-4 mb-md-0">
                <?= $this->Html->image('logo.png', ['alt' => 'DevZonia', 'class' => 'footer-logo mb-3', 'style' => 'height: 30px;']) ?>
                <p class="text-muted small">
                    <?= __('Modern communication solutions for your business. Empowering you with AI and WhatsApp integrations.') ?>
                </p>
                <div class="social-links d-flex gap-3">
                    <a href="https://www.facebook.com/DEVZONIA/" target="_blank" class="text-muted"><i class="bi bi-facebook"></i></a>
                    <a href="https://x.com/DevZonia" target="_blank" class="text-muted"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.linkedin.com/company/dev-zonia/" target="_blank" class="text-muted"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            
            <div class="col-6 col-md-2 mb-4 mb-md-0">
                <h6 class="fw-bold mb-3"><?= __('Product') ?></h6>
                <ul class="nav flex-column small gap-2">
                    <li class="nav-item"><a href="#" class="nav-link p-0 text-muted"><?= __('Features') ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link p-0 text-muted"><?= __('Pricing') ?></a></li>
                    <li class="nav-item"><a href="<?=$app_folder?>/api-docs" class="nav-link p-0 text-muted"><?= __('API') ?></a></li>
                </ul>
            </div>

            <div class="col-6 col-md-2 mb-4 mb-md-0">
                <h6 class="fw-bold mb-3"><?= __('Support') ?></h6>
                <ul class="nav flex-column small gap-2">
                    <li class="nav-item"><a href="https://book.cakephp.org/4/en/" class="nav-link p-0 text-muted"><?= __('Documentation') ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link p-0 text-muted"><?= __('Guide') ?></a></li>
                    <li class="nav-item"><a href="mailto:support@devzonia.com" class="nav-link p-0 text-muted"><?= __('Contact') ?></a></li>
                </ul>
            </div>

            <div class="col-12 col-md-4">
                <h6 class="fw-bold mb-3"><?= __('Legal') ?></h6>
                <ul class="nav flex-column small gap-2">
                    <li class="nav-item"><a href="#" class="nav-link p-0 text-muted"><?= __('Privacy Policy') ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link p-0 text-muted"><?= __('Terms of Service') ?></a></li>
                    <li class="nav-item"><a href="#" class="nav-link p-0 text-muted"><?= __('Cookie Policy') ?></a></li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4 text-muted opacity-25">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <span class="text-muted small">&copy; <?= date('Y') ?> DevZonia AI. <?= __('All rights reserved.') ?></span>
            <div class="text-muted small">
                <?= __('Made with ❤️ for modern businesses.') ?>
            </div>
        </div>
    </div>
</footer>

<style>
.main-footer .nav-link:hover {
    color: var(--primary) !important;
    text-decoration: underline !important;
}
.social-links i {
    font-size: 1.2rem;
    transition: color 0.2s ease;
}
.social-links a:hover i {
    color: var(--primary);
}
</style>
