(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css?v=20261016-datatables');

    function esc(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    var dtRekap = null;
    var allRekap = [];
    var currentSelectedTahun = 0;

    function syncTahunFilter(selectedTahun) {
        var root = MyApp.$me();
        var $sel = root.find('#rekapTahun');
        if (!selectedTahun || selectedTahun <= 0) return;
        currentSelectedTahun = parseInt(selectedTahun, 10);
        if ($sel.find('option[value="' + selectedTahun + '"]').length === 0) {
            $sel.append('<option value="' + selectedTahun + '">' + selectedTahun + '</option>');
        }
        $sel.val(String(selectedTahun));
    }

    function loadTahunOptions() {
        var root = MyApp.$me();
        var $sel = root.find('#rekapTahun');
        MyApp.ajax({ option: 'dashboard', action: 'tahun' }).done(function(resp) {
            if (!resp.success) return;
            var opts = '';
            $.each(resp.result || [], function(_, t) {
                opts += '<option value="' + t + '">' + t + '</option>';
            });
            $sel.html(opts || '<option value="0">-</option>');
            if (currentSelectedTahun > 0 && $sel.find('option[value="' + currentSelectedTahun + '"]').length > 0) {
                $sel.val(String(currentSelectedTahun));
            }
        });
    }

    function loadDashboard(tahun, isInit) {
        var params = { option: 'dashboard', action: 'view' };
        if (tahun > 0) {
            params.tahun = tahun;
        }
        MyApp.ajax(params).done(function(resp) {
            if (resp.success) {
                renderDashboard(resp.result);
            }
            if (isInit) {
                loadPdfArea();
            }
        });
    }

    function renderRekapTable(items) {
        var root = MyApp.$me();
        var $table = root.find('#table-rekap-instansi');
        if (!$table.length) {
            $table = $('#table-rekap-instansi');
        }

        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().clear().rows.add(items || []).draw();
            return;
        }

        dtRekap = $table.DataTable({
            data: items || [],
            responsive: true,
            autoWidth: false,
            destroy: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
            order: [[5, 'desc']], // Default: urutkan dari progress tertinggi
            columns: [
                {
                    data: null,
                    className: 'text-center align-middle',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        if (meta && typeof meta.row !== 'undefined') {
                            var start = (meta.settings && typeof meta.settings._iDisplayStart === 'number')
                                ? meta.settings._iDisplayStart
                                : 0;
                            return meta.row + start + 1;
                        }
                        return '';
                    }
                },
                {
                    data: 'instansi',
                    className: 'align-middle fw-semibold',
                    render: function(data) {
                        return esc(data || '-');
                    }
                },
                {
                    data: 'total',
                    className: 'text-center align-middle',
                    render: function(data) {
                        return Number(data || 0).toLocaleString('id-ID');
                    }
                },
                {
                    data: 'terverifikasi',
                    className: 'text-center align-middle',
                    render: function(data) {
                        var val = Number(data || 0);
                        return val > 0
                            ? '<span class="badge bg-label-success fw-bold px-2 py-1">' + val.toLocaleString('id-ID') + '</span>'
                            : '<span class="text-muted">0</span>';
                    }
                },
                {
                    data: 'belum_verifikasi',
                    className: 'text-center align-middle',
                    render: function(data) {
                        var val = Number(data || 0);
                        return val > 0
                            ? '<span class="badge bg-label-warning fw-bold px-2 py-1">' + val.toLocaleString('id-ID') + '</span>'
                            : '<span class="text-muted">0</span>';
                    }
                },
                {
                    data: 'persen',
                    className: 'align-middle',
                    render: function(data, type, row) {
                        var pct = parseFloat(row.persen) || 0;
                        if (type === 'sort' || type === 'type') {
                            return pct;
                        }
                        var barColor = pct >= 80 ? 'bg-success' : (pct >= 50 ? 'bg-warning' : 'bg-danger');
                        var opSelesai = row.operator_selesai || 0;
                        var opProgress = row.operator_progress || 0;
                        var opIdle = row.operator_idle || 0;
                        var opTotal = opSelesai + opProgress + opIdle;

                        var progressTitle = opTotal > 0
                            ? ('Selesai: ' + opSelesai + ' | Progress: ' + opProgress + ' | Idle: ' + opIdle)
                            : 'Belum ada operator status';

                        return '<div class="d-flex align-items-center gap-2">' +
                            '<div class="progress flex-grow-1" style="height:6px;" title="' + esc(progressTitle) + '">' +
                                '<div class="progress-bar ' + barColor + '" role="progressbar" style="width:' + pct + '%;" aria-valuenow="' + pct + '" aria-valuemin="0" aria-valuemax="100"></div>' +
                            '</div>' +
                            '<small class="fw-bold text-end" style="min-width:38px;">' + pct + '%</small>' +
                        '</div>';
                    }
                }
            ],
            rowCallback: function(row, data, displayIndex, displayIndexFull) {
                var num = (typeof displayIndexFull === 'number')
                    ? (displayIndexFull + 1)
                    : (displayIndex + 1);
                $('td:eq(0)', row).html(num);
                return row;
            },
            language: {
                search: '_INPUT_',
                searchPlaceholder: 'Cari instansi...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ instansi',
                infoEmpty: 'Menampilkan 0 instansi',
                infoFiltered: '(disaring dari _MAX_ total)',
                zeroRecords: 'Tidak ditemukan instansi yang cocok',
                emptyTable: 'Belum ada data rekapitulasi',
                paginate: {
                    first: '<i class="bx bx-chevrons-left"></i>',
                    previous: '<i class="bx bx-chevron-left"></i>',
                    next: '<i class="bx bx-chevron-right"></i>',
                    last: '<i class="bx bx-chevrons-right"></i>'
                }
            },
            dom: "<'row align-items-center mb-2'<'col-sm-6'l><'col-sm-6 text-sm-end'f>>t<'row align-items-center mt-3'<'col-sm-6'i><'col-sm-6 text-sm-end'p>>"
        });
    }

    function renderDashboard(data) {
        var root = MyApp.$me();

        root.find('.stat-data-pilah').text(data.stats.data_pilah || 0);
        root.find('.stat-instansi').text(data.stats.instansi || 0);
        root.find('.stat-verified').text(data.stats.terverifikasi || 0);
        root.find('.stat-verified-tahun').text(data.selected_tahun > 0 ? '(' + data.selected_tahun + ')' : '');
        root.find('.stat-tahun').text(data.stats.tahun || 0);

        syncTahunFilter(data.selected_tahun);

        allRekap = data.rekap_instansi || [];
        renderRekapTable(allRekap);

        var logRows = '';
        $.each(data.recent_logs || [], function(_, item) {
            logRows += '<li><a href="javascript:void(0)">' +
                '<strong>' + esc(item.username || '-') + '</strong><br>' +
                '<small>' + esc(item.module || '-') + ' / ' + esc(item.action || '-') + '</small>' +
                '<span class="recent-log-date">' + esc(item.date || '') + '</span>' +
            '</a></li>';
        });
        root.find('.recent-logs').html(logRows || '<li><a href="javascript:void(0)" class="text-muted">Belum ada aktivitas</a></li>');
    }

    function loadPdfArea() {
        var root = MyApp.$me();
        var $area = root.find('#pdf-area');

        MyApp.ajax({ option: 'dashboard', action: 'pdf' }).done(function(resp) {
            if (!resp.success) return;

            var html = '';
            if (resp.exists) {
                html += '<div class="pdf-link-wrap d-flex align-items-center gap-2 flex-wrap">' +
                    '<a href="' + esc(resp.url) + '" target="_blank" class="pdf-link">' +
                    '<i class="bx bx-file"></i> Lihat PDF</a>' +
                    '<small class="text-muted pdf-help">Klik "Lihat PDF" untuk membuka dokumen panduan penggunaan sistem</small>' +
                    '</div>';
            } else {
                html += '<small class="text-muted pdf-help">Belum ada PDF. Admin bisa unggah PDF di sebelah.</small>';
            }
            if (resp.is_admin) {
                $area.addClass('admin-mode');
                html += '<label class="admin-upload mb-0">' +
                    '<i class="bx bx-upload"></i> <span>' + (resp.exists ? 'Ganti PDF' : 'Unggah PDF') + '</span>' +
                    '<input type="file" accept=".pdf" style="display:none;" id="pdfFileInput">' +
                    '</label>';
            }
            $area.html(html);

            if (resp.is_admin) {
                $area.off('change', '#pdfFileInput').on('change', '#pdfFileInput', function() {
                    var file = this.files[0];
                    if (!file) return;
                    if (file.type !== 'application/pdf') {
                        MyApp.notify('warning', 'Hanya berkas PDF yang diizinkan.', 'Format Berkas');
                        return;
                    }
                    var fd = new FormData();
                    fd.append('Module', 'Dashboard');
                    fd.append('option', 'dashboard');
                    fd.append('action', 'uploadPdf');
                    fd.append('pdf_file', file);

                    $.ajax({
                        url: 'service.php',
                        method: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function(res) {
                            MyApp.notify(res.success ? 'success' : 'danger', res.msg);
                            if (res.success) {
                                loadPdfArea();
                            }
                        },
                        error: function() {
                            MyApp.notify('danger', 'Terjadi kesalahan saat mengunggah PDF.', 'Gagal Unggah');
                        }
                    });
                });
            }
        });
    }

    MyApp.$me().find('#rekapTahun').off('change').on('change', function() {
        loadDashboard(parseInt($(this).val(), 10) || 0, false);
    });

    loadTahunOptions();
    loadDashboard(0, true);
}());
//# sourceURL=Dashboard.js
