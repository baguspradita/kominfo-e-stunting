// Script ini akan dijalankan setelah template utama *.html selesai di-load
(function() {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    var root = MyApp.$me();
    var idForm = root.find('#form_input');
    var enableExport = 'true' === 'true';
    var exportColumns = [{ title: 'Instansi', field: 'nama_instansi' },{ title: 'Tahun', field: 'tahun' },{ title: 'Laki-laki (L)', field: 'l' },{ title: 'Perempuan (P)', field: 'p' }];

    var exportFileName = function(ext) {
        return MyApp.curMod + '-' + new Date().format('yyyymmdd-HHMMss') + '.' + ext;
    };

    var buildSeparatedValue = function(rows) {
        var escapeCell = function(value) {
            value = value == null ? '' : String(value);
            value = value.replace(/"/g, '""');
            return '"' + value + '"';
        };
        var lines = [
            exportColumns.map(function(col) {
                return escapeCell(col.title);
            }).join('\t')
        ];
        $.each(rows, function(_, row) {
            lines.push(exportColumns.map(function(col) {
                return escapeCell(row[col.field]);
            }).join('\t'));
        });
        return lines.join('\n');
    };

    var downloadText = function(filename, content, type) {
        var blob = new Blob([content], { type: type });
        var url = URL.createObjectURL(blob);
        var link = document.createElement('a');
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    };

    var loadPrintRows = function(callback) {
        MyApp.ajax({
            option: 'admin',
            action: 'listPrint'
        }).done(function(resp) {
            if (resp.success) {
                callback(resp.result || []);
            }
        });
    };

    var exportData = function(type) {
        if (type === 'pdf') {
            window.open('service.php?Module=' + encodeURIComponent(MyApp.curMod) + '&option=admin&action=pdf', '_blank');
            return;
        }
        if (type === 'print') {
            print_hal();
            return;
        }
        loadPrintRows(function(rows) {
            var content = buildSeparatedValue(rows);
            if (type === 'copy' && navigator.clipboard) {
                navigator.clipboard.writeText(content);
                alert('Data berhasil disalin');
                return;
            }
            downloadText(exportFileName('xls'), content, 'application/vnd.ms-excel;charset=utf-8');
        });
    };

    var getWindowData = function() {
        if (MyApp.curWindow && MyApp.curWindow.module && MyApp.curWindow.module.data) {
            return MyApp.curWindow.module.data;
        }
        return null;
    };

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
        columns: [{
                data: 'id_data_gender',
                width: 5
            },
            {
                data: function(val) {
                    MyApp.$me.dataRow[MyApp.$me.index] = val;
                    var btn = "<button type='button' class='btn btn-xs btn-primary btUpdate' data-index='" + MyApp.$me.index + "' title='Update data' data-bs-toggle='tooltip'><i class='bx bx-edit'></i></button> " +
                        "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index + "' title='Hapus Data' data-bs-toggle='tooltip'>" +
                        "<i class='bx bx-trash'></i></button>";
                    MyApp.$me.index++;
                    return btn;
                },
                width: '8%'
            },
            {"data": "nama_instansi"},{"data": "tahun"},{"data": "l"},{"data": "p"},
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
        drawCallback: function() {
            root.find('[data-bs-toggle="tooltip"]').each(function() {
                if (window.bootstrap && window.bootstrap.Tooltip) {
                    window.bootstrap.Tooltip.getOrCreateInstance(this);
                }
            });
        },
        initComplete: function() {
            var cariField = root.find('input[type=search]');
            cariField.addClass('form-control');
            cariField.attr('placeholder', 'Cari Data');

            root.find('.dataTables_length label').addClass('d-inline-flex align-items-center gap-2 mb-0');
            root.find('.dataTables_length select')
                .addClass('form-select form-select-sm')
                .css({
                    width: 'auto',
                    minWidth: '82px',
                    display: 'inline-block',
                    color: '#566a7f',
                    backgroundColor: '#fff'
                });

            root.find('.dataTables_filter label').contents().filter(function() {
                return this.nodeType == 3;
            }).each(function() {
                this.textContent = this.textContent.replace('Search:', '');
            });

            var exportButton = '<div class="dropdown dt-export-menu">' +
                '<button class="btn btn-sm buttons-collection btn-label-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">' +
                '<span class="d-flex align-items-center gap-2">' +
                '<i class="icon-base bx bx-export me-sm-1"></i>' +
                '<span class="d-none d-sm-inline-block">Export</span>' +
                '</span>' +
                '</button>' +
                '<div class="dropdown-menu dropdown-menu-end">' +
                '<button data-export="copy" type="button" class="dropdown-item btExport"><i class="bx bx-copy me-2"></i>Copy</button>' +
                '<button data-export="excel" type="button" class="dropdown-item btExport"><i class="bx bx-spreadsheet me-2"></i>Excel</button>' +
                '<button data-export="pdf" type="button" class="dropdown-item btExport"><i class="bx bxs-file-pdf me-2"></i>PDF</button>' +
                '<button data-export="print" type="button" class="dropdown-item btExport"><i class="bx bx-printer me-2"></i>Print</button>' +
                '</div>' +
                '</div>';

            var button = '<div class="dt-toolbar-actions">' +
                '<button data-aksi="refresh" type="button" class="btn btn-sm btn-label-secondary btTop">' +
                '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                '</button>' +
                '<button data-aksi="add" type="button" class="btn btn-sm btn-primary btTop">' +
                '<i class="bx bx-plus"></i> <span> Tambah Data</span>' +
                '</button>' +
                (enableExport ? exportButton : '') +
                '</div>';
            root.find('#datatable_fixed_column_filter').append(button);
            root.find('.btTop').click(function() {
                var aksi = $(this).data('aksi');
                if (aksi === 'add') {
                    MyApp.$me.aksi = 'add';
                    idForm[0].reset();
                    var winData = getWindowData();
                    if (winData && winData.id_data_per_instansi) {
                        idForm.find('[name="id_data_per_instansi"]').val(winData.id_data_per_instansi);
                    }
                    idForm.find('[data-primary-key="1"]').prop('readonly', false);
                    validator.resetForm();
                    root.find('#myModal').modal('show');
                } else if (aksi === 'refresh') {
                    MyApp.$me.selectorTable.ajax.reload();
                }
            });
            root.find('.btExport').click(function() {
                exportData($(this).data('export'));
            });

            var selectortable = root.find('table');
            selectortable.on('click', '.btUpdate', function() {
                idForm[0].reset();
                MyApp.$me.aksi = 'update';
                root.find('#myModal').modal('show');
                validator.resetForm();
                var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                MyApp.setFormValues(idForm, dataRow);
                idForm.find('[data-primary-key="1"]').prop('readonly', true);
            });

            selectortable.on('click', '.btHapus', function() {
                var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                var konfirmasi = confirm('Apakah anda yakin ingin menghapus data ' + dataRow['id_data_gender']);
                if (konfirmasi) {
                    hapus(dataRow);
                }
            });
        }
        });
    };

    initTable();

    idForm.submit(function(e) {
        e.preventDefault();
    });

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
                        data2[i]={};data2[i].nama_instansi = resp.result[i].nama_instansi;data2[i].tahun = resp.result[i].tahun;data2[i].l = resp.result[i].l;data2[i].p = resp.result[i].p;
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
            id_data_per_instansi: 'required',tahun: 'required',l: 'required',p: 'required',
        },
        messages: {
            id_data_per_instansi: 'Silahkan Isi Id Data Per Instansi',tahun: 'Silahkan Isi Tahun',l: 'Silahkan Isi Jumlah Laki-laki',p: 'Silahkan Isi Jumlah Perempuan',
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

//# sourceURL=DataUmumPertahun.js
