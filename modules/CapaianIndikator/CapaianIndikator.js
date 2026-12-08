// CapaianIndikator.js — Logika modul Capaian Indikator (CRUD capaian_indikator + lihat data per bulan)
(function() {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    MyApp.$me.years = [];
    var root = MyApp.$me();
    var idForm = root.find('#form_input');
    var cbUrusan = root.find('.cbUrusan');
    var fieldIndikator = root.find('.kodeIndikator');

    // Load dropdown urusan (level 1)
    MyApp.ajax({
        option: 'admin',
        action: 'getUrusan'
    }).done(function(resp) {
        if (!resp.success) return;
        $.each(resp.result, function(i, val) {
            cbUrusan.append('<option value="' + val.kode_indikator + '">' + val.kode_indikator + ' - ' + val.indikator + '</option>');
        });
    });

    // On change urusan -> isi awalan kode indikator
    cbUrusan.on('change', function() {
        var val = $(this).val();
        if (val == 0) {
            fieldIndikator.val('');
        } else {
            fieldIndikator.val(val + '.');
        }
        fieldIndikator.focus();
    });

    // On close modal form reset
    root.find('#myModal').on('hidden.bs.modal', function() {
        idForm.trigger('reset');
    });

    // Load daftar tahun -> kolom tahun dinamis
    MyApp.ajax({
        option: 'admin',
        action: 'tahun'
    }).done(function(resp) {
        if (!resp.success) return;
        MyApp.$me.years = resp.result;
        initTable();
    });

    function initTable() {
        // Ambil 5 tahun terakhir (atau jumlah sesuai kebutuhan)
        var lastYears = MyApp.$me.years.slice(-5);
        var thSatuan = root.find('#datatable_fixed_column thead tr th').eq(4);
        $.each(lastYears, function(i, y) {
            thSatuan.after('<th class="dt-num-center">' + y.tahun + '</th>');
        });

        var columns = [{
                data: 'id',
                width: '35px'
            },
            {
                data: function(val) {
                    MyApp.$me.dataRow[MyApp.$me.index] = val;
                    var level = String(val.kode_indikator || '').split('.').length;
                    var btn = "<button type='button' class='btn btn-xs btn-primary btUpdate' data-index='" + MyApp.$me.index + "' title='Update data' data-bs-toggle='tooltip'>" +
                        "<i class='bx bx-edit'></i></button> " +
                        "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index + "' title='Hapus Data' data-bs-toggle='tooltip'>" +
                        "<i class='bx bx-trash'></i></button>";
                    if (level != 1) {
                        btn += " <button type='button' class='btn btn-xs btn-success btRumus' data-index='" + MyApp.$me.index + "' title='Tambah Rumus' data-bs-toggle='tooltip'>" +
                            "<i class='bx bx-qr'></i></button> " +
                            "<button type='button' class='btn btn-xs btn-warning btLihatData' data-index='" + MyApp.$me.index + "' title='Lihat Data Per Bulan' data-bs-toggle='tooltip'>" +
                            "<i class='bx bx-search'></i></button>";
                    }
                    MyApp.$me.index++;
                    return btn;
                },
                className: 'col-aksi',
                width: '125px',
                orderable: false
            },
            { data: 'kode_indikator', className: 'col-kode', width: '85px' },
            { data: 'indikator', className: 'col-indikator' },
            { data: 'satuan', className: 'col-satuan', width: '65px' }
        ];
        $.each(lastYears, function(i, y) {
            columns.push({ data: 't' + y.tahun, className: 'dt-num-center', width: '48px' });
        });
        columns.push({
            className: 'col-rumus',
            data: function(val) {
                var level = String(val.kode_indikator || '').split('.').length;
                var rumus = '';
                if (level != 1 && val.canvas && val.canvas != 'data:,') {
                    rumus = "<img style='max-width:130px;height:auto;' src='" + val.canvas + "'><br><ul style='margin-left:-25px;font-size:10px;margin-bottom:0;'>";
                    $.each(val.sumberdata || [], function(i, sd) {
                        rumus += "<li><b>" + sd.simbol_temp + " = </b>" + sd.sumberdata + "</li>";
                    });
                    rumus += "</ul>";
                }
                return rumus;
            }
        });

        MyApp.$me.selectorTable = root.find('#datatable_fixed_column').DataTable({
            serverSide: true,
            processing: true,
            destroy: true,
            lengthMenu: [
                [10, 20, 25, 50, -1],
                ['10', '20', '25', '50', 'Semua']
            ],
            pageLength: 20,
            bInfo: true,
            ajax: {
                url: 'service.php',
                method: 'POST',
                data: {
                    Module: MyApp.curMod,
                    option: 'admin',
                    action: 'list',
                    draw: function() {
                        MyApp.$me.draw++;
                        return MyApp.$me.draw;
                    }
                }
            },
            columns: columns,
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
            preDrawCallback: function() {
                MyApp.$me.index = 0;
                MyApp.$me.dataRow = [];
            },
            rowCallback: function(row, data, index) {
                $('td:eq(0)', row).html(index + 1);
                return row;
            },
            drawCallback: function() {
                root.find('[data-bs-toggle="tooltip"]').each(function() {
                    if (window.bootstrap && window.bootstrap.Tooltip) {
                        window.bootstrap.Tooltip.getOrCreateInstance(this);
                    }
                });
            },
            initComplete: function() {
                var cariField = root.find('#datatable_fixed_column_filter input[type=search]');
                cariField.addClass('form-control');
                cariField.attr('placeholder', 'Cari Data');

                root.find('#datatable_fixed_column_length label').addClass('d-inline-flex align-items-center gap-2 mb-0');
                root.find('#datatable_fixed_column_length select')
                    .addClass('form-select form-select-sm')
                    .css({
                        width: 'auto',
                        minWidth: '82px',
                        display: 'inline-block',
                        color: '#566a7f',
                        backgroundColor: '#fff'
                    });

                var button = '<div class="dt-toolbar-actions">' +
                    '<button data-aksi="refresh" type="button" class="btn btn-sm btn-label-secondary btTop">' +
                    '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                    '</button>' +
                    '<button data-aksi="add" type="button" class="btn btn-sm btn-primary btTop">' +
                    '<i class="bx bx-plus"></i> <span> Tambah Data</span>' +
                    '</button>' +
                    '<button data-aksi="pdf" type="button" class="btn btn-sm btn-warning btTop">' +
                    '<i class="bx bxs-file-pdf"></i> <span> PDF</span>' +
                    '</button>' +
                    '<button data-aksi="print" type="button" class="btn btn-sm btn-info btTop">' +
                    '<i class="bx bx-printer"></i> <span> Print</span>' +
                    '</button>' +
                    '</div>';
                root.find('#datatable_fixed_column_filter').append(button);
                root.find('.btTop').click(function() {
                    var aksi = $(this).data('aksi');
                    if (aksi === 'add') {
                        MyApp.$me.aksi = 'add';
                        root.find('#myModal .modal-title').text('Tambah Data Capaian Indikator');
                        idForm[0].reset();
                        root.find('#myModal').modal('show');
                    } else if (aksi === 'refresh') {
                        MyApp.$me.selectorTable.ajax.reload();
                    } else if (aksi === 'pdf') {
                        export_pdf();
                    } else if (aksi === 'print') {
                        print_hal();
                    }
                });

                root.find('#datatable_fixed_column').on('click', '.btUpdate', function() {
                    MyApp.$me.aksi = 'update';
                    var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    root.find('#myModal .modal-title').text('Update Data Capaian Indikator');
                    MyApp.setFormValues(idForm, dataRow);
                    root.find('#myModal').modal('show');
                });

                root.find('#datatable_fixed_column').on('click', '.btHapus', function() {
                    var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    if (confirm('Apakah anda yakin ingin menghapus data "' + dataRow.kode_indikator + '"?')) {
                        hapus(dataRow);
                    }
                });

                root.find('#datatable_fixed_column').on('click', '.btRumus', function() {
                    var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    MyApp.openModuleWindow('hitung-rumus', dataRow, 'xl');
                });

                root.find('#datatable_fixed_column').on('click', '.btLihatData', function() {
                    MyApp.$me.aksi = 'view';
                    var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    root.find('#myModalViewData').modal('show');
                    MyApp.setFormValues(root.find('#form_input2'), dataRow);
                    loadViewData(dataRow);
                });
            }
        });
    }

    // Lihat data per bulan (DataTable statis, isi dari admin_listViewDataBulan)
    var loadViewData = function(dataRow) {
        var tableBulan = root.find('#tabel_data_bulan');
        if ($.fn.DataTable.isDataTable(tableBulan)) {
            tableBulan.DataTable().destroy();
        }
        tableBulan.find('tbody').empty();

        MyApp.ajax({
            option: 'admin',
            action: 'listViewDataBulan',
            kode_indikator: dataRow.kode_indikator
        }).done(function(resp) {
            if (!resp.success) return;
            var cols = [{
                    data: 'tahun',
                    width: '5%'
                },
                { data: 'tahun' }
            ];
            var months = ['jan', 'feb', 'mar', 'aprl', 'mei', 'jun', 'jul', 'agt', 'sept', 'okt', 'nov', 'des'];
            $.each(months, function(i, m) {
                cols.push({
                    data: (function(mon) {
                        return function(val) {
                            return (val[mon] === null || typeof val[mon] === 'undefined') ? 0 : val[mon];
                        };
                    })(m)
                });
            });
            tableBulan.DataTable({
                serverSide: false,
                processing: true,
                destroy: true,
                paging: false,
                bInfo: true,
                bFilter: false,
                data: resp.result || [],
                columns: cols,
                rowCallback: function(row, data, index) {
                    $('td:eq(0)', row).html(index + 1);
                    return row;
                }
            });
        });
    };

    // Simpan form
    idForm.on('click', '.btSimpan', function() {
        if (String(fieldIndikator.val() || '').trim() === '') {
            alert('Kode Indikator harus diisi!');
        } else {
            var dataForm = MyApp.getFormValues(idForm);
            MyApp.ajax({
                option: 'admin',
                action: MyApp.$me.aksi,
                data: dataForm
            }).done(function(resp) {
                if (resp.success) {
                    root.find('#myModal').modal('hide');
                    alert(resp.msg);
                    MyApp.$me.selectorTable.ajax.reload();
                } else {
                    alert(resp.msg);
                }
            });
        }
    });

    // Hapus data
    function hapus(dataForm) {
        MyApp.ajax({
            option: 'admin',
            action: 'delete',
            data: dataForm
        }).done(function(resp) {
            if (resp.success) {
                alert(resp.msg);
                MyApp.$me.selectorTable.ajax.reload();
            } else {
                alert(resp.msg);
            }
        });
    }

    // Export PDF
    var export_pdf = function() {
        var url = 'service.php?Module=' + encodeURIComponent(MyApp.curMod) + '&option=admin&action=pdf';
        window.open(url, '_blank');
    };

    // Print halaman
    var print_hal = function() {
        MyApp.ajax({
            option: 'admin',
            action: 'listPrint'
        }).done(function(resp) {
            if (resp.success) {
                MyApp.loadModuleFile('template/tpl_pdf.html', function(tpl) {
                    var data2 = [];
                    for (var i = 0; i < resp.result.length; i++) {
                        data2[i] = {};
                        data2[i].nomor = i + 1;
                        data2[i].kode_indikator = resp.result[i].kode_indikator;
                        data2[i].indikator = resp.result[i].indikator;
                        data2[i].satuan = resp.result[i].satuan;
                        data2[i].keterangan = resp.result[i].keterangan;
                        data2[i].years = [];
                        $.each(resp.years, function(j, y) {
                            data2[i].years.push({
                                tahun: y.tahun,
                                nilai: resp.result[i]['t' + y.tahun]
                            });
                        });
                    }
                    var dataRow = {};
                    dataRow.value = data2;
                    dataRow.judul = 'Capaian Indikator';
                    dataRow.years = resp.years;
                    var rendered = Mustache.render(tpl, dataRow);
                    var win = window.open('', 'Title', 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=1200, height=600');
                    win.document.body.innerHTML = rendered;
                    win.print();
                });
            }
        });
    };

    root.find('.modal-backdrop').addClass('hide');
}());

//# sourceURL=CapaianIndikator.js
