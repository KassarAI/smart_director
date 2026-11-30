<?php $this->assign('title', __('Home')); ?>

<?php if(!$authUser){ ?>
<?= $this->Html->css('owl.carousel.min') ?>
<?= $this->Html->css('owl.theme.default.min') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --secondary: #0f172a;
    --accent: #f59e0b;
    --bg-light: #f8fafc;
    --text-main: #334155;
    --text-muted: #64748b;
    --font: 'Outfit', sans-serif;
    --border: #e2e8f0;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: var(--font); background: var(--bg-light); color: var(--text-main); overflow-x: hidden; }
a { text-decoration: none; transition: .3s; }

.section-pad { padding: 90px 0; }
.section-title { text-align: center; font-size: 2.5rem; font-weight: 700; color: var(--secondary); margin-bottom: 15px; }
.section-sub { text-align: center; color: var(--text-muted); margin-bottom: 50px; font-size: 1.1rem; }

/* ── HERO ── */
.dir-hero {
    position: relative;
    padding: 160px 0 100px;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 58, 138, 0.9)), url('img/herobg.jpg') center/cover;
    color: #fff;
    text-align: center;
}
.dir-hero h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 25px; }
.dir-hero p { font-size: 1.2rem; color: #cbd5e1; margin-bottom: 40px; }

.search-box {
    background: #fff;
    padding: 10px;
    border-radius: 60px;
    display: flex;
    max-width: 800px;
    margin: 0 auto 30px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.search-box input, .search-box select {
    border: none;
    padding: 15px 25px;
    font-size: 1rem;
    outline: none;
    background: transparent;
    color: var(--secondary);
}
.search-box input { flex: 1; border-right: 1px solid var(--border); }
.search-box select { width: 30%; }
.search-box button {
    background: var(--primary);
    color: #fff;
    border: none;
    padding: 0 40px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: .3s;
}
.search-box button:hover { background: var(--primary-hover); }

.hero-tags { display: flex; justify-content: center; gap: 15px; margin-bottom: 50px; flex-wrap: wrap; }
.hero-tags a {
    background: rgba(255,255,255,0.15);
    color: #fff;
    padding: 8px 24px;
    border-radius: 30px;
    font-weight: 500;
    backdrop-filter: blur(5px);
}
.hero-tags a:hover { background: var(--primary); }

.hero-cats { display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; }
.hero-cat-item { text-align: center; color: #fff; }
.hero-cat-item i {
    width: 70px;
    height: 70px;
    line-height: 70px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    font-size: 1.8rem;
    display: block;
    margin: 0 auto 15px;
    transition: .3s;
    backdrop-filter: blur(5px);
}
.hero-cat-item:hover i { background: var(--primary); transform: translateY(-5px); box-shadow: 0 10px 20px rgba(37,99,235,0.4); }
.hero-cat-item span { font-weight: 500; }

/* ── LISTINGS ── */
.listing-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: .3s;
    border: 1px solid var(--border);
    height: 100%;
}
.listing-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
.listing-img { position: relative; height: 220px; }
.listing-img img { width: 100%; height: 100%; object-fit: cover; }
.listing-badge { position: absolute; top: 15px; left: 15px; background: var(--primary); color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
.listing-fav { position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text-muted); cursor: pointer; transition: .3s; }
.listing-fav:hover { color: #ef4444; }
.listing-body { padding: 25px; }
.listing-title { font-size: 1.25rem; font-weight: 700; color: var(--secondary); margin-bottom: 10px; }
.listing-location { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 15px; display: flex; align-items: center; gap: 5px; }
.listing-meta { display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid var(--border); }
.listing-rating { color: var(--accent); font-weight: 600; display: flex; align-items: center; gap: 5px; }
.listing-author { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; font-weight: 500; }
.listing-author img { width: 30px; height: 30px; border-radius: 50%; }

/* ── CITIES ── */
.city-card {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    height: 300px;
    display: block;
}
.city-card img { width: 100%; height: 100%; object-fit: cover; transition: .5s; }
.city-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15,23,42,0.9), transparent);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 25px;
    color: #fff;
}
.city-card:hover img { transform: scale(1.1); }
.city-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 5px; }
.city-count { font-size: 0.9rem; color: #cbd5e1; }

/* ── NUMBERS ── */
.numbers-section {
    background: var(--primary);
    color: #fff;
    padding: 60px 0;
    position: relative;
}
.stat-box { text-align: center; }
.stat-box i { font-size: 2.5rem; margin-bottom: 15px; opacity: 0.8; }
.stat-num { font-size: 3rem; font-weight: 700; margin-bottom: 5px; }
.stat-text { font-size: 1.1rem; opacity: 0.9; }

/* ── PROMO VIDEO ── */
.video-wrap {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
.video-wrap img { width: 100%; display: block; }
.play-btn {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 80px; height: 80px;
    background: var(--primary);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    padding-left: 5px;
    cursor: pointer;
    box-shadow: 0 0 0 15px rgba(37,99,235,0.3);
    transition: .3s;
}
.play-btn:hover { box-shadow: 0 0 0 25px rgba(37,99,235,0.2); }

/* ── HOW IT WORKS ── */
.step-box { text-align: center; padding: 30px; position: relative; }
.step-icon {
    width: 90px; height: 90px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: var(--primary);
    margin: 0 auto 25px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    position: relative;
    z-index: 2;
}
.step-box h4 { font-size: 1.3rem; font-weight: 700; margin-bottom: 15px; color: var(--secondary); }
.step-box p { color: var(--text-muted); }
.step-arrow {
    position: absolute;
    top: 75px;
    right: -25px;
    width: 50px;
    color: var(--border);
    font-size: 2rem;
}

/* ── APP ── */
.app-section { background: var(--secondary); color: #fff; padding: 100px 0; overflow: hidden; }
.app-text h2 { font-size: 2.8rem; font-weight: 700; margin-bottom: 20px; }
.app-text p { font-size: 1.1rem; color: #cbd5e1; margin-bottom: 40px; }
.app-buttons { display: flex; gap: 20px; }
.app-btn {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 12px 25px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    color: #fff;
    transition: .3s;
}
.app-btn:hover { background: #fff; color: var(--secondary); }
.app-btn i { font-size: 2rem; }
.app-btn span { display: block; font-size: 0.8rem; line-height: 1; }
.app-btn strong { display: block; font-size: 1.1rem; }

/* ── TESTIMONIALS ── */
.testi-card {
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    margin: 15px;
}
.testi-stars { color: var(--accent); margin-bottom: 20px; font-size: 1.2rem; }
.testi-text { font-size: 1.1rem; color: var(--text-main); font-style: italic; margin-bottom: 30px; }
.testi-user { display: flex; align-items: center; gap: 15px; }
.testi-user img { width: 60px; height: 60px; border-radius: 50%; }
.testi-name { font-weight: 700; color: var(--secondary); display: block; }
.testi-role { color: var(--text-muted); font-size: 0.9rem; }

/* ── FOOTER ── */
.site-footer { background: #0b1120; color: #94a3b8; padding: 80px 0 30px; }
.footer-logo { font-size: 1.8rem; font-weight: 700; color: #fff; margin-bottom: 20px; display: block; }
.footer-title { color: #fff; font-size: 1.2rem; font-weight: 600; margin-bottom: 25px; }
.footer-links { list-style: none; }
.footer-links li { margin-bottom: 12px; }
.footer-links a { color: #94a3b8; }
.footer-links a:hover { color: var(--primary); }
.social-links { display: flex; gap: 15px; }
.social-links a { width: 40px; height: 40px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; border-radius: 50%; color: #fff; }
.social-links a:hover { background: var(--primary); }
.footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 50px; padding-top: 25px; display: flex; justify-content: space-between; align-items: center; }

@media (max-width: 991px) {
    .dir-hero h1 { font-size: 2.5rem; }
    .search-box { flex-direction: column; border-radius: 16px; }
    .search-box input, .search-box select, .search-box button { width: 100%; border: none; border-radius: 8px; margin-bottom: 10px; }
    .search-box button { padding: 15px; }
    .step-arrow { display: none; }
}
</style>

<!-- 1. HERO SECTION -->
<section class="dir-hero">
    <div class="container">
        <h1><?= __('Explore Best Providers In City') ?></h1>
        <p><?= __('Find great places to stay, eat, shop, or visit from local experts.') ?></p>
        
        <div class="search-box">
            <input type="text" placeholder="<?= __('What are you looking for?') ?>">
            <select>
                <option><?= __('All Categories') ?></option>
                <option><?= __('Companies') ?></option>
                <option><?= __('CVs') ?></option>
                <option><?= __('Factories') ?></option>
                <option><?= __('Services') ?></option>
            </select>
            <button><?= __('Search') ?></button>
        </div>

        <div class="hero-tags">
            <a href="#"><?= __('Companies') ?></a>
            <a href="#"><?= __('CVs') ?></a>
            <a href="#"><?= __('Factories') ?></a>
            <a href="#"><?= __('Services') ?></a>
        </div>

        <div class="hero-cats">
            <a href="#" class="hero-cat-item">
                <i class="bi bi-cone-striped"></i>
                <span><?= __('Engineers') ?></span>
            </a>
            <a href="#" class="hero-cat-item">
                <i class="bi bi-heart-pulse"></i>
                <span><?= __('Doctors') ?></span>
            </a>
            <a href="#" class="hero-cat-item">
                <i class="bi bi-paint-bucket"></i>
                <span><?= __('Decoration') ?></span>
            </a>
            <a href="#" class="hero-cat-item">
                <i class="bi bi-lamp"></i>
                <span><?= __('Furnaiture') ?></span>
            </a>
            <a href="#" class="hero-cat-item">
                <i class="bi bi-calendar-event"></i>
                <span><?= __('Events') ?></span>
            </a>
        </div>
    </div>
</section>

<!-- 2. THE LATEST LISTINGS -->
<section class="section-pad bg-light">
    <div class="container">
        <h2 class="section-title"><?= __('The Latest Listings') ?></h2>
        <p class="section-sub"><?= __('Discover the most recently added businesses and providers.') ?></p>
        
        <div class="row g-4">
            <!-- Listing 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="listing-card">
                    <div class="listing-img">
                        <div class="listing-badge"><?= __('Services') ?></div>
                        <div class="listing-fav"><i class="bi bi-heart"></i></div>
                        <img src="https://placehold.co/600x400" alt="Listing">
                    </div>
                    <div class="listing-body">
                        <a href="#" class="listing-title d-block"><?= __('Premium Cleaning Services') ?></a>
                        <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('New York, USA') ?></div>
                        <div class="listing-meta">
                            <div class="listing-rating"><i class="bi bi-star-fill"></i> 4.9 (120)</div>
                            <div class="listing-author">
                                <img src="https://placehold.co/100x100" alt="Author">
                                <?= __('John Doe') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Listing 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="listing-card">
                    <div class="listing-img">
                        <div class="listing-badge bg-danger"><?= __('Doctors') ?></div>
                        <div class="listing-fav"><i class="bi bi-heart"></i></div>
                        <img src="https://placehold.co/600x400" alt="Listing">
                    </div>
                    <div class="listing-body">
                        <a href="#" class="listing-title d-block"><?= __('City General Hospital') ?></a>
                        <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('London, UK') ?></div>
                        <div class="listing-meta">
                            <div class="listing-rating"><i class="bi bi-star-fill"></i> 4.8 (85)</div>
                            <div class="listing-author">
                                <img src="https://placehold.co/100x100" alt="Author">
                                <?= __('Dr. Smith') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Listing 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="listing-card">
                    <div class="listing-img">
                        <div class="listing-badge bg-success"><?= __('Companies') ?></div>
                        <div class="listing-fav"><i class="bi bi-heart"></i></div>
                        <img src="https://placehold.co/600x400" alt="Listing">
                    </div>
                    <div class="listing-body">
                        <a href="#" class="listing-title d-block"><?= __('Tech Solutions Inc.') ?></a>
                        <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('San Francisco, CA') ?></div>
                        <div class="listing-meta">
                            <div class="listing-rating"><i class="bi bi-star-fill"></i> 5.0 (200)</div>
                            <div class="listing-author">
                                <img src="https://placehold.co/100x100" alt="Author">
                                <?= __('Tech Admin') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="#" class="btn btn-primary btn-lg rounded-pill px-5"><?= __('View All Listings') ?></a>
        </div>
    </div>
</section>

<!-- 3. EXPLORE BY CITIES -->
<section class="section-pad">
    <div class="container">
        <h2 class="section-title"><?= __('Explore By Cities') ?></h2>
        <p class="section-sub"><?= __('Find businesses in the most popular destinations.') ?></p>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <a href="#" class="city-card">
                    <img src="https://placehold.co/800x600" alt="New York">
                    <div class="city-overlay">
                        <div class="city-title"><?= __('New York') ?></div>
                        <div class="city-count">1,240 <?= __('Listings') ?></div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="#" class="city-card">
                    <img src="https://placehold.co/600x600" alt="London">
                    <div class="city-overlay">
                        <div class="city-title"><?= __('London') ?></div>
                        <div class="city-count">850 <?= __('Listings') ?></div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="#" class="city-card">
                    <img src="https://placehold.co/600x600" alt="Paris">
                    <div class="city-overlay">
                        <div class="city-title"><?= __('Paris') ?></div>
                        <div class="city-count">620 <?= __('Listings') ?></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4. NUMBERS -->
<section class="numbers-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <i class="bi bi-journal-richtext"></i>
                    <div class="stat-num">50K+</div>
                    <div class="stat-text"><?= __('Active Listings') ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <i class="bi bi-people"></i>
                    <div class="stat-num">100K+</div>
                    <div class="stat-text"><?= __('Happy Users') ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <i class="bi bi-map"></i>
                    <div class="stat-num">150+</div>
                    <div class="stat-text"><?= __('Cities Covered') ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <i class="bi bi-star"></i>
                    <div class="stat-num">25K+</div>
                    <div class="stat-text"><?= __('5-Star Reviews') ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. TOP RATED BUSINESS -->
<section class="section-pad bg-light">
    <div class="container">
        <h2 class="section-title"><?= __('Top Rated Business') ?></h2>
        <p class="section-sub"><?= __('Discover the highest rated providers trusted by our community.') ?></p>
        
        <div class="owl-carousel top-rated-slider">
            <!-- Card 1 -->
            <div class="listing-card m-2">
                <div class="listing-img">
                    <div class="listing-badge bg-warning text-dark"><?= __('Furnaiture') ?></div>
                    <img src="https://placehold.co/600x400" alt="Listing">
                </div>
                <div class="listing-body">
                    <a href="#" class="listing-title d-block"><?= __('Modern Home Decor') ?></a>
                    <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('Paris, France') ?></div>
                    <div class="listing-meta">
                        <div class="listing-rating"><i class="bi bi-star-fill"></i> 5.0 (420)</div>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="listing-card m-2">
                <div class="listing-img">
                    <div class="listing-badge bg-info"><?= __('Engineers') ?></div>
                    <img src="https://placehold.co/600x400" alt="Listing">
                </div>
                <div class="listing-body">
                    <a href="#" class="listing-title d-block"><?= __('BuildRight Civil') ?></a>
                    <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('Dubai, UAE') ?></div>
                    <div class="listing-meta">
                        <div class="listing-rating"><i class="bi bi-star-fill"></i> 4.9 (310)</div>
                    </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="listing-card m-2">
                <div class="listing-img">
                    <div class="listing-badge bg-success"><?= __('Factories') ?></div>
                    <img src="https://placehold.co/600x400" alt="Listing">
                </div>
                <div class="listing-body">
                    <a href="#" class="listing-title d-block"><?= __('Global Manufacturing') ?></a>
                    <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('Berlin, Germany') ?></div>
                    <div class="listing-meta">
                        <div class="listing-rating"><i class="bi bi-star-fill"></i> 4.8 (150)</div>
                    </div>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="listing-card m-2">
                <div class="listing-img">
                    <div class="listing-badge bg-primary"><?= __('Events') ?></div>
                    <img src="https://placehold.co/600x400" alt="Listing">
                </div>
                <div class="listing-body">
                    <a href="#" class="listing-title d-block"><?= __('Star Event Planners') ?></a>
                    <div class="listing-location"><i class="bi bi-geo-alt"></i> <?= __('Rome, Italy') ?></div>
                    <div class="listing-meta">
                        <div class="listing-rating"><i class="bi bi-star-fill"></i> 4.9 (280)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. PROMO VIDEO -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title"><?= __('Promo Video') ?></h2>
            <p class="section-sub"><?= __('Watch our introduction to see how everything works.') ?></p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="video-wrap">
                    <img src="https://placehold.co/1200x600" alt="Video Thumbnail">
                    <div class="play-btn"><i class="bi bi-play-fill"></i></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. HOW IT WORKS -->
<section class="section-pad bg-light">
    <div class="container">
        <h2 class="section-title"><?= __('How It Works') ?></h2>
        <p class="section-sub"><?= __('Three simple steps to discover amazing businesses.') ?></p>
        
        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-icon"><i class="bi bi-search"></i></div>
                    <h4><?= __('1. Find a Business') ?></h4>
                    <p><?= __('Search through thousands of listings across various categories.') ?></p>
                    <i class="bi bi-chevron-right step-arrow"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-icon"><i class="bi bi-check2-circle"></i></div>
                    <h4><?= __('2. Review & Compare') ?></h4>
                    <p><?= __('Check ratings, read reviews, and compare options.') ?></p>
                    <i class="bi bi-chevron-right step-arrow"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-icon"><i class="bi bi-chat-dots"></i></div>
                    <h4><?= __('3. Connect Instantly') ?></h4>
                    <p><?= __('Contact the business directly through our platform.') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. OUR APP AVAILABLE NOW -->
<section class="app-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="app-text">
                    <h2><?= __('Our App Available Now') ?></h2>
                    <p><?= __('Get the app to search and discover amazing businesses on the go. Available for iOS and Android devices. Download now and start exploring.') ?></p>
                    <div class="app-buttons">
                        <a href="#" class="app-btn">
                            <i class="bi bi-apple"></i>
                            <div>
                                <span><?= __('Download on the') ?></span>
                                <strong>App Store</strong>
                            </div>
                        </a>
                        <a href="#" class="app-btn">
                            <i class="bi bi-google-play"></i>
                            <div>
                                <span><?= __('GET IT ON') ?></span>
                                <strong>Google Play</strong>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://placehold.co/500x600" alt="App Mockup" class="img-fluid" style="border-radius: 30px; box-shadow: 0 30px 60px rgba(0,0,0,0.3);">
            </div>
        </div>
    </div>
</section>

<!-- 9. TESTIMONIALS -->
<section class="section-pad bg-light">
    <div class="container">
        <h2 class="section-title"><?= __('Testimonials') ?></h2>
        <p class="section-sub"><?= __('What our users say about their experience.') ?></p>
        
        <div class="owl-carousel testimonials-slider">
            <div class="testi-card">
                <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                <div class="testi-text">"<?= __('This directory helped me find the perfect interior designer for my new home. Highly recommend it to everyone!') ?>"</div>
                <div class="testi-user">
                    <img src="https://placehold.co/100x100" alt="User">
                    <div>
                        <span class="testi-name"><?= __('Emily Clark') ?></span>
                        <span class="testi-role"><?= __('Homeowner') ?></span>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                <div class="testi-text">"<?= __('A fantastic platform for finding reliable business partners. The interface is smooth and very user-friendly.') ?>"</div>
                <div class="testi-user">
                    <img src="https://placehold.co/100x100" alt="User">
                    <div>
                        <span class="testi-name"><?= __('David Lee') ?></span>
                        <span class="testi-role"><?= __('Entrepreneur') ?></span>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                <div class="testi-text">"<?= __('We listed our company here and saw a 30% increase in leads within the first month. Excellent service!') ?>"</div>
                <div class="testi-user">
                    <img src="https://placehold.co/100x100" alt="User">
                    <div>
                        <span class="testi-name"><?= __('Sarah Wilson') ?></span>
                        <span class="testi-role"><?= __('Marketing Manager') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 10. FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a href="#" class="footer-logo"><?= __('B2BMates') ?></a>
                <p class="mb-4"><?= __('The ultimate directory platform to discover best providers, companies, and services in your city.') ?></p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            <div class="col-lg-2 offset-lg-1 col-md-4">
                <h4 class="footer-title"><?= __('Quick Links') ?></h4>
                <ul class="footer-links">
                    <li><a href="#"><?= __('About Us') ?></a></li>
                    <li><a href="#"><?= __('Contact') ?></a></li>
                    <li><a href="#"><?= __('Pricing Plans') ?></a></li>
                    <li><a href="#"><?= __('Privacy Policy') ?></a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <h4 class="footer-title"><?= __('Categories') ?></h4>
                <ul class="footer-links">
                    <li><a href="#"><?= __('Companies') ?></a></li>
                    <li><a href="#"><?= __('Engineers') ?></a></li>
                    <li><a href="#"><?= __('Doctors') ?></a></li>
                    <li><a href="#"><?= __('Services') ?></a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h4 class="footer-title"><?= __('Contact Us') ?></h4>
                <ul class="footer-links">
                    <li><i class="bi bi-geo-alt me-2"></i> <?= __('123 Business Avenue, NY') ?></li>
                    <li><i class="bi bi-telephone me-2"></i> <?= __('+1 234 567 8900') ?></li>
                    <li><i class="bi bi-envelope me-2"></i> <?= __('support@b2bmates.com') ?></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div>&copy; <?= date('Y') ?> <?= __('B2BMates. All Rights Reserved.') ?></div>
            <div>
                <a href="#" class="text-muted me-3"><?= __('Terms of Service') ?></a>
                <a href="#" class="text-muted"><?= __('Privacy Policy') ?></a>
            </div>
        </div>
    </div>
</footer>

<!-- SCRIPTS -->
<?= $this->Html->script('owl.carousel.min') ?>
<script>
$(document).ready(function(){
    $(".top-rated-slider").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: true,
        autoplay: true,
        responsive:{
            0:{ items: 1 },
            600:{ items: 2 },
            1000:{ items: 3 },
            1200:{ items: 4 }
        }
    });

    $(".testimonials-slider").owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        dots: true,
        autoplay: true,
        responsive:{
            0:{ items: 1 },
            800:{ items: 2 },
            1200:{ items: 3 }
        }
    });
});
</script>
<?php }else{ ?>
<!-- Dashboard fallback -->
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
