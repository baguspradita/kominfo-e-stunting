(function() {
    MyApp.renderMainTpl();
    if (typeof MyApp.loadModuleCss === 'function') {
        MyApp.loadModuleCss();
    }

    var root = MyApp.$me();
    var dtBerita = null;

    function getCsrf() {
        return $('meta[name="csrf-token"]').attr('content') || MyApp.csrfToken || '';
    }

    function notify(type, message) {
        MyApp.notify(type, message);
    }

    function initTable() {
        dtBerita = root.find('#table-berita').DataTable({
            processing: true,
            destroy: true,
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rt<'row mt-3'<'col-sm-6'i><'col-sm-6'p>>",
            order: [[4, 'asc'], [2, 'desc']],
            ajax: {
                url: 'service.php',
                type: 'POST',
                data: {
                    Module: 'CmsBerita',
                    option: 'admin',
                    action: 'list'
                },
                dataSrc: function(json) {
                    var rows = json.data || [];
                    root.find('.cms-total-badge').text(rows.length + ' Berita');
                    return rows;
                }
            },
            columns: [
                {
                    data: 'gambar',
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        return data ? '<img src="' + data + '" class="cms-thumb">' : '<span class="text-muted small">No Image</span>';
                    }
                },
                {
                    data: 'judul',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        var out = '<span class="fw-semibold text-dark">' + $('<div>').text(data || '').html() + '</span>';
                        if (row.badge_label) {
                            out += '<br><span class="badge bg-label-primary mt-1 me-1"><i class="' + (row.badge_icon || 'bx bx-tag') + ' me-1"></i>' + $('<div>').text(row.badge_label).html() + '</span>';
                        }
                        if (row.url_link) {
                            out += '<a href="' + row.url_link + '" target="_blank" class="small text-primary text-decoration-none mt-1 d-inline-block"><i class="bx bx-link-external me-1"></i>Buka Tautan</a>';
                        }
                        return out;
                    }
                },
                {
                    data: 'tanggal',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        return '<span class="badge bg-light text-dark border">' + (data || '-') + '</span>';
                    }
                },
                {
                    data: 'sumber',
                    render: function(data) {
                        return data ? $('<div>').text(data).html() : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: 'urutan',
                    className: 'text-center',
                    render: function(data) {
                        return '<span class="fw-bold">#' + Number(data) + '</span>';
                    }
                },
                {
                    data: 'aktif',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        return Number(data) === 1
                            ? '<span class="badge bg-label-success">Aktif</span>'
                            : '<span class="badge bg-label-danger">Non-Aktif</span>';
                    }
                },
                {
                    data: 'id',
                    className: 'text-center',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        return '<div class="btn-group btn-group-sm">' +
                            '<button type="button" class="btn btn-outline-primary btn-edit" title="Edit Berita"><i class="bx bx-edit-alt"></i></button>' +
                            '<button type="button" class="btn btn-outline-danger btn-delete" title="Hapus Berita"><i class="bx bx-trash"></i></button>' +
                        '</div>';
                    }
                }
            ]
        });

        // Event Edit
        root.find('#table-berita tbody').on('click', '.btn-edit', function() {
            var rowData = dtBerita.row($(this).closest('tr')).data();
            if (rowData) openEditModal(rowData);
        });

        // Event Delete
        root.find('#table-berita tbody').on('click', '.btn-delete', function() {
            var rowData = dtBerita.row($(this).closest('tr')).data();
            if (!rowData) return;

            var doDelete = function() {
                $.ajax({
                    url: 'service.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        Module: 'CmsBerita',
                        option: 'admin',
                        action: 'delete',
                        id: rowData.id,
                        _csrf_token: getCsrf()
                    }
                }).done(function(res) {
                    if (res && res.success) {
                        notify('success', res.msg || 'Berita berhasil dihapus');
                        dtBerita.ajax.reload(null, false);
                    } else {
                        notify('danger', res && res.msg ? res.msg : 'Gagal menghapus berita');
                    }
                }).fail(function() {
                    notify('danger', 'Terjadi kesalahan koneksi server');
                });
            };

            MyApp.confirm('Hapus Berita?', 'Apakah Anda yakin ingin menghapus berita "' + rowData.judul + '"?', doDelete, {
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                isDanger: true
            });
        });
    }

    function openAddModal() {
        var form = root.find('#form-berita');
        form[0].reset();
        root.find('#berita_id').val('');
        root.find('#berita_gambar_lama').val('');
        root.find('#berita_gambar_preview').attr('src', '');
        root.find('#berita_gambar_box').hide();
        root.find('#berita_tanggal').val(new Date().toISOString().split('T')[0]);
        root.find('#berita_aktif').prop('checked', true);
        root.find('#berita_urutan').val('0');
        root.find('#berita_badge_icon').val('far fa-calendar-alt');
        root.find('#modal-berita-title').text('Tambah Berita Stunting');
        root.find('#modal-berita').modal('show');
    }

    function openEditModal(data) {
        var form = root.find('#form-berita');
        form[0].reset();
        root.find('#modal-berita-title').text('Edit Berita Stunting');
        root.find('#berita_id').val(data.id);
        root.find('#berita_judul').val(data.judul);
        root.find('#berita_tanggal').val(data.tanggal);
        root.find('#berita_sumber').val(data.sumber || '');
        root.find('#berita_badge_label').val(data.badge_label || '');
        root.find('#berita_badge_icon').val(data.badge_icon || 'far fa-calendar-alt');
        root.find('#berita_urutan').val(data.urutan || 0);
        root.find('#berita_url_link').val(data.url_link || '');
        root.find('#berita_aktif').prop('checked', Number(data.aktif) === 1);
        root.find('#berita_gambar_lama').val(data.gambar || '');

        if (data.gambar) {
            root.find('#berita_gambar_preview').attr('src', data.gambar);
            root.find('#berita_gambar_box').show();
        } else {
            root.find('#berita_gambar_preview').attr('src', '');
            root.find('#berita_gambar_box').hide();
        }

        root.find('#modal-berita').modal('show');
    }

    function saveBerita(e) {
        e.preventDefault();
        var form = root.find('#form-berita');
        var fd = new FormData(form[0]);
        var id = root.find('#berita_id').val();
        var actionName = id ? 'update' : 'add';

        fd.append('Module', 'CmsBerita');
        fd.append('option', 'admin');
        fd.append('action', actionName);
        fd.append('_csrf_token', getCsrf());

        if (!root.find('#berita_aktif').is(':checked')) {
            fd.set('aktif', '0');
        }

        var btn = form.find('.btn-save-berita');
        btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            dataType: 'json'
        }).done(function(res) {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan');
            if (res && res.success) {
                root.find('#modal-berita').modal('hide');
                notify('success', res.msg || 'Berita berhasil disimpan');
                dtBerita.ajax.reload(null, false);
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan berita');
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan');
            notify('danger', 'Terjadi kesalahan koneksi server');
        });
    }

    // Preview gambar baru
    root.find('#berita_gambar_file').on('change', function() {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                root.find('#berita_gambar_preview').attr('src', e.target.result);
                root.find('#berita_gambar_box').show();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Header Seksi Berita
    function loadHeaderData() {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsBerita',
                option: 'admin',
                action: 'getHeader',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success && res.data) {
                root.find('#section_berita_title').val(res.data.section_berita_title || 'BERITA TERBARU & PUBLIKASI');
                root.find('#section_berita_subtitle').val(res.data.section_berita_subtitle || '');
            }
        });
    }

    function saveHeaderData(e) {
        if (e && e.preventDefault) e.preventDefault();
        var form = root.find('#form-header-berita');
        var data = form.serializeArray();
        data.push({ name: 'Module', value: 'CmsBerita' });
        data.push({ name: 'option', value: 'admin' });
        data.push({ name: 'action', value: 'saveHeader' });
        data.push({ name: '_csrf_token', value: getCsrf() });

        var btn = form.find('.btn-save-header-berita');
        btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: $.param(data),
            dataType: 'json'
        }).done(function(res) {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Pengaturan Header');
            if (res && res.success) {
                notify('success', res.msg || 'Pengaturan Header Berita berhasil disimpan');
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan header seksi berita');
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Pengaturan Header');
            notify('danger', 'Terjadi kesalahan koneksi server');
        });
    }

    // Binding tombol & form
    root.find('.btn-add-berita').on('click', openAddModal);
    root.find('#form-berita').on('submit', saveBerita);
    root.find('#form-header-berita').on('submit', saveHeaderData);

    // Inisialisasi
    initTable();
    loadHeaderData();
})();
