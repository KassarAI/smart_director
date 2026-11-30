/**
 * Business card rendering shared by the template gallery, the dashboard card
 * builder and the public card page.
 *
 * Needs DOMPurify (purify.min.js) and qrcode (qrcode.js); html2canvas is only
 * needed for VCard.saveImage(). The dashboard builder is exposed as a Vue
 * mixin (window.vcardBuilderMixin) and reads its data from #userCardData.
 */
(function (w) {
    'use strict';

    // card field -> id of the element a template uses for it
    var FIELDS = {
        name: 'vcard_name',
        role: 'vcard_role',
        company: 'vcard_company',
        phone: 'vcard_phone',
        email: 'vcard_email',
        website: 'vcard_website',
        location: 'vcard_location',
        bio: 'vcard_bio'
    };

    var codeCache = {};

    function base() {
        return (w.appBaseUrl || '').replace(/\/$/, '');
    }

    function sanitize(code) {
        return w.DOMPurify.sanitize(String(code || ''), {
            ADD_TAGS: ['style'],
            ADD_ATTR: ['style', 'class', 'id'],
            FORBID_TAGS: ['script', 'iframe', 'object', 'embed', 'form'],
            FORCE_BODY: true
        });
    }

    /** Placeholder logo: the person's initials in a neutral badge. */
    function initialsLogo(name) {
        var parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        var text = ((parts[0] || '?').charAt(0) + (parts.length > 1 ? parts[parts.length - 1].charAt(0) : '')).toUpperCase();
        text = text.replace(/[<>&"']/g, '');
        var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">' +
            '<circle cx="100" cy="100" r="96" fill="#eef1f5" stroke="#cfd6df" stroke-width="4"/>' +
            '<text x="100" y="104" font-family="Arial,Helvetica,sans-serif" font-size="78" font-weight="700" fill="#2b3442" text-anchor="middle" dominant-baseline="middle">' + text + '</text>' +
            '</svg>';
        return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
    }

    function qr(text) {
        var code = w.qrcode(0, 'M');
        code.addData(String(text || w.location.origin + base() + '/'));
        code.make();
        return code.createDataURL(8, 0);
    }

    /** Write card data into an already mounted template (or a detached fragment). */
    function fill(root, data) {
        data = data || {};
        Object.keys(FIELDS).forEach(function (key) {
            var el = root.querySelector('#' + FIELDS[key]);
            if (!el) {
                return;
            }
            var value = String(data[key] == null ? '' : data[key]).trim();
            var icon = el.firstElementChild; // contact rows keep their leading icon/label
            Array.prototype.slice.call(el.childNodes).forEach(function (node) {
                if (node !== icon) {
                    el.removeChild(node);
                }
            });
            el.appendChild(document.createTextNode((icon ? ' ' : '') + value));
            el.style.display = value ? '' : 'none';
        });

        var logo = root.querySelector('#vcard_logo');
        if (logo) {
            logo.src = data.logoUrl || initialsLogo(data.name);
            logo.alt = String(data.company || data.name || 'Logo');
        }

        var qrImg = root.querySelector('#vcard_qr');
        if (qrImg) {
            var url = String(data.url || w.location.origin + base() + '/');
            if (qrImg.getAttribute('data-qr') !== url) {
                qrImg.src = qr(url);
                qrImg.setAttribute('data-qr', url);
            }
            qrImg.alt = 'QR';
        }
    }

    /** Mount a template's code into `container` and fill it with `data`. */
    function render(container, code, data) {
        var tpl = document.createElement('template'); // inert: sample images are never requested
        tpl.innerHTML = sanitize(code);
        ['#vcard_logo', '#vcard_qr'].forEach(function (sel) {
            var img = tpl.content.querySelector(sel);
            if (img) {
                img.removeAttribute('src');
            }
        });
        fill(tpl.content, data);
        container.innerHTML = '';
        container.appendChild(tpl.content);
    }

    /** Load a template ({id, tmplt_name, tmplt_code, ...}); cached per page. */
    function fetchTemplate(id) {
        if (codeCache[id]) {
            return Promise.resolve(codeCache[id]);
        }
        return fetch(base() + '/tmplts/index?id=' + encodeURIComponent(id), { headers: { Accept: 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res || res.status !== 'SUCCESS') {
                    throw new Error((res && res.msg) || 'Template not found');
                }
                codeCache[id] = res.data;
                return res.data;
            });
    }

    function download(filename, blob) {
        var a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(function () { URL.revokeObjectURL(a.href); }, 2000);
    }

    function slug(text) {
        return String(text || 'business-card').toLowerCase().replace(/[^a-z0-9\u00c0-\uffff]+/g, '-').replace(/^-+|-+$/g, '') || 'business-card';
    }

    function vcf(data) {
        var esc = function (v) {
            return String(v == null ? '' : v).replace(/\\/g, '\\\\').replace(/\r?\n/g, '\\n').replace(/([,;])/g, '\\$1');
        };
        var name = String(data.name || '').trim();
        var parts = name.split(/\s+/);
        var last = parts.length > 1 ? parts.pop() : '';
        var lines = ['BEGIN:VCARD', 'VERSION:3.0', 'N:' + esc(last) + ';' + esc(parts.join(' ')) + ';;;', 'FN:' + esc(name)];
        if (data.company) { lines.push('ORG:' + esc(data.company)); }
        if (data.role) { lines.push('TITLE:' + esc(data.role)); }
        if (data.phone) { lines.push('TEL;TYPE=CELL:' + esc(data.phone)); }
        if (data.email) { lines.push('EMAIL;TYPE=INTERNET:' + esc(data.email)); }
        if (data.website) { lines.push('URL:' + esc(/^https?:\/\//i.test(data.website) ? data.website : 'https://' + data.website)); }
        if (data.location) { lines.push('ADR;TYPE=WORK:;;' + esc(data.location) + ';;;;'); }
        if (data.bio) { lines.push('NOTE:' + esc(data.bio)); }
        lines.push('END:VCARD');
        return lines.join('\r\n') + '\r\n';
    }

    function downloadVcf(data) {
        download(slug(data.name) + '.vcf', new Blob([vcf(data)], { type: 'text/vcard;charset=utf-8' }));
    }

    /**
     * Save the rendered card inside `container` as a PNG.
     * `onclone(doc)` may adjust the copy that is photographed (never the visible page).
     */
    function saveImage(container, filename, onclone) {
        var target = container.querySelector('.card-section > *') || container.querySelector('.vcard') || container;
        return w.html2canvas(target, { scale: 3, backgroundColor: null, useCORS: true, logging: false, onclone: onclone }).then(function (canvas) {
            return new Promise(function (resolve) {
                canvas.toBlob(function (blob) {
                    download(filename || 'business-card.png', blob);
                    resolve();
                }, 'image/png');
            });
        });
    }

    function copy(text) {
        if (navigator.clipboard && w.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise(function (resolve, reject) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.cssText = 'position:fixed;top:-1000px;opacity:0';
            document.body.appendChild(ta);
            ta.select();
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
            document.body.removeChild(ta);
            ok ? resolve() : reject(new Error('copy failed'));
        });
    }

    /** Native share sheet where there is one, otherwise copy the link. Resolves 'shared' | 'copied'. */
    function share(url, title) {
        if (navigator.share) {
            return navigator.share({ title: title || document.title, url: url }).then(function () { return 'shared'; });
        }
        return copy(url).then(function () { return 'copied'; });
    }

    /** Count a share / save / download for a template (fire and forget). */
    function stat(id, type) {
        if (!id) {
            return;
        }
        try {
            fetch(base() + '/tmplts/stat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ id: id, type: type }),
                keepalive: true
            }).catch(function () {});
        } catch (e) { /* counting must never break the action */ }
    }

    function notify(msg, color) {
        if (typeof w._opAlert === 'function') {
            w._opAlert(msg, color || 'success');
        }
    }

    w.VCard = {
        render: render,
        fill: fill,
        qr: qr,
        fetchTemplate: fetchTemplate,
        vcf: vcf,
        downloadVcf: downloadVcf,
        saveImage: saveImage,
        copy: copy,
        share: share,
        stat: stat,
        slug: slug,
        notify: notify,
        PENDING_KEY: 'b2b_pending_tmplt'
    };

    /* ------------------------------------------------------------------
       Dashboard card builder (mixed into the #userDashboardApp Vue root)
    ------------------------------------------------------------------ */
    w.vcardBuilderMixin = {
        data: function () {
            var raw = {};
            var el = document.getElementById('userCardData');
            if (el) {
                try { raw = JSON.parse(el.textContent || '{}'); } catch (e) { raw = {}; }
            }
            var card = raw.card || {};
            var templates = raw.templates || [];
            var has = function (id) { return templates.some(function (t) { return t.id === id; }); };

            // a template picked in the gallery before signing in
            var pending = null;
            try {
                pending = parseInt(w.localStorage.getItem(w.VCard.PENDING_KEY), 10) || null;
                w.localStorage.removeItem(w.VCard.PENDING_KEY);
            } catch (e) { pending = null; }

            var savedId = has(raw.tmplt_id) ? raw.tmplt_id : null;
            var usePending = pending && has(pending) && pending !== savedId;

            return {
                cardForm: {
                    name: card.name || '',
                    role: card.role || '',
                    company: card.company || '',
                    phone: card.phone || '',
                    email: card.email || '',
                    website: card.website || '',
                    location: card.location || '',
                    bio: card.bio || ''
                },
                cardLogo: card.logo || '',
                cardLogoData: '',
                cardRemoveLogo: false,
                cardTmpltId: usePending ? pending : (savedId || (templates[0] ? templates[0].id : null)),
                cardSaved: !!card.saved && !!savedId,
                cardDirty: !!usePending,
                cardUrl: raw.card_url || '',
                cardLogoBase: raw.logo_base || '',
                cardPhotoBase: raw.photo_base || '',
                cardTemplates: templates,
                cardText: raw.i18n || {},
                cardPicker: false,
                cardPickerCategory: '',
                cardBusy: { save: false, image: false, load: false }
            };
        },
        computed: {
            cardTemplate: function () {
                var id = this.cardTmpltId;
                return this.cardTemplates.filter(function (t) { return t.id === id; })[0] || null;
            },
            cardCategories: function () {
                var seen = {};
                return this.cardTemplates
                    .map(function (t) { return t.category; })
                    .filter(function (c) { return c && !seen[c] && (seen[c] = true); });
            },
            cardPickerList: function () {
                var cat = this.cardPickerCategory;
                return cat ? this.cardTemplates.filter(function (t) { return t.category === cat; }) : this.cardTemplates;
            },
            cardLogoUrl: function () {
                if (this.cardLogoData) {
                    return this.cardLogoData;
                }
                return (this.cardLogo && !this.cardRemoveLogo) ? this.cardLogoBase + this.cardLogo : '';
            },
            cardPreviewData: function () {
                return Object.assign({}, this.cardForm, { logoUrl: this.cardLogoUrl, url: this.cardUrl });
            },
            cardIsLive: function () {
                return this.cardSaved && !this.cardDirty;
            }
        },
        watch: {
            cardPreviewData: function () {
                this.cardDirty = true;
                if (this.$refs.cardPreview && this.$refs.cardPreview.firstChild) {
                    w.VCard.fill(this.$refs.cardPreview, this.cardPreviewData);
                }
            },
            cardTmpltId: function () {
                this.cardDirty = true;
                this.loadCard();
            }
        },
        mounted: function () {
            if (this.$refs.cardPreview) {
                this.loadCard();
            }
        },
        methods: {
            loadCard: function () {
                var self = this;
                var id = self.cardTmpltId;
                if (!id || !self.$refs.cardPreview) {
                    return;
                }
                self.cardBusy.load = true;
                w.VCard.fetchTemplate(id).then(function (tmplt) {
                    if (id !== self.cardTmpltId) {
                        return; // a newer pick is already loading
                    }
                    w.VCard.render(self.$refs.cardPreview, tmplt.tmplt_code, self.cardPreviewData);
                }).catch(function () {
                    w.VCard.notify(self.cardText.loadFail, 'danger');
                }).then(function () {
                    self.cardBusy.load = false;
                });
            },
            pickCardTemplate: function (id) {
                this.cardTmpltId = id;
                this.cardPicker = false;
            },
            onCardLogo: function (event) {
                var self = this;
                var file = event.target.files && event.target.files[0];
                event.target.value = '';
                if (!file) {
                    return;
                }
                if (!/^image\/(png|jpeg|webp)$/.test(file.type) || file.size > 2 * 1024 * 1024) {
                    w.VCard.notify(self.cardText.logoInvalid, 'danger');
                    return;
                }
                var reader = new FileReader();
                reader.onload = function () {
                    self.cardLogoData = String(reader.result);
                    self.cardRemoveLogo = false;
                };
                reader.readAsDataURL(file);
            },
            removeCardLogo: function () {
                this.cardLogoData = '';
                this.cardRemoveLogo = true;
            },
            saveCard: function () {
                var self = this;
                if (self.cardBusy.save) {
                    return;
                }
                self.cardBusy.save = true;
                w.doRequest('users/dashboard', 'POST', {
                    type: 'card',
                    card: self.cardForm,
                    tmplt_id: self.cardTmpltId,
                    logo_data: self.cardLogoData,
                    remove_logo: self.cardRemoveLogo ? 1 : 0
                }).done(function (res) {
                    if (res && res.status === 'SUCCESS' && res.data) {
                        self.cardLogo = (res.data.card && res.data.card.logo) || '';
                        self.cardLogoData = '';
                        self.cardRemoveLogo = false;
                        self.cardUrl = res.data.card_url || self.cardUrl;
                        self.cardSaved = true;
                        self.$nextTick(function () { self.cardDirty = false; });
                    }
                }).always(function () {
                    self.cardBusy.save = false;
                });
            },
            downloadCardImage: function () {
                var self = this;
                if (self.cardBusy.image || !self.$refs.cardPreview.firstChild) {
                    return;
                }
                self.cardBusy.image = true;
                w.VCard.saveImage(self.$refs.cardPreview, w.VCard.slug(self.cardForm.name) + '.png').then(function () {
                    w.VCard.stat(self.cardTmpltId, 'save');
                }).catch(function () {
                    w.VCard.notify(self.cardText.imageFail, 'danger');
                }).then(function () {
                    self.cardBusy.image = false;
                });
            },
            downloadCardContact: function () {
                w.VCard.downloadVcf(this.cardForm);
                w.VCard.stat(this.cardTmpltId, 'download');
            },
            shareCard: function () {
                var self = this;
                w.VCard.share(self.cardUrl, self.cardForm.name).then(function (how) {
                    if (how === 'copied') {
                        w.VCard.notify(self.cardText.linkCopied);
                    }
                    w.VCard.stat(self.cardTmpltId, 'share');
                }).catch(function () { /* share sheet dismissed */ });
            },
            copyCardLink: function () {
                var self = this;
                w.VCard.copy(self.cardUrl).then(function () {
                    w.VCard.notify(self.cardText.linkCopied);
                }).catch(function () {
                    w.VCard.notify(self.cardText.copyFail, 'danger');
                });
            }
        }
    };
})(window);
