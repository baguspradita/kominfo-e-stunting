// Script ini akan dijalankan setelah template utama *.html selesai di-load
(function() {
    MyApp.renderMainTpl();
    var root = MyApp.$me();
    MyApp.$me.dataRow = [];
    MyApp.$me.index = 0;
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    var idForm = root.find('#form_input');
    var cbTahun = root.find('#myModal .cbTahun');
    var selectorBulan = root.find('#myModal .modal-body');

    var resetTableDataTahun = function() {
        for (var i = 1; i <= 12; i++) {
            selectorBulan.find('.data' + i).val('');
            selectorBulan.find('.ket' + i).val('');
            selectorBulan.find('.dikunci' + i).prop('checked', false);
        }
    };

    var loadTableDataTahun = function(dataRow) {
        if (!dataRow) {
            resetTableDataTahun();
            return;
        }
        var params = {
            option: 'admin',
            action: 'getDataPerTahun',
            id_sumber_data: dataRow.kode_sumberdata,
            tahun: cbTahun.val()
        };
        MyApp.ajax(params).done(function(resp) {
            if (resp.success && resp.result) {
                $.each(resp.result, function(index, val) {
                    if (index.indexOf('dikunci') === 0) {
                        selectorBulan.find('.' + index).prop('checked', val == 1);
                    } else if (index.indexOf('ket') === 0) {
                        selectorBulan.find('.' + index).val(val);
                    } else {
                        selectorBulan.find('.' + index).val(formatData(val));
                    }
                });
            }
        });
    };

    cbTahun.html('');
    for (var taun = 2016; taun < 2030; taun++) {
        cbTahun.append('<option value="' + taun + '">' + taun + '</option>');
    }
    cbTahun.on('change', function() {
        loadTableDataTahun(MyApp.$me.dataRowSend);
    });

    var bulanSingkat = ['Jan', 'Feb', 'Mar', 'Aprl', 'Mei', 'Jun', 'Jul', 'Agt', 'Sept', 'Okt', 'Nov', 'Des'];

    var formatData = function(v) {
        if (v === null || v === undefined || v === '') {
            return 0;
        }
        var num = parseFloat(v);
        if (isNaN(num)) {
            return v;
        }
        return String(parseFloat(num.toFixed(3)));
    };

    var bulanColumns = [];
    for (var i = 1; i <= 12; i++) {
        (function(m) {
            bulanColumns.push({
                data: function(val) {
                    return formatData(val['data' + m]);
                },
                title: bulanSingkat[m - 1]
            });
        })(i);
    }

    var initTable = function() {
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
            columns: [
                { data: 'id', width: 5 },
                {
                    data: function(val) {
                        MyApp.$me.dataRow[MyApp.$me.index] = val;
                        var btn = "<button type='button' class='btn btn-xs btn-info btLihatData' data-index='" + MyApp.$me.index + "' title='Lihat Data'><i class='bx bx-search'></i></button> " +
                            "<button type='button' class='btn btn-xs btn-primary btUpdate' data-index='" + MyApp.$me.index + "' title='Update data'><i class='bx bx-edit'></i></button> " +
                            "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index + "' title='Hapus Data'><i class='bx bx-trash'></i></button>";
                        MyApp.$me.index++;
                        return btn;
                    },
                    width: '12%'
                },
                { data: 'kode_sumberdata' },
                { data: 'nama_sumberdata' },
                { data: 'indikator_terlibat' }
            ],
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
            preDrawCallback: function() {
                MyApp.$me.index = 0;
                MyApp.$me.dataRow = [];
            },
            rowCallback: function(row, data, index) {
                $('td:eq(0)', row).html(index + 1);
                return row;
            },
            initComplete: function() {
                var cariField = root.find('input[type=search]');
                cariField.addClass('form-control');
                cariField.attr('placeholder', 'Cari Data');

                var button = '<button data-aksi="refresh" type="button" class="btn btn-sm btn-label-secondary btTop">' +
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
                    '</button>';
                root.find('#datatable_fixed_column_filter').append(button);
                root.find('.btTop').click(function() {
                    var aksi = $(this).data('aksi');
                    if (aksi === 'add') {
                        MyApp.$me.aksi = 'add';
                        idForm[0].reset();
                        resetTableDataTahun();
                        root.find('#myModal').modal('show');
                    } else if (aksi === 'refresh') {
                        MyApp.$me.selectorTable.ajax.reload();
                    } else if (aksi === 'pdf') {
                        export_pdf();
                    } else if (aksi === 'print') {
                        print_hal();
                    }
                });

                var selectortable = root.find('#datatable_fixed_column');
                selectortable.on('click', '.btLihatData', function() {
                    MyApp.$me.aksi = 'view';
                    $('#myModalViewData').modal('show');
                    var rowData = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    MyApp.$me.dataRowSend = rowData;
                    loadViewData(rowData);
                    MyApp.setFormValues($('#myModalViewData form'), rowData);
                });

                selectortable.on('click', '.btUpdate', function() {
                    idForm[0].reset();
                    MyApp.$me.aksi = 'update';
                    var rowData = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    MyApp.$me.dataRowSend = rowData;
                    MyApp.setFormValues(idForm, rowData);
                    resetTableDataTahun();
                    loadTableDataTahun(rowData);
                    root.find('#myModal').modal('show');
                });

                selectortable.on('click', '.btHapus', function() {
                    var rowData = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    var konfirmasi = confirm('Apakah anda yakin ingin menghapus data ' + rowData.id);
                    if (konfirmasi) {
                        hapus(rowData);
                    }
                });
            }
        });
    };

    var loadViewData = function(params) {
        var viewTable = $('#tabel_data_bulan');
        if ($.fn.dataTable.isDataTable(viewTable)) {
            viewTable.DataTable().destroy();
        }
        viewTable.DataTable({
            serverSide: false,
            processing: true,
            destroy: true,
            paging: false,
            bInfo: true,
            bFilter: false,
            ajax: {
                url: 'service.php',
                method: 'POST',
                data: {
                    Module: MyApp.curMod,
                    option: 'admin',
                    action: 'listViewDataBulan',
                    id_sumber_data: params.kode_sumberdata
                }
            },
            columns: [
                { data: 'tahun', width: 5 },
                { data: 'tahun', title: 'Tahun' }
            ].concat(bulanColumns),
            rowCallback: function(row, data, index) {
                $('td:eq(0)', row).html(index + 1);
                return row;
            },
            createdRow: function(row, data, index) {
                if (index % 2 == 0) {
                    $('td', row).slice(1).addClass('highlight2');
                }
            }
        });
    };

    var csrfToken = function() {
        return $('meta[name="csrf-token"]').attr('content') || MyApp.csrfToken || '';
    };

    var export_pdf = function() {
        $('#myModalLoading').modal('show');
        var form = $('<form>', {
            method: 'POST',
            action: 'service.php',
            style: 'display:none',
            target: '_blank'
        });
        $('<input>').attr({ type: 'hidden', name: 'Module' }).val(MyApp.curMod).appendTo(form);
        $('<input>').attr({ type: 'hidden', name: 'option' }).val('admin').appendTo(form);
        $('<input>').attr({ type: 'hidden', name: 'action' }).val('pdf').appendTo(form);
        $('<input>').attr({ type: 'hidden', name: '_csrf_token' }).val(csrfToken()).appendTo(form);
        $('body').append(form);
        form.submit().remove();
        setTimeout(function() {
            $('#myModalLoading').modal('hide');
        }, 1500);
    };

    var print_hal = function() {
        var params = {
            option: 'admin',
            action: 'listPrint'
        };
        MyApp.ajax(params).done(function(resp) {
            if (resp.success) {
                MyApp.loadModuleFile('template/tpl_pdf.html', function(tpl) {
                    var data2 = [];
                    for (var i = 0; i < resp.result.length; i++) {
                        data2[i] = {};
                        data2[i].id = resp.result[i].id;
                        data2[i].kode_sumberdata = resp.result[i].kode_sumberdata;
                        data2[i].nama_sumberdata = resp.result[i].nama_sumberdata;
                    }
                    var dataRow = [];
                    dataRow.value = data2;
                    dataRow.judul = 'Data Print';
                    var rendered = Mustache.render(tpl, dataRow);
                    var win = window.open('', 'Title', 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=1200, height=600');
                    win.document.body.innerHTML = rendered;
                    win.print();
                });
            }
        });
    };

    initTable();

    idForm.submit(function(e) {
        e.preventDefault();
    });

    var simpanData = function() {
        var dataForm = MyApp.getFormValues(idForm);
        var params = {
            option: 'admin',
            action: MyApp.$me.aksi,
            data: dataForm
        };
        MyApp.ajax(params).done(function(resp) {
            if (resp.success == true) {
                root.find('#myModal').modal('hide');
                alert(resp.msg);
                MyApp.$me.selectorTable.ajax.reload();
            } else {
                alert(resp.msg);
            }
        });
    };

    var validator = idForm.validate({
        rules: {
            kode_sumberdata: 'required',
            nama_sumberdata: 'required'
        },
        messages: {
            kode_sumberdata: 'Silahkan Isi Data Kode Sumber Data',
            nama_sumberdata: 'Silahkan Isi Data Sumber Data'
        },
        submitHandler: function() {
            simpanData();
        }
    });

    var hapus = function(dataForm) {
        var params = {
            option: 'admin',
            action: 'delete',
            data: dataForm
        };
        MyApp.ajax(params).done(function(resp) {
            if (resp.success == true) {
                alert(resp.msg);
                MyApp.$me.selectorTable.ajax.reload();
            } else {
                alert(resp.msg);
            }
        });
    };

    root.find('.modal-backdrop').addClass('hide');
    setTimeout(function() {
        MyApp.$me('.overlay').hide();
    }, 500);
}());

//# sourceURL=SumberData.js
