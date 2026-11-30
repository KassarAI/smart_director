<header class="main-header border-bottom">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3">

            <!-- Logo -->
            <?= $this->Html->link(
                $this->Html->image('logo.png', ['alt' => 'B2BMates', 'class' => 'header-logo img-fluid']),
                '/',
                ['escape' => false, 'class' => 'd-inline-flex align-items-center']
            ) ?>

            <!-- Nav Links (desktop) -->
            <nav class="header-nav d-none d-md-flex align-items-center gap-1">
                <a href="#templates" class="nav-link px-3"><?= __('Templates') ?></a>
                <a href="#features" class="nav-link px-3"><?= __('Features') ?></a>
                <a href="#how-it-works" class="nav-link px-3"><?= __('How It Works') ?></a>
                <a href="#" class="nav-link px-3"><?= __('Pricing') ?></a>
            </nav>

            <!-- CTA Buttons -->
            <div class="header-actions d-flex align-items-center gap-2">
                <!-- Login triggers modal -->
                <button type="button" class="btn-header btn-header-outline" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="login">
                    <?= __('Login') ?>
                </button>
                <!-- Register triggers modal -->
                <button type="button" class="btn-header btn-header-primary" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="register">
                    <?= __('Register') ?> <i class="bi bi-arrow-right-short"></i>
                </button>
            </div>

        </div>
    </div>
</header>

<!-- ═══ AUTH MODAL ═══ -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px">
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

<style>
/* ── HEADER ── */
.main-header {
    position: sticky;
    top: 0;
    z-index: 1050;
    box-shadow: 0 0 10px #fff;
    padding: 10px;
    background: url(img/headerbg.webp) no-repeat;
    background-size: cover;
}
.header-logo { max-height: 40px; }
.header-nav .nav-link {
    color: var(--bg);
    font-size: .9rem;
    font-weight: 500;
    border-radius: 8px;
    transition: all .25s;
    font-family: 'Space Grotesk', sans-serif;
    text-decoration: none;
    text-transform: uppercase;
}
.header-nav .nav-link:hover { color: #0d5a91; }
.btn-header {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 8px 18px;
    border-radius: 50px;
    font-size: .875rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    font-family: 'Space Grotesk', sans-serif;
    transition: all .25s;
    text-decoration: none;
}
.btn-header-outline {
    background: transparent;
    color: rgba(255,255,255,0.75);
    border: 1.5px solid rgba(255,255,255,0.2);
    color: black;
}
.btn-header-outline:hover {
    border-color: #00c9a7;
    color: #00c9a7;
}
.btn-header-primary {
    background: linear-gradient(135deg, #00c9a7, #7c3aed);
    color: #fff;
    box-shadow: 0 0 20px rgba(0,201,167,.25);
}
.btn-header-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 35px rgba(0,201,167,.4);
}

/* ── AUTH MODAL ── */
.auth-modal-content {
    background: #050f1e;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 24px;
    overflow: hidden;
    border: 4px solid #fff;
    padding: 10px 0;
}
.auth-tabs {
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.04);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding: 4px 16px;
    gap: 4px;
}
.auth-tab {
    flex: 1;
    padding: 12px;
    background: transparent;
    border: none;
    color: rgba(255,255,255,0.45);
    font-family: 'Space Grotesk', sans-serif;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    border-radius: 10px;
    transition: all .25s;
}
.auth-tab.active {
    background: rgba(0,201,167,.12);
    color: #00c9a7;
}
.auth-close {
    background: transparent;
    border: none;
    color: rgba(255,255,255,0.4);
    font-size: 1rem;
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    transition: all .2s;
    margin-left: auto;
}
.auth-close:hover { color: #fff; background: rgba(255,255,255,.08); }
.auth-body { padding: 32px; }
.auth-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #e2e8f0;
    margin-bottom: 6px;
}
.auth-sub {
    color: #94a3b8;
    font-size: .9rem;
    margin-bottom: 28px;
}
.auth-form { display: flex; flex-direction: column; gap: 4px; }
.auth-field { margin-bottom: 16px; }
.auth-field label {
    display: block;
    font-size: .8rem;
    font-weight: 600;
    color: #94a3b8;
    margin-bottom: 6px;
    font-family: 'Space Grotesk', sans-serif;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.auth-input, .auth-form input[type="text"], .auth-form input[type="email"], .auth-form input[type="password"] {
    width: 100%;
    background: rgba(255,255,255,0.05) !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    border-radius: 12px !important;
    padding: 12px 16px !important;
    color: #e2e8f0 !important;
    font-size: .95rem;
    font-family: 'Space Grotesk', sans-serif;
    transition: all .25s;
    outline: none;
}
.auth-input:focus, .auth-form input:focus {
    border-color: #00c9a7 !important;
    background: rgba(0,201,167,.06) !important;
    box-shadow: 0 0 0 3px rgba(0,201,167,.15) !important;
    color: #fff !important;
}
.auth-input::placeholder { color: rgba(255,255,255,0.25); }
.auth-submit {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, #00c9a7, #7c3aed);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    font-family: 'Space Grotesk', sans-serif;
    cursor: pointer;
    margin-top: 8px;
    transition: all .3s;
    box-shadow: 0 4px 20px rgba(0,201,167,.3);
}
.auth-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,201,167,.45); }
.auth-switch {
    text-align: center;
    margin-top: 20px;
    font-size: .875rem;
    color: #94a3b8;
}
.auth-switch a { color: #00c9a7; text-decoration: none; font-weight: 600; }
.auth-switch a:hover { text-decoration: underline; }

/* Fix CakePHP form wrapper divs inside modal */
.auth-form .input { margin: 0; }
.auth-form .input input { margin: 0; }
</style>

<script>
function switchTab(tab) {
    document.getElementById('form-login').style.display    = tab === 'login'    ? 'block' : 'none';
    document.getElementById('form-register').style.display = tab === 'register' ? 'block' : 'none';
    document.getElementById('tab-login').classList.toggle('active',    tab === 'login');
    document.getElementById('tab-register').classList.toggle('active', tab === 'register');
}

// Open to the correct tab when the modal is triggered
document.addEventListener('DOMContentLoaded', function() {
    var authModal = document.getElementById('authModal');
    if (authModal) {
        authModal.addEventListener('show.bs.modal', function(e) {
            var tab = e.relatedTarget ? e.relatedTarget.getAttribute('data-auth-tab') : 'login';
            switchTab(tab || 'login');
        });
    }
});
</script>
