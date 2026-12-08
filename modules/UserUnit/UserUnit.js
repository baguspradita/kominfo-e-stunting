// Script ini akan dijalankan setelah template utama *.html selesai di-load
(function () {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    var root = MyApp.$me();
    var cb = root.find('#cbUser');

    var styleInit = function (table) {
        var cariField = table.find('input[type=search]');
        cariField.addClass('form-control');
        cariField.attr('placeholder', 'Cari Data');

        table.find('.dataTables_length label').addClass('d-inline-flex align-items-center gap-2 mb-0');
        table.find('.dataTables_length select')
            .addClass('form-select form-select-sm')
            .css({
                width: 'auto',
                minWidth: '82px',
                display: 'inline-block',
                color: '#566a7f',
                backgroundColor: '#fff'
            });

        table.find('.dataTables_filter label').contents().filter(function () {
            return this.nodeType == 3;
        }).each(function () {
            this.textContent = this.textContent.replace('Search:', '');
        });
    };

    var initTables = function () {
        MyApp.$me.selectorTable = root.find('#datatable_fixed_column').DataTable({
            serverSide: true,
            processing: true,
            destroy: true,
            lengthMenu: [
                [10, 20, 25, 50, -1],
                ['10', '20', '25', '50', 'Semua']
            ],
            pageLength: 10,
            bInfo: true,
            ajax: {
                url: 'service.php',
                method: 'POST',
                data: {
                    Module: MyApp.curMod,
                    option: 'admin',
                    action: 'list',
                    user_id: function () {
                        return cb.val() || '';
                    },
                    draw: function () {
                        MyApp.$me.draw++;
                        return MyApp.$me.draw;
                    }
                }
            },
            columns: [
                {
                    data: 'id_instansi',
                    width: 5
                },
                {
                    data: function (val) {
                        return "<button type='button' class='btn btn-xs btn-primary btTambahkan' title='Tambahkan data' data-bs-toggle='tooltip'><i class='bx bx-plus'></i></button>";
                    },
                    width: '8%'
                },
                { data: 'id_instansi' },
                { data: 'nama_instansi' }
            ],
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1);
                return row;
            },
            drawCallback: function () {
                root.find('[data-bs-toggle="tooltip"]').each(function () {
                    if (window.bootstrap && window.bootstrap.Tooltip) {
                        window.bootstrap.Tooltip.getOrCreateInstance(this);
                    }
                });
            },
            initComplete: function () {
                styleInit(root.find('#datatable_fixed_column').parent());
            }
        });

        MyApp.$me.selectorTable2 = root.find('#datatable_fixed_column2').DataTable({
            serverSide: true,
            processing: true,
            destroy: true,
            lengthMenu: [
                [10, 20, 25, 50, -1],
                ['10', '20', '25', '50', 'Semua']
            ],
            pageLength: 10,
            bInfo: true,
            ajax: {
                url: 'service.php',
                method: 'POST',
                data: {
                    Module: MyApp.curMod,
                    option: 'admin',
                    action: 'list2',
                    user_id: function () {
                        return cb.val() || '';
                    },
                    draw: function () {
                        MyApp.$me.draw++;
                        return MyApp.$me.draw;
                    }
                }
            },
            columns: [
                {
                    data: 'id_instansi',
                    width: 5
                },
                {
                    data: function (val) {
                        return "<button type='button' class='btn btn-xs btn-danger btHapus' title='Hapus data' data-bs-toggle='tooltip'><i class='bx bx-trash'></i></button>";
                    },
                    width: '8%'
                },
                { data: 'id_instansi' },
                { data: 'nama_instansi' }
            ],
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1);
                return row;
            },
            drawCallback: function () {
                root.find('[data-bs-toggle="tooltip"]').each(function () {
                    if (window.bootstrap && window.bootstrap.Tooltip) {
                        window.bootstrap.Tooltip.getOrCreateInstance(this);
                    }
                });
            },
            initComplete: function () {
                styleInit(root.find('#datatable_fixed_column2').parent());
            }
        });
    };

    MyApp.ajax({
        option: 'admin',
        action: 'userList'
    }).done(function (resp) {
        if (resp.success && resp.result) {
            cb.html("<option value=''>--Pilih User--</option>");
            $.each(resp.result, function (index, val) {
                cb.append('<option value="' + val.user_id + '">' + val.user_id + ' - ' + val.nama + '</option>');
            });
        }
        initTables();
    });

    var reloadAll = function () {
        if (MyApp.$me.selectorTable) {
            MyApp.$me.selectorTable.ajax.reload();
        }
        if (MyApp.$me.selectorTable2) {
            MyApp.$me.selectorTable2.ajax.reload();
        }
    };

    cb.on('change', reloadAll);

    root.find('#btRefresh').on('click', reloadAll);

    root.find('#btPdf').on('click', function () {
        var url = 'service.php?Module=' + encodeURIComponent(MyApp.curMod) +
            '&option=admin&action=pdf&user_id=' + encodeURIComponent(cb.val() || '');
        window.open(url, '_blank');
    });

    var tambahkan = function (dataRow) {
        var params = {
            option: 'admin',
            action: 'tambahkan',
            data: {
                user_id: cb.val(),
                id: dataRow.id,
                id_instansi: dataRow.id_instansi
            }
        };
        MyApp.ajax(params).done(function (resp) {
            if (resp.success == true) {
                alert('Penugasan berhasil ditambahkan');
                reloadAll();
            } else {
                alert(resp.msg);
            }
        });
    };

    var hapus = function (dataRow) {
        var params = {
            option: 'admin',
            action: 'delete',
            data: {
                user_id: cb.val(),
                id: dataRow.id,
                id_instansi: dataRow.id_instansi
            }
        };
        MyApp.ajax(params).done(function (resp) {
            if (resp.success == true) {
                alert('Penugasan berhasil dihapus');
                reloadAll();
            } else {
                alert(resp.msg);
            }
        });
    };

    root.find('#datatable_fixed_column').on('click', '.btTambahkan', function () {
        if (cb.val() === '') {
            alert('Anda harus memilih user terlebih dahulu');
            return;
        }
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        tambahkan(dataRow);
    });

    root.find('#datatable_fixed_column2').on('click', '.btHapus', function () {
        if (cb.val() === '') {
            alert('Anda harus memilih user terlebih dahulu');
            return;
        }
        var dataRow = MyApp.$me.selectorTable2.row($(this).closest('tr')).data();
        if (confirm('Apakah anda yakin ingin menghapus penugasan ' + dataRow.nama_instansi + '?')) {
            hapus(dataRow);
        }
    });

    setTimeout(function () {
        MyApp.$me('.overlay').hide();
    }, 500);
}());

//# sourceURL=UserUnit.js
