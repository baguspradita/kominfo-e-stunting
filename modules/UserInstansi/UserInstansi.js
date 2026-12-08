// Script ini akan dijalankan setelah template utama *.html selesai di-load
(function () {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    var root = MyApp.$me();
    var idForm = root.find('#form_input');
    var cb = root.find('#cbUser');

    var initTable = function () {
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
                    user_id: function () {
                        return cb.val() || '';
                    },
                    draw: function () {
                        MyApp.$me.draw++;
                        return MyApp.$me.draw;
                    }
                }
            },
            columns: [{
                    data: 'id_instansi',
                    width: 5
                },
                {
                    data: function (val) {
                        var btn = "<button type='button' class='btn btn-xs btn-primary btUpdate' data-index='" + MyApp.$me.index + "' title='Update data' data-bs-toggle='tooltip'><i class='bx bx-edit'></i></button> " +
                            "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index + "' title='Hapus Instansi' data-bs-toggle='tooltip'>" +
                            "<i class='bx bx-trash'></i></button>";
                        MyApp.$me.index++;
                        return btn;
                    },
                    width: '8%'
                },
                {
                    data: function (val) {
                        var checked = (val.assigned == 1 || val.assigned === true) ? 'checked' : '';
                        return "<input type='checkbox' class='form-check-input btTambahkan' id='instansi" + val.id_instansi + "' " + checked + ">";
                    },
                    width: '6%'
                },
                { data: 'id_instansi' },
                { data: 'nama_instansi' }
            ],
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
            preDrawCallback: function () {
                MyApp.$me.index = 0;
                MyApp.$me.dataRow = [];
            },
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

                root.find('.dataTables_filter label').contents().filter(function () {
                    return this.nodeType == 3;
                }).each(function () {
                    this.textContent = this.textContent.replace('Search:', '');
                });

                var button = '<div class="dt-toolbar-actions">' +
                    '<button data-aksi="refresh" type="button" class="btn btn-sm btn-label-secondary btTop">' +
                    '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                    '</button>' +
                    '<button data-aksi="add" type="button" class="btn btn-sm btn-primary btTop">' +
                    '<i class="bx bx-plus"></i> <span> Tambah Instansi</span>' +
                    '</button>' +
                    '</div>';
                root.find('#datatable_fixed_column_filter').append(button);
                root.find('.btTop').click(function () {
                    var aksi = $(this).data('aksi');
                    if (aksi === 'add') {
                        MyApp.$me.aksi = 'add';
                        root.find('.modal-title').html('Tambah Instansi');
                        root.find('#myModal').modal('show');
                        idForm[0].reset();
                        idForm.find('[name="id"]').val('');
                    } else if (aksi === 'refresh') {
                        MyApp.$me.selectorTable.ajax.reload();
                    }
                });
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
        initTable();
    });

    cb.on('change', function () {
        if (MyApp.$me.selectorTable) {
            MyApp.$me.selectorTable.ajax.reload();
        }
    });

    idForm.submit(function (e) {
        e.preventDefault();
    });

    var simpanData = function () {
        if (idForm.find('[name="id_instansi"]').val().trim() === '') {
            alert('Kode instansi harus diisi !');
            return;
        }
        var dataForm = MyApp.getFormValues(idForm);
        var params = {
            option: 'admin',
            action: MyApp.$me.aksi,
            data: dataForm
        };
        MyApp.ajax(params).done(function (resp) {
            if (resp.success == true) {
                root.find('#myModal').modal('hide');
                alert(resp.msg);
                MyApp.$me.selectorTable.ajax.reload();
            } else {
                alert(resp.msg);
            }
        });
    };

    root.find('.btSimpan').on('click', function () {
        simpanData();
    });

    var delInstansi = function (dataForm) {
        var params = {
            option: 'admin',
            action: 'delInstansi',
            data: dataForm
        };
        MyApp.ajax(params).done(function (resp) {
            if (resp.success == true) {
                alert(resp.msg);
                MyApp.$me.selectorTable.ajax.reload();
            } else {
                alert(resp.msg);
            }
        });
    };

    root.find('table').on('click', '.btUpdate', function () {
        MyApp.$me.aksi = 'update';
        root.find('.modal-title').html('Update Data Instansi');
        root.find('#myModal').modal('show');
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        MyApp.setFormValues(idForm, dataRow);
    });

    root.find('table').on('click', '.btHapus', function () {
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        var konfirmasi = confirm('Apakah anda yakin ingin menghapus instansi ' + dataRow.nama_instansi + '?');
        if (konfirmasi) {
            delInstansi(dataRow);
        }
    });

    root.find('#datatable_fixed_column').on('change', 'input.btTambahkan', function () {
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        if (cb.val() === '') {
            alert('Anda harus memilih user terlebih dahulu');
            MyApp.$me.selectorTable.ajax.reload();
            return;
        }
        var data = {
            user_id: cb.val(),
            id_instansi: dataRow.id_instansi
        };
        var action = $(this).is(':checked') ? 'tambahkan' : 'delete';
        MyApp.ajax({
            option: 'admin',
            action: action,
            data: data
        }).done(function (resp) {
            if (resp.success == true) {
                alert(action === 'tambahkan' ? 'Otoritas berhasil ditambahkan' : 'Otoritas berhasil dihapus');
            } else {
                alert(resp.msg);
            }
        });
    });

    root.find('.modal-backdrop').addClass('hide');
    setTimeout(function () {
        MyApp.$me('.overlay').hide();
    }, 500);
}());

//# sourceURL=UserInstansi.js
