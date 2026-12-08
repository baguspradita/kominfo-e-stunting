(function() {
    MyApp.renderMainTpl();
    if (typeof MyApp.loadModuleCss === 'function') {
        MyApp.loadModuleCss();
    }

    var root = MyApp.$me();
    var dtDokumen = null;

    function getCsrf() {
        return $('meta[name="csrf-token"]').attr('content') || MyApp.csrfToken || '';
    }

    function notify(type, message) {
        MyApp.notify(type, message);
    }

    function initTable() {
        dtDokumen = root.find('#table-dokumen').DataTable({
            processing: true,
            destroy: true,
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rt<'row mt-3'<'col-sm-6'i><'col-sm-6'p>>",
            order: [[4, 'asc'], [2, 'desc']],
            ajax: {
                url: 'service.php',
                type: 'POST',
                data: {
                    Module: 'CmsDokumen',
                    option: 'admin',
                    action: 'list'
                },
                dataSrc: function(json) {
                    var rows = json.data || [];
                    root.find('.cms-total-badge').text(rows.length + ' Dokumen');
                    return rows;
                }
            },
            columns: [
                {
                    data: 'judul',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        var out = '<span class="fw-semibold text-dark">' + $('<div>').text(data || '').html() + '</span>';
                        if (row.deskripsi) {
                            out += '<div class="text-muted small mt-1 text-truncate" style="max-width: 420px;" title="' + $('<div>').text(row.deskripsi).html() + '">' + $('<div>').text(row.deskripsi).html() + '</div>';
                        }
                        return out;
                    }
                },
                {
                    data: 'opd',
                    render: function(data) {
                        return data ? $('<div>').text(data).html() : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: 'tahun',
                    className: 'text-center',
                    render: function(data) {
                        return '<span class="badge bg-light text-dark border">' + (data || '-') + '</span>';
                    }
                },
                {
                    data: 'file_path',
                    className: 'text-center',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (type !== 'display') return data;
                        if (data) {
                            return '<a href="' + data + '" target="_blank" class="btn btn-xs btn-outline-primary" title="Unduh Berkas"><i class="bx bx-download me-1"></i>Unduh</a>';
                        }
                        if (row.url_eksternal) {
                            return '<a href="' + row.url_eksternal + '" target="_blank" class="btn btn-xs btn-outline-info" title="Buka Link Eksternal"><i class="bx bx-link-external me-1"></i>Link</a>';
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
                            '<button type="button" class="btn btn-outline-primary btn-edit" title="Edit Dokumen"><i class="bx bx-edit-alt"></i></button>' +
                            '<button type="button" class="btn btn-outline-danger btn-delete" title="Hapus Dokumen"><i class="bx bx-trash"></i></button>' +
                        '</div>';
                    }
                }
            ]
        });

        // Event Edit
        root.find('#table-dokumen tbody').on('click', '.btn-edit', function() {
            var rowData = dtDokumen.row($(this).closest('tr')).data();
            if (rowData) openEditModal(rowData);
        });

        // Event Delete
        root.find('#table-dokumen tbody').on('click', '.btn-delete', function() {
            var rowData = dtDokumen.row($(this).closest('tr')).data();
            if (!rowData) return;

            var doDelete = function() {
                $.ajax({
                    url: 'service.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        Module: 'CmsDokumen',
                        option: 'admin',
                        action: 'delete',
                        id: rowData.id,
                        _csrf_token: getCsrf()
                    }
                }).done(function(res) {
                    if (res && res.success) {
                        notify('success', res.msg || 'Dokumen berhasil dihapus');
                        dtDokumen.ajax.reload(null, false);
                    } else {
                        notify('danger', res && res.msg ? res.msg : 'Gagal menghapus dokumen');
                    }
                }).fail(function() {
                    notify('danger', 'Terjadi kesalahan koneksi server');
                });
            };

            MyApp.confirm('Hapus Dokumen?', 'Apakah Anda yakin ingin menghapus dokumen "' + rowData.judul + '"?', doDelete, {
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                isDanger: true
            });
        });
    }

    function openAddModal() {
        var form = root.find('#form-dokumen');
        form[0].reset();
        root.find('#dokumen_id').val('');
        root.find('#dokumen_file_lama').val('');
        root.find('#dokumen_file_preview').html('');
        root.find('#dokumen_tahun').val(new Date().getFullYear());
        root.find('#dokumen_urutan').val('0');
        root.find('#dokumen_aktif').prop('checked', true);
        root.find('#modal-dokumen-title').text('Tambah Dokumen TPPS');
        root.find('#modal-dokumen').modal('show');
    }

    function openEditModal(data) {
        var form = root.find('#form-dokumen');
        form[0].reset();
        root.find('#modal-dokumen-title').text('Edit Dokumen TPPS');
        root.find('#dokumen_id').val(data.id);
        root.find('#dokumen_judul').val(data.judul);
        root.find('#dokumen_deskripsi').val(data.deskripsi || '');
        root.find('#dokumen_opd').val(data.opd || '');
        root.find('#dokumen_tahun').val(data.tahun || new Date().getFullYear());
        root.find('#dokumen_url_eksternal').val(data.url_eksternal || '');
        root.find('#dokumen_urutan').val(data.urutan || 0);
        root.find('#dokumen_aktif').prop('checked', Number(data.aktif) === 1);
        root.find('#dokumen_file_lama').val(data.file_path || '');

        if (data.file_path) {
            root.find('#dokumen_file_preview').html('<span class="badge bg-label-info me-1"><i class="bx bx-check me-1"></i>Berkas tersimpan:</span> <a href="' + data.file_path + '" target="_blank" class="fw-semibold">' + data.file_path.split('/').pop() + '</a>');
        } else {
            root.find('#dokumen_file_preview').html('');
        }

        root.find('#modal-dokumen').modal('show');
    }

    function saveDokumen(e) {
        e.preventDefault();
        var form = root.find('#form-dokumen');
        var fd = new FormData(form[0]);
        var id = root.find('#dokumen_id').val();
        var actionName = id ? 'update' : 'add';

        fd.append('Module', 'CmsDokumen');
        fd.append('option', 'admin');
        fd.append('action', actionName);
        fd.append('_csrf_token', getCsrf());

        if (!root.find('#dokumen_aktif').is(':checked')) {
            fd.set('aktif', '0');
        }

        var btn = form.find('.btn-save-dokumen');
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
                root.find('#modal-dokumen').modal('hide');
                notify('success', res.msg || 'Dokumen berhasil disimpan');
                dtDokumen.ajax.reload(null, false);
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan dokumen');
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan');
            notify('danger', 'Terjadi kesalahan koneksi server');
        });
    }

    // Header Box TPPS
    function loadHeaderData() {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsDokumen',
                option: 'admin',
                action: 'getHeader',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success && res.data) {
                var d = res.data;
                root.find('#tpps_sk_badge').val(d.tpps_sk_badge || '');
                root.find('#tpps_judul').val(d.tpps_judul || '');
                root.find('#tpps_deskripsi').val(d.tpps_deskripsi || '');
            }
        });
    }

    function saveHeaderData(e) {
        if (e && e.preventDefault) e.preventDefault();
        var form = root.find('#form-header-tpps');
        var data = form.serializeArray();
        data.push({ name: 'Module', value: 'CmsDokumen' });
        data.push({ name: 'option', value: 'admin' });
        data.push({ name: 'action', value: 'saveHeader' });
        data.push({ name: '_csrf_token', value: getCsrf() });

        var btn = form.find('.btn-save-header-tpps');
        btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: $.param(data),
            dataType: 'json'
        }).done(function(res) {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Header TPPS');
            if (res && res.success) {
                notify('success', res.msg || 'Header TPPS berhasil disimpan');
            } else {
                notify('danger', res && res.msg ? res.msg : 'Gagal menyimpan header TPPS');
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Header TPPS');
            notify('danger', 'Terjadi kesalahan koneksi server');
        });
    }

    // Binding tombol & form
    root.find('.btn-add-dokumen').on('click', openAddModal);
    root.find('#form-dokumen').on('submit', saveDokumen);
    root.find('#form-header-tpps').on('submit', saveHeaderData);

    // Inisialisasi
    initTable();
    loadHeaderData();
})();
