// Script ini akan dijalankan setelah template utama *.html selesai di-load
(function() {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.index2 = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.dataRow2 = [];
    MyApp.$me.draw = 0;
    MyApp.$me.draw2 = 0;
    var root = MyApp.$me();

    var cb = root.find('.cbInstansi');

    /*load daftar instansi*/
    MyApp.ajax({
        option: 'admin',
        action: 'getListInstansi'
    }).done(function(response) {
        var listInstansi = response.list_instansi || [];
        cb.html("<option value=''>--Pilih Instansi--</option>");
        for (var x = 0; x < listInstansi.length; x++) {
            cb.append('<option value="' + listInstansi[x].kode_instansi + '">' +
                listInstansi[x].kode_instansi + '. ' + listInstansi[x].instansi + '</option>');
        }
    });

    var buildTableBase = function() {
        return {
            serverSide: true,
            processing: true,
            destroy: true,
            bInfo: true,
            lengthMenu: [
                [10, 20, 25, 50, -1],
                ['10', '20', '25', '50', 'Semua']
            ],
            pageLength: 20,
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip"
        };
    };

    var initTable1 = function() {
        MyApp.$me.selectorTable = root.find('#datatable_fixed_column').DataTable($.extend(buildTableBase(), {
            ajax: {
                url: 'service.php',
                method: 'POST',
                data: {
                    Module: MyApp.curMod,
                    option: 'admin',
                    action: 'list',
                    kode_instansi: function() {
                        return cb.val();
                    },
                    draw: function() {
                        MyApp.$me.draw++;
                        return MyApp.$me.draw;
                    }
                }
            },
            columns: [{
                    data: 'kode_sumberdata',
                    width: 5
                },
                {
                    data: function(val) {
                        MyApp.$me.dataRow[MyApp.$me.index] = val;
                        var btn = "<button type='button' class='btn btn-xs btn-success btTambahkan' data-index='" + MyApp.$me.index + "' title='Tambahkan data' data-bs-toggle='tooltip'>" +
                            "<i class='bx bx-plus'></i></button>";
                        MyApp.$me.index++;
                        return btn;
                    },
                    width: '8%'
                },
                { data: 'kode_sumberdata' },
                { data: 'sumberdata' }
            ],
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
                    '<button data-aksi="refresh" type="button" class="btn btn-sm btn-label-secondary btTop1">' +
                    '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                    '</button>' +
                    '<button data-aksi="pdf" type="button" class="btn btn-sm btn-warning btTop1">' +
                    '<i class="bx bxs-file-pdf"></i> <span> PDF</span>' +
                    '</button>' +
                    '<button data-aksi="print" type="button" class="btn btn-sm btn-primary btTop1">' +
                    '<i class="bx bx-printer"></i> <span> Print</span>' +
                    '</button>' +
                    '</div>';
                root.find('#datatable_fixed_column_filter').append(button);
                root.find('.btTop1').click(function() {
                    var aksi = $(this).data('aksi');
                    if (aksi === 'refresh') {
                        MyApp.$me.selectorTable.ajax.reload();
                    } else if (aksi === 'pdf') {
                        export_pdf();
                    } else if (aksi === 'print') {
                        print_hal();
                    }
                });

                root.find('#datatable_fixed_column').on('click', '.btTambahkan', function() {
                    if (cb.val() === '') {
                        alert('Anda harus memilih instansi terlebih dahulu');
                        return;
                    }
                    var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                    dataRow.id_instansi = cb.val();
                    var params = {
                        option: 'admin',
                        action: 'tambahkan',
                        data: dataRow
                    };
                    MyApp.ajax(params).done(function(resp) {
                        if (resp.success == true) {
                            alert(resp.msg);
                            MyApp.$me.selectorTable.ajax.reload();
                            MyApp.$me.selectorTable2.ajax.reload();
                        } else {
                            alert(resp.msg);
                        }
                    });
                });
            }
        }));
    };

    var initTable2 = function() {
        MyApp.$me.selectorTable2 = root.find('#datatable_fixed_column2').DataTable($.extend(buildTableBase(), {
            ajax: {
                url: 'service.php',
                method: 'POST',
                data: {
                    Module: MyApp.curMod,
                    option: 'admin',
                    action: 'list2',
                    kode_instansi: function() {
                        return cb.val();
                    },
                    draw: function() {
                        MyApp.$me.draw2++;
                        return MyApp.$me.draw2;
                    }
                }
            },
            columns: [{
                    data: 'kode_sumberdata',
                    width: 5
                },
                {
                    data: function(val) {
                        MyApp.$me.dataRow2[MyApp.$me.index2] = val;
                        var btn = "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index2 + "' title='Hapus data' data-bs-toggle='tooltip'>" +
                            "<i class='bx bx-trash'></i></button>";
                        MyApp.$me.index2++;
                        return btn;
                    },
                    width: '8%'
                },
                { data: 'kode_sumberdata' },
                { data: 'sumberdata' }
            ],
            preDrawCallback: function() {
                MyApp.$me.index2 = 0;
                MyApp.$me.dataRow2 = [];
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
                var cariField = root.find('#datatable_fixed_column2_filter input[type=search]');
                cariField.addClass('form-control');
                cariField.attr('placeholder', 'Cari Data');

                root.find('#datatable_fixed_column2_length label').addClass('d-inline-flex align-items-center gap-2 mb-0');
                root.find('#datatable_fixed_column2_length select')
                    .addClass('form-select form-select-sm')
                    .css({
                        width: 'auto',
                        minWidth: '82px',
                        display: 'inline-block',
                        color: '#566a7f',
                        backgroundColor: '#fff'
                    });

                var button = '<div class="dt-toolbar-actions">' +
                    '<button data-aksi="refresh" type="button" class="btn btn-sm btn-label-secondary btTop2">' +
                    '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                    '</button>' +
                    '</div>';
                root.find('#datatable_fixed_column2_filter').append(button);
                root.find('.btTop2').click(function() {
                    var aksi = $(this).data('aksi');
                    if (aksi === 'refresh') {
                        MyApp.$me.selectorTable2.ajax.reload();
                    }
                });

                root.find('#datatable_fixed_column2').on('click', '.btHapus', function() {
                    var dataRow = MyApp.$me.selectorTable2.row($(this).closest('tr')).data();
                    var konfirmasi = confirm('Apakah anda yakin ingin menghapus sumber data ' + dataRow['kode_sumberdata']);
                    if (konfirmasi) {
                        hapus(dataRow);
                    }
                });
            }
        }));
    };

    initTable1();
    initTable2();

    /*on change cb instansi*/
    cb.on('change', function() {
        MyApp.$me.selectorTable.ajax.reload();
        MyApp.$me.selectorTable2.ajax.reload();
    });

    /*export pdf*/
    var export_pdf = function() {
        var url = 'service.php?Module=' + encodeURIComponent(MyApp.curMod) +
            '&option=admin&action=pdf&kode_instansi=' + encodeURIComponent(cb.val() || '');
        window.open(url, '_blank');
    };

    /*Print Halaman*/
    var print_hal = function() {
        var params = {
            option: 'admin',
            action: 'listPrint',
            kode_instansi: cb.val() || ''
        };
        MyApp.ajax(params).done(function(resp) {
            if (resp.success) {
                MyApp.loadModuleFile('template/tpl_pdf.html', function(tpl) {
                    var dataRow = [];
                    var data2 = [];
                    for (var i = 0; i < resp.result.length; i++) {
                        data2[i] = {};
                        data2[i].nomor = i + 1;
                        data2[i].kode_instansi = resp.result[i].kode_instansi;
                        data2[i].kode_sumberdata = resp.result[i].kode_sumberdata;
                        data2[i].sumberdata = resp.result[i].sumberdata;
                    }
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

    /*hapus data*/
    var hapus = function(dataForm) {
        dataForm.id_instansi = cb.val();
        var params = {
            option: 'admin',
            action: 'delete',
            data: dataForm
        };
        MyApp.ajax(params).done(function(resp) {
            if (resp.success == true) {
                alert(resp.msg);
                MyApp.$me.selectorTable.ajax.reload();
                MyApp.$me.selectorTable2.ajax.reload();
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

//# sourceURL=InstansiSumberdata.js
