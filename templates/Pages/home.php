


<!-- ============ HERO ============ -->
<section class="hero">
  <div class="container">

    <!-- Heading -->
    <div class="hero-heading" data-aos="fade-up" data-aos-delay="100">
      <p class="eyebrow eyebrow-primary"><?= __('Your Exclusive Directory') ?></p>
      <h1><?= __('Explore Best {0} In City', '<span id="textSwitcher">' . __('Providers') . '</span>') ?></h1>
      <p><?= __('Discover sophisticated service providers, elite companies, and high-end destinations curated for you.') ?></p>
    </div>

    <!-- Tabs -->
    <div data-aos="fade-up" data-aos-delay="150">
      <ul class="nav hero-tabs" id="heroTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="tab-companies-btn" data-bs-toggle="tab" data-bs-target="#tab-companies" type="button" role="tab"><?= __('Companies') ?></button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-cvs-btn" data-bs-toggle="tab" data-bs-target="#tab-cvs" type="button" role="tab"><?= __('CVs') ?></button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-factories-btn" data-bs-toggle="tab" data-bs-target="#tab-factories" type="button" role="tab"><?= __('Factories') ?></button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-services-btn" data-bs-toggle="tab" data-bs-target="#tab-services" type="button" role="tab"><?= __('Services') ?></button>
        </li>
      </ul>

      <div class="tab-content">
        <?php
        $tabs = [
          'tab-companies' => ['label'=>__('Companies'),'placeholder'=>__('Company name, keyword...')],
          'tab-cvs'       => ['label'=>__('CVs'),'placeholder'=>__('Job title, skill, name...')],
          'tab-factories' => ['label'=>__('Factories'),'placeholder'=>__('Factory name, product...')],
          'tab-services'  => ['label'=>__('Services'),'placeholder'=>__('Service name, keyword...')],
        ];
        $first = true;
        foreach ($tabs as $id => $t):
        ?>
        <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= $id ?>" role="tabpanel">
          <div class="hero-search-panel">
            <form class="row g-3 align-items-end">
              <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-semibold text-uppercase search-label-micro"><?= __('Category') ?></label>
                <select class="form-select">
                  <option><?= __('All Categories') ?></option>
                  <option><?= __('Engineers') ?></option>
                  <option><?= __('Doctors') ?></option>
                  <option><?= __('Decoration') ?></option>
                  <option><?= __('Furniture') ?></option>
                  <option><?= __('Events') ?></option>
                </select>
              </div>
              <div class="col-lg-3 col-md-6">
                <label class="form-label small fw-semibold text-uppercase search-label-micro"><?= __('City') ?></label>
                <select class="form-select">
                  <option><?= __('All Cities') ?></option>
                  <option><?= __('New York') ?></option>
                  <option><?= __('London') ?></option>
                  <option><?= __('Paris') ?></option>
                  <option><?= __('Kiev') ?></option>
                  <option><?= __('Moscow') ?></option>
                  <option><?= __('Dubai') ?></option>
                  <option><?= __('Rome') ?></option>
                  <option><?= __('Beijing') ?></option>
                </select>
              </div>
              <div class="col-lg-4 col-md-8">
                <label class="form-label small fw-semibold text-uppercase search-label-micro"><?= $t['label'] ?></label>
                <input type="text" class="form-control" placeholder="<?= h($t['placeholder']) ?>">
              </div>
              <div class="col-lg-2 col-md-4">
                <button type="submit" class="search-btn-block"><i class="fa-solid fa-magnifying-glass me-2"></i><?= __('Search') ?></button>
              </div>
            </form>
          </div>
        </div>
        <?php $first = false; endforeach; ?>
      </div>
    </div>

    <!-- Quick search by main category icons -->
    <div class="quick-search" data-aos="fade-up" data-aos-delay="200">
      <p><?= __('Quick search by category :') ?></p>
      <?php
      $categoriesTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Categories');
      $mainCategories = $categoriesTable->find('all')
          ->where(['Categories.parent_id' => 0, 'Categories.rec_state' => 1])
          ->order(['Categories.category_priority' => 'ASC', 'Categories.id' => 'ASC'])
          ->limit(10)
          ->all();

      $iconMap = [
          'Retail & Shopping' => 'fa-bag-shopping',
          'Food & Beverage' => 'fa-utensils',
          'Healthcare & Medical' => 'fa-user-doctor',
          'Beauty, Wellness & Personal Care' => 'fa-spa',
          'Automotive & Transportation' => 'fa-car',
          'Real Estate & Property' => 'fa-building',
          'Construction & Building' => 'fa-hammer',
          'Home Services' => 'fa-house-chimney-window',
          'Technology & IT' => 'fa-laptop-code',
          'Professional & Business Services' => 'fa-briefcase',
          'Marketing, Media & Creative' => 'fa-bullhorn',
          'Education & Training' => 'fa-graduation-cap',
          'Finance, Banking & Insurance' => 'fa-vault',
          'Travel, Tourism & Hospitality' => 'fa-plane',
          'Entertainment, Events & Recreation' => 'fa-ticket',
          'Sports & Fitness' => 'fa-dumbbell',
          'Manufacturing & Industrial' => 'fa-industry',
      ];

      foreach ($mainCategories as $cat):
          $cConfigs = [];
          if (!empty($cat->category_configs)) {
              $decoded = json_decode($cat->category_configs, true);
              if (is_array($decoded)) $cConfigs = $decoded;
          }
          $iconClass = !empty($cConfigs['icon']) ? $cConfigs['icon'] : ($iconMap[$cat->category_name] ?? 'fa-shapes');
          // If icon starts with bi-, use bi, otherwise fa-solid
          $iconHtml = strpos($iconClass, 'bi-') === 0 
              ? '<i class="bi ' . htmlspecialchars($iconClass) . ' me-1"></i>' 
              : '<i class="fa-solid ' . htmlspecialchars($iconClass) . ' me-1"></i>';
      ?>
      <a href="<?= $this->Url->build(['controller' => 'Companies', 'action' => 'index', '?' => ['category_id' => $cat->id]]) ?>" class="quick-pill">
        <?= $iconHtml ?> <?= h($cat->category_name) ?>
      </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ============ LATEST LISTINGS / DIGITAL BUSINESS CARD TEMPLATES ============ -->
