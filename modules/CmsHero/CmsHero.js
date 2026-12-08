(function() {
    MyApp.renderMainTpl();
    if (typeof MyApp.loadModuleCss === 'function') {
        MyApp.loadModuleCss();
    }

    var root = MyApp.$me();
    var dtBanners = null;

    function getCsrf() {
        return $('meta[name="csrf-token"]').attr('content') || MyApp.csrfToken || '';
    }

    function notify(type, message) {
        MyApp.notify(type, message);
    }

    function swalSuccess(msg) {
        MyApp.notify('success', msg);
    }

    function swalError(msg) {
        MyApp.notify('danger', msg);
    }

    function swalConfirmDelete(callback) {
        MyApp.confirm('Hapus Banner?', 'Tindakan ini tidak dapat dibatalkan!', callback, {
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            isDanger: true
        });
    }

    var totalBannersCount = 0;

    function loadBannerList() {
        var tbody = root && root.find ? root.find('#table-hero-slides tbody') : $('#table-hero-slides tbody');
        if (!tbody.length) {
            tbody = $('#table-hero-slides tbody');
        }
        tbody.html('<tr><td colspan="7" class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Memuat data banner...</td></tr>');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsHero',
                option: 'admin',
                action: 'listBanners',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            console.log('Response listBanners:', res);
            var list = [];
            if (typeof res === 'string') {
                try { res = JSON.parse(res); } catch (e) {}
            }
            if (res) {
                if (Array.isArray(res.data)) {
                    list = res.data;
                } else if (Array.isArray(res.result)) {
                    list = res.result;
                } else if (Array.isArray(res)) {
                    list = res;
                }
            }

            if (list && list.length) {
                totalBannersCount = list.length;
                var html = '';
                $.each(list, function(idx, row) {
                    var img = row.gambar ? '<img src="' + row.gambar + '" class="img-thumbnail" style="max-height: 50px;">' : '-';
                    var checked = row.aktif == 1 ? 'checked' : '';
                    var badge = row.badge_text ? '<span class="badge bg-label-info">' + $('<div>').text(row.badge_text).html() + '</span>' : '-';
                    var judul = $('<div>').text(row.judul || '').html();
                    var isFirst = (idx === 0);
                    var isLast = (idx === list.length - 1);

                    var urutanHtml = '<div class="d-inline-flex align-items-center gap-1 justify-content-center">' +
                        '<span class="badge bg-label-primary px-2 py-1 fw-bold fs-tiny">' + (row.urutan || (idx + 1)) + '</span>' +
                        '<div class="btn-group-vertical btn-group-xs" role="group">' +
                            '<button type="button" class="btn btn-xs btn-outline-secondary btn-move-slide py-0 px-1' + (isFirst ? ' disabled' : '') + '" data-id="' + row.id + '" data-direction="up" title="Geser Naik"' + (isFirst ? ' disabled' : '') + '><i class="bx bx-chevron-up"></i></button>' +
                            '<button type="button" class="btn btn-xs btn-outline-secondary btn-move-slide py-0 px-1' + (isLast ? ' disabled' : '') + '" data-id="' + row.id + '" data-direction="down" title="Geser Turun"' + (isLast ? ' disabled' : '') + '><i class="bx bx-chevron-down"></i></button>' +
                        '</div>' +
                    '</div>';

                    html += '<tr>' +
                        '<td class="text-center align-middle">' + (idx + 1) + '</td>' +
                        '<td class="text-center align-middle">' + img + '</td>' +
                        '<td class="align-middle"><strong>' + judul + '</strong>' + (row.subjudul ? '<br><small class="text-muted">' + $('<div>').text(row.subjudul).html() + '</small>' : '') + '</td>' +
                        '<td class="align-middle">' + badge + '</td>' +
                        '<td class="text-center align-middle">' + urutanHtml + '</td>' +
                        '<td class="text-center align-middle">' +
                            '<div class="form-check form-switch d-inline-block">' +
                                '<input class="form-check-input toggle-aktif" type="checkbox" data-id="' + row.id + '" ' + checked + '>' +
                            '</div>' +
                        '</td>' +
                        '<td class="text-center align-middle">' +
                            '<button type="button" class="btn btn-sm btn-info btn-edit-slide me-1" data-id="' + row.id + '" title="Edit"><i class="bx bx-edit"></i></button>' +
                            '<button type="button" class="btn btn-sm btn-danger btn-delete-slide" data-id="' + row.id + '" title="Hapus"><i class="bx bx-trash"></i></button>' +
                        '</td>' +
                    '</tr>';
                });
                tbody.html(html);
            } else {
                totalBannersCount = 0;
                tbody.html('<tr><td colspan="7" class="text-center py-4 text-muted">Belum ada slide banner yang tersimpan</td></tr>');
            }
        }).fail(function(xhr) {
            totalBannersCount = 0;
            console.error('Gagal memuat banner:', xhr.responseText);
            tbody.html('<tr><td colspan="7" class="text-center py-4 text-danger">Gagal memuat data dari server. Silakan refresh halaman.</td></tr>');
        });
    }

    function loadHeaderData() {
        MyApp.showLoading('Memuat data header...');
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsHero',
                option: 'admin',
                action: 'get',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            MyApp.hideLoading();
            if (res && res.success && res.data) {
                var map = {};
                $.each(res.data, function(_, item) {
                    map[item.kunci] = item.nilai;
                });
                root.find('#header_brand_title').val(map['header_brand_title'] || '');
                root.find('#header_brand_tagline').val(map['header_brand_tagline'] || '');
                root.find('#meta_title').val(map['meta_title'] || '');
                root.find('#header_cta_tampil').val(map['header_cta_tampil'] !== undefined ? map['header_cta_tampil'] : '1');
                root.find('#header_cta_text').val(map['header_cta_text'] || '');
                root.find('#header_cta_url').val(map['header_cta_url'] || '');
                root.find('#header_login_text').val(map['header_login_text'] || '');
                root.find('#header_login_url').val(map['header_login_url'] || '');
            } else {
                notify('danger', 'Gagal memuat data pengaturan header');
            }
        }).fail(function() {
            MyApp.hideLoading();
            notify('danger', 'Terjadi kesalahan saat memuat data header');
        });
    }

    function saveHeaderData(e) {
        if (e && e.preventDefault) e.preventDefault();
        var form = root.find('#form-hero-header');
        var fd = new FormData(form[0]);

        fd.append('Module', 'CmsHero');
        fd.append('option', 'admin');
        fd.append('action', 'save');
        fd.append('_csrf_token', getCsrf());

        var btnSubmit = root.find('.btn-save-header');
        btnSubmit.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            dataType: 'json'
        }).done(function(res) {
            btnSubmit.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Pengaturan Header');
            if (res && res.success) {
                notify('success', res.msg || 'Pengaturan Header berhasil disimpan!');
                loadHeaderData();
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan perubahan');
            }
        }).fail(function() {
            btnSubmit.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Pengaturan Header');
            notify('danger', 'Terjadi kesalahan komunikasi dengan server');
        });
    }

    function showSlideModal() {
        var el = document.getElementById('modal-hero-slide');
        if (el) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var instance = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
                instance.show();
            } else if ($.fn.modal) {
                $('#modal-hero-slide').modal('show');
            }
        }
    }

    function hideSlideModal() {
        var el = document.getElementById('modal-hero-slide');
        if (el) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var instance = bootstrap.Modal.getInstance(el);
                if (instance) {
                    instance.hide();
                } else {
                    $(el).removeClass('show').css('display', 'none');
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css({ overflow: '', paddingRight: '' });
                }
            } else if ($.fn.modal) {
                $('#modal-hero-slide').modal('hide');
            }
        }
    }

    function openModalSlide(id) {
        var modal = $('#modal-hero-slide');
        var form = $('#form-hero-slide');
        form[0].reset();
        form.find('#slide_id').val('');
        form.find('#slide_gambar_preview_box').hide();
        form.find('#slide_gambar_preview').attr('src', '');
        form.find('#slide_gambar').prop('required', true);

        if (id) {
            $('#modal-hero-slide-title').text('Edit Hero Slide');
            MyApp.showLoading('Memuat data banner...');
            $.ajax({
                url: 'service.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    Module: 'CmsHero',
                    option: 'admin',
                    action: 'getBanner',
                    id: id,
                    _csrf_token: getCsrf()
                }
            }).done(function(res) {
                MyApp.hideLoading();
                if (res && res.success && res.data) {
                    var d = res.data;
                    form.find('#slide_id').val(d.id);
                    form.find('#slide_judul').val(d.judul);
                    form.find('#slide_subjudul').val(d.subjudul);
                    form.find('#slide_badge_text').val(d.badge_text);
                    form.find('#slide_badge_icon').val(d.badge_icon);
                    form.find('#slide_deskripsi').val(d.deskripsi);
                    form.find('#slide_btn_primary_text').val(d.btn_primary_text);
                    form.find('#slide_btn_primary_url').val(d.btn_primary_url);
                    form.find('#slide_btn_secondary_text').val(d.btn_secondary_text);
                    form.find('#slide_btn_secondary_url').val(d.btn_secondary_url);
                    form.find('#slide_urutan').val(d.urutan);
                    form.find('#slide_aktif').prop('checked', d.aktif == 1);
                    form.find('#slide_gambar').prop('required', false);

                    if (d.gambar) {
                        form.find('#slide_gambar_preview').attr('src', d.gambar);
                        form.find('#slide_gambar_preview_box').show();
                    }
                    showSlideModal();
                } else {
                    notify('danger', res.msg || 'Gagal memuat data banner');
                }
            }).fail(function() {
                MyApp.hideLoading();
                notify('danger', 'Gagal komunikasi dengan server');
            });
        } else {
            $('#modal-hero-slide-title').text('Tambah Hero Slide Baru');
            form.find('#slide_urutan').val(totalBannersCount + 1);
            showSlideModal();
        }
    }

    function saveBannerData(e) {
        if (e && e.preventDefault) e.preventDefault();
        var form = $('#form-hero-slide');
        var fd = new FormData(form[0]);

        fd.append('Module', 'CmsHero');
        fd.append('option', 'admin');
        fd.append('action', 'saveBanner');
        fd.append('_csrf_token', getCsrf());
        if (!form.find('#slide_aktif').is(':checked')) {
            fd.append('aktif', 0);
        }

        var btnSubmit = form.find('.btn-save-slide');
        btnSubmit.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            dataType: 'json'
        }).done(function(res) {
            btnSubmit.prop('disabled', false).html('Simpan Banner');
            if (res && res.success) {
                swalSuccess(res.msg || 'Banner berhasil disimpan!');
                hideSlideModal();
                loadBannerList();
            } else {
                swalError(res && res.msg ? res.msg : 'Gagal menyimpan banner');
            }
        }).fail(function() {
            btnSubmit.prop('disabled', false).html('Simpan Banner');
            swalError('Terjadi kesalahan komunikasi dengan server');
        });
    }

    function deleteBanner(id) {
        swalConfirmDelete(function() {
            $.ajax({
                url: 'service.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    Module: 'CmsHero',
                    option: 'admin',
                    action: 'deleteBanner',
                    id: id,
                    _csrf_token: getCsrf()
                }
            }).done(function(res) {
                if (res && res.success) {
                    swalSuccess(res.msg || 'Banner berhasil dihapus');
                    loadBannerList();
                } else {
                    swalError(res && res.msg ? res.msg : 'Gagal menghapus banner');
                }
            }).fail(function() {
                swalError('Terjadi kesalahan server');
            });
        });
    }

    function toggleBannerAktif(id, aktifStatus) {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsHero',
                option: 'admin',
                action: 'toggleBanner',
                id: id,
                aktif: aktifStatus,
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success) {
                notify('success', res.msg);
                loadBannerList();
            } else {
                notify('danger', res.msg || 'Gagal mengubah status banner');
                loadBannerList();
            }
        }).fail(function() {
            notify('danger', 'Gagal koneksi ke server');
            loadBannerList();
        });
    }

    function moveBanner(id, direction) {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsHero',
                option: 'admin',
                action: 'moveBanner',
                id: id,
                direction: direction,
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success) {
                loadBannerList();
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal memindahkan posisi banner');
            }
        }).fail(function() {
            notify('danger', 'Terjadi kesalahan komunikasi dengan server saat memindahkan banner');
        });
    }

    // Event listeners
    root.find('#form-hero-header').on('submit', saveHeaderData);

    root.on('click', '#btn-add-slide', function(e) {
        if (e && e.preventDefault) e.preventDefault();
        openModalSlide(0);
    });

    $(document).on('click', '#btn-add-slide', function(e) {
        if (e && e.preventDefault) e.preventDefault();
        openModalSlide(0);
    });

    root.on('click', '.btn-edit-slide', function(e) {
        if (e && e.preventDefault) e.preventDefault();
        var id = $(this).data('id');
        openModalSlide(id);
    });

    root.on('click', '.btn-delete-slide', function(e) {
        if (e && e.preventDefault) e.preventDefault();
        var id = $(this).data('id');
        deleteBanner(id);
    });

    root.on('click', '.btn-move-slide', function(e) {
        if (e && e.preventDefault) e.preventDefault();
        if ($(this).hasClass('disabled') || $(this).prop('disabled')) return;
        var id = $(this).data('id');
        var direction = $(this).data('direction');
        if (id && direction) {
            moveBanner(id, direction);
        }
    });

    $(document).on('click', '#table-hero-slides .btn-move-slide', function(e) {
        if (e && e.preventDefault) e.preventDefault();
        if ($(this).hasClass('disabled') || $(this).prop('disabled')) return;
        var id = $(this).data('id');
        var direction = $(this).data('direction');
        if (id && direction) {
            moveBanner(id, direction);
        }
    });

    root.on('change', '.toggle-aktif', function() {
        var id = $(this).data('id');
        var aktif = $(this).is(':checked') ? 1 : 0;
        toggleBannerAktif(id, aktif);
    });

    $(document).on('change', '#slide_gambar', function() {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#slide_gambar_preview').attr('src', e.target.result);
                $('#slide_gambar_preview_box').show();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    $(document).on('submit', '#form-hero-slide', saveBannerData);

    // Initialize
    setTimeout(function() {
        loadBannerList();
        loadHeaderData();
    }, 150);

})();
