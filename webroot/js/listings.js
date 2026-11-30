/**
 * "My Offers" and "My Demands" tabs of the user dashboard.
 *
 * Exposed as a Vue mixin (window.listingsMixin) for the #userDashboardApp root and
 * reads its settings from #userListingsData. Both tabs share one list shape and one
 * form: the server columns only differ by prefix (offer_* / demand_*), so records are
 * mapped to prefix-free objects on the way in and back on the way out.
 *
 * Talks to OffersController / DemandsController through doRequest():
 *   POST {kind}?list=1&page=N   list of the user's own records
 *   POST {kind}/save            create / update, or {id, rec_state} to pause / publish
 *   POST {kind}/delete/{id}     delete with photos
 */
(function (w) {
    'use strict';

    var KINDS = { offers: 'offer', demands: 'demand' };
    var PHOTO_MAX_SIDE = 1600; // photos are scaled down in the browser before upload

    function emptyList() {
        return { items: [], page: 1, pageCount: 1, total: 0, loading: false, loaded: false };
    }

    function emptyForm() {
        return {
            id: null, title: '', desc: '', category_id: '', price: '', currency: '1', video: '',
            photos: [], newPhotos: [], specs: [], features: []
        };
    }

    /** Server record (offer_title, ...) to the prefix-free shape the templates use. */
    function fromServer(kind, row) {
        var f = KINDS[kind] + '_';
        var configs = row[f + 'configs'] || {};
        return {
            id: row.id,
            title: row[f + 'title'] || '',
            desc: row[f + 'desc'] || '',
            category_id: row.category_id == null ? '' : String(row.category_id),
            category: row.category ? row.category.category_name : '',
            price: row[f + 'price'] == null ? '' : String(row[f + 'price']),
            currency: row[f + 'currency'] == null ? '1' : String(row[f + 'currency']),
            video: row[f + 'videos'] || '',
            photos: (row[f + 'photos'] || []).slice(),
            specs: (configs.specs || []).map(function (s) { return { name: s.name, value: s.value }; }),
            features: (configs.features || []).slice(),
            active: String(row.rec_state) === '1',
            updated: String(row.stat_updated || row.stat_created || '').slice(0, 10)
        };
    }

    function toServer(kind, form) {
        var f = KINDS[kind] + '_';
        var payload = { category_id: form.category_id, img: form.newPhotos };
        if (form.id) {
            payload.id = form.id;
        }
        payload[f + 'title'] = form.title;
        payload[f + 'desc'] = form.desc;
        payload[f + 'price'] = form.price;
        payload[f + 'currency'] = form.currency;
        payload[f + 'videos'] = form.video;
        payload[f + 'photos'] = form.photos;
        payload[f + 'configs'] = { specs: form.specs, features: form.features };
        return payload;
    }

    /** Read an image file and scale it down; resolves with a JPEG data URL. */
    function readPhoto(file) {
        return new Promise(function (resolve, reject) {
            var reader = new FileReader();
            reader.onerror = reject;
            reader.onload = function () {
                var img = new Image();
                img.onerror = reject;
                img.onload = function () {
                    var scale = Math.min(1, PHOTO_MAX_SIDE / Math.max(img.width, img.height));
                    var canvas = document.createElement('canvas');
                    canvas.width = Math.max(1, Math.round(img.width * scale));
                    canvas.height = Math.max(1, Math.round(img.height * scale));
                    var ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#fff'; // JPEG has no transparency
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    resolve(canvas.toDataURL('image/jpeg', 0.86));
                };
                img.src = String(reader.result);
            };
            reader.readAsDataURL(file);
        });
    }

    function notify(msg, color) {
        if (msg && typeof w._opAlert === 'function') {
            w._opAlert(msg, color || 'danger');
        }
    }

    w.listingsMixin = {
        data: function () {
            var raw = {};
            var el = document.getElementById('userListingsData');
            if (el) {
                try { raw = JSON.parse(el.textContent || '{}'); } catch (e) { raw = {}; }
            }
            return {
                listings: { offers: emptyList(), demands: emptyList() },
                listingKind: 'offers',
                listingForm: emptyForm(),
                listingBusy: false,
                listingCurrencies: raw.currencies || {},
                listingPhotoBase: raw.photo_base || {},
                listingMaxPhotos: raw.max_photos || 5,
                listingText: raw.i18n || {}
            };
        },
        computed: {
            /** Offers and demands are saved under the user's company. */
            hasCompany: function () {
                return !!this.companyForm.id;
            },
            listingPhotoCount: function () {
                return this.listingForm.photos.length + this.listingForm.newPhotos.length;
            },
            listingModalTitle: function () {
                var key = (this.listingForm.id ? 'edit_' : 'add_') + this.listingKind;
                return this.listingText[key] || '';
            }
        },
        mounted: function () {
            if (this.$refs.listingModal) {
                this.loadListings('offers');
                this.loadListings('demands');
            }
        },
        methods: {
            loadListings: function (kind, page) {
                var self = this;
                var list = self.listings[kind];
                page = page || list.page || 1;
                list.loading = true;
                return w.doRequest(kind + '?list=1&page=' + page, 'POST', { search: {} }).done(function (res) {
                    if (!res || res.status !== 'SUCCESS') {
                        return;
                    }
                    var paging = res.paging || {};
                    list.items = (res.data || []).map(function (row) { return fromServer(kind, row); });
                    list.page = parseInt(paging.page, 10) || 1;
                    list.pageCount = parseInt(paging.pageCount, 10) || 1;
                    list.total = parseInt(paging.count, 10) || list.items.length;
                    list.loaded = true;
                }).always(function () {
                    list.loading = false;
                });
            },
            listingPrice: function (item) {
                return item.price === '' ? '' : Number(item.price).toLocaleString() + ' ' + (this.listingCurrencies[item.currency] || '');
            },
            listingThumb: function (kind, name) {
                return (this.listingPhotoBase[kind] || '') + 'thumb/' + name;
            },
            openListing: function (kind, item) {
                var form = emptyForm();
                if (item) {
                    // a copy: the list only changes once the save went through
                    form = Object.assign(form, JSON.parse(JSON.stringify(item)), { newPhotos: [] });
                }
                this.listingKind = kind;
                this.listingForm = form;
                w.bootstrap.Modal.getOrCreateInstance(this.$refs.listingModal).show();
            },
            saveListing: function () {
                var self = this;
                var kind = self.listingKind;
                if (self.listingBusy) {
                    return;
                }
                self.listingBusy = true;
                w.doRequest(kind + '/save', 'POST', toServer(kind, self.listingForm)).done(function (res) {
                    if (res && res.status === 'SUCCESS') {
                        w.bootstrap.Modal.getOrCreateInstance(self.$refs.listingModal).hide();
                        // a new record shows up first: go back to page 1
                        self.loadListings(kind, self.listingForm.id ? self.listings[kind].page : 1);
                    }
                }).always(function () {
                    self.listingBusy = false;
                });
            },
            /** Pause a live record or publish a paused one. */
            toggleListing: function (kind, item) {
                w.doRequest(kind + '/save', 'POST', { id: item.id, rec_state: item.active ? 0 : 1 }).done(function (res) {
                    if (res && res.status === 'SUCCESS') {
                        item.active = !item.active;
                    }
                });
            },
            deleteListing: function (kind, item) {
                var self = this;
                var list = self.listings[kind];
                if (!w.confirm((self.listingText['delete_' + kind] || '').replace('{0}', item.title))) {
                    return;
                }
                w.doRequest(kind + '/delete/' + item.id, 'POST', {}).done(function (res) {
                    if (res && res.status === 'SUCCESS') {
                        // deleting the last row of a page: show the page before it
                        self.loadListings(kind, list.items.length === 1 ? Math.max(1, list.page - 1) : list.page);
                    }
                });
            },
            onListingPhotos: function (event) {
                var self = this;
                var files = Array.prototype.slice.call(event.target.files || []);
                var form = self.listingForm;
                event.target.value = '';

                var room = self.listingMaxPhotos - self.listingPhotoCount;
                if (files.length > room) {
                    notify(self.listingText.photo_max);
                    files = files.slice(0, Math.max(0, room));
                }
                files.forEach(function (file) {
                    if (!/^image\/(png|jpeg|webp)$/.test(file.type)) {
                        notify(self.listingText.photo_invalid);
                        return;
                    }
                    readPhoto(file).then(function (dataUrl) {
                        if (form === self.listingForm && self.listingPhotoCount < self.listingMaxPhotos) {
                            form.newPhotos.push({ tmp_name: dataUrl });
                        }
                    }).catch(function () {
                        notify(self.listingText.photo_invalid);
                    });
                });
            }
        }
    };
})(window);