<section class="section-pad" id="latest-listings">
  <div class="container">
    <div class="d-flex flex-wrap align-items-end justify-content-between mb-5" data-aos="fade-up">
      <div>
        <p class="eyebrow"><?= __('Smart Digital Identity') ?></p>
        <h2 class="section-title"><?= __('Featured Business Cards & Templates') ?></h2>
        <p class="section-desc"><?= __('Elevate your networking presence with contactless NFC-enabled business cards and custom interactive profiles built for professionals.') ?></p>
      </div>
    </div>

    <div class="owl-carousel owl-nav-custom" id="latestListingsCarousel" data-aos="fade-up" data-aos-delay="100">
      <?php
      $tmpltsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Tmplts');
      $dbTemplates = $tmpltsTable->find('all')
          ->where(['Tmplts.rec_state' => 1])
          ->order(['Tmplts.id' => 'DESC'])
          ->all();

      $tags = ['Premium', 'Popular', 'Modern', 'Executive', 'Creative'];
      $idx = 0;
      foreach ($dbTemplates as $tmplt):
          $photoPath = !empty($tmplt->tmplt_photo) ? '/img/tmplts_photos/' . $tmplt->tmplt_photo : '/img/no-image.png';
          $tag = $tags[$idx % count($tags)];
          $idx++;
      ?>
      <div class="item">
        <div class="listing-card tmplt-listing-card">
          <div class="listing-thumb">
            <img src="<?= $this->Url->build($photoPath) ?>" alt="<?= htmlspecialchars($tmplt->tmplt_name) ?>">
            <!-- <span class="listing-status"><?= htmlspecialchars($tag) ?></span> -->
            <span class="listing-save" title="<?= h(__('Favorite')) ?>"><i class="fa-regular fa-heart"></i></span>
          </div>
          <div class="listing-body">
            <span class="listing-cat"><?= __('Digital Business Card') ?></span>
            <h5><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register"><?= htmlspecialchars($tmplt->tmplt_name) ?></a></h5>
            <p class="listing-addr"><i class="fa-solid fa-wand-magic-sparkles me-1 text-primary"></i><?= __('Interactive & NFC Ready') ?></p>
            <div class="listing-meta">
              <span class="rating-badge"><i class="fa-solid fa-star"></i> 5.0</span>
              <span><?= __('Verified Design') ?></span>
              <span class="listing-price text-primary fw-bold"><?= __('Free / Pro') ?></span>
            </div>
            <div class="listing-author mt-3 d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2">
                <div class="author-avatar-badge"><i class="fa-solid fa-id-card"></i></div>
                <span><?= __('B2BMates Studio') ?></span>
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary btn-template-pill" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register">
                <?= __('Use Template') ?>
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Call to action button -->
    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="150">
      <a href="<?= $this->Url->build('/login') ?>" class="btn btn-primary btn-lg px-5 shadow-sm" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register">
        <i class="fa-solid fa-id-card me-2"></i><?= __('Take your Business Card') ?>
      </a>
    </div>
  </div>
