<?php $this->assign('title', __('Welcome')); ?>

<?php if(!$authUser){ ?>
    <!-- OWL CAROUSEL CSS -->
    <?= $this->Html->css('owl.carousel.min') ?>
    <?= $this->Html->css('owl.theme.default.min') ?>
    <style>
        :root {
            --primary-color: #2c4f66;
            --primary-light: #3e6d8c;
            --primary-dark: #1b3140;
            --secondary-color: #f4f7f6;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--secondary-color);
        }
        .hero-section {
            background-color: var(--primary-color);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-slide {
            display: flex !important;
            align-items: center;
            min-height: 500px;
            gap: 40px;
        }
        .hero-text {
            flex: 1;
        }
        .hero-text h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
        }
        .hero-image img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            transform: translateY(0);
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .btn-custom {
            background-color: #ffffff;
            color: var(--primary-color);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            border: 2px solid transparent;
        }
        .btn-custom:hover {
            background-color: var(--primary-light);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .section-title {
            text-align: center;
            color: var(--primary-dark);
            margin-bottom: 50px;
            font-weight: 700;
            font-size: 2.5rem;
        }
        .section-padding {
            padding: 80px 0;
        }
        .bg-white {
            background-color: #ffffff;
        }
        /* Templates Slider */
        .template-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin: 15px;
            transition: transform 0.3s;
        }
        .template-card:hover {
            transform: translateY(-10px);
        }
        .template-card img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        .template-info {
            padding: 20px;
            text-align: center;
        }
        /* Features */
        .feature-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
        }
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(44,79,102,0.15);
        }
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        /* Why Us */
        .why-us-list li {
            font-size: 1.1rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .why-us-list i {
            color: var(--primary-color);
            margin-right: 15px;
            font-size: 1.5rem;
        }
        /* Testimonials */
        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin: 15px;
            text-align: center;
        }
        .testimonial-card p {
            font-style: italic;
            color: #666;
            margin-bottom: 20px;
        }
        .testimonial-author {
            font-weight: 600;
            color: var(--primary-color);
        }
        /* Video Section */
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 */
            height: 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .video-container iframe, .video-container video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        /* Logos */
        .client-logo {
            text-align: center;
            padding: 20px;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.3s;
        }
        .client-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
        }
        .client-logo i {
            font-size: 4rem;
            color: var(--primary-color);
        }
        /* Footer */
        .home-footer {
            background-color: var(--primary-dark);
            color: rgba(255,255,255,0.7);
            padding: 60px 0 20px;
        }
        .home-footer h4 {
            color: white;
            margin-bottom: 20px;
        }
        .home-footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s;
        }
        .home-footer a:hover {
            color: white;
        }
        .cta-wrapper {
            text-align: center;
            margin-top: 40px;
        }
        @media(max-width: 991px) {
            .hero-slide {
                flex-direction: column;
                text-align: center;
                padding-top: 40px;
            }
            .hero-text h1 {
                font-size: 2.2rem;
            }
        }
    </style>

    <!-- 1. HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="owl-carousel hero-slider">
                <!-- Slide 1 -->
                <div class="hero-slide">
                    <div class="hero-text">
                        <h1><?= __('You can manage and track your team members now') ?></h1>
                        <p class="lead mb-4"><?= __('Empower your business with smart digital tools designed for seamless team collaboration.') ?></p>
                        <?= $this->Html->link(__('Get Started'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom']) ?>
                    </div>
                    <div class="hero-image">
                        <?= $this->Html->image('mockups/hero_1.png', ['alt' => __('Team Management')]) ?>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="hero-slide">
                    <div class="hero-text">
                        <h1><?= __('No printables needed anymore') ?></h1>
                        <p class="lead mb-4"><?= __('Go green and digital. Share your professional identity without wasting paper.') ?></p>
                        <?= $this->Html->link(__('Create Your Card'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom']) ?>
                    </div>
                    <div class="hero-image">
                        <?= $this->Html->image('mockups/hero_2.png', ['alt' => __('Digital Card')]) ?>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="hero-slide">
                    <div class="hero-text">
                        <h1><?= __('Share your contacts with one tap') ?></h1>
                        <p class="lead mb-4"><?= __('Use NFC technology to effortlessly network and connect with clients instantly.') ?></p>
                        <?= $this->Html->link(__('Try it Now'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom']) ?>
                    </div>
                    <div class="hero-image">
                        <?= $this->Html->image('mockups/hero_3.png', ['alt' => __('NFC Sharing')]) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. TEMPLATES SECTION -->
    <section class="section-padding bg-white">
        <div class="container">
            <h2 class="section-title"><?= __('Premium Templates') ?></h2>
            <div class="owl-carousel templates-slider">
                <div class="template-card">
                    <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Template 1')]) ?>
                    <div class="template-info">
                        <h5><?= __('Dark Executive') ?></h5>
                    </div>
                </div>
                <div class="template-card">
                    <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Template 2'), 'style' => 'filter: hue-rotate(90deg);']) ?>
                    <div class="template-info">
                        <h5><?= __('Ocean Breeze') ?></h5>
                    </div>
                </div>
                <div class="template-card">
                    <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Template 3'), 'style' => 'filter: invert(1);']) ?>
                    <div class="template-info">
                        <h5><?= __('Light Minimal') ?></h5>
                    </div>
                </div>
                <div class="template-card">
                    <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Template 4'), 'style' => 'filter: sepia(1);']) ?>
                    <div class="template-info">
                        <h5><?= __('Vintage Gold') ?></h5>
                    </div>
                </div>
            </div>
            <div class="cta-wrapper">
                <?= $this->Html->link(__('View All Templates'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom', 'style' => 'background:var(--primary-color);color:white;']) ?>
            </div>
        </div>
    </section>

    <!-- 3. FEATURES SECTION -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title"><?= __('The Features') ?></h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-qr-code feature-icon"></i>
                        <h4><?= __('Smart QR Codes') ?></h4>
                        <p><?= __('Generate custom QR codes that perfectly match your brand identity and link directly to your vCard.') ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-share feature-icon"></i>
                        <h4><?= __('Easy Sharing') ?></h4>
                        <p><?= __('Share your contact details via WhatsApp, Email, or SMS with a single tap. No app required.') ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-graph-up feature-icon"></i>
                        <h4><?= __('Analytics & Tracking') ?></h4>
                        <p><?= __('Monitor how many times your card has been viewed and track your team\'s networking performance.') ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-palette feature-icon"></i>
                        <h4><?= __('Custom Design') ?></h4>
                        <p><?= __('Fully customize colors, fonts, and layouts to ensure your digital card reflects your unique brand.') ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-people feature-icon"></i>
                        <h4><?= __('Team Management') ?></h4>
                        <p><?= __('Centralized dashboard to manage, update, and distribute digital cards for your entire organization.') ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="bi bi-shield-check feature-icon"></i>
                        <h4><?= __('Secure & Private') ?></h4>
                        <p><?= __('Enterprise-grade security ensures your contact data and organizational information remain safe.') ?></p>
                    </div>
                </div>
            </div>
            <div class="cta-wrapper">
                <?= $this->Html->link(__('Explore Features'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom', 'style' => 'background:var(--primary-color);color:white;']) ?>
            </div>
        </div>
    </section>

    <!-- 4. WHY US SECTION -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title" style="text-align: left;"><?= __('Why Choose Us') ?></h2>
                    <p class="lead mb-4"><?= __('We provide the most robust and elegant digital business card platform on the market, built for modern professionals and enterprises.') ?></p>
                    <ul class="list-unstyled why-us-list mb-4">
                        <li><i class="bi bi-check-circle-fill"></i> <?= __('Eco-friendly alternative to paper cards') ?></li>
                        <li><i class="bi bi-check-circle-fill"></i> <?= __('Update information in real-time') ?></li>
                        <li><i class="bi bi-check-circle-fill"></i> <?= __('Cost-effective for large teams') ?></li>
                        <li><i class="bi bi-check-circle-fill"></i> <?= __('Seamless CRM integrations') ?></li>
                    </ul>
                    <?= $this->Html->link(__('Join Us Today'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom', 'style' => 'background:var(--primary-color);color:white;']) ?>
                </div>
                <div class="col-lg-6">
                    <?= $this->Html->image('mockups/why_us.png', ['alt' => __('Why Us'), 'class' => 'img-fluid rounded-4 shadow-lg']) ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. HOW IT WORKS (VIDEO) -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title"><?= __('How It Works') ?></h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="video-container">
                        <!-- Placeholder Video -->
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ?controls=0&showinfo=0&rel=0&autoplay=0&loop=1&mute=1" frameborder="0" allowfullscreen></iframe>
                    </div>
                    <div class="cta-wrapper mt-5">
                        <?= $this->Html->link(__('Start Your Journey'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom', 'style' => 'background:var(--primary-color);color:white;']) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. TESTIMONIALS SECTION -->
    <section class="section-padding bg-white">
        <div class="container">
            <h2 class="section-title"><?= __('What Our Users Say') ?></h2>
            <div class="owl-carousel testimonials-slider">
                <div class="testimonial-card">
                    <i class="bi bi-quote" style="font-size: 2rem; color: var(--primary-light);"></i>
                    <p><?= __('"This platform revolutionized how our sales team networks. We can track connections and update details instantly without reprinting anything."') ?></p>
                    <div class="testimonial-author"><?= __('Sarah Jenkins') ?></div>
                    <small class="text-muted"><?= __('Sales Director') ?></small>
                </div>
                <div class="testimonial-card">
                    <i class="bi bi-quote" style="font-size: 2rem; color: var(--primary-light);"></i>
                    <p><?= __('"The templates are gorgeous and the NFC feature works flawlessly. I get compliments on my digital card every time I share it."') ?></p>
                    <div class="testimonial-author"><?= __('Michael Chen') ?></div>
                    <small class="text-muted"><?= __('Tech Entrepreneur') ?></small>
                </div>
                <div class="testimonial-card">
                    <i class="bi bi-quote" style="font-size: 2rem; color: var(--primary-light);"></i>
                    <p><?= __('"Managing 500+ employees\' business cards used to be a nightmare. Now it\'s a centralized breeze. Highly recommended!"') ?></p>
                    <div class="testimonial-author"><?= __('Emma Roberts') ?></div>
                    <small class="text-muted"><?= __('HR Manager') ?></small>
                </div>
            </div>
            <div class="cta-wrapper">
                <?= $this->Html->link(__('Read More Stories'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom', 'style' => 'background:var(--primary-color);color:white;']) ?>
            </div>
        </div>
    </section>

    <!-- 7. OUR CLIENTS -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title mb-4" style="font-size: 2rem;"><?= __('Our Trusted Clients') ?></h2>
            <div class="owl-carousel clients-slider">
                <div class="client-logo"><i class="bi bi-google"></i></div>
                <div class="client-logo"><i class="bi bi-microsoft"></i></div>
                <div class="client-logo"><i class="bi bi-apple"></i></div>
                <div class="client-logo"><i class="bi bi-amazon"></i></div>
                <div class="client-logo"><i class="bi bi-meta"></i></div>
                <div class="client-logo"><i class="bi bi-stripe"></i></div>
            </div>
        </div>
    </section>

    <!-- 8. OUR SPONSORS -->
    <section class="section-padding bg-white">
        <div class="container">
            <h2 class="section-title mb-4" style="font-size: 2rem;"><?= __('Our Sponsors') ?></h2>
            <div class="owl-carousel sponsors-slider">
                <div class="client-logo"><i class="bi bi-badge-ad"></i></div>
                <div class="client-logo"><i class="bi bi-bank"></i></div>
                <div class="client-logo"><i class="bi bi-building"></i></div>
                <div class="client-logo"><i class="bi bi-shop"></i></div>
                <div class="client-logo"><i class="bi bi-globe"></i></div>
                <div class="client-logo"><i class="bi bi-briefcase"></i></div>
            </div>
            <div class="cta-wrapper">
                <?= $this->Html->link(__('Become a Partner'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-custom', 'style' => 'background:var(--primary-color);color:white;']) ?>
            </div>
        </div>
    </section>

    <!-- 9. FOOTER -->
    <footer class="home-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4><?= __('DevZonia AI') ?></h4>
                    <p><?= __('Modern communication solutions for your business. Manage your AI agents, WhatsApp integrations, and more in one place.') ?></p>
                </div>
                <div class="col-lg-2 offset-lg-2">
                    <h4><?= __('Links') ?></h4>
                    <ul class="list-unstyled">
                        <li><?= $this->Html->link(__('Home'), '#') ?></li>
                        <li><?= $this->Html->link(__('Features'), '#') ?></li>
                        <li><?= $this->Html->link(__('Templates'), '#') ?></li>
                        <li><?= $this->Html->link(__('Pricing'), '#') ?></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h4><?= __('Contact') ?></h4>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-envelope me-2"></i> <?= __('support@devzonia.com') ?></li>
                        <li><i class="bi bi-telephone me-2"></i> <?= __('+90 555 010 4072') ?></li>
                        <li class="mt-3">
                            <?= $this->Html->link(__('Login to Dashboard'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn btn-outline-light btn-sm rounded-pill px-4']) ?>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-light opacity-25">
            <div class="text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> <?= __('DevZonia. All rights reserved.') ?></p>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <?= $this->Html->script('owl.carousel.min') ?>
    <script>
        $(document).ready(function(){
            $(".hero-slider").owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                autoplayTimeout: 5000,
                animateOut: 'fadeOut',
                nav: false,
                dots: true
            });
            
            $(".templates-slider").owlCarousel({
                loop: true,
                margin: 20,
                autoplay: true,
                autoplayTimeout: 3000,
                responsive:{
                    0:{ items: 1 },
                    600:{ items: 2 },
                    1000:{ items: 3 }
                }
            });

            $(".testimonials-slider").owlCarousel({
                loop: true,
                margin: 20,
                autoplay: true,
                autoplayTimeout: 4000,
                responsive:{
                    0:{ items: 1 },
                    800:{ items: 2 },
                    1000:{ items: 2 }
                }
            });

            $(".clients-slider, .sponsors-slider").owlCarousel({
                loop: true,
                margin: 30,
                autoplay: true,
                autoplayTimeout: 2000,
                dots: false,
                responsive:{
                    0:{ items: 2 },
                    600:{ items: 4 },
                    1000:{ items: 6 }
                }
            });
        });
    </script>
<?php }else{ ?>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold"><?= __('Welcome Back,') ?> <?= h($authUser['user_fullname']) ?></h1>
            <p class="lead text-muted"><?= __('Quick access to your platform modules') ?></p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Teach AI -->
            <div class="col-6 col-md-4 col-lg-2">
                <?= $this->Html->link(
                    '<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 transition-all d-flex flex-column align-items-center justify-content-center">
                        <i class="bi bi-robot display-4 mb-3 text-primary d-block"></i>
                        <span class="fw-bold text-dark">' . __('Teach AI') . '</span>
                    </div>',
                    ['controller' => 'Companies', 'action' => 'index'],
                    ['escape' => false, 'class' => 'text-decoration-none d-block h-100']
                ) ?>
            </div>
            <!-- AI Roles -->
            <div class="col-6 col-md-4 col-lg-2">
                <?= $this->Html->link(
                    '<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 transition-all d-flex flex-column align-items-center justify-content-center">
                        <i class="bi bi-person-badge display-4 mb-3 text-success d-block"></i>
                        <span class="fw-bold text-dark">' . __('AI Rules') . '</span>
                    </div>',
                    ['controller' => 'Aiservices', 'action' => 'index'],
                    ['escape' => false, 'class' => 'text-decoration-none d-block h-100']
                ) ?>
            </div>
            <!-- Services -->
            <div class="col-6 col-md-4 col-lg-2">
                <?= $this->Html->link(
                    '<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 transition-all d-flex flex-column align-items-center justify-content-center">
                        <i class="bi bi-gear-wide-connected display-4 mb-3 text-info d-block"></i>
                        <span class="fw-bold text-dark">' . __('Company Services') . '</span>
                    </div>',
                    ['controller' => 'Aiservices', 'action' => 'index'],
                    ['escape' => false, 'class' => 'text-decoration-none d-block h-100']
                ) ?>
            </div>
            <!-- Faqs -->
            <div class="col-6 col-md-4 col-lg-2">
                <?= $this->Html->link(
                    '<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 transition-all d-flex flex-column align-items-center justify-content-center">
                        <i class="bi bi-question-circle display-4 mb-3 text-warning d-block"></i>
                        <span class="fw-bold text-dark">' . __('Company Faqs') . '</span>
                    </div>',
                    ['controller' => 'Aifaqs', 'action' => 'index'],
                    ['escape' => false, 'class' => 'text-decoration-none d-block h-100']
                ) ?>
            </div>
            <!-- Conversations -->
            <div class="col-6 col-md-4 col-lg-2">
                <?= $this->Html->link(
                    '<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 transition-all d-flex flex-column align-items-center justify-content-center">
                        <i class="bi bi-chat-dots display-4 mb-3 text-danger d-block"></i>
                        <span class="fw-bold text-dark">' . __('Company Conversations') . '</span>
                    </div>',
                    ['controller' => 'Chats', 'action' => 'index'],
                    ['escape' => false, 'class' => 'text-decoration-none d-block h-100']
                ) ?>
            </div>
        </div>
    </div>
<?php } ?>
