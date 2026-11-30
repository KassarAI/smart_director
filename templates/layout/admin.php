<!DOCTYPE html>
<html lang="<?= h($currlang ?? 'en') ?>" dir="<?= ($currlang ?? 'en') === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ?: __('Admin') ?></title>
    <?= $this->Html->meta('icon') ?>

    <?php if ($currlang === 'ar'): ?>
        <?= $this->Html->css('/css/bootstrap.rtl.min') ?>
    <?php else: ?>
        <?= $this->Html->css('/css/bootstrap.min') ?>
    <?php endif; ?>
    <?= $this->Html->css('/css/bootstrap-icons.min') ?>
    <?= $this->Html->css('/css/animate.min') ?>
    <?= $this->Html->css('/css/admin_style') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>

    <?= $this->Html->script('/js/jquery-3.7.1.min') ?>
    <?= $this->Html->script('/js/bootstrap.bundle.min') ?>
    <?= $this->Html->script('/js/purify.min') ?>
    <?= $this->Html->script('/js/vue') ?>
</head>
<body>
    <script>
        window.__adminQueuedCalls = window.__adminQueuedCalls || [];
        window.rec = window.rec || {search: {}, msgs: {}, content: {inc: 0, success: 0, from: 0, to: 100}};
        window.lists = window.lists || {};
        window.selected = window.selected || {};
        window.search = window.search || {};
        window.sort = window.sort || {};
        ['doRequest', 'doGet', 'doGetDelay', 'doSave', 'doDelete', 'delImage', 'multiHandle', 'doSearch'].forEach(function(name) {
            window[name] = window[name] || function() {
                window.__adminQueuedCalls.push({name: name, args: Array.prototype.slice.call(arguments)});
            };
        });
    </script>

    <div id="adminApp" v-cloak>
        <div class="admin-wrapper" :class="{ 'sidebar-open': sidebarOpen }">
            <?= $this->element('admin_sidebar') ?>

            <button class="bg-sidemenu" type="button" aria-label="<?= h(__('Close menu')) ?>" @click="showMenu('hide')"></button>

            <main class="admin-main">
                <?= $this->element('admin_header') ?>

                <div class="admin-content" id="content">
                    <?= $this->Flash->render() ?>
                    <?= $this->fetch('content') ?>
                </div>

                <?= $this->element('admin_footer') ?>
            </main>
        </div>

        <div id="imgHolder" class="imgHolder" @click="hideImageHolder"></div>
        <div id="PNote" class="PNote"></div>
        <div id="slideHolder" class="imgHolder slideHolder"></div>
    </div>

    <?= $this->fetch('script') ?>

    <script>
        const appFolder = '<?= $app_folder ?>';
        const appPath = '<?= $path ?>';
        const currlang = '<?= $currlang ?>';
        const currlangid = '<?= $currlangid ?>';
        const ctrlName = '<?= strtolower($this->request->getParam('controller')) ?>';
        const actionName = '<?= strtolower($this->request->getParam('action')) ?>';
        const csrfToken = '<?= $_Token ?>';

        const ptrn = {
            isEmail: /^[a-z]+[a-z0-9._]+@[a-z]+\.[a-z.]{2,7}$/i,
            isNumber: /^[0-9]$/,
            isInteger: /^[\s\d]$/,
            isFloat: /^[0-9]?\d+(\.\d+)?$/,
            isVersion: /^(?:(\d+)\.)?(?:(\d+)\.)?(\*|\d+)$/,
            isPassword: /^[A-Za-z0-9@#$%^&*()!_-]{4,32}$/,
            isParagraph: /^[^()]{40,255}$/,
            isEmpty: /^[^()]{3,255}$/,
            isSelectEmpty: /^[^()]{1,255}$/,
            isZipcode: /^\+[0-9]{1,4}$/,
            isPhone: /^[\s\d]{9,15}$/,
            setNumber: /^[^\d|\-+|\.+]$/
        };

        const errorMsg = {
            isEmail: '<?= __('is-email-msg') ?>',
            isNumber: '<?= __('is-number-msg') ?>',
            isInteger: '<?= __('is-integer-msg') ?>',
            isFloat: '<?= __('is-flaot-msg') ?>',
            isVersion: '<?= __('is-version-msg') ?>',
            isPassword: '<?= __('is-password-msg') ?>',
            isParagraph: '<?= __('is-paragraph-msg') ?>',
            isEmpty: '<?= __('is-empty-msg') ?>',
            isSelectEmpty: '<?= __('is-selected-empty-msg') ?>',
            isPhone: '<?= __('is-phone-msg') ?>',
            setNumber: '<?= __('is-number-msg') ?>'
        };

        function setError(elm, msg) {
            const field = $(elm);
            const target = field.attr('type') === 'checkbox' ? field.closest('label').parent() : field.parent();
            if (!$('.error-message', target).length) {
                target.append('<div class="error-message"></div>');
            }
            $('.error-message', target).text(msg || '').show();
        }

        function getErrors(obj, formName) {
            const form = formName && (formName[0] === '#' || formName[0] === '.') ? formName : '#' + formName;
            $(form + ' .error-message').text('');
            Object.keys(obj || {}).forEach(function(prop) {
                if (typeof obj[prop] !== 'object') {
                    return;
                }
                const messages = Object.keys(obj[prop]).map(function(key) { return obj[prop][key]; });
                const elm = $(form + ' [name="' + prop + '"]');
                if (elm.length) {
                    setError(elm[0], messages[messages.length - 1]);
                }
            });
        }

        function closePNote() {
            $('#PNote').removeClass('showPNote');
            setTimeout(function() {
                $('#PNote').removeClass('default redBg greenBg yellowBg blackBg grayBg error success warning');
            }, 500);
        }

        let showPNoteTm = null;
        function showPNote(title, msg, type, isSticky, delay) {
            const color = type === 'error' ? 'redBg' : (type === 'success' ? 'greenBg' : (type || 'default'));
            $('#PNote').removeClass('default redBg greenBg yellowBg blackBg grayBg error success warning');
            $('#PNote').html(
                '<div><button type="button" class="pnote-close" onclick="closePNote()"><i class="bi bi-x-lg"></i></button>' +
                '<span><h3>' + (title || '<?= __('system_message') ?>') + '</h3>' +
                '<i class="bi bi-info-circle"></i> ' + (msg || '') + '</span></div>'
            );
            setTimeout(function() { $('#PNote').addClass('showPNote ' + color); }, 50);
            if (!isSticky) {
                clearTimeout(showPNoteTm);
                showPNoteTm = setTimeout(closePNote, delay || 5000);
            }
        }

        function setCvrBtn(target, loading, icon) {
            if (!target) {
                return;
            }
            const selector = target[0] === '#' || target[0] === '.' ? target : '#' + target;
            const btn = $(selector);
            if (!btn.length) {
                return;
            }
            let span = btn.find('span').first();
            if (!span.length) {
                btn.prepend('<span></span>');
                span = btn.find('span').first();
            }
            if (loading) {
                span.html('<i class="bi bi-arrow-clockwise spinAnim"></i>');
                btn.attr('disabled', true).css('pointer-events', 'none');
            } else {
                span.html(icon ? '<i class="bi bi-' + icon + '"></i>' : '');
                btn.attr('disabled', false).css('pointer-events', 'all');
            }
        }

        function doClick(tar, delay) {
            if (!tar) {
                return;
            }
            const selector = tar[0] === '#' || tar[0] === '.' || tar[0] === '[' ? tar : '#' + tar;
            setTimeout(function() { $(selector).trigger('click'); }, delay || 1);
        }

        function openModal(tar) {
            const modal = document.querySelector(tar);
            if (modal && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        }

        function closeModal(tar) {
            const modal = document.querySelector(tar);
            if (modal && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modal).hide();
            }
        }

        function dtSetter(tar, val) {
            const defines = {
                bool: {0: '❌', 1: '✅'},
                bool2: {
                    0: '<i class="bi bi-x-circle text-danger" title="<?= __('disabled') ?>"></i>',
                    1: '<i class="bi bi-check-circle text-success" title="<?= __('enabled') ?>"></i>',
                    2: '<i class="bi bi-check text-primary" title="<?= __('enabled') ?>"></i>'
                },
                bool3: {
                    0: '<span class="badge bg-secondary"><?= __('Inactive') ?></span>',
                    1: '<span class="badge bg-success"><?= __('Active') ?></span>'
                },
                roles: <?= json_encode($this->Do->lcl($this->Do->get('all_roles') ?? []), JSON_UNESCAPED_UNICODE) ?>,
                actionsName: <?= json_encode($this->Do->lcl($this->Do->get('actionsName') ?? []), JSON_UNESCAPED_UNICODE) ?>,
                stats: <?= json_encode($this->Do->lcl($this->Do->get('stats') ?? []), JSON_UNESCAPED_UNICODE) ?>,
                ArticlesCategories: <?= json_encode($this->Do->lcl($this->Do->get('ArticlesCategories') ?? []), JSON_UNESCAPED_UNICODE) ?>,
                AdminRoles: <?= json_encode($this->Do->lcl($this->Do->get('all_roles') ?? []), JSON_UNESCAPED_UNICODE) ?>,
                langs: <?= json_encode($this->Do->lcl($this->Do->get('langs') ?? []), JSON_UNESCAPED_UNICODE) ?>,
                langsPrefix: <?= json_encode($this->Do->get('langs') ?? [], JSON_UNESCAPED_UNICODE) ?>
            };
            if (val === 'list') {
                return defines[tar] || {};
            }
            return defines[tar] && defines[tar][val] !== undefined ? defines[tar][val] : val;
        }

        function defaultRec() {
            return {
                search: {},
                msgs: {},
                content: {inc: 0, success: 0, from: 0, to: 100},
                user: {
                    id: null,
                    user_fullname: '',
                    email: '',
                    password: '',
                    user_role: '',
                    user_whatsapp: '',
                    user_domains: '',
                    user_token: '',
                    user_remote_token: '',
                    user_configs: {mobile: '', address: '', adrs: '', info: '', logo: '', whatsapp_message: '', caption: '', width: '', height: '', mime_type: '', theme: '', win_music: ''},
                    user_settings: {character: '', icons_pack_memory: '', theme_maze: ''},
                    tmplts: [],
                    whatsapps: [],
                    stat_lastlogin: '',
                    stat_created: '',
                    stat_logins: '',
                    stat_ip: '',
                    rec_state: 0
                },
                article: {id: null, language_id: '', category_id: '', article_title: '', article_body: '', article_photo: '', seo_keywords: '', seo_desc: ''},
                category: {id: null, parent_id: null, parent_name: '', category_name: '', language_id: '', category_priority: '', category_configs: {icon: ''}},
                company: {id: null, category_id: '', tmplt_id: '', company_name: '', company_shortdesc: '', company_desc: '', company_logo: '', company_mobile: '', company_phone: '', company_email: '', company_country: '', company_city: '', company_address: '', company_configs: {}, rec_state: 1},
                worker: {id: null, category_id: '', tmplt_id: '', worker_name: '', worker_shortdesc: '', worker_cv: {personal_summary: '', skills: [], work_experience: [], education: [], certifications: [], languages: [], projects: ''}, worker_photo: '', worker_mobile: '', worker_email: '', worker_country: '', worker_city: '', worker_address: '', worker_configs: {}, rec_state: 1},
                config: {id: null, config_key: '', config_value: ''},
                log: {id: null, user: {user_fullname: ''}, log_url: ['', '', '', '', '', '', '', ''], log_changes: [[]], stat_created: '', rec_state: 0},
                tmplt: {id: null, tmplt_name: '', tmplt_code: '', tmplt_photo: '', stat_created: '', rec_state: 1},
                offer: {id: null, user_id: '', category_id: '', offer_title: '', offer_desc: '', offer_photos: [], offer_videos: '', offer_price: '', offer_currency: '1', offer_configs: {specs: [], features: []}, rec_state: 1},
                demand: {id: null, user_id: '', category_id: '', demand_title: '', demand_desc: '', demand_photos: [], demand_videos: '', demand_price: '', demand_currency: '1', demand_configs: {specs: [], features: []}, rec_state: 1},
                whatsapp: {id: null, whatsapp_number: '', whatsapp_apikey: '', tmplts_ids: ''}
            };
        }

        function parseCvSection(val) {
            if (Array.isArray(val)) return val;
            if (typeof val === 'string') {
                try {
                    const parsed = JSON.parse(val);
                    if (Array.isArray(parsed)) return parsed;
                } catch (e) {}
            }
            return [];
        }

        function mergeRecDefaults(rec) {
            const defaults = defaultRec();
            const rawWorkerCv = ((rec || {}).worker || {}).worker_cv;
            let parsedWorkerCv = typeof rawWorkerCv === 'string' ? {} : (rawWorkerCv || {});
            if (typeof rawWorkerCv === 'string') {
                try { parsedWorkerCv = JSON.parse(rawWorkerCv) || {}; } catch(e) {}
            }
            parsedWorkerCv = Object.assign({}, defaults.worker.worker_cv, parsedWorkerCv, {
                skills: parseCvSection(parsedWorkerCv.skills),
                work_experience: parseCvSection(parsedWorkerCv.work_experience),
                education: parseCvSection(parsedWorkerCv.education),
                certifications: parseCvSection(parsedWorkerCv.certifications),
                languages: parseCvSection(parsedWorkerCv.languages),
                personal_summary: parsedWorkerCv.personal_summary || '',
                projects: parsedWorkerCv.projects || ''
            });

            return Object.assign(defaults, rec || {}, {
                search: Object.assign(defaults.search, (rec || {}).search || {}),
                msgs: Object.assign(defaults.msgs, (rec || {}).msgs || {}),
                content: Object.assign(defaults.content, (rec || {}).content || {}),
                user: Object.assign(defaults.user, (rec || {}).user || {}, {
                    user_configs: Object.assign(defaults.user.user_configs, ((rec || {}).user || {}).user_configs || {}),
                    user_settings: Object.assign(defaults.user.user_settings, ((rec || {}).user || {}).user_settings || {}),
                    tmplts: (((rec || {}).user || {}).tmplts) || defaults.user.tmplts,
                    whatsapps: (((rec || {}).user || {}).whatsapps) || defaults.user.whatsapps
                }),
                article: Object.assign(defaults.article, (rec || {}).article || {}),
                category: Object.assign(defaults.category, (rec || {}).category || {}, {
                    category_configs: Object.assign(defaults.category.category_configs, ((rec || {}).category || {}).category_configs || {})
                }),
                company: Object.assign(defaults.company, (rec || {}).company || {}, {
                    company_configs: Object.assign(defaults.company.company_configs, ((rec || {}).company || {}).company_configs || {})
                }),
                worker: Object.assign(defaults.worker, (rec || {}).worker || {}, {
                    worker_configs: Object.assign(defaults.worker.worker_configs, ((rec || {}).worker || {}).worker_configs || {}),
                    worker_cv: parsedWorkerCv
                }),
                config: Object.assign(defaults.config, (rec || {}).config || {}),
                log: Object.assign(defaults.log, (rec || {}).log || {}, {
                    user: Object.assign(defaults.log.user, ((rec || {}).log || {}).user || {}),
                    log_url: (((rec || {}).log || {}).log_url) || defaults.log.log_url,
                    log_changes: (((rec || {}).log || {}).log_changes) || defaults.log.log_changes
                }),
                tmplt: Object.assign(defaults.tmplt, (rec || {}).tmplt || {}),
                offer: Object.assign(defaults.offer, (rec || {}).offer || {}),
                demand: Object.assign(defaults.demand, (rec || {}).demand || {}),
                whatsapp: Object.assign(defaults.whatsapp, (rec || {}).whatsapp || {})
            });
        }

        function normalizeEntity(tar, data) {
            const rec = {};
            rec[tar] = data || {};
            return mergeRecDefaults(rec)[tar] || data || {};
        }

        const adminVue = new Vue({
            el: '#adminApp',
            data: {
                app_folder: appFolder,
                path: appPath,
                currlang: currlang,
                currlangid: currlangid,
                dmn: window.location.origin,
                rec: mergeRecDefaults(window.rec),
                lists: window.lists || {},
                files: {user_photos: [], article_photo: [], config_photos: [], tmplt_photo: [], worker_photo: [], offer_photos: [], demand_photos: []},
                filesInfo: {user_photos: [], article_photo: [], config_photos: [], tmplt_photo: [], worker_photo: [], offer_photos: [], demand_photos: []},
                img: {tmp_name: ''},
                selected: window.selected || {},
                roles_badge: <?= json_encode($roles_badge ?? []) ?>,
                actionsClr: {add: 'success', edit: 'info', update: 'info', delete: 'danger', view: 'secondary', enable: 'success', disable: 'warning'},
                isAffiliationTab: false,
                isExpanded: {},
                search: Object.assign({
                    tar: '<?= $this->request->getQuery('tar') ?>',
                    from: '<?= $this->request->getQuery('from') ?>',
                    to: '<?= $this->request->getQuery('to') ?>',
                    key: '<?= $this->request->getQuery('key') ?>'
                }, window.search || {}),
                paging: {},
                sort: window.sort || {},
                selectAll: false,
                sidebarOpen: false,
                saving: false,
                loading: false,
                notifications: {total: 0},
                clrs: ['#7bb3eb', '#eba556', '#7c81e5', '#87e089', '#7a6f8d', '#ce4472', '#4c7494', '#b085b6']
            },
            mounted: function() {
                window.vm = this;
                this.$nextTick(function() {
                    document.querySelectorAll('.tempHide').forEach(function(el) {
                        el.classList.remove('tempHide');
                    });
                    if ('<?= $this->request->getQuery('msg') ? 1 : 0 ?>' === '1') {
                        showPNote('<?= __('note-message') ?>', '<?= h((string)$this->request->getQuery('msg')) ?>', 'yellowBg', false, 10000);
                    }
                });
                setInterval(function() {
                    $.ajax({url: appFolder + '/admin/configs/refresher', method: 'POST', headers: {'X-CSRF-Token': csrfToken}});
                }, 600000);
            },
            methods: {
                requestUrl: function(url) {
                    if (!url) {
                        return appFolder + '/';
                    }
                    return url.indexOf('http') === 0 || url.indexOf(appFolder) === 0 ? url : appFolder + url;
                },
                doRequest: function(url, obj, method) {
                    return $.ajax({
                        url: this.requestUrl(url),
                        method: method || 'GET',
                        data: obj ? JSON.stringify(obj) : null,
                        dataType: 'json',
                        contentType: 'application/json',
                        headers: {'X-CSRF-Token': csrfToken, '_Token': csrfToken, 'Accept': 'application/json'}
                    });
                },
                doGet: function(url, type, tar, preloader, obj) {
                    const vm = this;
                    type = type || 'list';
                    tar = tar || ctrlName;
                    preloader = preloader === undefined ? '#main_preloader' : preloader;
                    if (preloader) {
                        setCvrBtn(preloader, 1);
                    }
                    if (type === 'list') {
                        if (!obj) {
                            obj = {search: vm.rec.search || {}};
                        }
                        const searchObj = obj.search || vm.rec.search || {};
                        if (searchObj.col && url.indexOf('col=') === -1) {
                            url += (url.indexOf('?') === -1 ? '?' : '&') + 'col=' + encodeURIComponent(searchObj.col);
                        }
                        if (searchObj.direction && url.indexOf('direction=') === -1) {
                            url += (url.indexOf('?') === -1 ? '?' : '&') + 'direction=' + encodeURIComponent(searchObj.direction);
                        }
                    }
                    return this.doRequest(url, obj || null, 'POST').done(function(res) {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                            return;
                        }
                        if (res.msg) {
                            showPNote('<?= __('note-message') ?>', res.msg, res.status === 'SUCCESS' ? 'greenBg' : 'redBg');
                        }
                        if (res.click) {
                            doClick(res.click);
                        }
                        if (type === 'reload') {
                            location.reload();
                            return;
                        }
                        if (type === 'list') {
                            vm.$set(vm.lists, tar, res.data || []);
                            if (res.paging) {
                                vm.setPaging(res.paging);
                            }
                        } else {
                            vm.$set(vm.rec, tar, normalizeEntity(tar, res.data));
                        }
                    }).fail(function(xhr) {
                        const response = xhr.responseJSON || {};
                        showPNote('<?= __('note-message') ?>', response.msg || '<?= __('save-fail') ?>', 'redBg');
                    }).always(function() {
                        if (preloader) {
                            setCvrBtn(preloader, 0);
                        }
                    });
                },
                doGetDelay: function(url, type, tar, preloader, delay) {
                    clearTimeout(this.doGetTimer);
                    this.doGetTimer = setTimeout(() => this.doGet(url, type, tar, preloader), delay || 500);
                },
                doSave: function(originalObj, tar, ctrl, btn, preloader, params) {
                    const vm = this;
                    let obj = JSON.parse(JSON.stringify(originalObj || {}));
                    tar = tar || 'content';
                    ctrl = ctrl || ctrlName;
                    params = params || '';
                    obj.id = obj.id || -1;
                    const method = obj.id > -1 ? 'PUT' : 'POST';

                    if (tar === 'worker' && obj.worker_cv && typeof obj.worker_cv === 'object') {
                        const subArrSecs = ['skills', 'work_experience', 'education', 'certifications', 'languages'];
                        subArrSecs.forEach(function(sec) {
                            if (Array.isArray(obj.worker_cv[sec])) {
                                obj.worker_cv[sec] = JSON.stringify(obj.worker_cv[sec]);
                            }
                        });
                    }

                    getErrors({}, '#' + tar + '_form');
                    if (preloader) {
                        setCvrBtn(preloader, 1);
                    }
                    return this.doRequest('/admin/' + ctrl + '/save/' + obj.id + params, obj, method).done(function(res) {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                            return;
                        }
                        if (res.status === 'SUCCESS') {
                            showPNote('<?= __('sys-msg') ?>', res.msg || '<?= __('save-success') ?>', 'greenBg');
                            vm.$set(vm.rec, tar, normalizeEntity(tar, res.data));
                            if (btn) {
                                doClick(btn);
                            }
                        } else {
                            showPNote('<?= __('sys-msg') ?>', res.msg || '<?= __('save-fail') ?>', 'redBg');
                            getErrors(res.data || {}, '#' + tar + '_form');
                        }
                    }).always(function() {
                        if (preloader) {
                            setCvrBtn(preloader, 0);
                        }
                    });
                },
                multiHandle: function(url, tar) {
                    tar = tar || this.selected;
                    const ids = Object.keys(tar).filter(function(k) { return tar[k] !== false; });
                    if (!ids.length) {
                        return showPNote('<?= __('note-message') ?>', '<?= __('is-selected-empty-msg') ?>', 'redBg');
                    }
                    let msg = '<?= __('delete_selected_records') ?>';
                    if (url.indexOf('enable/1') > -1) {
                        msg = '<?= __('enable_selected_records') ?>';
                    }
                    if (url.indexOf('enable/0') > -1) {
                        msg = '<?= __('disable_selected_records') ?>';
                    }
                    if (!confirm(msg)) {
                        return;
                    }
                    const vm = this;
                    this.doRequest(url + '/' + ids.join(), ids, 'DELETE').done(function(res) {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                            return;
                        }
                        if (res.status === 'SUCCESS') {
                            vm.selected = {};
                            showPNote('<?= __('note-message') ?>', res.msg || '<?= __('multi-handling-success') ?>', 'greenBg');
                            setTimeout(function() {
                                vm.doGet('/admin/' + ctrlName + '/index?list=1', 'list', ctrlName);
                            }, 500);
                        } else {
                            showPNote('<?= __('note-message') ?>', res.msg || '<?= __('multi-handling-fail') ?>', 'redBg');
                        }
                    });
                },
                doDelete: function(url, doUpdate) {
                    if (!confirm('<?= __('delete_confirm') ?>')) {
                        return;
                    }
                    this.doRequest(url, {id: url}, 'DELETE').done(function(res) {
                        if (res.redirect) {
                            window.location.href = res.redirect;
                        } else if (res.status === 'SUCCESS' && doUpdate) {
                            doClick(doUpdate);
                        }
                    });
                },
                delImage: function(url, image, doUpdate) {
                    if (!confirm('<?= __('do_you_want_to_delete_image') ?>')) {
                        return;
                    }
                    this.doRequest(url, image, 'DELETE').done(function(res) {
                        if (res.status === 'SUCCESS') {
                            if (doUpdate) {
                                doClick(doUpdate);
                            }
                            showPNote('<?= __('note-message') ?>', '<?= __('delete-image-success') ?>', 'greenBg');
                        } else {
                            showPNote('<?= __('note-message') ?>', '<?= __('delete-image-fail') ?>', 'redBg');
                        }
                    });
                },
                doFilter: function() {
                    const params = new URLSearchParams();
                    Object.keys(this.search).forEach(key => {
                        if (this.search[key]) {
                            params.append(key, this.search[key]);
                        }
                    });
                    this.goTo('/admin/' + ctrlName + '/' + actionName + '?' + params.toString());
                },
                doSearch: function(isPager) {
                    const vm = this;
                    return this.doRequest('/admin/' + ctrlName + '/index?list=1', {search: this.rec.search || {}}, 'POST').done(function(res) {
                        if (res.status === 'SUCCESS') {
                            vm.$set(vm.lists, ctrlName, res.data || []);
                            if (res.paging) {
                                vm.setPaging(res.paging);
                            }
                            if (!isPager) {
                                showPNote('<?= __('note-message') ?>', '<?= __('search-success') ?>', 'greenBg');
                            }
                        } else {
                            showPNote('<?= __('note-message') ?>', res.msg || '<?= __('search-fail') ?>', 'redBg');
                        }
                    });
                },
                goTo: function(path, ext) {
                    if (ext === 'param') {
                        window.location.href = window.location.pathname + path;
                    } else if (ext) {
                        window.open(this.dmn + this.app_folder + path);
                    } else {
                        window.location.href = this.dmn + this.app_folder + path;
                    }
                },
                setPaging: function(paging) {
                    const groups = Object.keys(paging || {}).filter(key => paging[key] && typeof paging[key] === 'object');
                    const first = groups.length ? paging[groups[0]] : {};
                    this.paging = Object.assign({}, paging || {}, first || {});
                },
                goPage: function(page) {
                    if (!page || page < 1 || (this.paging.pageCount && page > this.paging.pageCount)) {
                        return;
                    }
                    const search = Object.assign({}, this.rec.search || {}, {page: page});
                    this.doGet('/admin/' + ctrlName + '/index?list=1&page=' + page, 'list', ctrlName, null, {search: search});
                },
                showMenu: function(tar) {
                    this.sidebarOpen = tar === 'hide' ? false : !this.sidebarOpen;
                    document.body.classList.toggle('nav-sm', this.sidebarOpen);
                },
                chkAll: function(tar, val) {
                    const vm = this;
                    vm.selected = {};
                    $(tar + ' input').each(function() {
                        $(this).prop('checked', val);
                        if (val) {
                            vm.$set(vm.selected, $(this).val(), true);
                        }
                    });
                },
                newEntity: function(tar) {
                    const defaults = defaultRec();
                    this.$set(this.rec, tar, defaults[tar] || {});
                    this.files = {user_photos: [], article_photo: [], config_photos: [], tmplt_photo: [], worker_photo: [], offer_photos: [], demand_photos: []};
                    this.filesInfo = {user_photos: [], article_photo: [], config_photos: [], tmplt_photo: [], worker_photo: [], offer_photos: [], demand_photos: []};
                },
                applyMessage: function(msg, tar) {
                    try {
                        this.$set(this.rec.msgs, tar, JSON.parse(msg));
                    } catch (e) {
                        this.$set(this.rec.msgs, tar, msg);
                    }
                },
                removeFilter: function(tar, key, ind) {
                    if (!this.rec.search) {
                        this.$set(this.rec, 'search', {});
                    }
                    if (Array.isArray(this.rec.search[key])) {
                        ind === undefined ? this.$set(this.rec.search, key, []) : this.rec.search[key].splice(ind, 1);
                    } else if (this.rec.search[tar] && typeof this.rec.search[tar] === 'object' && key !== undefined) {
                        this.$set(this.rec.search[tar], key, false);
                    } else {
                        this.$set(this.rec.search, key || tar, '');
                    }
                    this.doSearch();
                },
                getPercentage: function(items, value) {
                    const list = Array.isArray(items) ? items : Object.values(items || {});
                    const total = list.reduce(function(sum, item) {
                        return sum + (parseFloat(item.total_values || item.value || item) || 0);
                    }, 0);
                    return total ? Math.round(((parseFloat(value) || 0) / total) * 100) : 0;
                },
                formatter: function(value) {
                    return '$' + String(value || 0).replace('.', '').replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' USD';
                },
                decodeHtml: function(value) {
                    const textarea = document.createElement('textarea');
                    textarea.innerHTML = value || '';
                    return textarea.value;
                },
                sanitizeHtml: function(value) {
                    const html = this.decodeHtml(value);
                    if (!window.DOMPurify) {
                        return html;
                    }
                    const clean = DOMPurify.sanitize(html, {
                        ADD_TAGS: ['style'],
                        ADD_ATTR: ['style', 'class', 'id'],
                        FORBID_TAGS: ['script', 'iframe', 'object', 'embed'],
                        FORBID_ATTR: ['onerror', 'onload', 'onclick', 'onmouseover', 'onfocus', 'oninput', 'onchange', 'onsubmit'],
                        FORCE_BODY: true   
                    });
                    return clean;
                },
                toImage: function(tar) {
                    const target = document.querySelector(tar);
                    if (!target || !window.html2canvas) {
                        return;
                    }
                    html2canvas(target).then(function(canvas) {
                        $('#imgHolder').html('<img src="' + canvas.toDataURL('image/png') + '">');
                        $('#imgHolder').attr('style', 'opacity:1; visibility:visible;');
                    });
                },
                getPhoto: function(fileToUpload, photo, folder, noimg) {
                    noimg = noimg || 'no-image.png';
                    if (fileToUpload === 'camera') {
                        return photo;
                    }
                    if (fileToUpload) {
                        return fileToUpload;
                    }
                    return photo && photo.length > 3 ? appFolder + '/img/' + folder + '_photos/thumb/' + photo : appFolder + '/img/' + noimg;
                },
                copyToClipBoard: function(text) {
                    navigator.clipboard.writeText(text).then(function() {
                        showPNote('<?= __('note-message') ?>', '<?= __('link_copied') ?>', 'greenBg');
                    });
                },
                toggleFullscreen: function() {
                    if (document.fullscreenElement) {
                        document.exitFullscreen();
                        return;
                    }
                    document.documentElement.requestFullscreen();
                },
                DtSetter: dtSetter,
                doClick: doClick,
                openModal: openModal,
                closeModal: closeModal,
                empty: function(v) {
                    if (!v && v !== 0) {
                        return true;
                    }
                    return typeof v === 'object' ? !Object.keys(v).filter(k => v[k] !== false).length : false;
                },
                pager: function(total, curr) {
                    const arr = [];
                    for (let i = Math.max(1, curr - 2); i <= Math.min(total, curr + 2); i++) {
                        arr.push(i);
                    }
                    return arr;
                },
                dashNumber: function(key) {
                    const dashboard = this.rec.dashboard || {};
                    const stats = dashboard.stats || {};
                    const numbers = stats.numbers || {};
                    return numbers[key] || 0;
                },
                hideImageHolder: function(e) {
                    e.currentTarget.setAttribute('style', 'opacity:0; visibility:hidden;');
                }
            },
            directives: {
                init: {
                    inserted: function(el, binding, vnode) {
                        const body = typeof binding.value === 'string' ? binding.value : binding.expression;
                        Function('with(this){' + body + '}').call(vnode.context);
                    }
                },
                fileModel: {
                    inserted: function(el, binding, vnode) {
                        el.addEventListener('change', function(event) {
                            const files = Array.from(event.target.files || []);
                            const vm = vnode.context;
                            const name = el.getAttribute('name') || binding.expression.split('.').pop();
                            vm.$set(vm.files, name, files);
                            vm.$set(vm.filesInfo, name, []);
                            files.forEach(function(file) {
                                const reader = new FileReader();
                                reader.onload = function(loadEvent) {
                                    vm.filesInfo[name].push({
                                        name: file.name,
                                        size: file.size,
                                        type: file.type,
                                        tmp_name: loadEvent.target.result
                                    });
                                };
                                reader.readAsDataURL(file);
                            });
                        });
                    }
                },
                removeTempHide: {
                    inserted: function(el) {
                        el.classList.remove('tempHide');
                    }
                },
                setRequired: {
                    inserted: function(el, binding) {
                        if (binding.value === 'msg') {
                            el.innerHTML = '<i class="bi bi-asterisk text-danger"></i> <?= __('red_star_required_fields') ?>';
                            return;
                        }
                        el.insertAdjacentHTML('beforeend', ' <i class="bi bi-asterisk text-danger"></i>');
                    }
                },
                onlyNumbers: {
                    inserted: function(el) {
                        el.addEventListener('keypress', function(e) {
                            if (e.which !== 8 && e.which !== 13 && e.which !== 0 && (e.which < 48 || e.which > 57)) {
                                setError(el, '<?= __('only_numbers') ?>');
                                e.preventDefault();
                            }
                        });
                    }
                },
                datePicker: {
                    inserted: function(el, binding, vnode) {
                        el.addEventListener('change', function() {
                            vnode.context.doFilter();
                        });
                    }
                }
            }
        });

        Object.assign(window, {
            vm: adminVue,
            rec: adminVue.rec,
            lists: adminVue.lists,
            selected: adminVue.selected,
            search: adminVue.search,
            sort: adminVue.sort,
            doRequest: adminVue.doRequest.bind(adminVue),
            doGet: adminVue.doGet.bind(adminVue),
            doGetDelay: adminVue.doGetDelay.bind(adminVue),
            doSave: adminVue.doSave.bind(adminVue),
            doDelete: adminVue.doDelete.bind(adminVue),
            delImage: adminVue.delImage.bind(adminVue),
            multiHandle: adminVue.multiHandle.bind(adminVue),
            doSearch: adminVue.doSearch.bind(adminVue),
            showMenu: adminVue.showMenu.bind(adminVue),
            openModal,
            closeModal,
            showPNote,
            closePNote,
            DtSetter: dtSetter,
            _setError: setError,
            _getErrors: getErrors,
            _setCvrBtn: setCvrBtn
        });

        (window.__adminQueuedCalls || []).forEach(function(call) {
            if (typeof window[call.name] === 'function') {
                window[call.name].apply(window, call.args);
            }
        });
        window.__adminQueuedCalls = [];
    </script>
</body>
</html>