</section>

<!-- ============ EXPLORE BY CITIES ============ -->
<section class="section-pad bg-soft" id="cities">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="eyebrow"><?= __('Global Locations') ?></p>
      <h2 class="section-title"><?= __('Explore By Cities') ?></h2>
      <p class="section-desc mx-auto"><?= __('Immerse yourself in premier commercial hubs and discover leading businesses worldwide.') ?></p>
    </div>

    <div class="row g-4">
      <?php
      $cities = [
        ['img'=>'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?q=80&w=800&auto=format&fit=crop','name'=>__('New York'),'count'=>16],
        ['img'=>'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?q=80&w=800&auto=format&fit=crop','name'=>__('Paris'),'count'=>22],
        ['img'=>'https://images.unsplash.com/photo-1513326738677-b964603b136d?q=80&w=800&auto=format&fit=crop','name'=>__('Moscow'),'count'=>9],
        ['img'=>'https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=800&auto=format&fit=crop','name'=>__('Rome'),'count'=>12],
        ['img'=>'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=800&auto=format&fit=crop','name'=>__('London'),'count'=>33],
      ];
      foreach($cities as $i => $c): ?>
      <div class="col-lg-<?= $i < 2 ? 6 : 4 ?> col-md-6" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
        <a href="#" class="city-card d-block">
          <img src="<?= $c['img'] ?>" alt="<?= h($c['name']) ?>">
          <div class="city-card-body">
            <span class="city-count"><?= __n('{0} Location', '{0} Locations', $c['count'], $c['count']) ?></span>
            <h5><?= h($c['name']) ?></h5>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <a href="#" class="btn btn-primary"><?= __('View All Cities') ?></a>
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
        <p><?= __('New Visitors Every Week') ?></p>
      </div>
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-face-smile"></i>
        <h3>12168</h3>
        <p><?= __('Happy Customers Every Year') ?></p>
      </div>
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-trophy"></i>
        <h3>2172</h3>
        <p><?= __('Won Amazing Awards') ?></p>
      </div>
      <div class="col-6 col-lg-3 stat-item">
        <i class="fa-solid fa-building"></i>
        <h3>732</h3>
        <p><?= __('New Listing Every Week') ?></p>
      </div>
    </div>
  </div>
</div>

