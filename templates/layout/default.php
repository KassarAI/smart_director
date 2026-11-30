<!DOCTYPE html>
<?php
$isRtl = ($currlang ?? 'en') === 'ar';
// The public business card (/card/{id}) is shown on its own: no site header or footer.
$isCardPage = $this->request->getParam('action') === 'card';
?>
<html lang="<?= h($currlang ?? 'en') ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ?> | <?= __('DevZonia Dashboard') ?></title>
    <?= $this->Html->meta('icon') ?>

    <?=$this->Html->css('all')?>
    <?php if ($isRtl) { echo $this->Html->css('style-rtl'); } ?>

</head>
<body class="<?= $this->request->getParam('action') ?>">
    
    <div id="app" >

        <main class="auth-wrapper d-flex flex-column min-vh-100">
            <?php if (!$isCardPage) { echo $this->element('header'); } ?>
            <div class="flex-grow-1">
                <?= $this->fetch('content') ?>
            </div>
            <?php if (!$isCardPage) { echo $this->element('footer'); } ?>
        </main>

        <!-- ═══ AUTH MODAL ═══ -->
        <div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered auth-dialog-size">
                <div class="modal-content auth-modal-content">
                    <!-- Modal Header / Tabs -->
                    <div class="auth-tabs">
                        <button class="auth-tab active" id="tab-login" onclick="switchTab('login')"><?= __('Login') ?></button>
                        <button class="auth-tab" id="tab-register" onclick="switchTab('register')"><?= __('Register') ?></button>
                        <button type="button" class="auth-close" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <div class="auth-body">
                        <!-- LOGIN FORM -->
                        <div id="form-login">
                            <h2 class="auth-title"><?= __('Welcome Back') ?></h2>
                            <p class="auth-sub"><?= __('Sign in to your account to continue') ?></p>
                            <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'login'], 'id' => 'login_form', 'class' => 'auth-form', 'onsubmit' => "doRequest('users/login', 'post', '#login_form', event)"]) ?>
                                <div class="auth-field">
                                    <label><?= __('Email Address') ?></label>
                                    <?= $this->Form->control('email', [
                                        'label' => false,
                                        'class' => 'auth-input',
                                        'required' => true,
                                        'placeholder' => 'you@company.com',
                                        'type' => 'email'
                                    ]) ?>
                                </div>
                                <div class="auth-field">
                                    <label><?= __('Password') ?></label>
                                    <?= $this->Form->control('password', [
                                        'label' => false,
                                        'class' => 'auth-input',
                                        'required' => true,
                                        'placeholder' => '••••••••',
                                        'type' => 'password'
                                    ]) ?>
                                </div>
                                <button type="submit" id="login_btn" class="auth-submit"><?= __('Sign In') ?> <i class="bi bi-arrow-right-short"></i></button>
                            <?= $this->Form->end() ?>
                            <p class="auth-switch"><?= __("Don't have an account?") ?> <a href="#" onclick="switchTab('register')"><?= __('Register') ?></a></p>
                        </div>

                        <!-- REGISTER FORM -->
                        <div id="form-register" style="display:none">
                            <h2 class="auth-title"><?= __('Create Account') ?></h2>
                            <p class="auth-sub"><?= __('Start your digital card journey today') ?></p>
                            <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'register'], 'id' => 'register_form', 'class' => 'auth-form', 'onsubmit' => "doRequest('users/register', 'post', '#register_form', event)"]) ?>
                                <div class="auth-field">
                                    <label><?= __('Full Name') ?></label>
                                    <?= $this->Form->control('user_fullname', [
                                        'label' => false,
                                        'class' => 'auth-input',
                                        'required' => true,
                                        'placeholder' => __('Your full name')
                                    ]) ?>
                                </div>
                                <div class="auth-field">
                                    <label><?= __('Email Address') ?></label>
                                    <?= $this->Form->control('email', [
                                        'label' => false,
                                        'class' => 'auth-input',
                                        'required' => true,
                                        'placeholder' => 'you@company.com',
                                        'type' => 'email'
                                    ]) ?>
                                </div>
                                <div class="auth-field">
                                    <label><?= __('Password') ?></label>
                                    <?= $this->Form->control('password', [
                                        'label' => false,
                                        'class' => 'auth-input',
                                        'required' => true,
                                        'placeholder' => '••••••••',
                                        'type' => 'password'
                                    ]) ?>
                                </div>
                                <button type="submit" id="register_btn" class="auth-submit"><?= __('Create Account') ?> <i class="bi bi-arrow-right-short"></i></button>
                            <?= $this->Form->end() ?>
                            <p class="auth-switch"><?= __('Already have an account?') ?> <a href="#" onclick="switchTab('login')"><?= __('Sign In') ?></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?= $this->fetch('script') ?>

    <?= $this->Html->script('all') ?>
    
    <script>
        const appBaseUrl = '<?= !empty($app_folder) ? $app_folder : $this->Url->build('/') ?>'.replace(/\/$/, '');
        window.appBaseUrl = appBaseUrl;

        // Auth Modal tab switcher
        function switchTab(tab) {
            var formLogin = document.getElementById('form-login');
            var formReg = document.getElementById('form-register');
            var tabLogin = document.getElementById('tab-login');
            var tabReg = document.getElementById('tab-register');
            if (formLogin) formLogin.style.display = tab === 'login' ? 'block' : 'none';
            if (formReg) formReg.style.display = tab === 'register' ? 'block' : 'none';
            if (tabLogin) tabLogin.classList.toggle('active', tab === 'login');
            if (tabReg) tabReg.classList.toggle('active', tab === 'register');
        }

        addEventListener('DOMContentLoaded', function () {
            
            // Header scroll effect
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 50) {
                    $('.site-header').addClass('is-solid');
                } else {
                    $('.site-header').removeClass('is-solid');
                }
            });

            // Auth modal listener
            var authModal = document.getElementById('authModal');
            if (authModal) {
                authModal.addEventListener('show.bs.modal', function(e) {
                    var tab = e.relatedTarget ? e.relatedTarget.getAttribute('data-auth-tab') : 'login';
                    switchTab(tab || 'login');
                });
            }

            const urlParams = new URLSearchParams(window.location.search);
            const shouldOpenLogin = urlParams.get('login') === '1' || '<?= $this->request->getParam('action') ?>' === 'login';
            if (shouldOpenLogin) {
                switchTab('login');
                openModal('#authModal');
            }
            
            if( '<?=  ($isRememberMe??false)?'1':'0'?>' == '1' ){
                doRequest('users/login', 'post', '#login_form', false);
            }

            const autologinStr = urlParams.get('autologin');
            if (autologinStr) {
                const fd = new FormData();
                fd.append('autologin', autologinStr);
                if (urlParams.get('changePassword')) {
                    fd.append('changePassword', '1');
                }
                doRequest('users/login', 'POST', fd).done(function(res) {
                    if (res && res.status === 'SUCCESS') {
                        setTimeout(() => window.location.href = res.redirect || '<?=$app_folder?>/', 1000);
                    }
                });
            }

            // Mobile Menu Toggle
            $('#menuToggle').click(function () {
                $('.nav-links').toggleClass('show-mobile');
            });

            $('.nav-links a').click(function () {
                if($(window).width() <= 900) {
                    $('.nav-links').removeClass('show-mobile');
                }
            });

            // Home Carousels & text switcher (if elements exist)
            if ($('#latestListingsCarousel').length && $.fn.owlCarousel) {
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
            }

            if ($('#testiCarousel').length && $.fn.owlCarousel) {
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
            }

            if ($('#textSwitcher').length) {
                const switcherWords = <?= json_encode([__('Employees'), __('Factories'), __('Services'), __('Companies')], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
                let switcherIndex = 0;
                setInterval(() => {
                    switcherIndex = (switcherIndex + 1) % switcherWords.length;
                    $('#textSwitcher').fadeOut(400, function() {
                        $(this).text(switcherWords[switcherIndex]).fadeIn(400);
                    });
                }, 3000);
            }

        });
                
        // Legacy modal helpers kept for backward compatibility; prefer _opModal()
        // var closeModal = function(tar){ ... }
        // var openModal = function(tar){ ... }
        var closeModal = function(tar){
            _opModal(tar, true);
        };

        var openModal = function(tar){
            _opModal(tar, false);
        };

        var _setError = function(elm, msg, clr) {
            !msg ? msg = "" : msg;
            !clr ? clr = false : clr;

            var tar = $(elm);
            if (elm && elm.type == "checkbox") {
                tar = $(elm).parent().parent();
            }
            if ($('.error-message', $(tar).parent()).length == 0) {
                $(tar).parent().append('<div class="error-message"></div>');
            }
            $('.error-message', $(tar).parent()).text(msg);
        };

        var _getErrors = function(obj, form_name) {
            if (!form_name) return;
            (form_name[0] == '#' || form_name[0] == '.') ? form_name: form_name = '#' + form_name;
            $(".error-message").text('');
            $(form_name + ' .error-message').fadeIn();
            for (var prop in obj) {
                var value = obj[prop];
                if (typeof obj[prop] !== 'object') {
                    continue;
                }
                var arr = $.map(value, function(val, index) {
                    return [val];
                });

                var elm = $(form_name + ' [name="' + prop + '"]');
                if (elm.length > 1) {
                    _setError($(form_name + ' [name="' + prop + '"]')[0], arr[arr.length - 1]);
                } else if (elm.length == 1) {
                    _setError($(form_name + ' [name="' + prop + '"]'), arr[arr.length - 1]);
                }
            }
            setTimeout(() => {
                $(form_name + ' .error-message').fadeOut();
            }, 5000);
        };

        var closeAlert = function() {
            $('#flash').attr('class', '');
        };

        var _opAlert = function(msg, color) {
            color = color || 'default';
            if($('#flash').length === 0) {
                $('body').append('<div id="flash"></div>');
            }
            $('#flash').attr('class', '').addClass(['show', color]);
            $('#flash').html((msg || '') + ' <span onclick="closeAlert()"> &times; </span>');
            setTimeout(() => {
                $('#flash').attr('class', '');
            }, 4000);
        };

        var _setCvrBtn = function(tar, param) {
            if (!tar) return;
            if (typeof tar === 'string' && tar.indexOf('_form_btn') > -1) {
                tar = tar.replace('_form_btn', '_btn');
            }
            var btn = $(tar);
            if (btn.length < 1) {
                return;
            }
            if (param == 1) {
                if (btn.find('.bi-arrow-clockwise, .spinner-border').length === 0) {
                    btn.prepend(' <i class="bi bi-arrow-clockwise me-2"></i>');
                }
                btn.css("pointer-events", "none");
                btn.attr("disabled", true);
            } else {
                btn.find('.bi-arrow-clockwise, .spinner-border').remove();
                btn.css("pointer-events", "all");
                btn.attr("disabled", false);
            }
        };

        var _opModal = function(tar, isClose) {
            if (!tar) return;
            var selector = (tar[0] === '#' || tar[0] === '.') ? tar : '#' + tar;
            var modalEl = document.querySelector(selector);
            if (!modalEl || !window.bootstrap) return;

            if (isClose) {
                var instance = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
                if (instance) instance.hide();
            } else {
                _doClick('.modal .close, .modal .btn-close', 0);
                setTimeout(() => {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }, 150);
            }
        };

        var _doClick = function(tar, delay) {
            delay = (delay === undefined || delay === null) ? 500 : delay;
            setTimeout(() => {
                $(tar).trigger('click');
            }, delay);
        };

        /**
         * Centralized HTTP Request Handler
         * Accepts form selector, FormData, or plain JS object.
         * Returns jQuery AJAX promise for flexible chaining.
         */
        function doRequest(url, method, form, event) {
            if (event && typeof event.preventDefault === 'function') {
                event.preventDefault();
            }

            method = (method || 'POST').toUpperCase();

            var formSelector = (typeof form === 'string') ? form : null;
            if (formSelector) {
                _setCvrBtn(formSelector + '_btn', 1);
            }

            var ajaxData;
            var isFormData = false;

            if (form instanceof FormData) {
                ajaxData = form;
                isFormData = true;
            } else if (formSelector && $(formSelector).length) {
                var fd = new FormData();
                $(formSelector).serializeArray().forEach(function(field) {
                    fd.append(field.name, field.value);
                });
                $(formSelector).find('input[type="file"]').each(function() {
                    var files = this.files;
                    if (files && files.length) {
                        for (var i = 0; i < files.length; i++) {
                            fd.append(this.name, files[i]);
                        }
                    }
                });
                ajaxData = fd;
                isFormData = true;
            } else if (typeof form === 'object' && form !== null) {
                ajaxData = (method === 'GET') ? form : JSON.stringify(form);
            } else {
                ajaxData = null;
            }

            var reqUrl = url || '';
            if (reqUrl.indexOf('http') === -1) {
                var base = (window.appBaseUrl || '<?= $app_folder ?>').replace(/\/$/, '');
                reqUrl = base + '/' + reqUrl.replace(/^\//, '');
            }

            var ajaxOptions = {
                url: reqUrl,
                method: method,
                data: ajaxData,
                dataType: 'json',
                headers: {
                    'X-CSRF-Token': '<?= $_Token ?? "" ?>',
                    '_Token': '<?= $_Token ?? "" ?>',
                    'Accept': 'application/json'
                }
            };

            if (isFormData) {
                ajaxOptions.processData = false;
                ajaxOptions.contentType = false;
            } else if (method !== 'GET' && typeof form === 'object' && form !== null) {
                ajaxOptions.contentType = 'application/json; charset=utf-8';
            }

            return $.ajax(ajaxOptions)
                .done(function(res) {
                    if (formSelector) {
                        _setCvrBtn(formSelector + '_btn', 0);
                    }

                    if (typeof res === 'string') {
                        try {
                            res = JSON.parse(res);
                        } catch (e) {
                            console.log('Error parsing JSON:', e);
                            _opAlert('<?= __('save-fail') ?>', 'danger');
                            return;
                        }
                    }

                    if (res && res.status === 'SUCCESS') {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                            return;
                        }
                        if (res.msg) {
                            _opAlert(res.msg, 'success');
                        }
                        if (res.reset && formSelector && $(formSelector)[0]) {
                            $(formSelector)[0].reset();
                        }
                        if (res.click) {
                            _doClick(res.click);
                        }
                    } else if (res) {
                        if (res.msg) {
                            _opAlert(res.msg, 'danger');
                        }
                        if (formSelector) {
                            if (res.data) {
                                _getErrors(res.data, formSelector);
                            } else if (res.status === undefined) {
                                _getErrors(res, formSelector);
                            }
                        }
                    }
                })
                .fail(function(xhr, status, e) {
                    if (formSelector) {
                        _setCvrBtn(formSelector + '_btn', 0);
                    }
                    _opAlert('<?= __('save-fail') ?>', 'danger');
                    console.log('Error:', e);
                });
        }


        // Common HTML escape helper
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
            });
        }

        /* ============================================================
           WORKERS DIRECTORY LOGIC
        ============================================================ */
        let currentWorkerPage = 1;

        function applyWorkerFilter(e) {
            if (e) e.preventDefault();
            currentWorkerPage = 1;
            loadWorkersList(1);
        }

        function resetWorkerFilter() {
            var kw = document.getElementById('filterWorkerKeyword');
            var cat = document.getElementById('filterWorkerCategory');
            var city = document.getElementById('filterWorkerCity');
            if (kw) kw.value = '';
            if (cat) cat.value = '';
            if (city) city.value = '';
            currentWorkerPage = 1;
            loadWorkersList(1);
        }

        function loadWorkersList(page = 1) {
            currentWorkerPage = page;
            const grid = document.getElementById('workersGrid');
            if (!grid) return;

            grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted mt-2">${'<?= __("Loading workers...") ?>'}</p>
                </div>`;

            const keyword = document.getElementById('filterWorkerKeyword') ? document.getElementById('filterWorkerKeyword').value : '';
            const category_id = document.getElementById('filterWorkerCategory') ? document.getElementById('filterWorkerCategory').value : '';
            const city = document.getElementById('filterWorkerCity') ? document.getElementById('filterWorkerCity').value : '';

            const payload = {
                search: {
                    worker_name: keyword,
                    category_id: category_id,
                    worker_city: city,
                    rec_state: 1
                }
            };

            doRequest(`workers?list=1&page=${page}`, 'POST', payload)
                .done(function(res) {
                    if (res && res.status === 'SUCCESS') {
                        renderWorkers(res.data || []);
                        renderWorkersPagination(res.paging || {});
                        var countLbl = document.getElementById('workersCountLabel');
                        if (countLbl) {
                            countLbl.innerText = 
                                `${'<?= __("Showing") ?>'} ${(res.paging && res.paging.count) ? res.paging.count : (res.data ? res.data.length : 0)} ${'<?= __("talents") ?>'}`;
                        }
                    } else {
                        grid.innerHTML = `<div class="col-12 text-center py-5 text-danger">${'<?= __("Failed to load records") ?>'}</div>`;
                    }
                })
                .fail(function() {
                    grid.innerHTML = `<div class="col-12 text-center py-5 text-danger">${'<?= __("Error connecting to server") ?>'}</div>`;
                });
        }

        function renderWorkers(workers) {
            const grid = document.getElementById('workersGrid');
            if (!grid) return;

            if (!workers || workers.length === 0) {
                grid.innerHTML = `
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-user-slash display-4 text-muted mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">${'<?= __("No workers found") ?>'}</h5>
                        <p class="text-muted">${'<?= __("Try clearing or broadening your search filters, or register a new talent profile.") ?>'}</p>
                    </div>`;
                return;
            }

            let html = '';
            workers.forEach(w => {
                const initial = w.worker_name ? w.worker_name.substring(0, 1).toUpperCase() : 'W';
                const avatar = w.worker_photo ? 
                    `<img src="${w.worker_photo}" alt="${escapeHtml(w.worker_name)}" class="rounded-circle shadow-sm worker-avatar-sm">` :
                    `<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm fw-bold worker-initials-sm">${initial}</div>`;
                
                const catName = w.category && w.category.category_name ? escapeHtml(w.category.category_name) : '<?= __("General") ?>';
                const location = [w.worker_city, w.worker_country].filter(Boolean).join(', ');

                let cvBadges = '';
                if (w.worker_cv && typeof w.worker_cv === 'object') {
                    const count = Object.values(w.worker_cv).filter(Boolean).length;
                    cvBadges = `<span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="fa-solid fa-file-invoice me-1"></i> ${count} ${'<?= __("CV sections") ?>'}</span>`;
                }

                html += `
                <div class="col-xl-4 col-md-6">
                    <div class="card h-100 border-0 rounded-4 shadow-sm hover-shadow transition-all bg-white p-3">
                        <div class="d-flex align-items-start gap-3">
                            ${avatar}
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="fw-bold text-dark mb-1 text-truncate">${escapeHtml(w.worker_name)}</h5>
                                    ${cvBadges}
                                </div>
                                <p class="text-primary small fw-semibold mb-1 text-truncate">${escapeHtml(w.worker_shortdesc || '<?= __("Talent Specialist") ?>')}</p>
                                <span class="badge bg-light text-secondary border small"><i class="fa-solid fa-tag me-1"></i> ${catName}</span>
                            </div>
                        </div>

                        <hr class="my-3 text-muted divider-subtle">

                        <div class="small text-secondary mb-3">
                            ${location ? `<div class="mb-1"><i class="fa-solid fa-location-dot text-muted me-2"></i> ${escapeHtml(location)}</div>` : ''}
                            ${w.worker_email ? `<div class="mb-1"><i class="fa-solid fa-envelope text-muted me-2"></i> ${escapeHtml(w.worker_email)}</div>` : ''}
                            ${w.worker_mobile ? `<div><i class="fa-solid fa-phone text-muted me-2"></i> ${escapeHtml(w.worker_mobile)}</div>` : ''}
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1 rounded-3" onclick="viewWorkerDetails(${w.id})">
                                <i class="fa-solid fa-eye me-1"></i> ${'<?= __("View CV") ?>'}
                            </button>
                        </div>
                    </div>
                </div>`;
            });

            grid.innerHTML = html;
        }

        function renderWorkersPagination(paging) {
            const nav = document.getElementById('workersPagination');
            if (!nav) return;
            if (!paging || paging.pageCount <= 1) {
                nav.innerHTML = '';
                return;
            }

            let html = '<ul class="pagination pagination-rounded gap-1">';
            if (paging.prevPage) {
                html += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="loadWorkersList(${paging.page - 1})"><i class="fa-solid fa-chevron-left"></i></a></li>`;
            }
            for (let p = 1; p <= paging.pageCount; p++) {
                html += `<li class="page-item ${p === paging.page ? 'active' : ''}"><a class="page-link" href="javascript:void(0)" onclick="loadWorkersList(${p})">${p}</a></li>`;
            }
            if (paging.nextPage) {
                html += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="loadWorkersList(${paging.page + 1})"><i class="fa-solid fa-chevron-right"></i></a></li>`;
            }
            html += '</ul>';
            nav.innerHTML = html;
        }

        /* ============================================================
           WORKER CV HELPERS
        ============================================================ */
        function safeParseCvArray(val) {
            if (Array.isArray(val)) return val;
            if (typeof val === 'string') {
                try {
                    const parsed = JSON.parse(val);
                    if (Array.isArray(parsed)) return parsed;
                } catch (e) {}
            }
            return [];
        }

        function viewWorkerDetails(id) {
            doRequest(`workers?id=${id}`, 'GET').done(function(res) {
                if (res && res.status === 'SUCCESS' && res.data) {
                    const w = res.data;
                    const cv = w.worker_cv || {};
                    const initial = w.worker_name ? w.worker_name.substring(0, 1).toUpperCase() : 'W';
                    const avatar = w.worker_photo ? 
                        `<img src="${w.worker_photo}" alt="${escapeHtml(w.worker_name)}" class="rounded-circle shadow-sm worker-avatar-modal">` :
                        `<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm fw-bold worker-initials-modal">${initial}</div>`;
                    
                    const skills = safeParseCvArray(cv.skills);
                    const exps = safeParseCvArray(cv.work_experience);
                    const edus = safeParseCvArray(cv.education);
                    const certs = safeParseCvArray(cv.certifications);
                    const langs = safeParseCvArray(cv.languages);

                    let skillsHtml = '';
                    if (skills.length > 0) {
                        skillsHtml = skills.map(function(s) {
                            return `<span class="badge bg-light text-dark border p-2 m-1"><strong>${escapeHtml(s.skill_name || '')}</strong> ${s.strength ? `<span class="text-primary ms-1">(${escapeHtml(s.strength)})</span>` : ''}</span>`;
                        }).join(' ');
                    }

                    let langsHtml = '';
                    if (langs.length > 0) {
                        langsHtml = langs.map(function(l) {
                            return `<span class="badge bg-primary-subtle text-primary border p-2 m-1"><strong>${escapeHtml(l.language || '')}</strong>: ${escapeHtml(l.level || '')}</span>`;
                        }).join(' ');
                    }

                    let expHtml = '';
                    if (exps.length > 0) {
                        expHtml = exps.map(function(e) {
                            return `<div class="mb-3 pb-2 border-bottom last-border-none">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-0 text-dark">${escapeHtml(e.role || '')}</h6>
                                    <span class="badge bg-light text-secondary border">${escapeHtml(e.company || '')}</span>
                                </div>
                                ${e.skills ? `<p class="small text-muted mb-1 mt-1"><strong><?= __('Skills') ?>:</strong> ${escapeHtml(e.skills)}</p>` : ''}
                                ${e.duty ? `<p class="small text-secondary mb-0 preline-content">${escapeHtml(e.duty)}</p>` : ''}
                            </div>`;
                        }).join('');
                    }

                    let eduHtml = '';
                    if (edus.length > 0) {
                        eduHtml = edus.map(function(ed) {
                            return `<div class="mb-2 pb-2 border-bottom last-border-none">
                                <h6 class="fw-bold mb-0 text-dark">${escapeHtml(ed.facility_name || '')} <small class="text-muted">(${escapeHtml(ed.facility_type || '')})</small></h6>
                                ${ed.facility_majority ? `<p class="small text-primary mb-0">${escapeHtml(ed.facility_majority)}</p>` : ''}
                            </div>`;
                        }).join('');
                    }

                    let certHtml = '';
                    if (certs.length > 0) {
                        certHtml = certs.map(function(c) {
                            return `<div class="mb-2 pb-2 border-bottom last-border-none">
                                <h6 class="fw-bold mb-0 text-dark">${escapeHtml(c.cert_name || '')}</h6>
                                ${c.cert_majority ? `<p class="small text-muted mb-0">${escapeHtml(c.cert_majority)}</p>` : ''}
                                ${c.cert ? `<a href="${escapeHtml(c.cert)}" target="_blank" class="small text-primary text-decoration-none"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i><?= __('View Credential') ?></a>` : ''}
                            </div>`;
                        }).join('');
                    }

                    let bodyHtml = `
                    <div class="card border-0 bg-light rounded-4 p-4 mb-4">
                        <div class="d-flex flex-wrap align-items-center gap-4">
                            ${avatar}
                            <div>
                                <h3 class="fw-bold mb-1 text-dark">${escapeHtml(w.worker_name)}</h3>
                                <p class="text-primary fs-6 mb-2 fw-semibold">${escapeHtml(w.worker_shortdesc || '<?= __("Talent Profile") ?>')}</p>
                                <div class="d-flex flex-wrap gap-3 text-secondary small">
                                    ${w.worker_email ? `<span><i class="fa-solid fa-envelope text-primary me-1"></i> ${escapeHtml(w.worker_email)}</span>` : ''}
                                    ${w.worker_mobile ? `<span><i class="fa-solid fa-phone text-primary me-1"></i> ${escapeHtml(w.worker_mobile)}</span>` : ''}
                                    ${(w.worker_city || w.worker_country) ? `<span><i class="fa-solid fa-location-dot text-primary me-1"></i> ${escapeHtml([w.worker_city, w.worker_country].filter(Boolean).join(', '))}</span>` : ''}
                                    ${w.category && w.category.category_name ? `<span><i class="fa-solid fa-tag text-primary me-1"></i> ${escapeHtml(w.category.category_name)}</span>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">
                        <i class="fa-solid fa-file-lines text-primary me-2"></i>${'<?= __("Curriculum Vitae (CV)") ?>'}
                    </h5>

                    <div class="row g-3">
                        ${cv.personal_summary ? `
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white">
                                <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-user me-1"></i> ${'<?= __("Personal Summary") ?>'}</h6>
                                <p class="text-secondary mb-0 preline-content">${escapeHtml(cv.personal_summary)}</p>
                            </div>
                        </div>` : ''}

                        ${skillsHtml ? `
                        <div class="col-md-6">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white h-100">
                                <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-tools me-1"></i> ${'<?= __("Skills") ?>'}</h6>
                                <div class="d-flex flex-wrap">${skillsHtml}</div>
                            </div>
                        </div>` : ''}

                        ${langsHtml ? `
                        <div class="col-md-6">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white h-100">
                                <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-language me-1"></i> ${'<?= __("Languages") ?>'}</h6>
                                <div class="d-flex flex-wrap">${langsHtml}</div>
                            </div>
                        </div>` : ''}

                        ${expHtml ? `
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white">
                                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-briefcase me-1"></i> ${'<?= __("Work Experience") ?>'}</h6>
                                ${expHtml}
                            </div>
                        </div>` : ''}

                        ${eduHtml ? `
                        <div class="col-md-6">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white h-100">
                                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-graduation-cap me-1"></i> ${'<?= __("Education") ?>'}</h6>
                                ${eduHtml}
                            </div>
                        </div>` : ''}

                        ${certHtml ? `
                        <div class="col-md-6">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white h-100">
                                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-certificate me-1"></i> ${'<?= __("Certifications") ?>'}</h6>
                                ${certHtml}
                            </div>
                        </div>` : ''}

                        ${cv.projects ? `
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-sm bg-white">
                                <h6 class="fw-bold text-primary mb-2"><i class="fa-solid fa-folder-open me-1"></i> ${'<?= __("Projects") ?>'}</h6>
                                <p class="text-secondary mb-0 preline-content">${escapeHtml(cv.projects)}</p>
                            </div>
                        </div>` : ''}
                    </div>`;

                    var bodyEl = document.getElementById('workerFrontViewBody');
                    if (bodyEl) bodyEl.innerHTML = bodyHtml;
                    _opModal('#workerFrontViewModal', false);
                }
            });
        }

        /* ============================================================
           COMPANIES DIRECTORY LOGIC
        ============================================================ */
        let currentCompanyPage = 1;
        let currentCategoryId = '';

        function setCategoryFilter(catId) {
            currentCategoryId = catId;
            var filterCat = document.getElementById('filterCategory');
            if (filterCat) filterCat.value = catId;
            $('.quick-pill').removeClass('active');
            if (!catId) {
                $('.quick-pill:first').addClass('active');
            } else {
                $(`.quick-pill[onclick*="'${catId}'"]`).addClass('active');
            }
            currentCompanyPage = 1;
            loadCompaniesList();
        }

        function applyCompanyFilter(e) {
            if (e) e.preventDefault();
            var filterCat = document.getElementById('filterCategory');
            currentCategoryId = filterCat ? filterCat.value : '';
            currentCompanyPage = 1;
            loadCompaniesList();
        }

        function resetFilters() {
            var kw = document.getElementById('filterKeyword');
            var cat = document.getElementById('filterCategory');
            var city = document.getElementById('filterCity');
            if (kw) kw.value = '';
            if (cat) cat.value = '';
            if (city) city.value = '';
            currentCategoryId = '';
            currentCompanyPage = 1;
            $('.quick-pill').removeClass('active');
            $('.quick-pill:first').addClass('active');
            loadCompaniesList();
        }

        function loadCompaniesList(page = 1) {
            currentCompanyPage = page;
            if (!$('#companiesGrid').length) return;

            $('#companiesLoading').show();
            $('#companiesGrid').hide();
            $('#companiesEmpty').hide();
            $('#companiesPagination').hide();

            const sortFieldEl = document.getElementById('sortField');
            const sortVal = sortFieldEl ? sortFieldEl.value.split('-') : ['id', 'DESC'];
            const col = sortVal[0] || 'id';
            const direction = sortVal[1] || 'DESC';

            const searchData = {
                company_name: document.getElementById('filterKeyword') ? document.getElementById('filterKeyword').value.trim() : '',
                category_id: currentCategoryId || (document.getElementById('filterCategory') ? document.getElementById('filterCategory').value : ''),
                company_city: document.getElementById('filterCity') ? document.getElementById('filterCity').value.trim() : '',
            };

            const queryUrl = `companies?list=1&col=${encodeURIComponent(col)}&direction=${encodeURIComponent(direction)}&page=${page}`;

            doRequest(queryUrl, 'POST', { search: searchData })
                .done(function(res) {
                    $('#companiesLoading').hide();
                    if (res && res.status === 'SUCCESS' && res.data && res.data.length > 0) {
                        renderCompaniesGrid(res.data);
                        renderCompaniesPagination(res.paging);
                        $('#companiesGrid').fadeIn();
                        $('#companiesPagination').show();
                    } else {
                        $('#companiesEmpty').fadeIn();
                    }
                })
                .fail(function(err) {
                    $('#companiesLoading').hide();
                    $('#companiesEmpty').fadeIn();
                    console.error('Error fetching companies:', err);
                });
        }

        function renderCompaniesGrid(items) {
            const grid = document.getElementById('companiesGrid');
            if (!grid) return;
            grid.innerHTML = '';

            items.forEach(c => {
                const catName = (c.category && c.category.category_name) ? c.category.category_name : '<?= __("Business & Services") ?>';
                const cityStr = c.company_city ? (c.company_country ? `${c.company_city}, ${c.company_country}` : c.company_city) : (c.company_country || '<?= __("Global") ?>');
                let descStr = c.company_shortdesc;
                if (!descStr && c.company_desc) {
                    if (typeof c.company_desc === 'string' && !c.company_desc.startsWith('{')) {
                        descStr = c.company_desc.substring(0, 90) + '...';
                    } else if (typeof c.company_desc === 'object') {
                        const vals = Object.values(c.company_desc);
                        descStr = vals.length > 0 ? (typeof vals[0] === 'string' ? vals[0].substring(0, 90) + '...' : '') : '';
                    }
                }
                if (!descStr) {
                    descStr = '<?= __("Verified business profile on B2BMates. Digital identity and corporate directory listing.") ?>';
                }
                
                let logoSrc = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=600&auto=format&fit=crop';
                if (c.company_logo) {
                    logoSrc = `${appBaseUrl}/img/companies_logos/${c.company_logo}`;
                } else if (c.company_configs) {
                    try {
                        const conf = typeof c.company_configs === 'string' ? JSON.parse(c.company_configs) : c.company_configs;
                        if (conf && conf.logo) {
                            logoSrc = `${appBaseUrl}/img/companies_logos/${conf.logo}`;
                        }
                    } catch(e){}
                }

                const viewUrl = `${appBaseUrl}/companies/view/${c.id}`;

                const col = document.createElement('div');
                col.className = 'col-lg-4 col-md-6';
                col.innerHTML = `
                    <div class="detail-card h-100 d-flex flex-column shadow-sm stop-border-0 rounded-4 overflow-hidden">
                        <div class="detail-thumb position-relative card-thumbnail-container">
                            <img src="${logoSrc}" alt="${escapeHtml(c.company_name)}" class="card-thumbnail-image">
                            <span class="listing-save" title="<?= h(__('Favorite')) ?>"><i class="fa-regular fa-heart"></i></span>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-semibold text-uppercase badge-pill-micro">
                                    ${escapeHtml(catName)}
                                </span>
                            </div>
                        </div>
                        <div class="detail-body p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <small class="text-muted"><i class="fa-solid fa-location-dot text-primary me-1"></i>${escapeHtml(cityStr)}</small>
                                <span class="rating-badge"><i class="fa-solid fa-star"></i> 5.0</span>
                            </div>
                            <h5 class="fw-bold mb-2">
                                <a href="${viewUrl}" class="text-navy text-decoration-none hover-primary">${escapeHtml(c.company_name)}</a>
                            </h5>
                            <p class="text-muted small mb-3 flex-grow-1 card-desc-clamp">${escapeHtml(descStr)}</p>
                            
                            <div class="facilities pt-2 border-top d-flex align-items-center justify-content-between">
                                <div class="d-flex gap-2">
                                    ${c.company_phone ? `<a href="tel:${escapeHtml(c.company_phone)}" class="btn btn-sm btn-light rounded-circle text-primary" title="${escapeHtml(c.company_phone)}"><i class="fa-solid fa-phone"></i></a>` : ''}
                                    ${c.company_email ? `<a href="mailto:${escapeHtml(c.company_email)}" class="btn btn-sm btn-light rounded-circle text-primary" title="${escapeHtml(c.company_email)}"><i class="fa-solid fa-envelope"></i></a>` : ''}
                                    ${c.company_mobile ? `<a href="https://wa.me/${escapeHtml(c.company_mobile.replace(/[^0-9]/g, ''))}" target="_blank" class="btn btn-sm btn-light rounded-circle text-success" title="<?= h(__('WhatsApp')) ?>"><i class="fa-brands fa-whatsapp"></i></a>` : ''}
                                </div>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 card-btn-action" onclick="editCompanyRecord(${c.id})" title="<?= __('Edit') ?>">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <a href="${viewUrl}" class="btn btn-sm btn-primary px-3 py-1 fw-semibold card-btn-pill">
                                        <?= __('View Profile') ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                grid.appendChild(col);
            });
        }

        function renderCompaniesPagination(paging) {
            const nav = document.getElementById('companiesPagination');
            if (!nav) return;
            if (!paging || paging.pageCount <= 1) {
                nav.innerHTML = '';
                return;
            }

            let html = '<ul class="pagination pagination-rounded gap-1">';
            if (paging.prevPage) {
                html += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="loadCompaniesList(${paging.page - 1})"><i class="fa-solid fa-chevron-left"></i></a></li>`;
            }
            for (let p = 1; p <= paging.pageCount; p++) {
                html += `<li class="page-item ${p === paging.page ? 'active' : ''}"><a class="page-link" href="javascript:void(0)" onclick="loadCompaniesList(${p})">${p}</a></li>`;
            }
            if (paging.nextPage) {
                html += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="loadCompaniesList(${paging.page + 1})"><i class="fa-solid fa-chevron-right"></i></a></li>`;
            }
            html += '</ul>';
            nav.innerHTML = html;
        }

        function openCompanyModal() {
            var form = document.getElementById('companySaveForm');
            if (form) form.reset();
            var idEl = document.getElementById('company_id');
            if (idEl) idEl.value = '';
            var titleEl = document.getElementById('modalModeTitle');
            if (titleEl) titleEl.innerText = '<?= __("Add Your Business") ?>';
            _opModal('#companyModal', false);
        }

        function editCompanyRecord(id) {
            doRequest(`companies?id=${id}`, 'GET').done(function(res) {
                if (res && res.status === 'SUCCESS' && res.data) {
                    const c = res.data;
                    if (document.getElementById('company_id')) document.getElementById('company_id').value = c.id || '';
                    if (document.getElementById('form_company_name')) document.getElementById('form_company_name').value = c.company_name || '';
                    if (document.getElementById('form_category_id')) document.getElementById('form_category_id').value = c.category_id || '';
                    if (document.getElementById('form_company_shortdesc')) document.getElementById('form_company_shortdesc').value = c.company_shortdesc || '';
                    if (document.getElementById('form_company_email')) document.getElementById('form_company_email').value = c.company_email || '';
                    if (document.getElementById('form_company_mobile')) document.getElementById('form_company_mobile').value = c.company_mobile || '';
                    if (document.getElementById('form_company_country')) document.getElementById('form_company_country').value = c.company_country || '';
                    if (document.getElementById('form_company_city')) document.getElementById('form_company_city').value = c.company_city || '';
                    if (document.getElementById('form_tmplt_id')) document.getElementById('form_tmplt_id').value = c.tmplt_id || '';
                    if (document.getElementById('form_company_address')) document.getElementById('form_company_address').value = c.company_address || '';
                    if (document.getElementById('form_company_desc')) {
                        document.getElementById('form_company_desc').value = (typeof c.company_desc === 'string' && !c.company_desc.startsWith('{')) ? c.company_desc : '';
                    }
                    if (document.getElementById('modalModeTitle')) {
                        document.getElementById('modalModeTitle').innerText = '<?= __("Edit Business Profile") ?>';
                    }
                    _opModal('#companyModal', false);
                }
            });
        }

        function saveCompanyRecord(e) {
            if (e) e.preventDefault();
            const btn = '#companySaveBtn';
            _setCvrBtn(btn, 1);

            doRequest('companies/save', 'POST', '#companySaveForm')
                .done(function(res) {
                    _setCvrBtn(btn, 0);
                    if (res && res.status === 'SUCCESS') {
                        _opModal('#companyModal', true);
                        loadCompaniesList(currentCompanyPage);
                    }
                })
                .fail(function() {
                    _setCvrBtn(btn, 0);
                });
        }

        /* ============================================================
           USER DASHBOARD VUE INITIALIZATION
        ============================================================ */
        function initUserDashboardVue() {
            var dashEl = document.getElementById('userDashboardApp');
            if (!dashEl || typeof Vue === 'undefined') return;

            var rawData = {};
            var scriptData = document.getElementById('userDashboardData');
            if (scriptData) {
                try {
                    rawData = JSON.parse(scriptData.textContent || '{}');
                } catch (e) {
                    console.error('Failed to parse userDashboardData JSON:', e);
                }
            }

            var u = rawData.user || {};
            var c = rawData.company || {};

            var dashTabs = ['card', 'profile', 'company', 'offers', 'demands'];
            var startTab = new URLSearchParams(window.location.search).get('tab');

            new Vue({
                el: '#userDashboardApp',
                // business card builder (webroot/js/vcard.js) + My Offers / My Demands tabs (webroot/js/listings.js)
                mixins: [window.vcardBuilderMixin, window.listingsMixin].filter(Boolean),
                data: {
                    activeTab: dashTabs.indexOf(startTab) > -1 ? startTab : 'card',
                    loading: {
                        profile: false,
                        company: false
                    },
                    stats: {
                        workers_count: 0
                    },
                    profileForm: {
                        user_fullname: u.user_fullname || '',
                        email: u.email || '',
                        user_job: u.user_job || '',
                        user_mobile: u.user_mobile || '',
                        user_phone: u.user_phone || '',
                        user_country: u.user_country || '',
                        user_city: u.user_city || '',
                        user_address: u.user_address || '',
                        user_shortdesc: u.user_shortdesc || '',
                        user_desc: u.user_desc || '',
                        password: '',
                        user_configs: u.user_configs || {}
                    },
                    companyForm: {
                        id: c.id || null,
                        company_name: c.company_name || '',
                        category_id: c.category_id || '',
                        tmplt_id: c.tmplt_id || '',
                        company_email: c.company_email || '',
                        company_mobile: c.company_mobile || '',
                        company_phone: c.company_phone || '',
                        company_country: c.company_country || '',
                        company_city: c.company_city || '',
                        company_address: c.company_address || '',
                        company_shortdesc: c.company_shortdesc || '',
                        company_desc: c.company_desc || '',
                        company_configs: c.company_configs || {}
                    }
                },
                mounted: function() {
                    this.refreshData();
                },
                methods: {
                    refreshData: function() {
                        var self = this;
                        doRequest('users/dashboard?ajax=1', 'GET').done(function(res) {
                            if (res.status === 'SUCCESS' && res.data) {
                                if (res.data.stats) self.stats = res.data.stats;
                            }
                        });
                    },
                    saveProfile: function() {
                        var self = this;
                        self.loading.profile = true;
                        var payload = Object.assign({}, self.profileForm, { type: 'profile' });
                        doRequest('users/dashboard', 'POST', payload).done(function(res) {
                            self.loading.profile = false;
                            if (res.status === 'SUCCESS') {
                                self.profileForm.password = '';
                            }
                        }).fail(function() {
                            self.loading.profile = false;
                        });
                    },
                    saveCompany: function() {
                        var self = this;
                        self.loading.company = true;
                        var payload = Object.assign({}, self.companyForm, { type: 'company' });
                        doRequest('users/dashboard', 'POST', payload).done(function(res) {
                            self.loading.company = false;
                            if (res.status === 'SUCCESS' && res.data && res.data.id) {
                                self.companyForm.id = res.data.id;
                            }
                        }).fail(function() {
                            self.loading.company = false;
                        });
                    }
                }
            });
        }

        /* ============================================================
           GLOBAL DOM CONTENT LOADED DISPATCHER
        ============================================================ */
        document.addEventListener('DOMContentLoaded', function() {
            // Lists are rendered server-side by PHP for SEO.
            // Only Vue dynamic dashboard app is initialized here.
            if (document.getElementById('userDashboardApp')) {
                initUserDashboardVue();
            }
        });
    </script>
</body>
</html>
