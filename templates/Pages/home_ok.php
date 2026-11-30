<?php
/**
 * home.php — Business Directory Homepage
 * Design reference: Townhub template (https://townhub.kwst.net/)
 * Stack: Bootstrap 5, Owl Carousel 2, AOS (Animate On Scroll)
 * Author: Devzonia
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BizDir — Business Directory | Explore Best Providers In City</title>
<meta name="description" content="Find the best companies, CVs, factories and services in your city.">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- Owl Carousel -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<!-- AOS -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"> -->

<style>
:root{
  --primary:#FF6B4A;
  --primary-dark:#e85535;
  --secondary:#2EC4B6;
  --navy:#1B2A41;
  --navy-light:#42566f;
  --bg-soft:#F5F7FA;
  --border-soft:#ECEEF1;
  --star:#FFB13C;
  --radius:14px;
  --shadow:0 10px 30px rgba(27,42,65,.08);
}
*{box-sizing:border-box;}
body{
  font-family:'Poppins',sans-serif;
  color:var(--navy);
  background:#fff;
  overflow-x:hidden;
}
h1,h2,h3,h4,h5,.font-heading{
  font-family:'Jost',sans-serif;
  color:var(--navy);
  font-weight:700;
}
a{text-decoration:none;color:inherit;}
.btn{border-radius:50px;font-weight:600;padding:.65rem 1.6rem;}
.btn-primary{background:var(--primary);border-color:var(--primary);}
.btn-primary:hover,.btn-primary:focus{background:var(--primary-dark);border-color:var(--primary-dark);}
.btn-outline-light-navy{border:1px solid rgba(255,255,255,.5);color:#fff;}
.btn-outline-light-navy:hover{background:#fff;color:var(--navy);}
.section-pad{padding:80px 0;}
.eyebrow{
  text-transform:uppercase;
  letter-spacing:2px;
  font-size:13px;
  font-weight:700;
  color:var(--primary);
}
.section-title{font-size:2.2rem;margin-bottom:.5rem;}
.section-desc{color:#6b7a90;max-width:560px;}
.bg-soft{background:var(--bg-soft);}

/* ===== HEADER ===== */
.site-header{
  position:absolute;top:0;left:0;right:0;z-index:50;
  padding:20px 0;
}
.site-header.is-solid{
  position:sticky;background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.06);
  padding:14px 0;
}
.logo{font-family:'Jost',sans-serif;font-weight:800;font-size:1.6rem;color:#fff;letter-spacing:.5px;}
.logo span{color:var(--primary);}
.site-header.is-solid .logo{color:var(--navy);}
.nav-link-main{
  color:rgba(255,255,255,.9);font-weight:500;margin:0 14px;font-size:15px;
}
.site-header.is-solid .nav-link-main{color:var(--navy);}
.nav-link-main:hover{color:var(--primary);}
.header-icon-btn{
  width:42px;height:42px;border-radius:50%;
  display:inline-flex;align-items:center;justify-content:center;
  background:rgba(255,255,255,.15);color:#fff;
}
.site-header.is-solid .header-icon-btn{background:var(--bg-soft);color:var(--navy);}

/* ===== HERO ===== */
.hero{
  position:relative;
  background:
    linear-gradient(180deg,rgba(15,23,35,.55) 0%,rgba(15,23,35,.75) 55%,rgba(15,23,35,.95) 100%),
    url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat;
  padding:170px 0 0;
  color:#fff;
}
.trending-strip-wrap{margin-bottom:40px;}
.trend-card{
  background:#fff;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);
  color:var(--navy);
}
.trend-card img{height:150px;width:100%;object-fit:cover;}
.trend-card .trend-body{padding:14px 16px;}
.trend-card h6{margin:0 0 4px;font-family:'Jost',sans-serif;font-weight:600;font-size:15px;}
.trend-card small{color:#8894a3;font-size:12px;}
.trend-tag{
  display:inline-block;background:rgba(46,196,182,.12);color:var(--secondary);
  font-size:11px;font-weight:700;padding:3px 10px;border-radius:50px;margin-top:6px;
}

.hero-heading{padding:20px 0 40px;text-align:center;}
.hero-heading h1{color:#fff;font-size:2.9rem;margin-bottom:10px;}
.hero-heading p{color:rgba(255,255,255,.75);max-width:560px;margin:0 auto;}

.hero-tabs{border:none;justify-content:center;gap:6px;margin-bottom:0;}
.hero-tabs .nav-link{
  border:none;background:rgba(255,255,255,.08);color:#fff;font-weight:600;
  padding:12px 26px;border-radius:12px 12px 0 0;font-size:15px;
}
.hero-tabs .nav-link.active{background:#fff;color:var(--navy);}

.hero-search-panel{
  background:#fff;border-radius:0 var(--radius) var(--radius) var(--radius);
  box-shadow:0 20px 45px rgba(0,0,0,.25);padding:26px;
}
.hero-search-panel .form-select,
.hero-search-panel .form-control{
  border:1px solid var(--border-soft);border-radius:10px;padding:12px 14px;font-size:14.5px;
}
.hero-search-panel .form-select:focus,
.hero-search-panel .form-control:focus{box-shadow:0 0 0 3px rgba(255,107,74,.15);border-color:var(--primary);}
.search-btn-block{
  background:var(--primary);border:none;color:#fff;border-radius:10px;font-weight:700;
  width:100%;padding:12px;
}
.search-btn-block:hover{background:var(--primary-dark);}

.quick-search{
  padding:26px 0 90px;text-align:center;color:rgba(255,255,255,.85);
}
.quick-search p{font-size:14px;margin-bottom:14px;}
.quick-pill{
  display:inline-block;margin:4px;padding:9px 20px;border-radius:50px;
  background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.25);
  color:#fff;font-size:13.5px;font-weight:500;transition:.2s;
}
.quick-pill:hover{background:var(--primary);border-color:var(--primary);}

/* ===== LISTING CARDS ===== */
.listing-card{
  background:#fff;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);
  height:100%;transition:.25s;border:1px solid var(--border-soft);
}
.listing-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px rgba(27,42,65,.12);}
.listing-thumb{position:relative;}
.listing-thumb img{height:210px;width:100%;object-fit:cover;}
.listing-save{
  position:absolute;top:14px;right:14px;width:36px;height:36px;border-radius:50%;
  background:rgba(255,255,255,.9);display:flex;align-items:center;justify-content:center;
  color:var(--navy);font-size:14px;
}
.listing-status{
  position:absolute;top:14px;left:14px;background:var(--secondary);color:#fff;
  font-size:11px;font-weight:700;padding:5px 12px;border-radius:50px;
}
.listing-status.closed{background:#ff5b5b;}
.listing-body{padding:18px 20px;}
.listing-cat{color:var(--primary);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;}
.listing-body h5{font-size:17px;margin:8px 0 6px;}
.listing-addr{color:#8894a3;font-size:13px;margin-bottom:12px;}
.listing-meta{display:flex;align-items:center;justify-content:space-between;font-size:13px;color:#8894a3;border-top:1px solid var(--border-soft);padding-top:12px;}
.rating-badge{
  background:var(--star);color:#fff;font-weight:700;font-size:12px;
  padding:3px 9px;border-radius:6px;display:inline-flex;align-items:center;gap:4px;
}
.listing-price{font-weight:600;color:var(--navy);}
.listing-author{display:flex;align-items:center;gap:8px;margin-top:14px;}
.listing-author img{width:28px;height:28px;border-radius:50%;object-fit:cover;}
.listing-author span{font-size:12.5px;color:#8894a3;}

/* Owl nav custom */
.owl-nav-custom .owl-nav{display:flex;gap:10px;justify-content:flex-end;margin-top:-10px;position:relative;top:-60px;}
.owl-nav-custom .owl-nav button{
  width:44px;height:44px;border-radius:50%!important;background:#fff!important;
  box-shadow:var(--shadow);display:flex;align-items:center;justify-content:center;
  color:var(--navy)!important;font-size:18px!important;
}
.owl-nav-custom .owl-nav button:hover{background:var(--primary)!important;color:#fff!important;}
.owl-dots{text-align:center;margin-top:20px;}
.owl-dot span{background:#dfe3e8!important;}
.owl-dot.active span{background:var(--primary)!important;}

/* ===== CITIES ===== */
.city-card{
  position:relative;border-radius:var(--radius);overflow:hidden;height:280px;
  display:flex;align-items:flex-end;color:#fff;
}
.city-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:.4s;}
.city-card:hover img{transform:scale(1.08);}
.city-card::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(180deg,rgba(15,23,35,0) 30%,rgba(15,23,35,.85) 100%);
}
.city-card-body{position:relative;z-index:2;padding:22px;}
.city-count{
  display:inline-block;background:var(--primary);font-size:12px;font-weight:700;
  padding:4px 12px;border-radius:50px;margin-bottom:8px;
}
.city-card-body h5{color:#fff;margin:0;font-size:19px;}

/* ===== STATS ===== */
.stats-section{background:var(--navy);color:#fff;border-radius:24px;padding:50px 30px;margin-top:-40px;position:relative;z-index:3;}
.stat-item{text-align:center;}
.stat-item i{font-size:30px;color:var(--secondary);margin-bottom:12px;}
.stat-item h3{color:#fff;font-size:2.4rem;margin-bottom:2px;}
.stat-item p{color:rgba(255,255,255,.65);font-size:14px;margin:0;}

/* ===== TOP RATED / DETAILED CARDS ===== */
.filter-tabs .nav-link{
  border:1px solid var(--border-soft);border-radius:50px;color:var(--navy-light);
  font-weight:600;font-size:14px;padding:9px 20px;margin:0 5px 10px;background:#fff;
}
.filter-tabs .nav-link.active{background:var(--primary);border-color:var(--primary);color:#fff;}
.detail-card{
  background:#fff;border:1px solid var(--border-soft);border-radius:var(--radius);
  overflow:hidden;box-shadow:var(--shadow);height:100%;
}
.detail-thumb{position:relative;}
.detail-thumb img{height:200px;width:100%;object-fit:cover;}
.detail-author{
  position:absolute;bottom:-22px;left:20px;display:flex;align-items:center;gap:8px;
  background:#fff;padding:5px 12px 5px 5px;border-radius:50px;box-shadow:var(--shadow);font-size:12.5px;
}
.detail-author img{width:30px;height:30px;border-radius:50%;object-fit:cover;}
.detail-body{padding:34px 20px 20px;}
.detail-body h5{font-size:18px;margin-bottom:6px;}
.detail-body .facilities{display:flex;gap:10px;margin:14px 0;color:var(--secondary);font-size:16px;}
.detail-foot{
  display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border-soft);
  padding-top:14px;margin-top:6px;font-size:13px;
}

/* ===== PROMO VIDEO ===== */
.promo-video{
  position:relative;border-radius:24px;overflow:hidden;min-height:420px;
  background:linear-gradient(180deg,rgba(15,23,35,.4),rgba(15,23,35,.75)),
    url('https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1920&auto=format&fit=crop') center/cover;
  display:flex;align-items:center;justify-content:center;flex-direction:column;text-align:center;color:#fff;padding:40px;
}
.play-btn{
  width:84px;height:84px;border-radius:50%;background:#fff;color:var(--primary);
  display:flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:24px;
  box-shadow:0 0 0 16px rgba(255,255,255,.15);
}
.promo-video h3{color:#fff;max-width:640px;font-size:1.8rem;}

/* ===== HOW IT WORKS ===== */
.step-card{text-align:center;padding:20px;}
.step-num{
  width:60px;height:60px;border-radius:50%;background:var(--bg-soft);color:var(--primary);
  display:flex;align-items:center;justify-content:center;font-weight:700;font-family:'Jost',sans-serif;
  font-size:20px;margin:0 auto 18px;border:2px dashed var(--primary);
}
.step-card h5{margin-bottom:10px;}
.step-card p{color:#8894a3;font-size:14.5px;}

/* ===== APP SECTION ===== */
.app-section{
  background:var(--navy);border-radius:24px;color:#fff;overflow:hidden;position:relative;
}
.app-section .app-text{padding:60px 20px;}
.app-section p{color:rgba(255,255,255,.7);}
.store-badge{
  display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.2);padding:10px 20px;border-radius:12px;margin-right:10px;margin-bottom:10px;
}
.store-badge i{font-size:22px;}
.store-badge small{display:block;font-size:10px;color:rgba(255,255,255,.6);}
.store-badge strong{font-size:14px;}
.app-phone-img{max-height:420px;width:100%;object-fit:contain;}

/* ===== TESTIMONIALS ===== */
.testi-card{
  background:#fff;border:1px solid var(--border-soft);border-radius:var(--radius);
  padding:28px;box-shadow:var(--shadow);height:100%;
}
.testi-quote{color:#6b7a90;font-size:14.5px;font-style:italic;margin-bottom:20px;min-height:110px;}
.testi-source{color:var(--primary);font-size:12px;font-weight:700;margin-bottom:14px;display:inline-block;}
.testi-person{display:flex;align-items:center;gap:12px;}
.testi-person img{width:48px;height:48px;border-radius:50%;object-fit:cover;}
.testi-person h6{margin:0;font-size:14.5px;}
.testi-person span{font-size:12px;color:#8894a3;}

/* ===== FOOTER ===== */
.site-footer{background:var(--navy);color:rgba(255,255,255,.7);padding-top:60px;}
.site-footer h6{color:#fff;font-family:'Jost',sans-serif;font-weight:700;margin-bottom:18px;}
.site-footer a{color:rgba(255,255,255,.65);}
.site-footer a:hover{color:var(--primary);}
.footer-social a{
  width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.08);
  display:inline-flex;align-items:center;justify-content:center;margin-right:8px;
}
.footer-social a:hover{background:var(--primary);color:#fff;}
.newsletter-box{
  background:var(--primary);border-radius:20px;padding:36px 40px;margin-top:-90px;position:relative;z-index:4;
  display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;color:#fff;
}
.newsletter-box h4{color:#fff;margin:0;}
.newsletter-form{display:flex;max-width:380px;width:100%;}
.newsletter-form input{border:none;border-radius:50px 0 0 50px;padding:0 18px;flex:1;outline:none;}
.newsletter-form button{border:none;background:var(--navy);color:#fff;border-radius:0 50px 50px 0;padding:0 22px;font-weight:600;}
.footer-news-item{display:flex;gap:12px;margin-bottom:16px;}
.footer-news-item img{width:60px;height:60px;object-fit:cover;border-radius:10px;}
.footer-news-item small{color:rgba(255,255,255,.5);}
.footer-bottom{border-top:1px solid rgba(255,255,255,.1);padding:20px 0;margin-top:40px;font-size:13.5px;}

@media(max-width:991px){
  .hero-heading h1{font-size:2.1rem;}
  .newsletter-box{margin-top:0;}
  .stats-section{margin-top:20px;}
}
</style>
</head>
<body>

<!-- ============ HEADER ============ -->
<header class="site-header" id="siteHeader">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo">Biz<span>Dir</span></a>

    <nav class="d-none d-lg-flex align-items-center">
      <a href="#" class="nav-link-main">Home</a>
      <a href="#latest-listings" class="nav-link-main">Listings</a>
      <a href="#cities" class="nav-link-main">Cities</a>
      <a href="#top-rated" class="nav-link-main">Providers</a>
      <a href="#how-it-works" class="nav-link-main">How it Works</a>
      <a href="#" class="nav-link-main">Contact</a>
    </nav>

    <div class="d-flex align-items-center gap-2">
      <a href="#" class="header-icon-btn d-none d-md-inline-flex"><i class="fa-solid fa-magnifying-glass"></i></a>
      <a href="#" class="btn btn-primary d-none d-md-inline-flex">Add Listing</a>
      <a href="#" class="btn btn-outline-light-navy d-none d-md-inline-flex">Sign In</a>
      <button class="header-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header">
    <a href="index.php" class="logo text-dark">Biz<span>Dir</span></a>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="#" class="d-block py-2 text-dark fw-semibold">Home</a>
    <a href="#latest-listings" class="d-block py-2 text-dark fw-semibold">Listings</a>
    <a href="#cities" class="d-block py-2 text-dark fw-semibold">Cities</a>
    <a href="#top-rated" class="d-block py-2 text-dark fw-semibold">Providers</a>
    <a href="#how-it-works" class="d-block py-2 text-dark fw-semibold">How it Works</a>
    <a href="#" class="d-block py-2 text-dark fw-semibold">Contact</a>
    <a href="#" class="btn btn-primary w-100 mt-3">Add Listing</a>
    <a href="#" class="btn btn-outline-secondary w-100 mt-2">Sign In</a>
  </div>
</div>

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="container">

    <!-- Trending strip -->
    <!-- <div class="trending-strip-wrap" data-aos="fade-up">
      <div class="owl-carousel owl-nav-custom" id="trendingCarousel">
        <?php
        $trending = [
          ['img'=>'https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=800&auto=format&fit=crop','name'=>'Alpha Engineering Co.','loc'=>'Downtown, New York','tag'=>'Engineers'],
          ['img'=>'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?q=80&w=800&auto=format&fit=crop','name'=>'Dr. Sarah Clinic','loc'=>'5th Avenue, New York','tag'=>'Doctors'],
          ['img'=>'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop','name'=>'Prime Furniture Factory','loc'=>'Industrial Zone, NJ','tag'=>'Furniture'],
          ['img'=>'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=800&auto=format&fit=crop','name'=>'Elite Decoration Studio','loc'=>'Brooklyn, NY','tag'=>'Decoration'],
          ['img'=>'https://images.unsplash.com/photo-1587613864411-c2cf7534c34d?q=80&w=800&auto=format&fit=crop','name'=>'Downtown Job Fair','loc'=>'Manhattan, NY','tag'=>'Events'],
        ];
        foreach($trending as $t): ?>
        <div class="item">
          <div class="trend-card">
            <img src="<?= $t['img'] ?>" alt="<?= htmlspecialchars($t['name']) ?>">
            <div class="trend-body">
              <h6><?= htmlspecialchars($t['name']) ?></h6>
              <small><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($t['loc']) ?></small><br>
              <span class="trend-tag"><?= htmlspecialchars($t['tag']) ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div> -->

    <!-- Heading -->
    <div class="hero-heading" data-aos="fade-up" data-aos-delay="100">
      <p class="eyebrow" style="color:var(--secondary)">Your Wishlist : Locations</p>
      <h1>Explore Best Providers In City</h1>
      <p>Find some of the best tips from around the city from our partners and friends.</p>
    </div>

    <!-- Tabs -->
    <div data-aos="fade-up" data-aos-delay="150">
      <ul class="nav hero-tabs" id="heroTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="tab-companies-btn" data-bs-toggle="tab" data-bs-target="#tab-companies" type="button" role="tab">Companies</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-cvs-btn" data-bs-toggle="tab" data-bs-target="#tab-cvs" type="button" role="tab">CVs</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-factories-btn" data-bs-toggle="tab" data-bs-target="#tab-factories" type="button" role="tab">Factories</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-services-btn" data-bs-toggle="tab" data-bs-target="#tab-services" type="button" role="tab">Services</button>
        </li>
      </ul>

      <div class="tab-content">
        <?php
        $tabs = [
          'tab-companies' => ['label'=>'Companies','placeholder'=>'Company name, keyword...'],
          'tab-cvs'       => ['label'=>'CVs','placeholder'=>'Job title, skill, name...'],
          'tab-factories' => ['label'=>'Factories','placeholder'=>'Factory name, product...'],
          'tab-services'  => ['label'=>'Services','placeholder'=>'Service name, keyword...'],
        ];
        $first = true;
        foreach ($tabs as $id => $t):
        ?>
        <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= $id ?>" role="tabpanel">
          <div class="hero-search-panel">
            <form class="row g-3 align-items-end">
              <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-semibold">Category</label>
                <select class="form-select">
                  <option>All Categories</option>
                  <option>Engineers</option>
                  <option>Doctors</option>
                  <option>Decoration</option>
                  <option>Furniture</option>
                  <option>Events</option>
                </select>
              </div>
              <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-semibold">City</label>
                <select class="form-select">
                  <option>All Cities</option>
                  <option>New York</option>
                  <option>London</option>
                  <option>Paris</option>
                  <option>Kiev</option>
                  <option>Moscow</option>
                  <option>Dubai</option>
                  <option>Rome</option>
                  <option>Beijing</option>
                </select>
              </div>
              <div class="col-lg-4 col-md-8">
                <label class="form-label small fw-semibold"><?= $t['label'] ?></label>
                <input type="text" class="form-control" placeholder="<?= $t['placeholder'] ?>">
              </div>
              <div class="col-lg-2 col-md-4">
                <button type="submit" class="search-btn-block"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
              </div>
            </form>
          </div>
        </div>
        <?php $first = false; endforeach; ?>
      </div>
    </div>

    <!-- Quick search -->
    <div class="quick-search" data-aos="fade-up" data-aos-delay="200">
      <p>Just looking around ? Use quick search by category :</p>
      <a href="#" class="quick-pill"><i class="fa-solid fa-user-gear me-1"></i> Engineers</a>
      <a href="#" class="quick-pill"><i class="fa-solid fa-user-doctor me-1"></i> Doctors</a>
      <a href="#" class="quick-pill"><i class="fa-solid fa-paintbrush me-1"></i> Decoration</a>
      <a href="#" class="quick-pill"><i class="fa-solid fa-couch me-1"></i> Furniture</a>
      <a href="#" class="quick-pill"><i class="fa-solid fa-calendar-days me-1"></i> Events</a>
    </div>

  </div>
</section>

<!-- ============ LATEST LISTINGS ============ -->
<section class="section-pad" id="latest-listings">
  <div class="container">
    <div class="d-flex flex-wrap align-items-end justify-content-between mb-5" data-aos="fade-up">
      <div>
        <p class="eyebrow">Newest Listings</p>
        <h2 class="section-title">The Latest Listings</h2>
        <p class="section-desc">Mauris ac maximus neque. Nam in mauris quis libero sodales eleifend. Morbi varius, nulla sit amet rutrum elementum.</p>
      </div>
    </div>

    <div class="owl-carousel owl-nav-custom" id="latestListingsCarousel" data-aos="fade-up" data-aos-delay="100">
      <?php
      $listings = [
        ['img'=>'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=900&auto=format&fit=crop','status'=>'Open Now','statusClass'=>'','cat'=>'Engineers','title'=>'The Goggi Structural Engineering','addr'=>'34-42 Montgomery St, NY, USA','rating'=>'4.1','reviews'=>'26 reviews','price'=>'Pricey','avatar'=>'https://i.pravatar.cc/80?img=12','author'=>'Alisa Noory'],
        ['img'=>'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=900&auto=format&fit=crop','status'=>'Close Now','statusClass'=>'closed','cat'=>'Doctors / Clinic','title'=>'Wellness Family Clinic','addr'=>'70 Bright St, New York, USA','rating'=>'5.0','reviews'=>'7 reviews','price'=>'Moderate','avatar'=>'https://i.pravatar.cc/80?img=32','author'=>'Mark Rose'],
        ['img'=>'https://images.unsplash.com/photo-1567016432779-094069958ea5?q=80&w=900&auto=format&fit=crop','status'=>'Open Now','statusClass'=>'','cat'=>'Furniture','title'=>'Moonlight Furniture Factory','addr'=>'34-42 Montgomery St, NY, USA','rating'=>'4.2','reviews'=>'3 reviews','price'=>'Ultra High','avatar'=>'https://i.pravatar.cc/80?img=45','author'=>'Nasty Wood'],
        ['img'=>'https://images.unsplash.com/photo-1616627981281-745754f6e460?q=80&w=900&auto=format&fit=crop','status'=>'Open Now','statusClass'=>'','cat'=>'Decoration','title'=>'Aurora Decoration Studio','addr'=>'40 Journal Square Plaza, NJ, USA','rating'=>'5.0','reviews'=>'2 reviews','price'=>'Ultra High','avatar'=>'https://i.pravatar.cc/80?img=5','author'=>'Kliff Antony'],
        ['img'=>'https://images.unsplash.com/photo-1556761175-129418cb2dfe?q=80&w=900&auto=format&fit=crop','status'=>'Open Now','statusClass'=>'','cat'=>'Services','title'=>'Prime Legal Services Co.','addr'=>'12 Liberty St, NY, USA','rating'=>'4.6','reviews'=>'18 reviews','price'=>'Moderate','avatar'=>'https://i.pravatar.cc/80?img=15','author'=>'Elena Cross'],
        ['img'=>'https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=900&auto=format&fit=crop','status'=>'Close Now','statusClass'=>'closed','cat'=>'Companies','title'=>'NextGen Tech Solutions','addr'=>'88 Wall St, NY, USA','rating'=>'4.8','reviews'=>'41 reviews','price'=>'Pricey','avatar'=>'https://i.pravatar.cc/80?img=22','author'=>'Tom Baker'],
      ];
      foreach($listings as $l): ?>
      <div class="item">
        <div class="listing-card">
          <div class="listing-thumb">
            <img src="<?= $l['img'] ?>" alt="<?= htmlspecialchars($l['title']) ?>">
            <span class="listing-status <?= $l['statusClass'] ?>"><?= $l['status'] ?></span>
            <span class="listing-save"><i class="fa-regular fa-heart"></i></span>
          </div>
          <div class="listing-body">
            <span class="listing-cat"><?= htmlspecialchars($l['cat']) ?></span>
            <h5><a href="#"><?= htmlspecialchars($l['title']) ?></a></h5>
            <p class="listing-addr"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($l['addr']) ?></p>
            <div class="listing-meta">
              <span class="rating-badge"><i class="fa-solid fa-star"></i> <?= $l['rating'] ?></span>
              <span><?= $l['reviews'] ?></span>
              <span class="listing-price"><?= $l['price'] ?></span>
            </div>
            <div class="listing-author">
              <img src="<?= $l['avatar'] ?>" alt="<?= htmlspecialchars($l['author']) ?>">
              <span>By, <?= htmlspecialchars($l['author']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ EXPLORE BY CITIES ============ -->
<section class="section-pad bg-soft" id="cities">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="eyebrow">Catalog of Categories</p>
      <h2 class="section-title">Explore By Cities</h2>
      <p class="section-desc mx-auto">In ut odio libero, at vulputate urna. Nulla tristique mi a massa convallis cursus.</p>
    </div>

    <div class="row g-4">
      <?php
      $cities = [
        ['img'=>'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?q=80&w=800&auto=format&fit=crop','name'=>'New York','count'=>16],
        ['img'=>'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?q=80&w=800&auto=format&fit=crop','name'=>'Paris','count'=>22],
        ['img'=>'https://images.unsplash.com/photo-1513326738677-b964603b136d?q=80&w=800&auto=format&fit=crop','name'=>'Moscow','count'=>9],
        ['img'=>'https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=800&auto=format&fit=crop','name'=>'Rome','count'=>12],
        ['img'=>'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=800&auto=format&fit=crop','name'=>'London','count'=>33],
      ];
      foreach($cities as $i => $c): ?>
      <div class="col-lg-<?= $i < 2 ? 6 : 4 ?> col-md-6" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
        <a href="#" class="city-card d-block">
          <img src="<?= $c['img'] ?>" alt="<?= $c['name'] ?>">
          <div class="city-card-body">
            <span class="city-count"><?= $c['count'] ?> Locations</span>
            <h5><?= $c['name'] ?></h5>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <a href="#" class="btn btn-primary">View All Cities</a>
    </div>
  </div>
</section>

<!-- ============ STATS ============ -->
<div class="container">
  <div class="stats-section" data-aos="fade-up">
    <div class="row g-4">
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-users"></i>
        <h3>1254</h3>
        <p>New Visitors Every Week</p>
      </div>
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-face-smile"></i>
        <h3>12168</h3>
        <p>Happy Customers Every Year</p>
      </div>
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-trophy"></i>
        <h3>2172</h3>
        <p>Won Amazing Awards</p>
      </div>
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-building"></i>
        <h3>732</h3>
        <p>New Listing Every Week</p>
      </div>
    </div>
  </div>
</div>

<!-- ============ TOP RATED BUSINESS ============ -->
<section class="section-pad" id="top-rated">
  <div class="container">
    <div class="text-center mb-4" data-aos="fade-up">
      <p class="eyebrow">Best Listings</p>
      <h2 class="section-title">Top Rated Business</h2>
      <p class="section-desc mx-auto">Proin dapibus nisl ornare diam varius tempus. Aenean a quam luctus, finibus tellus ut, convallis eros sollicitudin turpis.</p>
    </div>

    <ul class="nav filter-tabs justify-content-center mb-5" id="topRatedTab" data-aos="fade-up">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#trAll" type="button">All Categories</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trEngineers" type="button">Engineers</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trDoctors" type="button">Doctors</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trDecoration" type="button">Decoration</button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trFurniture" type="button">Furniture</button></li>
    </ul>

    <?php
    $topRated = [
      ['img'=>'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=1','author'=>'Alisa Noory','status'=>'Open Now','rating'=>'4.8','reviews'=>'12 reviews','title'=>'Skyline Structural Engineers','addr'=>'27th Brooklyn New York, USA','cat'=>'Engineers','price'=>'Pricey'],
      ['img'=>'https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=2','author'=>'Mark Rose','status'=>'27 may 2026','rating'=>'4.2','reviews'=>'6 reviews','title'=>'Downtown Job Fair Event','addr'=>'75 Prince St, NY, USA','cat'=>'Events','price'=>'Ultra High'],
      ['img'=>'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=4','author'=>'Lisa Smith','status'=>'Close Now','rating'=>'3.8','reviews'=>'4 reviews','title'=>'CarePlus Medical Center','addr'=>'W 85th St, New York, USA','cat'=>'Doctors','price'=>'Moderate'],
      ['img'=>'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=3','author'=>'Kliff Antony','status'=>'Open Now','rating'=>'5.0','reviews'=>'4 reviews','title'=>'Modernline Furniture Factory','addr'=>'70 Bright St New York, USA','cat'=>'Furniture','price'=>'Ultra High'],
      ['img'=>'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=5','author'=>'Nasty Wood','status'=>'Open Now','rating'=>'4.7','reviews'=>'9 reviews','title'=>'Elegant Home Decoration','addr'=>'34-42 Montgomery St, NY, USA','cat'=>'Decoration','price'=>'Pricey'],
      ['img'=>'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=1','author'=>'Alisa Noory','status'=>'Close Now','rating'=>'4.1','reviews'=>'26 reviews','title'=>'Metro Engineering Consultants','addr'=>'40 Journal Square Plaza, NJ, USA','cat'=>'Engineers','price'=>'Moderate'],
    ];
    ?>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="trAll">
        <div class="row g-4">
          <?php foreach($topRated as $i => $b): ?>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i%3)*80 ?>">
            <div class="detail-card">
              <div class="detail-thumb">
                <img src="<?= $b['img'] ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                <span class="listing-save"><i class="fa-regular fa-heart"></i></span>
                <div class="detail-author">
                  <img src="<?= $b['avatar'] ?>" alt="">
                  <span>Added By <strong><?= htmlspecialchars($b['author']) ?></strong></span>
                </div>
              </div>
              <div class="detail-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <small class="text-muted"><?= $b['status'] ?></small>
                  <span class="rating-badge"><i class="fa-solid fa-star"></i> <?= $b['rating'] ?></span>
                </div>
                <h5><a href="#"><?= htmlspecialchars($b['title']) ?></a></h5>
                <p class="listing-addr mb-0"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($b['addr']) ?></p>
                <div class="facilities">
                  <i class="fa-solid fa-wifi"></i>
                  <i class="fa-solid fa-square-parking"></i>
                  <i class="fa-solid fa-mug-hot"></i>
                  <i class="fa-solid fa-elevator"></i>
                </div>
                <div class="detail-foot">
                  <span class="listing-cat"><?= htmlspecialchars($b['cat']) ?></span>
                  <span class="listing-price"><?= $b['price'] ?></span>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <?php
      $catMap = ['Engineers'=>'trEngineers','Doctors'=>'trDoctors','Decoration'=>'trDecoration','Furniture'=>'trFurniture'];
      foreach($catMap as $catName => $paneId): ?>
      <div class="tab-pane fade" id="<?= $paneId ?>">
        <div class="row g-4">
          <?php foreach($topRated as $i => $b): if($b['cat'] !== $catName) continue; ?>
          <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="detail-card">
              <div class="detail-thumb">
                <img src="<?= $b['img'] ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                <span class="listing-save"><i class="fa-regular fa-heart"></i></span>
                <div class="detail-author">
                  <img src="<?= $b['avatar'] ?>" alt="">
                  <span>Added By <strong><?= htmlspecialchars($b['author']) ?></strong></span>
                </div>
              </div>
              <div class="detail-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <small class="text-muted"><?= $b['status'] ?></small>
                  <span class="rating-badge"><i class="fa-solid fa-star"></i> <?= $b['rating'] ?></span>
                </div>
                <h5><a href="#"><?= htmlspecialchars($b['title']) ?></a></h5>
                <p class="listing-addr mb-0"><i class="fa-solid fa-location-dot me-1"></i><?= htmlspecialchars($b['addr']) ?></p>
                <div class="facilities">
                  <i class="fa-solid fa-wifi"></i>
                  <i class="fa-solid fa-square-parking"></i>
                  <i class="fa-solid fa-mug-hot"></i>
                  <i class="fa-solid fa-elevator"></i>
                </div>
                <div class="detail-foot">
                  <span class="listing-cat"><?= htmlspecialchars($b['cat']) ?></span>
                  <span class="listing-price"><?= $b['price'] ?></span>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <a href="#" class="btn btn-primary">Check Out All Listings</a>
    </div>
  </div>
</section>

<!-- ============ PROMO VIDEO ============ -->
<section class="section-pad pt-0">
  <div class="container">
    <div class="promo-video" data-aos="zoom-in">
      <a href="https://vimeo.com/70851162" class="play-btn" target="_blank" rel="noopener"><i class="fa-solid fa-play"></i></a>
      <p class="eyebrow" style="color:var(--secondary)">Aliquam erat volutpat interdum</p>
      <h3>Get ready to start your exciting journey. Our agency will lead you through the amazing digital world.</h3>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="section-pad bg-soft" id="how-it-works">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="eyebrow">Discover &amp; Connect</p>
      <h2 class="section-title">How it works</h2>
      <p class="section-desc mx-auto">Morbi varius, nulla sit amet rutrum elementum, est elit finibus tellus, ut tristique elit risus at metus.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
        <div class="step-card">
          <div class="step-num">01</div>
          <h5>Find Interesting Provider</h5>
          <p>Proin dapibus nisl ornare diam varius tempus. Aenean a quam luctus, finibus tellus ut, convallis eros sollicitudin turpis.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
        <div class="step-card">
          <div class="step-num">02</div>
          <h5>Contact a Few Owners</h5>
          <p>Faucibus ante, in porttitor tellus blandit et. Phasellus tincidunt metus lectus sollicitudin feugiat pharetra consectetur.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="240">
        <div class="step-card">
          <div class="step-num">03</div>
          <h5>Make a Listing</h5>
          <p>Maecenas pulvinar, risus in facilisis dignissim, quam nisi hendrerit nulla, id vestibulum metus nullam viverra porta.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ APP SECTION ============ -->
<section class="section-pad">
  <div class="container">
    <div class="app-section" data-aos="fade-up">
      <div class="row align-items-center g-0">
        <div class="col-lg-6">
          <div class="app-text">
            <p class="eyebrow" style="color:var(--secondary)">Booking Now</p>
            <h2 class="section-title" style="color:#fff;">Our App Available Now</h2>
            <p>In ut odio libero, at vulputate urna. Nulla tristique mi a massa convallis cursus. Nulla eu mi magna. Etiam suscipit commodo gravida.</p>
            <div class="mt-4">
              <a href="#" class="store-badge"><i class="fa-brands fa-apple"></i><span><small>Download on the</small><strong>Apple Store</strong></span></a>
              <a href="#" class="store-badge"><i class="fa-brands fa-google-play"></i><span><small>Get it on</small><strong>Google Play</strong></span></a>
            </div>
          </div>
        </div>
        <div class="col-lg-6 text-center d-none d-lg-block">
          <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=700&auto=format&fit=crop" class="app-phone-img" alt="App preview">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="eyebrow">Clients Reviews</p>
      <h2 class="section-title">Testimonials</h2>
      <p class="section-desc mx-auto">Maecenas in pulvinar neque. Nulla finibus lobortis pulvinar. Donec a consectetur nulla.</p>
    </div>

    <div class="owl-carousel owl-nav-custom" id="testiCarousel" data-aos="fade-up" data-aos-delay="100">
      <?php
      $testis = [
        ['avatar'=>'https://i.pravatar.cc/100?img=11','name'=>'Andy Dimasky','role'=>'Engineering Firm Owner','source'=>'Via Facebook'],
        ['avatar'=>'https://i.pravatar.cc/100?img=23','name'=>'Frank Dellov','role'=>'Clinic Owner','source'=>'Via Twitter'],
        ['avatar'=>'https://i.pravatar.cc/100?img=31','name'=>'Centa Simpson','role'=>'Factory Owner','source'=>'Via Facebook'],
        ['avatar'=>'https://i.pravatar.cc/100?img=44','name'=>'Linda Svensky','role'=>'Decoration Studio Owner','source'=>'Via Instagram'],
      ];
      foreach($testis as $t): ?>
      <div class="item">
        <div class="testi-card">
          <span class="testi-source"><?= $t['source'] ?></span>
          <p class="testi-quote">"Vestibulum orci felis, ullamcorper non condimentum non, ultrices ac nunc. Mauris non ligula suscipit, vulputate mi accumsan, dapibus felis. Nullam sed sapien dui."</p>
          <div class="testi-person">
            <img src="<?= $t['avatar'] ?>" alt="<?= htmlspecialchars($t['name']) ?>">
            <div>
              <h6><?= htmlspecialchars($t['name']) ?></h6>
              <span><?= htmlspecialchars($t['role']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="container">
    <div class="newsletter-box" data-aos="fade-up">
      <div>
        <h4>Subscribe For a Newsletter</h4>
        <p class="mb-0" style="color:rgba(255,255,255,.85)">Want to be notified about new providers? Just sign up.</p>
      </div>
      <form class="newsletter-form">
        <input type="email" placeholder="Your email address">
        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
      </form>
    </div>

    <div class="row g-4 py-5">
      <div class="col-lg-3 col-md-6">
        <a href="index.php" class="logo d-inline-block mb-3">Biz<span>Dir</span></a>
        <p>In ut odio libero, at vulputate urna. Nulla tristique mi a massa convallis cursus. Nulla eu mi magna. Etiam suscipit commodo gravida.</p>
        <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i>yourmail@domain.com</p>
        <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i>USA 27TH Brooklyn NY</p>
        <p class="mb-3"><i class="fa-solid fa-phone me-2"></i>+7 (111) 123456789</p>
        <div class="footer-social">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6>Helpful Links</h6>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="#">About Our Company</a></li>
          <li class="mb-2"><a href="#">Our Last News</a></li>
          <li class="mb-2"><a href="#">Pricing Plans</a></li>
          <li class="mb-2"><a href="#">Help Center</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6>Our Last News</h6>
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
        <a href="#" class="fw-semibold">Read all <i class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>

      <div class="col-lg-3 col-md-6">
        <h6>Get Our App</h6>
        <p>Download the app for faster booking and offers.</p>
        <a href="#" class="store-badge d-flex mb-2"><i class="fa-brands fa-apple"></i><span><small>Download on the</small><strong>Apple Store</strong></span></a>
        <a href="#" class="store-badge d-flex"><i class="fa-brands fa-google-play"></i><span><small>Get it on</small><strong>Google Play</strong></span></a>
      </div>
    </div>

    <div class="footer-bottom d-flex flex-wrap align-items-center justify-content-between">
      <p class="mb-0">&copy; <?= date('Y') ?> BizDir. All rights reserved.</p>
      <div>
        <a href="#" class="me-3">Terms of use</a>
        <a href="#" class="me-3">Privacy Policy</a>
        <a href="#">Blog</a>
      </div>
    </div>
  </div>
</footer>

<!-- ============ SCRIPTS ============ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  // AOS init
//   AOS.init({
//     duration: 700,
//     once: true,
//     offset: 60
//   });

  $(document).ready(function () {
    // Trending strip carousel
    // $('#trendingCarousel').owlCarousel({
    //   loop: true,
    //   margin: 20,
    //   nav: true,
    //   dots: false,
    //   navText: ['<i class="fa-solid fa-arrow-left"></i>', '<i class="fa-solid fa-arrow-right"></i>'],
    //   responsive: {
    //     0: { items: 1 },
    //     576: { items: 2 },
    //     992: { items: 3 },
    //     1200: { items: 4 }
    //   }
    // });

    // Latest listings carousel
    $('#latestListingsCarousel').owlCarousel({
      loop: true,
      margin: 24,
      nav: true,
      dots: true,
      navText: ['<i class="fa-solid fa-arrow-left"></i>', '<i class="fa-solid fa-arrow-right"></i>'],
      responsive: {
        0: { items: 1 },
        576: { items: 2 },
        992: { items: 3 },
        1300: { items: 4 }
      }
    });

    // Testimonials carousel
    $('#testiCarousel').owlCarousel({
      loop: true,
      margin: 24,
      nav: true,
      dots: true,
      navText: ['<i class="fa-solid fa-arrow-left"></i>', '<i class="fa-solid fa-arrow-right"></i>'],
      responsive: {
        0: { items: 1 },
        768: { items: 2 },
        1200: { items: 3 }
      }
    });

    // Re-init AOS after owl carousel builds DOM (ensures animations still trigger)
    // setTimeout(function () { AOS.refresh(); }, 300);
  });
  
</script>
</body>
</html>