<!-- ============ TOP RATED BUSINESS ============ -->
<section class="section-pad" id="top-rated">
  <div class="container">
    <div class="text-center mb-4" data-aos="fade-up">
      <p class="eyebrow"><?= __('Excellence Awarded') ?></p>
      <h2 class="section-title"><?= __('Top Rated Business') ?></h2>
      <p class="section-desc mx-auto"><?= __('Handpicked businesses consistently delivering distinguished quality and unmatched customer satisfaction.') ?></p>
    </div>

    <ul class="nav filter-tabs justify-content-center mb-5" id="topRatedTab" data-aos="fade-up">
      <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#trAll" type="button"><?= __('All Categories') ?></button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trEngineers" type="button"><?= __('Engineers') ?></button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trDoctors" type="button"><?= __('Doctors') ?></button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trDecoration" type="button"><?= __('Decoration') ?></button></li>
      <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#trFurniture" type="button"><?= __('Furniture') ?></button></li>
    </ul>

    <?php
    $topRated = [
      ['img'=>'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=1','author'=>__('Alisa Noory'),'status'=>__('Open Now'),'rating'=>'4.8','reviews'=>'12 reviews','title'=>__('Skyline Structural Engineers'),'addr'=>__('27th Brooklyn New York, USA'),'cat'=>'Engineers','price'=>__('Pricey')],
      ['img'=>'https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=2','author'=>__('Mark Rose'),'status'=>__('27 may 2026'),'rating'=>'4.2','reviews'=>'6 reviews','title'=>__('Downtown Job Fair Event'),'addr'=>__('75 Prince St, NY, USA'),'cat'=>'Events','price'=>__('Ultra High')],
      ['img'=>'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=4','author'=>__('Lisa Smith'),'status'=>__('Close Now'),'rating'=>'3.8','reviews'=>'4 reviews','title'=>__('CarePlus Medical Center'),'addr'=>__('W 85th St, New York, USA'),'cat'=>'Doctors','price'=>__('Moderate')],
      ['img'=>'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=3','author'=>__('Kliff Antony'),'status'=>__('Open Now'),'rating'=>'5.0','reviews'=>'4 reviews','title'=>__('Modernline Furniture Factory'),'addr'=>__('70 Bright St New York, USA'),'cat'=>'Furniture','price'=>__('Ultra High')],
      ['img'=>'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=5','author'=>__('Nasty Wood'),'status'=>__('Open Now'),'rating'=>'4.7','reviews'=>'9 reviews','title'=>__('Elegant Home Decoration'),'addr'=>__('34-42 Montgomery St, NY, USA'),'cat'=>'Decoration','price'=>__('Pricey')],
      ['img'=>'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?q=80&w=900&auto=format&fit=crop','avatar'=>'https://i.pravatar.cc/80?img=1','author'=>__('Alisa Noory'),'status'=>__('Close Now'),'rating'=>'4.1','reviews'=>'26 reviews','title'=>__('Metro Engineering Consultants'),'addr'=>__('40 Journal Square Plaza, NJ, USA'),'cat'=>'Engineers','price'=>__('Moderate')],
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
                  <span><?= __('Added By {0}', '<strong>' . h($b['author']) . '</strong>') ?></span>
                </div>
              </div>
              <div class="detail-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <small class="text-secondary-var"><?= $b['status'] ?></small>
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
                  <span class="listing-cat"><?= h(__($b['cat'])) ?></span>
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
                  <span><?= __('Added By {0}', '<strong>' . h($b['author']) . '</strong>') ?></span>
                </div>
              </div>
              <div class="detail-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <small class="text-secondary-var"><?= $b['status'] ?></small>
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
                  <span class="listing-cat"><?= h(__($b['cat'])) ?></span>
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
      <a href="#" class="btn btn-primary"><?= __('Check Out All Listings') ?></a>
    </div>
  </div>
</section>

<!-- ============ PROMO VIDEO ============ -->
<section class="section-pad pt-0">
  <div class="container">
    <div class="promo-video" data-aos="zoom-in">
      <a href="https://vimeo.com/70851162" class="play-btn" target="_blank" rel="noopener"><i class="fa-solid fa-play"></i></a>
      <p class="eyebrow eyebrow-primary"><?= __('Corporate Overview') ?></p>
      <h3><?= __('Get ready to start your exciting journey. Our agency will lead you through the professional digital world.') ?></h3>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="section-pad bg-soft" id="how-it-works">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="eyebrow"><?= __('Simple Workflow') ?></p>
      <h2 class="section-title"><?= __('How it works') ?></h2>
      <p class="section-desc mx-auto"><?= __('A seamless path designed to connect you with premier professionals effortlessly.') ?></p>
    </div>

    <div class="row g-4">
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
        <div class="step-card">
          <div class="step-num">01</div>
          <h5><?= __('Find Interesting Provider') ?></h5>
          <p><?= __('Browse through curated lists of verified companies, specialists, and luxury venues in your area.') ?></p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
        <div class="step-card">
          <div class="step-num">02</div>
          <h5><?= __('Contact a Few Owners') ?></h5>
          <p><?= __('Reach out directly to corporate directors or professional managers to discuss your specific requirements.') ?></p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="240">
        <div class="step-card">
          <div class="step-num">03</div>
          <h5><?= __('Add Your Business') ?></h5>
          <p><?= __('Submit your enterprise profile and gain immediate access to an exclusive business clientele.') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ APP SECTION ============ -->
<!-- <section class="section-pad">
  <div class="container">
    <div class="app-section" data-aos="fade-up">
      <div class="row align-items-center g-0">
        <div class="col-lg-6">
          <div class="app-text">
            <p class="eyebrow eyebrow-primary">Mobile Application</p>
            <h2 class="section-title text-white">Our App Available Now</h2>
            <p>Access the directory on the go. Experience smooth navigation, instant booking options, and exclusive mobile-only corporate perks.</p>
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
</section> -->

<!-- ============ TESTIMONIALS ============ -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="eyebrow"><?= __('Client Feedback') ?></p>
      <h2 class="section-title"><?= __('Testimonials') ?></h2>
      <p class="section-desc mx-auto"><?= __('Hear what industry leaders and establishment owners have to say about our platform.') ?></p>
    </div>

    <div class="owl-carousel owl-nav-custom" id="testiCarousel" data-aos="fade-up" data-aos-delay="100">
      <?php
      $testis = [
        ['avatar'=>'https://i.pravatar.cc/100?img=11','name'=>__('Andy Dimasky'),'role'=>__('Engineering Firm Owner'),'source'=>__('Via Facebook')],
        ['avatar'=>'https://i.pravatar.cc/100?img=23','name'=>__('Frank Dellov'),'role'=>__('Clinic Owner'),'source'=>__('Via Twitter')],
        ['avatar'=>'https://i.pravatar.cc/100?img=31','name'=>__('Centa Simpson'),'role'=>__('Factory Owner'),'source'=>__('Via Facebook')],
        ['avatar'=>'https://i.pravatar.cc/100?img=44','name'=>__('Linda Svensky'),'role'=>__('Decoration Studio Owner'),'source'=>__('Via Instagram')],
      ];
      foreach($testis as $t): ?>
      <div class="item">
        <div class="testi-card">
          <span class="testi-source"><?= h($t['source']) ?></span>
          <p class="testi-quote">"Vestibulum orci felis, ullamcorper non condimentum non, ultrices ac nunc. Mauris non ligula suscipit, vulputate mi accumsan, dapibus felis. Nullam sed sapien dui."</p>
          <div class="testi-person">
            <img src="<?= $t['avatar'] ?>" class="sml" alt="<?= htmlspecialchars($t['name']) ?>">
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