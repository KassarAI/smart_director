<?php $this->assign('title', __('Welcome')); ?>

<?php if(!$authUser){ ?>
<?= $this->Html->css('owl.carousel.min') ?>
<?= $this->Html->css('owl.theme.default.min') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
    --bg:#020b16;
    --bg2:#d2e4ed;
    --primary:#2c4f66;
    --teal:#00c9a7;
    --violet:#7c3aed;
    --gold:#f59e0b;
    --glass:rgba(255,255,255,0.06);
    --glass-border:rgba(255,255,255,0.14);
    --text:#e2e8f0;
    --muted:#94a3b8;
    --font:'Space Grotesk',sans-serif;
}
body{font-family:var(--font);background:var(--bg);color:var(--text);overflow-x:hidden}

/* ── UTILITY ── */
.grad-text{background:linear-gradient(135deg,#00c9a7,#7c3aed);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.section-pad{padding:100px 0}
.section-label{font-size:.75rem;font-weight:600;letter-spacing:.15em;text-transform:uppercase;color:var(--teal);margin-bottom:12px}
.section-title{font-size:clamp(2rem,4vw,3rem);font-weight:700;line-height:1.15;margin-bottom:18px}
.section-sub{color:var(--muted);font-size:1.1rem;max-width:600px;margin:0 auto 50px;line-height:1.7}
.btn-glow{display:inline-flex;align-items:center;gap:8px;padding:14px 32px;border-radius:50px;font-weight:600;font-size:.95rem;text-decoration:none;transition:all .3s;cursor:pointer;border:none}
.btn-primary-glow{background:linear-gradient(135deg,var(--teal),var(--violet));color:#fff;box-shadow:0 0 30px rgba(0,201,167,.3)}
.btn-primary-glow:hover{transform:translateY(-3px);box-shadow:0 0 50px rgba(0,201,167,.5);color:#fff}
.btn-outline-glow{background:transparent;color:var(--teal);border:1.5px solid var(--teal)}
.btn-outline-glow:hover{background:var(--teal);color:#000;transform:translateY(-3px)}
.glass-card{background:var(--glass);border:1px solid var(--glass-border);border-radius:20px;backdrop-filter:blur(12px)}
.cta-center{text-align:center;margin-top:50px}

/* ── HERO ── */
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;}
.hero-bg{
    position:absolute;
    inset:0;
    z-index:0;  
    background: url(img/herobg3.webp) no-repeat;
    background-size: cover;
}
@keyframes pulse{0%{transform:scale(1) translate(0,0)}100%{transform:scale(1.1) translate(20px,-20px)}}
.hero .container{position:relative;z-index:1}
.hero-slide{display:flex!important;align-items:center;gap:60px;min-height:70vh}
.hero-text{flex:1; margin-left: 30px;}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(0,201,167,.1);border:1px solid rgba(0,201,167,.25);border-radius:50px;padding:6px 16px;font-size:.8rem;color:var(--teal);margin-bottom:24px}
.hero-badge span{width:6px;height:6px;background:var(--teal);border-radius:50%;animation:blink 1.5s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
.hero-text h1{font-size:clamp(2.2rem,5vw,3.8rem);font-weight:700;line-height:1.1;margin-bottom:20px}
.hero-text p{color:var(--muted);font-size:1.15rem;line-height:1.7;margin-bottom:34px;max-width:520px}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap}
.hero-img-wrap{flex:1;position:relative;display:flex;justify-content:center; padding: 30px 0;}
.hero-img-wrap img{
    width:100%;max-width:520px;border-radius:24px;box-shadow: 0 0 20px #0009;animation:float 6s ease-in-out infinite;border:3px solid #ccc5}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-18px)}}
.owl-dots .owl-dot span{background:rgba(255,255,255,.3)!important;width:8px!important;height:8px!important;border-radius:50%!important;transition:.3s!important; }
.owl-dots .owl-dot.active span{background:var(--teal)!important;width:24px!important;border-radius:4px!important}

/* ── STATS BAR ── */
.stats-bar{  padding: 40px 0;
  background: linear-gradient(336deg,rgb(0, 121, 226) 0%, rgb(0, 7, 34) 100%)}
.stat-item{text-align:center}
.stat-num{font-size:2.5rem;font-weight:700;background:linear-gradient(135deg,var(--teal),var(--gold));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.stat-label{font-size:.9rem;margin-top:4px}

/* ── SECTION DIVIDERS ── */
.section-alt-divider{height:1px;background:linear-gradient(90deg,transparent,rgba(0,201,167,.2),rgba(124,58,237,.2),transparent)}

/* ── TEMPLATES ── */
.templates-section{background:var(--bg2);background-image:radial-gradient(ellipse at top right,rgba(124,58,237,.06) 0%,transparent 60%)}
.template-card{border-radius:20px;overflow:hidden;position:relative;margin:12px;cursor:pointer;transition:transform .4s}
.template-card:hover{transform:translateY(-12px)}
.template-card img{width:100%;height:380px;object-fit:cover;display:block}
.template-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(4,13,26,.95) 0%,transparent 50%);display:flex;flex-direction:column;justify-content:flex-end;padding:24px;opacity:0;transition:.3s}
.template-card:hover .template-overlay{opacity:1}
.template-tag{display:inline-block;background:var(--teal);color:#000;font-size:.75rem;font-weight:700;padding:4px 12px;border-radius:20px;margin-bottom:8px;width:fit-content}

/* ── FEATURES ── */
.features-section{background:var(--bg);background-image:radial-gradient(ellipse at bottom left,rgba(0,201,167,.05) 0%,transparent 55%)}
.feature-card{padding:32px;border-radius:20px;height:100%;transition:all .4s;position:relative;overflow:hidden}
.feature-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--teal),var(--violet));transform:scaleX(0);transform-origin:left;transition:.4s}
.feature-card:hover::before{transform:scaleX(1)}
.feature-card:hover{background:rgba(0,201,167,.05);transform:translateY(-6px);border-color:rgba(0,201,167,.2)!important}
.feature-icon-wrap{width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;font-size:1.5rem}
.f-teal{background:rgba(0,201,167,.15);color:var(--teal)}
.f-violet{background:rgba(124,58,237,.15);color:#a78bfa}
.f-gold{background:rgba(245,158,11,.15);color:var(--gold)}
.feature-card h4{font-size:1.1rem;font-weight:600;margin-bottom:10px}
.feature-card p{color:var(--muted);font-size:.95rem;line-height:1.65}

/* ── WHY US ── */
.why-section{background:var(--bg2);background-image:radial-gradient(ellipse at top left,rgba(0,201,167,.07) 0%,transparent 55%)}
.why-list{list-style:none}
.why-list li{display:flex;align-items:flex-start;gap:14px;margin-bottom:20px;font-size:1rem;color:var(--bg)}
.why-check{width:26px;height:26px;border-radius:8px;background:linear-gradient(135deg,var(--teal),var(--violet));display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.75rem;color:#fff;margin-top:2px}
.why-img-wrap{position:relative}
.why-img-wrap img{border-radius:24px;width:100%;box-shadow:0 30px 60px rgba(0,0,0,.5)}
.why-badge{position:absolute;bottom:-20px;right:-20px;background:linear-gradient(135deg,var(--teal),var(--violet));border-radius:16px;padding:20px 24px;text-align:center;box-shadow:0 20px 40px rgba(0,201,167,.3)}
.why-badge strong{display:block;font-size:2rem;font-weight:700;color:#fff}
.why-badge span{font-size:.8rem;color:rgba(255,255,255,.8)}

/* ── VIDEO ── */
.video-section{background:var(--bg);position:relative;overflow:hidden;background-image:radial-gradient(ellipse at center,rgba(124,58,237,.08) 0%,transparent 60%)}
.video-section::before{content:'';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:800px;height:800px;background:radial-gradient(ellipse,rgba(124,58,237,.12) 0%,transparent 70%);pointer-events:none}
.video-wrap{position:relative;border-radius:24px;overflow:hidden;box-shadow:0 40px 80px rgba(0,0,0,.6)}
.video-wrap::before{content:'';position:absolute;inset:-1px;border-radius:25px;background:linear-gradient(135deg,var(--teal),var(--violet));z-index:-1}
.video-frame{position:relative;padding-bottom:56.25%;height:0}
.video-frame iframe{position:absolute;top:0;left:0;width:100%;height:100%}
.steps{margin-top:60px}
.step{display:flex;align-items:flex-start;gap:18px;margin-bottom:28px}
.step-num{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,var(--teal),var(--violet));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem;color:#fff;flex-shrink:0}
.step-text h5{font-weight:600;margin-bottom:4px}
.step-text p{color:var(--muted);font-size:.9rem}

/* ── TESTIMONIALS ── */
.testimonials-section{background:var(--bg2);background-image:radial-gradient(ellipse at bottom right,rgba(0,201,167,.07) 0%,transparent 55%)}
.testi-card{padding:32px;border-radius:20px;margin:12px;height:100%;display:flex;flex-direction:column;  border: 4px solid white;
  min-height: 380px;}
.stars{color:var(--gold);font-size:.9rem;margin-bottom:16px;letter-spacing:2px}
.testi-card p{color:var(--muted);font-style:italic;line-height:1.7;flex:1;margin-bottom:20px}
.testi-author{display:flex;align-items:center;gap:12px}
.testi-avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--teal),var(--violet));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem;color:#fff;flex-shrink:0}
.testi-name{font-weight:600;font-size:.95rem;color: var(--bg);}
.testi-role{color:var(--muted);font-size:.8rem}

/* ── CLIENTS / SPONSORS ── */
.logos-section{background:var(--bg);background-image:radial-gradient(ellipse at top,rgba(0,201,167,.04) 0%,transparent 60%)}
.logos-section2{background:var(--bg2);background-image:radial-gradient(ellipse at bottom,rgba(124,58,237,.07) 0%,transparent 60%)}
.logo-item{display:flex;align-items:center;justify-content:center;padding:24px;opacity:.4;filter:grayscale(1);transition:.3s}
.logo-item:hover{opacity:1;filter:none}
.logo-item i{font-size:3rem;color:var(--teal)}

/* ── FOOTER ── */
.site-footer{background:#020810;border-top:1px solid var(--glass-border);padding:70px 0 30px}
.footer-brand p{color:var(--muted);font-size:.9rem;line-height:1.7;margin-top:12px;max-width:280px}
.footer-logo{font-size:1.4rem;font-weight:700;background:linear-gradient(135deg,var(--teal),var(--violet));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.footer-heading{font-size:.8rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--teal);margin-bottom:18px}
.footer-links{list-style:none}
.footer-links li{margin-bottom:10px}
.footer-links a{color:var(--muted);text-decoration:none;font-size:.9rem;transition:color .3s}
.footer-links a:hover{color:#fff}
.footer-contact-item{display:flex;align-items:center;gap:10px;color:var(--muted);font-size:.9rem;margin-bottom:10px}
.footer-contact-item i{color:var(--teal)}
.footer-bottom{border-top:1px solid var(--glass-border);margin-top:50px;padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
.footer-bottom p{color:var(--muted);font-size:.85rem}
.social-links{display:flex;gap:10px}
.social-link{width:36px;height:36px;border-radius:10px;background:var(--glass);border:1px solid var(--glass-border);display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:.9rem;text-decoration:none;transition:.3s}
.social-link:hover{background:var(--teal);color:#000;border-color:var(--teal)}

/* ── RESPONSIVE ── */
@media(max-width:991px){
    .hero-slide{flex-direction:column;text-align:center;padding:40px 0}
    .hero-actions{justify-content:center}
    .hero-text p{max-width:100%}
    .why-badge{right:0;bottom:-10px}
    .hero-text{margin-left: 0;}
}

/* ── EXTRACTED INLINE STYLES ── */
.template-title{color:#fff;font-weight:600}
.img-hue-rotate{filter:hue-rotate(120deg)}
.img-invert{filter:invert(1) hue-rotate(20deg)}
.img-sepia{filter:sepia(.8) saturate(1.5)}
.template-tag-violet{background:var(--violet)}
.template-tag-gold{background:var(--gold);color:#000}
.why-intro-text{color:var(--muted);line-height:1.7;margin-bottom:32px}
.steps-cta{margin-top:30px}
.testi-avatar-warm{background:linear-gradient(135deg,var(--gold),#ef4444)}
.testi-avatar-pink{background:linear-gradient(135deg,#ec4899,var(--violet))}
.section-title-sm{font-size:2rem}
</style>

<!-- ═══ 1. HERO ═══ -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="owl-carousel hero-slider">

            <!-- Slide 1 -->
            <div class="hero-slide">
                <div class="hero-text">
                    <div class="hero-badge"><span></span><?= __('Next-Gen Digital Cards') ?></div>
                    <h1><?= __('Manage & Track Your') ?> <span class="grad-text"><?= __('Team Members') ?></span> <?= __('Now') ?></h1>
                    <p><?= __('Empower your organization with smart digital identity tools. Create, assign, and monitor business cards for your entire team from one dashboard.') ?></p>
                    <div class="hero-actions">
                        <?= $this->Html->link(__('Get Started Free'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
                        <?= $this->Html->link(__('See How It Works'), '#how-it-works', ['class' => 'btn-glow btn-outline-glow']) ?>
                    </div>
                </div>
                <div class="hero-img-wrap">
                    <?= $this->Html->image('mockups/hero_1.png', ['alt' => __('Team Management Dashboard')]) ?>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="hero-slide">
                <div class="hero-text">
                    <div class="hero-badge"><span></span><?= __('Go Paperless') ?></div>
                    <h1><?= __('No Printables') ?> <span class="grad-text"><?= __('Needed Anymore') ?></span></h1>
                    <p><?= __('Ditch paper business cards for good. Your digital card is always up-to-date, eco-friendly, and infinitely shareable — zero printing costs, zero waste.') ?></p>
                    <div class="hero-actions">
                        <?= $this->Html->link(__('Create Your Card'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
                        <?= $this->Html->link(__('View Templates'), '#templates', ['class' => 'btn-glow btn-outline-glow']) ?>
                    </div>
                </div>
                <div class="hero-img-wrap">
                    <?= $this->Html->image('mockups/hero_2.png', ['alt' => __('Digital Business Card')]) ?>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="hero-slide">
                <div class="hero-text">
                    <div class="hero-badge"><span></span><?= __('NFC Powered') ?></div>
                    <h1><?= __('Share Your Contacts') ?> <span class="grad-text"><?= __('With One Tap') ?></span></h1>
                    <p><?= __('Tap your phone or card to share — instantly. NFC, QR code, or link. No apps needed on the other end. Networking has never been this effortless.') ?></p>
                    <div class="hero-actions">
                        <?= $this->Html->link(__('Try It Now'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
                        <?= $this->Html->link(__('Learn More'), '#features', ['class' => 'btn-glow btn-outline-glow']) ?>
                    </div>
                </div>
                <div class="hero-img-wrap">
                    <?= $this->Html->image('mockups/hero_3.png', ['alt' => __('NFC Card Sharing')]) ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ═══ STATS BAR ═══ -->
<div class="stats-bar">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-num">10K+</div><div class="stat-label"><?= __('Active Cards') ?></div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-num">500+</div><div class="stat-label"><?= __('Companies') ?></div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-num">99%</div><div class="stat-label"><?= __('Uptime') ?></div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-num">50+</div><div class="stat-label"><?= __('Countries') ?></div></div></div>
        </div>
    </div>
</div>

<!-- ═══ 2. TEMPLATES ═══ -->
<section class="section-pad templates-section" id="templates">
    <div class="container">
        <div class="text-center">
            <div class="section-label"><?= __('Design Library') ?></div>
            <h2 class="section-title"><?= __('Premium') ?> <span class="grad-text"><?= __('Templates') ?></span></h2>
            <p class="section-sub"><?= __('Choose from our curated collection of professional digital card templates. Fully customizable to match your brand.') ?></p>
        </div>
        <div class="owl-carousel templates-slider">
            <div class="template-card glass-card">
                <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Dark Executive Template')]) ?>
                <div class="template-overlay">
                    <span class="template-tag"><?= __('Popular') ?></span>
                    <h5 class="template-title"><?= __('Dark Executive') ?></h5>
                </div>
            </div>
            <div class="template-card glass-card">
                <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Ocean Breeze Template'), 'class' => 'img-hue-rotate']) ?>
                <div class="template-overlay">
                    <span class="template-tag template-tag-violet"><?= __('New') ?></span>
                    <h5 class="template-title"><?= __('Ocean Breeze') ?></h5>
                </div>
            </div>
            <div class="template-card glass-card">
                <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Light Minimal Template'), 'class' => 'img-invert']) ?>
                <div class="template-overlay">
                    <span class="template-tag template-tag-gold"><?= __('Clean') ?></span>
                    <h5 class="template-title"><?= __('Light Minimal') ?></h5>
                </div>
            </div>
            <div class="template-card glass-card">
                <?= $this->Html->image('mockups/template_1.png', ['alt' => __('Vintage Gold Template'), 'class' => 'img-sepia']) ?>
                <div class="template-overlay">
                    <span class="template-tag template-tag-gold"><?= __('Premium') ?></span>
                    <h5 class="template-title"><?= __('Vintage Gold') ?></h5>
                </div>
            </div>
        </div>
        <div class="cta-center">
            <?= $this->Html->link(__('Browse All Templates →'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
        </div>
    </div>
</section>

<!-- ═══ 3. FEATURES ═══ -->
<section class="section-pad features-section" id="features">
    <div class="container">
        <div class="text-center">
            <div class="section-label"><?= __('What You Get') ?></div>
            <h2 class="section-title"><?= __('Powerful') ?> <span class="grad-text"><?= __('Features') ?></span></h2>
            <p class="section-sub"><?= __('Everything your team needs to network smarter, faster, and more professionally than ever.') ?></p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card glass-card">
                    <div class="feature-icon-wrap f-teal"><i class="bi bi-qr-code-scan"></i></div>
                    <h4><?= __('Smart QR & NFC') ?></h4>
                    <p><?= __('Generate dynamic QR codes and enable NFC tapping so anyone can receive your contact instantly — no app required.') ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card glass-card">
                    <div class="feature-icon-wrap f-violet"><i class="bi bi-people-fill"></i></div>
                    <h4><?= __('Team Dashboard') ?></h4>
                    <p><?= __('Create, assign, update, and revoke digital cards for your entire team from one centralized admin panel.') ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card glass-card">
                    <div class="feature-icon-wrap f-gold"><i class="bi bi-graph-up-arrow"></i></div>
                    <h4><?= __('Analytics & Insights') ?></h4>
                    <p><?= __('Track views, taps, and link clicks per card. Know exactly who\'s networking effectively in your team.') ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card glass-card">
                    <div class="feature-icon-wrap f-teal"><i class="bi bi-palette2"></i></div>
                    <h4><?= __('Full Customization') ?></h4>
                    <p><?= __('Colors, fonts, logos, layouts — every element is customizable to ensure your cards are unmistakably on-brand.') ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card glass-card">
                    <div class="feature-icon-wrap f-violet"><i class="bi bi-share-fill"></i></div>
                    <h4><?= __('Instant Sharing') ?></h4>
                    <p><?= __('Share via WhatsApp, Email, SMS, or link. Recipients get your full contact card with one tap — no friction.') ?></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card glass-card">
                    <div class="feature-icon-wrap f-gold"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4><?= __('Enterprise Security') ?></h4>
                    <p><?= __('SSL-encrypted, GDPR-compliant, and enterprise-ready. Your data and your clients\' data are always protected.') ?></p>
                </div>
            </div>
        </div>
        <div class="cta-center">
            <?= $this->Html->link(__('Start For Free →'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
        </div>
    </div>
</section>

<!-- ═══ 4. WHY US ═══ -->
<section class="section-pad why-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="why-img-wrap">
                    <?= $this->Html->image('mockups/why_us.png', ['alt' => __('Why Choose Us'), 'class' => 'img-fluid']) ?>
                    <div class="why-badge">
                        <strong>4.9★</strong>
                        <span><?= __('User Rating') ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="section-label"><?= __('Why B2BMates') ?></div>
                <h2 class="section-title"><?= __('The') ?> <span class="grad-text"><?= __('Smarter Choice') ?></span> <?= __('for Modern Teams') ?></h2>
                <p class="why-intro-text"><?= __('We built B2BMates to solve the real frustrations of managing business identities at scale — no more reprints, outdated info, or lost cards.') ?></p>
                <ul class="why-list mb-4">
                    <li><div class="why-check"><i class="bi bi-check-lg"></i></div><?= __('Always up-to-date — edit once, reflects everywhere instantly') ?></li>
                    <li><div class="why-check"><i class="bi bi-check-lg"></i></div><?= __('Eco-friendly & cost-saving compared to traditional print cards') ?></li>
                    <li><div class="why-check"><i class="bi bi-check-lg"></i></div><?= __('Works on any device — no app install needed for recipients') ?></li>
                    <li><div class="why-check"><i class="bi bi-check-lg"></i></div><?= __('Scale effortlessly from 1 to 10,000+ team members') ?></li>
                    <li><div class="why-check"><i class="bi bi-check-lg"></i></div><?= __('Integrates with your CRM, WhatsApp, and marketing tools') ?></li>
                </ul>
                <?= $this->Html->link(__('Join Thousands of Teams →'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
            </div>
        </div>
    </div>
</section>

<!-- ═══ 5. HOW IT WORKS ═══ -->
<section class="section-pad video-section" id="how-it-works">
    <div class="container">
        <div class="text-center">
            <div class="section-label"><?= __('Simple Process') ?></div>
            <h2 class="section-title"><?= __('How It') ?> <span class="grad-text"><?= __('Works') ?></span></h2>
            <p class="section-sub"><?= __('Get your entire team live with digital cards in under 10 minutes. Seriously.') ?></p>
        </div>
        <div class="row align-items-center g-5 mt-2">
            <div class="col-lg-7">
                <div class="video-wrap">
                    <div class="video-frame">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ?controls=1&rel=0&modestbranding=1" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="steps">
                    <div class="step">
                        <div class="step-num">1</div>
                        <div class="step-text">
                            <h5><?= __('Create Your Account') ?></h5>
                            <p><?= __('Sign up in seconds. No credit card required for your free trial.') ?></p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-num">2</div>
                        <div class="step-text">
                            <h5><?= __('Design Your Cards') ?></h5>
                            <p><?= __('Pick a template, add your info and brand colors, and customize to perfection.') ?></p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-num">3</div>
                        <div class="step-text">
                            <h5><?= __('Invite Your Team') ?></h5>
                            <p><?= __('Bulk-assign cards to team members in one click. They get their card instantly.') ?></p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-num">4</div>
                        <div class="step-text">
                            <h5><?= __('Share & Track') ?></h5>
                            <p><?= __('Share via QR, NFC, or link. Monitor performance from your dashboard.') ?></p>
                        </div>
                    </div>
                </div>
                <div class="steps-cta">
                    <?= $this->Html->link(__('Start Your Journey →'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ 6. TESTIMONIALS ═══ -->
<section class="section-pad testimonials-section">
    <div class="container">
        <div class="text-center">
            <div class="section-label"><?= __('Social Proof') ?></div>
            <h2 class="section-title"><?= __('Loved by') ?> <span class="grad-text"><?= __('Professionals') ?></span></h2>
            <p class="section-sub"><?= __('Thousands of teams worldwide trust B2BMates to represent their brand professionally.') ?></p>
        </div>
        <div class="owl-carousel testimonials-slider">
            <div class="testi-card glass-card">
                <div class="stars">★★★★★</div>
                <p><?= __('"This completely changed how our sales team networks. We\'ve seen a 40% increase in follow-up rates since switching to B2BMates. Absolutely phenomenal."') ?></p>
                <div class="testi-author">
                    <div class="testi-avatar">SJ</div>
                    <div>
                        <div class="testi-name"><?= __('Sarah Jenkins') ?></div>
                        <div class="testi-role"><?= __('Sales Director, TechFlow Inc.') ?></div>
                    </div>
                </div>
            </div>
            <div class="testi-card glass-card">
                <div class="stars">★★★★★</div>
                <p><?= __('"The NFC feature is a game-changer at conferences. I just tap my phone and the connection is made — people are always impressed. Worth every penny."') ?></p>
                <div class="testi-author">
                    <div class="testi-avatar testi-avatar-warm">MC</div>
                    <div>
                        <div class="testi-name"><?= __('Michael Chen') ?></div>
                        <div class="testi-role"><?= __('Founder, NovaSpark Labs') ?></div>
                    </div>
                </div>
            </div>
            <div class="testi-card glass-card">
                <div class="stars">★★★★★</div>
                <p><?= __('"Managing 600+ employee cards used to be a quarterly nightmare. Now it takes minutes. The team dashboard alone is worth the subscription 10x over."') ?></p>
                <div class="testi-author">
                    <div class="testi-avatar testi-avatar-pink">ER</div>
                    <div>
                        <div class="testi-name"><?= __('Emma Roberts') ?></div>
                        <div class="testi-role"><?= __('HR Director, GlobalEdge Corp.') ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cta-center">
            <?= $this->Html->link(__('Join Our Community →'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
        </div>
    </div>
</section>

<!-- ═══ 7. OUR CLIENTS ═══ -->
<section class="section-pad logos-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><?= __('Trusted By') ?></div>
            <h2 class="section-title section-title-sm"><?= __('Our') ?> <span class="grad-text"><?= __('Trusted Clients') ?></span></h2>
        </div>
        <div class="owl-carousel clients-slider">
            <div class="logo-item"><i class="bi bi-google"></i></div>
            <div class="logo-item"><i class="bi bi-microsoft"></i></div>
            <div class="logo-item"><i class="bi bi-apple"></i></div>
            <div class="logo-item"><i class="bi bi-amazon"></i></div>
            <div class="logo-item"><i class="bi bi-meta"></i></div>
            <div class="logo-item"><i class="bi bi-stripe"></i></div>
        </div>
    </div>
</section>

<!-- ═══ 8. OUR SPONSORS ═══ -->
<section class="section-pad logos-section2">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><?= __('Backed By') ?></div>
            <h2 class="section-title section-title-sm"><?= __('Our') ?> <span class="grad-text"><?= __('Sponsors') ?></span></h2>
        </div>
        <div class="owl-carousel sponsors-slider">
            <div class="logo-item"><i class="bi bi-bank"></i></div>
            <div class="logo-item"><i class="bi bi-building-fill"></i></div>
            <div class="logo-item"><i class="bi bi-globe2"></i></div>
            <div class="logo-item"><i class="bi bi-briefcase-fill"></i></div>
            <div class="logo-item"><i class="bi bi-shop-window"></i></div>
            <div class="logo-item"><i class="bi bi-cpu-fill"></i></div>
        </div>
        <div class="cta-center">
            <?= $this->Html->link(__('Become a Partner →'), ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn-glow btn-primary-glow']) ?>
        </div>
    </div>
</section>


<!-- ═══ SCRIPTS ═══ -->
<?= $this->Html->script('owl.carousel.min') ?>
<?php }else{ ?>
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold"><?= __('Welcome Back,') ?> <?= h($authUser['user_fullname']) ?></h1>
        <p class="lead text-muted"><?= __('Quick access to your platform modules') ?></p>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-6 col-md-4 col-lg-2">
            <?= $this->Html->link('<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center"><i class="bi bi-robot display-4 mb-3 text-primary d-block"></i><span class="fw-bold text-dark">' . __('Teach AI') . '</span></div>', ['controller' => 'Companies', 'action' => 'index'], ['escape' => false, 'class' => 'text-decoration-none d-block h-100']) ?>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <?= $this->Html->link('<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center"><i class="bi bi-person-badge display-4 mb-3 text-success d-block"></i><span class="fw-bold text-dark">' . __('AI Rules') . '</span></div>', ['controller' => 'Aiservices', 'action' => 'index'], ['escape' => false, 'class' => 'text-decoration-none d-block h-100']) ?>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <?= $this->Html->link('<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center"><i class="bi bi-gear-wide-connected display-4 mb-3 text-info d-block"></i><span class="fw-bold text-dark">' . __('Company Services') . '</span></div>', ['controller' => 'Aiservices', 'action' => 'index'], ['escape' => false, 'class' => 'text-decoration-none d-block h-100']) ?>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <?= $this->Html->link('<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center"><i class="bi bi-question-circle display-4 mb-3 text-warning d-block"></i><span class="fw-bold text-dark">' . __('Company Faqs') . '</span></div>', ['controller' => 'Aifaqs', 'action' => 'index'], ['escape' => false, 'class' => 'text-decoration-none d-block h-100']) ?>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <?= $this->Html->link('<div class="dash-btn shadow-sm rounded-4 p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center"><i class="bi bi-chat-dots display-4 mb-3 text-danger d-block"></i><span class="fw-bold text-dark">' . __('Company Conversations') . '</span></div>', ['controller' => 'Chats', 'action' => 'index'], ['escape' => false, 'class' => 'text-decoration-none d-block h-100']) ?>
        </div>
    </div>
</div>
<?php } ?>
