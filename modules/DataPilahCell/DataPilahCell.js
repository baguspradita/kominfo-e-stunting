// DataPilahCell.js — Logika modul Data Pilah Cell (CRUD data_pilah_cell)
(function() {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    var root = MyApp.$me();
    var idForm = root.find('#form_input');
    var pilihKode = root.find('#kode_data_pilah');
    var pilihKodeKolom = root.find('#kode_kolom');
    var pilihKodeBaris = root.find('#kode_baris');
    var kolomSaved = '';
    var barisSaved = '';

    // Load dropdown kode data pilah
    MyApp.ajax({
        option: 'admin',
        action: 'getKodePilah'
    }).done(function(resp) {
        if (!resp.success) return;
        $.each(resp.result, function(i, val) {
            pilihKode.append('<option value="' + val.kode_data_pilah + '">' + val.kode_data_pilah + ' : ' + val.judul_data_pilah + '</option>');
        });
    });

    // Load dropdown tahun dari ref_tahun
    MyApp.ajax({
        option: 'admin',
        action: 'listTahun'
    }).done(function(resp) {
        if (resp.success && resp.result) {
            var $tahun = root.find('#tahun');
            $tahun.html('<option value="">-- Pilih Tahun --</option>');
            $.each(resp.result, function(index, val) {
                $tahun.append('<option value="' + val + '">' + val + '</option>');
            });
        }
    });

    // Load dropdown kode kolom & kode baris berdasarkan kode data pilah
    function loadDependents(kodeDataPilah) {
        pilihKodeKolom.html('<option value="">-- Pilih Kode Kolom --</option>');
        pilihKodeBaris.html('<option value="">-- Pilih Kode Baris --</option>');
        if (kodeDataPilah === '') return;

        MyApp.ajax({
            option: 'admin',
            action: 'getKodeKolom',
            kode_data_pilah: kodeDataPilah
        }).done(function(resp) {
            if (!resp.success) return;
            $.each(resp.result, function(i, val) {
                pilihKodeKolom.append('<option value="' + val.kode_kolom + '">' + val.kode_kolom + '</option>');
            });
            if (kolomSaved !== '') {
                pilihKodeKolom.val(kolomSaved);
                kolomSaved = '';
            }
        });

        MyApp.ajax({
            option: 'admin',
            action: 'getKodeBaris',
            kode_data_pilah: kodeDataPilah
        }).done(function(resp) {
            if (!resp.success) return;
            $.each(resp.result, function(i, val) {
                pilihKodeBaris.append('<option value="' + val.kode_baris + '">' + val.kode_baris + ' - ' + val.nama_baris + '</option>');
            });
            if (barisSaved !== '') {
                // Jika baris yang dipilih tidak ada di dropdown, tetap tampilkan
                if (pilihKodeBaris.find('option[value="' + barisSaved + '"]').length === 0) {
                    pilihKodeBaris.append('<option value="' + barisSaved + '">' + barisSaved + ' (dihapus)</option>');
                }
                pilihKodeBaris.val(barisSaved);
                barisSaved = '';
            }
        });
    }

    pilihKode.on('change', function() {
        loadDependents(pilihKode.val());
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
        columns: [{
                data: 'id_data_pilah_cell',
                width: '4%'
            },
            {
                data: function(val) {
                    MyApp.$me.dataRow[MyApp.$me.index] = val;
                    var btn = "<button type='button' class='btn btn-xs btn-primary btUpdate' data-index='" + MyApp.$me.index + "' title='Update data' data-bs-toggle='tooltip'>" +
                        "<i class='bx bx-edit'></i></button> " +
                        "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index + "' title='Hapus Data' data-bs-toggle='tooltip'>" +
                        "<i class='bx bx-trash'></i></button>";
                    MyApp.$me.index++;
                    return btn;
                },
                width: '8%',
                orderable: false
            },
            { data: 'tahun' },
            { data: 'kode_data_pilah' },
            { data: 'kode_kolom' },
            { data: 'kode_baris' },
            { data: 'val' }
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
            // Style length select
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

            // Style search input with icon
            var filterArea = root.find('#datatable_fixed_column_filter');
            var cariField = filterArea.find('input[type=search]');
            cariField.addClass('form-control form-control-sm')
                .attr('placeholder', 'Cari Data')
                .css({ backgroundColor: '#fff', minHeight: '34px', lineHeight: '1', padding: '0.375rem 0.75rem' });
            cariField.wrap('<div class="input-group input-group-sm ms-2" style="width:230px;"></div>');
            cariField.before('<span class="input-group-text"><i class="bx bx-search"></i></span>');

            // Add refresh button (orange) and Tambah Data (blue)
            var button = '<div class="dt-toolbar-actions">' +
                '<button data-aksi="refresh" type="button" class="btn btn-sm btn-warning d-flex align-items-center btTop" style="min-height:34px;line-height:1;padding:0.375rem 0.75rem;">' +
                '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                '</button>' +
                '<button data-aksi="add" type="button" class="btn btn-sm btn-primary d-flex align-items-center btTop" style="min-height:34px;line-height:1;padding:0.375rem 0.75rem;">' +
                '<i class="bx bx-plus"></i> <span> Tambah Data</span>' +
                '</button>' +
                '</div>';
            filterArea.prepend(button);
            root.find('.btTop').click(function() {
                var aksi = $(this).data('aksi');
                if (aksi === 'add') {
                    MyApp.$me.aksi = 'add';
                    root.find('#myModal .modal-title').text('Tambah Data Pilah Cell');
                    idForm[0].reset();
                    root.find('#myModal').modal('show');
                } else if (aksi === 'refresh') {
                    MyApp.$me.selectorTable.ajax.reload();
                }
            });

            root.find('#datatable_fixed_column').on('click', '.btUpdate', function() {
                MyApp.$me.aksi = 'update';
                var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                root.find('#myModal .modal-title').text('Update Data Pilah Cell');
                kolomSaved = dataRow.kode_kolom;
                barisSaved = dataRow.kode_baris;
                MyApp.setFormValues(idForm, dataRow);
                loadDependents(dataRow.kode_data_pilah);
                root.find('#myModal').modal('show');
            });

            root.find('#datatable_fixed_column').on('click', '.btHapus', function() {
                var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
                if (confirm('Apakah anda yakin ingin menghapus data tahun ' + dataRow.tahun + ' kolom ' + dataRow.kode_kolom + ' baris ' + dataRow.kode_baris + '?')) {
                    hapus(dataRow);
                }
            });
        }
    });

    // Simpan form
    idForm.on('click', '.btSimpan', function() {
        if (pilihKode.val() === '') {
            alert('Kode data pilah harus diisi!');
        } else if (pilihKodeKolom.val() === '') {
            alert('Kode kolom harus diisi!');
        } else if (pilihKodeBaris.val() === '') {
            alert('Kode baris harus diisi!');
        } else if (String(root.find('[name=tahun]').val() || '').trim() === '') {
            alert('Tahun harus diisi!');
        } else if (String(root.find('[name=val]').val() || '').trim() === '') {
            alert('Val harus diisi!');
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

    root.find('.modal-backdrop').addClass('hide');
    setTimeout(function() {
        root.find('.overlay').hide();
    }, 500);
}());

//# sourceURL=DataPilahCell.js
