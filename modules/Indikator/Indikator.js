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
    var exportColumns = [
        { title: 'Kategori', field: 'nama_kategori' },
        { title: 'Aspek', field: 'nama_aspek' },
        { title: 'Sub Aspek', field: 'sub_aspek' },
        { title: 'Kode Indikator', field: 'kode_indikator' },
        { title: 'Nama Indikator', field: 'nama_indikator' },
        { title: 'Satuan', field: 'satuan' }
    ];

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

    var fillSelect = function(select, result, valueField, textField, placeholder) {
        select.empty();
        select.append($('<option>', { value: '', text: placeholder }));
        $.each(result, function(_, item) {
            select.append($('<option>', { value: item[valueField], text: item[textField] }));
        });
    };

    var loadKategori = function() {
        MyApp.ajax({
            option: 'admin',
            action: 'getKategori'
        }).done(function(resp) {
            if (resp.success) {
                fillSelect(root.find('.cbKat'), resp.result, 'kode_kategori', 'nama_kategori', '- Pilih Kategori -');
            }
        });
    };

    var loadAspek = function(kodeKategori, done) {
        MyApp.ajax({
            option: 'admin',
            action: 'getAspek',
            kode_kategori: kodeKategori
        }).done(function(resp) {
            if (resp.success) {
                fillSelect(root.find('.cbAspek'), resp.result, 'kode_aspek', 'nama_aspek', '- Pilih Aspek -');
            }
            if (done) {
                done();
            }
        });
    };

    var loadSubAspek = function(kodeAspek, done) {
        MyApp.ajax({
            option: 'admin',
            action: 'getSubAspek',
            kode_aspek: kodeAspek
        }).done(function(resp) {
            if (resp.success) {
                fillSelect(root.find('.cbSubAspek'), resp.result, 'kode_sub_aspek', 'sub_aspek', '- Pilih Sub Aspek -');
            }
            if (done) {
                done();
            }
        });
    };

    var resetCascade = function() {
        root.find('.cbKat').val('').trigger('change');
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
                data: 'id',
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
            { "data": "nama_kategori" },
            { "data": "nama_aspek" },
            { "data": "sub_aspek" },
            { "data": "kode_indikator" },
            { "data": "nama_indikator" },
            { "data": "satuan" },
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
                    root.find('.modal-title').text('Tambah Data');
                    resetCascade();
                    root.find('#myModal').modal('show');
                    validator.resetForm();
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
                root.find('.modal-title').text('Edit Data');
                root.find('#myModal').modal('show');
                validator.resetForm();
                var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                setCascadeForRow(dataRow);
            });

            selectortable.on('click', '.btHapus', function() {
                var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                var konfirmasi = confirm('Apakah anda yakin ingin menghapus data ' + dataRow['kode_indikator']);
                if (konfirmasi) {
                    hapus(dataRow);
                }
            });
        }
        });
    };

    var setCascadeForRow = function(dataRow) {
        MyApp.setFormValues(idForm, dataRow);
        root.find('.cbKat').val(dataRow.kode_kategori);
        root.find('input[name="kode_kategori"]').val(dataRow.kode_kategori);
        root.find('input[name="kode_aspek"]').val(dataRow.kode_aspek);
        loadAspek(dataRow.kode_kategori, function() {
            root.find('.cbAspek').val(dataRow.kode_aspek);
            loadSubAspek(dataRow.kode_aspek, function() {
                root.find('.cbSubAspek').val(dataRow.kode_sub_aspek);
            });
        });
    };

    var initCascade = function() {
        root.find('.cbKat').on('change', function() {
            var kode = $(this).val();
            root.find('input[name="kode_kategori"]').val(kode);
            root.find('.cbAspek').empty().append($('<option>', { value: '', text: '- Pilih Aspek -' }));
            root.find('.cbSubAspek').empty().append($('<option>', { value: '', text: '- Pilih Sub Aspek -' }));
            if (kode !== '') {
                loadAspek(kode);
            }
        });
        root.find('.cbAspek').on('change', function() {
            var kode = $(this).val();
            root.find('input[name="kode_aspek"]').val(kode);
            root.find('.cbSubAspek').empty().append($('<option>', { value: '', text: '- Pilih Sub Aspek -' }));
            if (kode !== '') {
                loadSubAspek(kode);
            }
        });
    };

    initTable();
    loadKategori();
    initCascade();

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
                        data2[i] = {};
                        data2[i].nama_kategori = resp.result[i].nama_kategori;
                        data2[i].nama_aspek = resp.result[i].nama_aspek;
                        data2[i].sub_aspek = resp.result[i].sub_aspek;
                        data2[i].kode_indikator = resp.result[i].kode_indikator;
                        data2[i].nama_indikator = resp.result[i].nama_indikator;
                        data2[i].satuan = resp.result[i].satuan;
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
            kode_kategori: 'required',
            kode_aspek: 'required',
            kode_sub_aspek: 'required',
            kode_indikator: 'required',
            nama_indikator: 'required'
        },
        messages: {
            kode_kategori: 'Silahkan Pilih Kategori',
            kode_aspek: 'Silahkan Pilih Aspek',
            kode_sub_aspek: 'Silahkan Pilih Sub Aspek',
            kode_indikator: 'Silahkan Isi Data Kode Indikator',
            nama_indikator: 'Silahkan Isi Data Nama Indikator'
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

//# sourceURL=Indikator.js
