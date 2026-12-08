(function() {
    MyApp.renderMainTpl();
    if (typeof MyApp.loadModuleCss === 'function') {
        MyApp.loadModuleCss();
    }

    var root = MyApp.$me();
    var dtRegulasi = null;

    function getCsrf() {
        return $('meta[name="csrf-token"]').attr('content') || MyApp.csrfToken || '';
    }

    function notify(type, message) {
        MyApp.notify(type, message);
    }

    function initTable() {
        dtRegulasi = root.find('#table-regulasi').DataTable({
            processing: true,
            destroy: true,
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rt<'row mt-3'<'col-sm-6'i><'col-sm-6'p>>",
            order: [[0, 'asc'], [4, 'asc']],
            ajax: {
                url: 'service.php',
                type: 'POST',
                data: {
                    Module: 'CmsRegulasi',
                    option: 'admin',
                    action: 'list'
                },
                dataSrc: function(json) {
                    var rows = json.data || [];
                    root.find('.cms-total-badge').text(rows.length + ' Regulasi');
                    return rows;
                }
            },
            columns: [
                {
                    data: 'nomor_urut',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        var num = data ? $('<div>').text(data).html() : '-';
                        if (Number(row.is_national) === 1) {
                            return '<span class="badge bg-primary text-white" title="Rujukan Nasional">#' + num + '</span><br><span class="badge bg-label-primary mt-1" style="font-size:0.65rem;">Nasional</span>';
                        }
                        return '<span class="fw-bold text-dark">#' + num + '</span>';
                    }
                },
                {
                    data: 'nama_regulasi',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        var out = '<span class="fw-semibold text-dark">' + $('<div>').text(data || '').html() + '</span>';
                        if (row.tentang) {
                            out += '<div class="text-muted small mt-1">' + $('<div>').text(row.tentang).html() + '</div>';
                        }
                        if (row.ringkasan) {
                            out += '<div class="text-secondary small mt-1 text-truncate" style="max-width: 420px; font-size: 0.8rem;" title="' + $('<div>').text(row.ringkasan).html() + '">' + $('<div>').text(row.ringkasan).html() + '</div>';
                        }
                        return out;
                    }
                },
                {
                    data: 'jenis_regulasi',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        if (!data || data.trim() === '') {
                            return '<span class="badge bg-light text-muted border">Belum Ditentukan</span>';
                        }
                        var badgeCls = row.badge_class || 'bg-light text-dark';
                        return '<span class="badge ' + badgeCls + '">' + $('<div>').text(data).html() + '</span>';
                    }
                },
                {
                    data: 'url_jdih',
                    className: 'text-center',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        if (data) {
                            return '<a href="' + data + '" target="_blank" class="btn btn-xs btn-outline-info" title="Buka tautan JDIH"><i class="bx bx-link-external me-1"></i>JDIH</a>';
                        }
                        return '<span class="text-muted small">-</span>';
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
                            '<button type="button" class="btn btn-outline-primary btn-edit" title="Edit Regulasi"><i class="bx bx-edit-alt"></i></button>' +
                            '<button type="button" class="btn btn-outline-danger btn-delete" title="Hapus Regulasi"><i class="bx bx-trash"></i></button>' +
                        '</div>';
                    }
                }
            ]
        });

        // Event Edit
        root.find('#table-regulasi tbody').on('click', '.btn-edit', function() {
            var rowData = dtRegulasi.row($(this).closest('tr')).data();
            if (rowData) openEditModal(rowData);
        });

        // Event Delete
        root.find('#table-regulasi tbody').on('click', '.btn-delete', function() {
            var rowData = dtRegulasi.row($(this).closest('tr')).data();
            if (!rowData) return;

            var doDelete = function() {
                $.ajax({
                    url: 'service.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        Module: 'CmsRegulasi',
                        option: 'admin',
                        action: 'delete',
                        id: rowData.id,
                        _csrf_token: getCsrf()
                    }
                }).done(function(res) {
                    if (res && res.success) {
                        notify('success', res.msg || 'Regulasi berhasil dihapus');
                        dtRegulasi.ajax.reload(null, false);
                    } else {
                        notify('danger', res && res.msg ? res.msg : 'Gagal menghapus regulasi');
                    }
                }).fail(function() {
                    notify('danger', 'Terjadi kesalahan koneksi server');
                });
            };

            MyApp.confirm('Hapus Regulasi?', 'Apakah Anda yakin ingin menghapus regulasi "' + rowData.nama_regulasi + '"?', doDelete, {
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                isDanger: true
            });
        });
    }

    function openAddModal() {
        var form = root.find('#form-regulasi');
        form[0].reset();
        root.find('#regulasi_id').val('');
        root.find('#regulasi_nomor_urut').val('01');
        root.find('#regulasi_jenis').val('Peraturan Daerah');
        root.find('#regulasi_badge_class').val('bg-success-subtle text-success');
        root.find('#regulasi_urutan').val('0');
        root.find('#regulasi_is_national').prop('checked', false);
        root.find('#regulasi_aktif').prop('checked', true);
        root.find('#modal-regulasi-title').text('Tambah Dasar Hukum & Regulasi');
        root.find('#modal-regulasi').modal('show');
    }

    function openEditModal(data) {
        var form = root.find('#form-regulasi');
        form[0].reset();
        root.find('#modal-regulasi-title').text('Edit Dasar Hukum & Regulasi');
        root.find('#regulasi_id').val(data.id);
        root.find('#regulasi_nomor_urut').val(data.nomor_urut || '');
        root.find('#regulasi_jenis').val(data.jenis_regulasi || 'Peraturan Daerah');
        root.find('#regulasi_badge_class').val(data.badge_class || 'bg-success-subtle text-success');
        root.find('#regulasi_nama').val(data.nama_regulasi || '');
        root.find('#regulasi_tentang').val(data.tentang || '');
        root.find('#regulasi_ringkasan').val(data.ringkasan || '');
        root.find('#regulasi_url_jdih').val(data.url_jdih || '');
        root.find('#regulasi_urutan').val(data.urutan || 0);
        root.find('#regulasi_is_national').prop('checked', Number(data.is_national) === 1);
        root.find('#regulasi_aktif').prop('checked', Number(data.aktif) === 1);
        root.find('#modal-regulasi').modal('show');
    }

    function saveRegulasi(e) {
        e.preventDefault();
        var form = root.find('#form-regulasi');
        var data = form.serializeArray();
        var id = root.find('#regulasi_id').val();
        var actionName = id ? 'update' : 'add';

        data.push({ name: 'Module', value: 'CmsRegulasi' });
        data.push({ name: 'option', value: 'admin' });
        data.push({ name: 'action', value: actionName });
        data.push({ name: '_csrf_token', value: getCsrf() });

        if (!root.find('#regulasi_is_national').is(':checked')) {
            data.push({ name: 'is_national', value: '0' });
        }
        if (!root.find('#regulasi_aktif').is(':checked')) {
            data.push({ name: 'aktif', value: '0' });
        }

        var btn = form.find('.btn-save-regulasi');
        btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: $.param(data),
            dataType: 'json'
        }).done(function(res) {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan');
            if (res && res.success) {
                root.find('#modal-regulasi').modal('hide');
                notify('success', res.msg || 'Regulasi berhasil disimpan');
                dtRegulasi.ajax.reload(null, false);
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan regulasi');
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan');
            notify('danger', 'Terjadi kesalahan koneksi server');
        });
    }

    // Auto-pilih warna badge default saat jenis regulasi diganti di modal
    root.find('#regulasi_jenis').on('change', function() {
        var val = $(this).val();
        var badgeSelect = root.find('#regulasi_badge_class');
        if (val === 'Peraturan Daerah') {
            badgeSelect.val('bg-success-subtle text-success');
        } else if (val === 'Peraturan Bupati') {
            badgeSelect.val('bg-primary-subtle text-primary');
        } else if (val === 'Keputusan Bupati') {
            badgeSelect.val('bg-warning-subtle text-warning-emphasis');
        } else if (val === 'Peraturan Presiden' || val === 'Undang-Undang') {
            badgeSelect.val('bg-primary text-white');
        } else {
            badgeSelect.val('bg-secondary-subtle text-secondary');
        }
    });

    // Header Seksi Regulasi
    function loadHeaderData() {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsRegulasi',
                option: 'admin',
                action: 'getHeader',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success && res.data) {
                var d = res.data;
                root.find('#regulasi_badge_header').val(d.regulasi_badge_header || '');
                root.find('#regulasi_title_header').val(d.regulasi_title_header || '');
                root.find('#regulasi_subtitle_header').val(d.regulasi_subtitle_header || '');
            }
        });
    }

    function saveHeaderData(e) {
        if (e && e.preventDefault) e.preventDefault();
        var form = root.find('#form-header-regulasi');
        var data = form.serializeArray();
        data.push({ name: 'Module', value: 'CmsRegulasi' });
        data.push({ name: 'option', value: 'admin' });
        data.push({ name: 'action', value: 'saveHeader' });
        data.push({ name: '_csrf_token', value: getCsrf() });

        var btn = form.find('.btn-save-header-regulasi');
        btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: $.param(data),
            dataType: 'json'
        }).done(function(res) {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Header Regulasi');
            if (res && res.success) {
                notify('success', res.msg || 'Header Regulasi berhasil disimpan');
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan header regulasi');
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Header Regulasi');
            notify('danger', 'Terjadi kesalahan koneksi server');
        });
    }

    // Binding tombol & form
    root.find('.btn-add-regulasi').on('click', openAddModal);
    root.find('#form-regulasi').on('submit', saveRegulasi);
    root.find('#form-header-regulasi').on('submit', saveHeaderData);

    // Inisialisasi
    initTable();
    loadHeaderData();
})();
