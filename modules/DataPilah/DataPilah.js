// DataPilah.js — Logika modul DataPilah (daftar, baris, kolom, pratinjau matriks)
(function() {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    var root = MyApp.$me();
    var idForm = root.find('#form_input');

    var curKode = null; // kode_data_pilah yang sedang di-detail
    var curHeaderBaris = 'Kecamatan/Wilayah';

    // ====================================================================
    // UTILITAS: Tampilkan/sembunyikan section
    // ====================================================================
    function showSection(id) {
        root.find('.dp-section').removeClass('active');
        root.find('#' + id).addClass('active');
    }

    // ====================================================================
    // SECTION 1: DAFTAR DATA PILAH (DataTables)
    // ====================================================================
    var oTable = root.find('#datatable_fixed_column').DataTable({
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
                action: 'list'
            }
        },
        columns: [{
                data: 'id_data_pilah',
                width: '5%'
            },
            {
                data: function(val) {
                    MyApp.$me.dataRow[MyApp.$me.index] = val;
                    var btn = "<button type='button' class='btn btn-xs btn-info btKelolaMatriks' data-index='" + MyApp.$me.index + "'>" +
                        "<i class='bx bx-table'></i></button> ";
                    btn += "<button type='button' class='btn btn-xs btn-primary btUpdate' data-index='" + MyApp.$me.index + "'>" +
                        "<i class='bx bx-edit'></i></button> ";
                    btn += "<button type='button' class='btn btn-xs btn-danger btHapus' data-index='" + MyApp.$me.index + "'>" +
                        "<i class='bx bx-trash'></i></button>";
                    MyApp.$me.index++;
                    return btn;
                },
                width: '12%',
                orderable: false
            },
            { data: 'judul_data_pilah' },
            { data: 'sumber_data', defaultContent: '-' },
            { data: 'kode_data_pilah', width: '10%' },
            { data: 'instansi' },
            {
                data: 'aktif',
                width: '8%',
                render: function(d) {
                    return d == 1 ? '<span class="badge bg-label-success">Ya</span>' : '<span class="badge bg-label-danger">Tidak</span>';
                }
            }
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
            var nativeSearch = filterArea.find('input[type=search]');
            nativeSearch.addClass('form-control form-control-sm')
                .attr('placeholder', 'Cari Data')
                .css({ backgroundColor: '#fff', minHeight: '34px', lineHeight: '1', padding: '0.375rem 0.75rem' });
            nativeSearch.wrap('<div class="input-group input-group-sm ms-2" style="width:230px;"></div>');
            nativeSearch.before('<span class="input-group-text"><i class="bx bx-search"></i></span>');

            // Add buttons: Refresh (orange), Tambah Data (blue)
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
                    root.find('#myModal .modal-title').text('Tambah Data Pilah');
                    idForm[0].reset();
                    idForm.find('input[name="header_baris"]').val('Kecamatan/Wilayah');
                    root.find('#kode_instansi_input').val('');
                    root.find('#cbInstansiDataPilah').val('').trigger('change');
                    idForm.find('input[name="sumber_data"]').val('');
                    // Auto-generate kode_data_pilah
                    MyApp.ajax({ option: 'admin', action: 'listAll' }).done(function (resp) {
                        if (resp.success && resp.result) {
                            var maxKode = 0;
                            $.each(resp.result, function (i, r) {
                                var k = parseInt(r.kode_data_pilah);
                                if (!isNaN(k) && k > maxKode) maxKode = k;
                            });
                            idForm.find('input[name="kode_data_pilah"]').val(maxKode + 1);
                        }
                    });
                    root.find('#myModal').modal('show');
                } else if (aksi === 'refresh') {
                    MyApp.$me.selectorTable.ajax.reload();
                }
            });
        }
    });

    MyApp.$me.selectorTable = oTable;

    // Load instansi dropdown
    var loadInstansi = function () {
        MyApp.ajax({
            option: 'admin',
            action: 'instansi'
        }).done(function (resp) {
            if (resp.success && resp.result) {
                var $cb = root.find('#cbInstansiDataPilah');
                $cb.html('<option value="">-- Pilih Instansi Pengampu --</option>');
                $.each(resp.result, function (i, val) {
                    $cb.append('<option value="' + val.nama_instansi + '" data-kode="' + val.id_instansi + '">' + val.nama_instansi + '</option>');
                });
            }
        });
    };

    // Auto-fill kode_instansi when instansi selected
    root.find('#cbInstansiDataPilah').on('change', function () {
        var $selected = $(this).find(':selected');
        var kode = $selected.data('kode') || '';
        root.find('#kode_instansi_input').val(kode);
    });

    loadInstansi();

    root.find('#datatable_fixed_column').on('click', '.btKelolaMatriks', function() {
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        curKode = dataRow.kode_data_pilah;
        curHeaderBaris = dataRow.header_baris || 'Kecamatan/Wilayah';
        showDetail(dataRow);
    });

    root.find('#datatable_fixed_column').on('click', '.btUpdate', function() {
        MyApp.$me.aksi = 'update';
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        root.find('#myModal .modal-title').text('Update Data Pilah');
        idForm[0].reset();
        MyApp.setFormValues(idForm, dataRow);
        var sumberVal = (dataRow.sumber_data && String(dataRow.sumber_data).trim() !== '') ? dataRow.sumber_data : (dataRow.instansi || '');
        idForm.find('input[name="sumber_data"]').val(sumberVal);

        // Set instansi dropdown
        var $cb = root.find('#cbInstansiDataPilah');
        var instansiVal = dataRow.instansi || '';
        var matched = false;
        if (instansiVal) {
            $cb.val(instansiVal);
            if ($cb.val() === instansiVal) {
                matched = true;
            }
        }
        if (!matched && dataRow.kode_instansi) {
            var $opt = $cb.find('option[data-kode="' + dataRow.kode_instansi + '"]');
            if ($opt.length) {
                $cb.val($opt.val());
                matched = true;
            }
        }
        $cb.trigger('change');

        root.find('#myModal').modal('show');
    });

    root.find('#datatable_fixed_column').on('click', '.btHapus', function() {
        var dataRow = MyApp.$me.selectorTable.row($(this).closest('tr')).data();
        var judul = dataRow && dataRow.judul_data_pilah ? dataRow.judul_data_pilah : 'dataset ini';
        MyApp.confirm('Konfirmasi Hapus', 'Apakah Anda yakin ingin menghapus dataset "' + judul + '"?', function() {
            hapusDataPilah(dataRow);
        });
    });

    // Simpan form data pilah (header)
    idForm.on('click', '.btSimpan', function() {
        var dataForm = MyApp.getFormValues(idForm);
        if (!dataForm.kode_data_pilah || String(dataForm.kode_data_pilah).trim() === '') {
            alert('Kode data pilah harus diisi!');
            return;
        }

        var iVal = dataForm.instansi ? String(dataForm.instansi).trim() : '';
        if (iVal === '') {
            alert('Silakan pilih Instansi Pengampu terlebih dahulu.');
            return;
        }

        var sVal = dataForm.sumber_data ? String(dataForm.sumber_data).trim() : '';
        if (sVal === '') {
            sVal = iVal;
            dataForm.sumber_data = sVal;
            idForm.find('input[name="sumber_data"]').val(sVal);
        }

        var kVal = root.find('#kode_instansi_input').val();
        if (kVal) {
            dataForm.kode_instansi = kVal;
        }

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
    });

    function hapusDataPilah(dataForm) {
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

    /*Export PDF*/
    var export_pdf = function() {
        var url = 'service.php?Module=' + encodeURIComponent(MyApp.curMod) + '&option=admin&action=pdf';
        window.open(url, '_blank');
    };

    /*Print Halaman*/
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
                        data2[i].nomor = i + 1;
                        data2[i].judul_data_pilah = resp.result[i].judul_data_pilah;
                        data2[i].kode_data_pilah = resp.result[i].kode_data_pilah;
                        data2[i].kode_instansi = resp.result[i].kode_instansi;
                        data2[i].instansi = resp.result[i].instansi;
                        data2[i].aktif = resp.result[i].aktif;
                        data2[i].header_baris = resp.result[i].header_baris;
                    }
                    var dataRow = {};
                    dataRow.value = data2;
                    dataRow.judul = 'Data Pilah';
                    var rendered = Mustache.render(tpl, dataRow);
                    var win = window.open('', 'Title', 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=1200, height=600');
                    win.document.body.innerHTML = rendered;
                    win.print();
                });
            }
        });
    };

    // ====================================================================
    // LOAD DROPDOWN TAHUN
    // ====================================================================
    function loadDropdowns() {
        MyApp.ajax({
            option: 'admin',
            action: 'listTahun'
        }).done(function(resp) {
            if (resp.success) {
                var html = '';
                $.each(resp.result, function(i, v) {
                    html += '<option value="' + v.tahun + '">' + v.tahun + '</option>';
                });
                root.find('#cbTahunMatriks').html(html);
                root.find('#cbTahunMatriks').val(new Date().getFullYear());
            }
        });
    }
    loadDropdowns();

    // ====================================================================
    // SECTION 2: DETAIL MATRIKS
    // ====================================================================
    function showDetail(row) {
        root.find('#detailJudul').text(row.judul_data_pilah);
        root.find('#detailKode').text('Kode: ' + row.kode_data_pilah + ' | Instansi: ' + (row.instansi || '-'));
        root.find('.input-kode-dp').val(row.kode_data_pilah);

        var userData = MyApp.userData || {};
        if (userData.isadmin != 1) {
            root.find('.btTambahBaris, .btTambahKolom, .btTambahKecamatan').hide();
            root.find('#panelBaris, #panelKolom').hide();
        } else {
            root.find('.btTambahBaris, .btTambahKolom, .btTambahKecamatan').show();
            root.find('#panelBaris, #panelKolom').show();
        }

        showSection('sectionDetail');
        loadBaris();
        loadKolom();
        loadMatriks();
    }

    // Kembali ke daftar
    root.on('click', '.btKembali', function() {
        curKode = null;
        showSection('sectionDaftar');
        MyApp.$me.selectorTable.ajax.reload();
    });

    // ====================================================================
    // KECAMATAN REFERENCE MODAL
    // ====================================================================
    var kecamatanSleman = [
        'Moyudan', 'Minggir', 'Seyegan', 'Godean', 'Gamping', 'Mlati', 'Depok', 'Berbah',
        'Prambanan', 'Kalasan', 'Ngemplak', 'Ngaglik', 'Sleman', 'Tempel', 'Turi', 'Pakem', 'Cangkringan'
    ];

    // Sumber utama: master wilayah (ref_kapanewon); array di atas hanya fallback
    MyApp.ajax(['admin', 'refKapanewon']).done(function (resp) {
        if (resp && resp.success && resp.result && resp.result.length) {
            kecamatanSleman = resp.result;
            if (root.find('#modalRefBaris').hasClass('show')) {
                renderRefBaris(root.find('#searchRefBaris').val() || '');
            }
        }
    });

    MyApp.ajax(['admin', 'refKapanewonFull']).done(function (resp) {
        if (resp && resp.success && resp.result && resp.result.length) {
            var $cb = root.find('#cbKapanewonBaris');
            $cb.html('<option value="">-- Pilih Kapanewon --</option>');
            $.each(resp.result, function(i, v) {
                $cb.append('<option value="' + v.id + '">Kode ' + v.id + ' - Kapanewon ' + v.nama + '</option>');
            });
        }
    });

    root.on('click', '.btRefBaris', function() {
        renderRefBaris('');
        root.find('#modalRefBaris').modal('show');
    });

    root.on('keyup', '#searchRefBaris', function() {
        renderRefBaris($(this).val());
    });

    function renderRefBaris(search) {
        var html = '';
        var filtered = kecamatanSleman.filter(function(v) {
            return v.toLowerCase().indexOf(search.toLowerCase()) > -1;
        });
        $.each(filtered, function(i, v) {
            html += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + v + '</td>' +
                '<td><button class="btn btn-xs btn-success btPilihKec" data-nama="' + v + '">Pilih</button></td>' +
                '</tr>';
        });
        if (filtered.length == 0) {
            html = '<tr><td colspan="3" class="text-center">Tidak ditemukan</td></tr>';
        }
        root.find('#tableRefBaris tbody').html(html);
    }

    root.on('click', '#tableRefBaris .btPilihKec', function() {
        root.find('#nama_baris_input').val($(this).data('nama'));
        root.find('#modalRefBaris').modal('hide');
    });

    // ====================================================================
    // PANEL BARIS & AUTO CODE
    // ====================================================================
    root.on('click', '.btAutoCode', function() {
        var kapId = root.find('#cbKapanewonBaris').val() || '';
        MyApp.ajax({
            option: 'admin',
            action: 'generateCodeBaris',
            kode_data_pilah: curKode,
            kapanewon_id: kapId
        }).done(function(resp) {
            if (resp.success) {
                root.find('#kode_baris_input').val(resp.code);
            }
        });
    });

    root.on('change', '#cbKapanewonBaris', function() {
        root.find('.btAutoCode').trigger('click');
    });

        root.on('click', '.btAutoCodeKolom', function() {
        var header = root.find('#header_kolom_select').val() || root.find('input[name="header_kolom"]').val();
        root.find('input[name="header_kolom"]').val(header);
        
        MyApp.ajax({
            option: 'admin',
            action: 'generateCodeKolom',
            kode_data_pilah: curKode,
            mode: header ? 'gap' : 'last'
        }).done(function(resp) {
            if (resp.success) {
                root.find('#kode_kolom_input').val(resp.code);
            }
        });
    });

    function refreshDetailHeader(callback) {
        if (!curKode) {
            if (callback) callback();
            return;
        }
        MyApp.ajax({
            option: 'admin',
            action: 'getDetail',
            kode_data_pilah: curKode
        }).done(function(resp) {
            if (resp && resp.success && resp.data) {
                curHeaderBaris = resp.data.header_baris || 'Kecamatan/Wilayah';
            }
            if (callback) callback();
        });
    }

    function loadBaris() {
        refreshDetailHeader(function() {
            var isKalurahan = (curHeaderBaris || '').toLowerCase() === 'kalurahan';
            var $tabel = root.find('#tabelBaris');
            
            if (isKalurahan) {
                $tabel.find('th.col-kapanewon').text('Kapanewon').show();
                $tabel.find('th.col-namabaris').text('Kalurahan');
            } else {
                $tabel.find('th.col-kapanewon').hide();
                $tabel.find('th.col-namabaris').text('Kapanewon');
            }

            MyApp.ajax({
                option: 'admin',
                action: 'listBaris',
                kode_data_pilah: curKode
            }).done(function(resp) {
                if (!resp.success) return;
                var tbody = '';
                $.each(resp.data, function(i, b) {
                    var kapNama = b.kapanewon_nama || '-';
                    var cleanNama = b.nama_baris || '';
                    if (cleanNama.indexOf(' - ') > -1) {
                        var parts = cleanNama.split(' - ');
                        if (!b.kapanewon_nama) kapNama = parts[0];
                        cleanNama = parts.slice(1).join(' - ');
                    }
                    // Format kode: {kode_data_pilah}.{kode_baris tanpa 4 digit prefix 3404}
                    // Kapanewon: ST926.010 | Kalurahan: ST931.010001
                    var kodePrefix = b.kode_data_pilah || curKode;
                    var kodeSuffix = String(b.kode_baris).substring(4);
                    var kodeDisplay = kodePrefix + '.' + kodeSuffix;
                    tbody += '<tr>' +
                        '<td>' + (i + 1) + '</td>' +
                        '<td>' + kodeDisplay + '</td>' +
                        (isKalurahan ? '<td><span class="badge bg-label-info">' + kapNama + '</span></td>' : '') +
                        '<td><strong>' + (isKalurahan ? cleanNama : b.nama_baris) + '</strong></td>' +
                        '<td><button class="btn btn-xs btn-danger btHapusBaris" data-id="' + b.id_data_pilah_baris + '" data-nama="' + b.nama_baris + '" title="Hapus"><i class="bx bx-trash"></i></button></td>' +
                        '</tr>';
                });
                if (resp.data.length === 0) {
                    var colSpanCount = isKalurahan ? 5 : 4;
                    tbody = '<tr><td colspan="' + colSpanCount + '" class="text-center text-muted">Belum ada baris</td></tr>';
                    root.find('.btTambahKecamatan').prop('disabled', false);
                } else {
                    root.find('.btTambahKecamatan').prop('disabled', true);
                }
                root.find('#tabelBaris tbody').html(tbody);
            });
        });
    }

    // Tombol Tambah Kecamatan
    root.on('click', '.btTambahKecamatan', function() {
        root.find('#modalSumberKecamatan').modal('show');
    });

    // Pilihan BPS
    root.on('click', '#modalSumberKecamatan .btPilihBps', function() {
        MyApp.confirm('Konfirmasi Import Wilayah', 'Apakah Anda yakin ingin mengisi daftar baris secara otomatis dengan 17 Kecamatan Sleman BPS?', function() {
            root.find('#modalSumberKecamatan').modal('hide');
            root.find('.overlay').show();
            MyApp.ajax({
                option: 'admin',
                action: 'addKecamatanBps',
                kode_data_pilah: curKode
            }).done(function(resp) {
                root.find('.overlay').hide();
                MyApp.notify(resp.success ? 'success' : 'danger', resp.msg);
                if (resp.success) {
                    loadBaris();
                    loadMatriks();
                }
            });
        }, { isDanger: false, confirmButtonText: 'Ya, Isi Otomatis' });
    });

    // Pilihan Kemendagri
    root.on('click', '#modalSumberKecamatan .btPilihKemendagri', function() {
        MyApp.confirm('Konfirmasi Import Wilayah', 'Apakah Anda yakin ingin mengisi daftar baris secara otomatis dengan 17 Kecamatan Sleman KEMENDAGRI?', function() {
            root.find('#modalSumberKecamatan').modal('hide');
            root.find('.overlay').show();
            MyApp.ajax({
                option: 'admin',
                action: 'addKecamatanKemendagri',
                kode_data_pilah: curKode
            }).done(function(resp) {
                root.find('.overlay').hide();
                MyApp.notify(resp.success ? 'success' : 'danger', resp.msg);
                if (resp.success) {
                    loadBaris();
                    loadMatriks();
                }
            });
        }, { isDanger: false, confirmButtonText: 'Ya, Isi Otomatis' });
    });

    // Pilihan Kalurahan BPS (86 Kalurahan Sleman, terpisah Kapanewon & Kalurahan)
    root.on('click', '#modalSumberKecamatan .btPilihKalurahanBps', function() {
        MyApp.confirm('Konfirmasi Import Wilayah', 'Apakah Anda yakin ingin mengisi daftar baris secara otomatis dengan 86 Kalurahan Sleman BPS? Daftar baris harus kosong.', function() {
            root.find('#modalSumberKecamatan').modal('hide');
            root.find('.overlay').show();
            MyApp.ajax({
                option: 'admin',
                action: 'addKalurahanBps',
                kode_data_pilah: curKode
            }).done(function(resp) {
                root.find('.overlay').hide();
                MyApp.notify(resp.success ? 'success' : 'danger', resp.msg);
                if (resp.success) {
                    loadBaris();
                    loadMatriks();
                }
            });
        }, { isDanger: false, confirmButtonText: 'Ya, Isi Otomatis' });
    });

    // Tombol Tambah Baris
    root.on('click', '.btTambahBaris', function() {
        root.find('#form_baris')[0].reset();
        root.find('#form_baris .input-kode-dp').val(curKode);
        root.find('#modalBaris').modal('show');
        root.find('.btAutoCode').trigger('click');
    });

    // Simpan baris
    root.on('click', '.btSimpanBaris', function() {
        var dataForm = MyApp.getFormValues(root.find('#form_baris'));
        if (!dataForm.kode_baris || !dataForm.nama_baris) {
            alert('Kode dan Nama baris harus diisi!');
            return;
        }
        MyApp.ajax({
            option: 'admin',
            action: 'addBaris',
            data: dataForm
        }).done(function(resp) {
            if (resp.success) {
                root.find('#modalBaris').modal('hide');
                loadBaris();
                loadMatriks();
            } else {
                alert(resp.msg);
            }
        });
    });

    root.on('click', '#tabelBaris .btHapusBaris', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        MyApp.confirm('Konfirmasi Hapus Baris', 'Hapus baris "' + nama + '"? Data cell terkait juga akan dihapus.', function() {
            MyApp.ajax({
                option: 'admin',
                action: 'deleteBaris',
                data: { id_data_pilah_baris: id }
            }).done(function(resp) {
                if (resp.success) {
                    loadBaris();
                    loadMatriks();
                } else {
                    MyApp.notify('danger', resp.msg);
                }
            });
        });
    });

    // ====================================================================
    // PANEL KOLOM
    // ====================================================================
    function loadKolom() {
        MyApp.ajax({
            option: 'admin',
            action: 'listKolom',
            kode_data_pilah: curKode
        }).done(function(resp) {
            if (!resp.success) return;
            var tbody = '';
            $.each(resp.data, function(i, k) {
                var isPersen = typeof k.tipe_kolom === 'string' && k.tipe_kolom.toLowerCase().startsWith('persentase:');
                var isJumlah = (typeof k.tipe_kolom === 'string' && k.tipe_kolom.toLowerCase() === 'jumlah') ||
                    (typeof k.tipe_kolom === 'string' && k.tipe_kolom.indexOf('+') > -1 && !isPersen);
                var tipeText = isPersen ? 'Persentase (%)' : (isJumlah ? 'Jumlah (Auto-Sum)' : 'Biasa');
                var tipeColor = isPersen ? '#8e44ad' : (isJumlah ? '#e67e22' : '#3498db');
                tbody += '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + k.kode_kolom + '</td>' +
                    '<td>' + k.nama_kolom + '</td>' +
                    '<td>' + (k.header_kolom || '-') + '</td>' +
                    '<td><span class="badge" style="background-color: ' + tipeColor + '; color: #fff; font-size: 10px;">' + tipeText + '</span></td>' +
                    '<td><button class="btn btn-xs btn-danger btHapusKolom" data-id="' + k.id_data_pilah_kolom + '" data-nama="' + k.nama_kolom + '" title="Hapus"><i class="bx bx-trash"></i></button></td>' +
                    '</tr>';
            });
            if (resp.data.length === 0) {
                tbody = '<tr><td colspan="6" class="text-center text-muted">Belum ada kolom</td></tr>';
            }
            root.find('#tabelKolom tbody').html(tbody);
        });
    }

function loadHeaderKolom() {
        MyApp.ajax({
            option: 'admin',
            action: 'listHeaderKolom',
            kode_data_pilah: curKode
        }).done(function(resp) {
            if (resp.success && resp.result) {
                var $select = root.find('#header_kolom_select');
                $select.html('<option value="">— Pilih Header —</option>');
                $.each(resp.result, function(i, h) {
                    $select.append('<option value="' + h + '">' + h + '</option>');
                });
            }
        });
    }

    // Load checkbox kolom untuk formula berdasarkan header terpilih
    function loadFormulaCheckboxes() {
        var header = root.find('input[name="header_kolom"]').val();
        var tipe = root.find('#tipe_kolom_select').val();
        var $box = root.find('#formula-checkboxes');

        if (!header || tipe !== 'formula') {
            $box.html('<small class="text-muted">Pilih header terlebih dahulu di atas</small>');
            return;
        }

        MyApp.ajax({
            option: 'admin',
            action: 'listKolomByHeader',
            kode_data_pilah: curKode,
            header_kolom: header
        }).done(function(resp) {
            if (!resp.success || !resp.result || resp.result.length === 0) {
                $box.html('<small class="text-muted">Belum ada kolom lain dengan header ini</small>');
                return;
            }
            var html = '';
            $.each(resp.result, function(i, nama) {
                html += '<div class="form-check form-check-inline">' +
                    '<input class="form-check-input formula-check" type="checkbox" value="' + nama + '" id="fcb_' + i + '">' +
                    '<label class="form-check-label" for="fcb_' + i + '">' + nama + '</label>' +
                    '</div>';
            });
            $box.html(html);

            // Trigger buildFormula saat checkbox berubah
            $box.off('change', '.formula-check').on('change', '.formula-check', function() {
                buildFormula();
            });
        });
    }

    // Bangun string formula dari checkbox yang dicentang
    function buildFormula() {
        var parts = [];
        root.find('#formula-checkboxes .formula-check:checked').each(function() {
            parts.push($(this).val());
        });
        root.find('#tipe_kolom_hidden').val(parts.length > 0 ? parts.join('+') : 'formula');
    }

    // Load dropdown kolom untuk persentase — ambil SEMUA kolom di data pilah
    function loadPersentaseDropdowns() {
        MyApp.ajax({
            option: 'admin',
            action: 'listKolom',
            kode_data_pilah: curKode
        }).done(function(resp) {
            if (!resp.success || !resp.data || resp.data.length === 0) {
                root.find('#pembilang_select').html('<option value="">— Kolom tidak ada —</option>');
                root.find('#penyebut_select').html('<option value="">— Kolom tidak ada —</option>');
                return;
            }
            // Filter kolom yang sendiri juga persentase (hindari circular)
            var items = [];
            $.each(resp.data, function(i, k) {
                var tipe = (k.tipe_kolom || '').toString().toLowerCase();
                if (tipe.indexOf('persentase:') === 0) return;
                items.push(k);
            });

            // Urutkan: jumlah dulu, sisanya
            items.sort(function(a, b) {
                var ta = (a.tipe_kolom || '').toString().toLowerCase();
                var tb = (b.tipe_kolom || '').toString().toLowerCase();
                if (ta === 'jumlah') return -1;
                if (tb === 'jumlah') return 1;
                return 0;
            });

            var html = '<option value="">— Pilih kolom pembilang —</option>';
            $.each(items, function(i, k) {
                html += '<option value="' + k.kode_kolom + '" data-header="' + (k.header_kolom || '') + '">' + (k.nama_kolom || k.kode_kolom) + ' (' + k.kode_kolom + ')</option>';
            });
            root.find('#pembilang_select').html(html);

            html = '<option value="">— Pilih kolom penyebut —</option>';
            $.each(items, function(i, k) {
                html += '<option value="' + k.kode_kolom + '" data-header="' + (k.header_kolom || '') + '">' + (k.nama_kolom || k.kode_kolom) + ' (' + k.kode_kolom + ')</option>';
            });
root.find('#penyebut_select').html(html);

            // Trigger buildPersentase saat dropdown berubah
            root.find('#pembilang_select, #penyebut_select').off('change').on('change', function() {
                buildPersentase();
            });
        });
    }

    function buildPersentase() {
        var pembilang = root.find('#pembilang_select').val();
        var penyebut = root.find('#penyebut_select').val();
        if (!pembilang || !penyebut) {
            root.find('#tipe_kolom_hidden').val('persentase');
        } else {
            root.find('#tipe_kolom_hidden').val('persentase:' + pembilang + '/' + penyebut);
        }
    }

    // Header select → sync + load formula checkbox + trigger gap fill
    root.on('change', '#header_kolom_select', function() {
        var header = $(this).val();
        root.find('input[name="header_kolom"]').val(header);
        loadFormulaCheckboxes();
        root.find('#tipe_kolom_hidden').val('');
        
        if (header !== '') {
            MyApp.ajax({
                option: 'admin',
                action: 'generateCodeKolom',
                kode_data_pilah: curKode,
                mode: 'gap'
            }).done(function(resp) {
                if (resp.success) {
                    root.find('#kode_kolom_input').val(resp.code);
                }
            });
        }
    });

    // Toggle input manual header
    root.on('click', '#btHeaderManual', function() {
        root.find('#header-manual-group').toggle();
        if (root.find('#header-manual-group').is(':visible')) {
            root.find('#header_kolom_manual').focus();
        }
    });

    // Sync input manual header → hidden input
    root.on('input', '#header_kolom_manual', function() {
        root.find('input[name="header_kolom"]').val($(this).val());
    });

    // Tutup input manual header
    root.on('click', '#btHeaderManualClose', function() {
        root.find('#header-manual-group').hide();
        root.find('#header_kolom_manual').val('');
        root.find('#header_kolom_select').trigger('change');
    });

    // Tipe kolom select → tampilkan checkbox formula jika formula, atau dropdown persentase
    root.on('change', '#tipe_kolom_select', function() {
        var val = $(this).val();
        if (val === 'formula') {
            root.find('#tipe_formula_group').show();
            root.find('#tipe_persentase_group').hide();
            loadFormulaCheckboxes();
        } else if (val === 'persentase') {
            root.find('#tipe_persentase_group').show();
            root.find('#tipe_formula_group').hide();
            loadPersentaseDropdowns();
        } else {
            root.find('#tipe_formula_group').hide();
            root.find('#tipe_persentase_group').hide();
            root.find('#tipe_kolom_hidden').val(val);
        }
    });

    // Reset semua saat modal dibuka
    root.on('click', '.btTambahKolom', function() {
        root.find('#form_kolom')[0].reset();
        root.find('#form_kolom .input-kode-dp').val(curKode);
        root.find('#header-manual-group').hide();
        root.find('#header_kolom_manual').val('');
        root.find('input[name="header_kolom"]').val('');
        root.find('#tipe_kolom_select').val('');
        root.find('#tipe_formula_group').hide();
        root.find('#formula-checkboxes').html('<small class="text-muted">Pilih header terlebih dahulu di atas</small>');
        root.find('#tipe_persentase_group').hide();
        root.find('#pembilang_select, #penyebut_select').html('<option value="">— Pilih kolom pembilang —</option><option value="">— Pilih kolom penyebut —</option>');
        root.find('#tipe_kolom_hidden').val('');
        loadHeaderKolom();
        root.find('#modalKolom').modal('show');
        // Trigger auto code tanpa header (gap detection GLOBAL)
        root.find('.btAutoCodeKolom').trigger('click');
    });

    // Simpan kolom
    root.on('click', '.btSimpanKolom', function() {
        // Sync header_kolom before submit
        var header = root.find('#header_kolom_select').val() || root.find('input[name="header_kolom"]').val();
        root.find('input[name="header_kolom"]').val(header);
        
        var dataForm = MyApp.getFormValues(root.find('#form_kolom'));
        if (!dataForm.kode_kolom || !dataForm.nama_kolom) {
            alert('Kode dan Nama kolom harus diisi!');
            return;
        }
        // Validasi: persentase harus ada pembilang & penyebut yang dipilih
        var tipeSelect = root.find('#tipe_kolom_select').val();
        if (tipeSelect === 'persentase') {
            if (!$('#pembilang_select').val() || !$('#penyebut_select').val()) {
                alert('Untuk tipe Persentase, pilih pembilang dan penyebut.');
                return;
            }
        }
        MyApp.ajax({
            option: 'admin',
            action: 'addKolom',
            data: dataForm
        }).done(function(resp) {
            if (resp.success) {
                root.find('#modalKolom').modal('hide');
                loadKolom();
                loadMatriks();
            } else {
                alert(resp.msg);
            }
        });
    });

    root.on('click', '#tabelKolom .btHapusKolom', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        MyApp.confirm('Konfirmasi Hapus Kolom', 'Hapus kolom "' + nama + '"? Data cell terkait juga akan dihapus.', function() {
            MyApp.ajax({
                option: 'admin',
                action: 'deleteKolom',
                data: { id_data_pilah_kolom: id }
            }).done(function(resp) {
                if (resp.success) {
                    loadKolom();
                    loadMatriks();
                } else {
                    MyApp.notify('danger', resp.msg);
                }
            });
        });
    });

    // ====================================================================
    // PREVIEW MATRIKS (live render)
    // ====================================================================
    function loadMatriks() {
        var tahun = root.find('#cbTahunMatriks').val();

        MyApp.ajax({
            option: 'admin',
            action: 'getMatriks',
            kode_data_pilah: curKode,
            tahun: tahun
        }).done(function(resp) {
            if (!resp.success) return;

            var kolom = resp.kolom;
            var baris = resp.baris;

            if (!kolom.length || !baris.length) {
                root.find('#matriksTable').hide();
                root.find('#matriksEmpty').show().text(
                    'Tambahkan baris dan kolom terlebih dahulu untuk melihat matriks. ' +
                    '(Baris: ' + baris.length + ', Kolom: ' + kolom.length + ')'
                );
                return;
            }

            root.find('#matriksEmpty').hide();
            root.find('#matriksTable').show();

            var isKalurahan = (curHeaderBaris || '').toLowerCase() === 'kalurahan';

            var th1 = '<th rowspan="2" style="width:40px;">No</th>';
            if (isKalurahan) {
                th1 += '<th rowspan="2" style="min-width:140px;">Kapanewon</th>';
                th1 += '<th rowspan="2" style="min-width:140px;">Kalurahan</th>';
            } else {
                th1 += '<th rowspan="2" style="min-width:140px;">' + (curHeaderBaris || 'Kapanewon') + '</th>';
            }
            var th2 = '';

            var kolomGroups = [];
            var currentGroup = null;
            $.each(kolom, function(i, k) {
                var hdr = k.header_kolom ? k.header_kolom.trim() : '';
                if (hdr === '-' || hdr === '0') {
                    hdr = '';
                }
                var name = k.nama_kolom ? k.nama_kolom.trim() : '';

                if (currentGroup === null || currentGroup.header !== hdr || hdr === '') {
                    currentGroup = { header: hdr, cols: [] };
                    kolomGroups.push(currentGroup);
                }
                currentGroup.cols.push({ kode: k.kode_kolom, nama: name });
            });

            $.each(kolomGroups, function(gi, group) {
                if (group.header !== '') {
                    th1 += '<th colspan="' + group.cols.length + '">' + group.header + '</th>';
                    $.each(group.cols, function(ci, col) {
                        th2 += '<th>' + (col.nama || '-') + '</th>';
                    });
                } else {
                    var col = group.cols[0];
                    th1 += '<th rowspan="2">' + (col.nama || col.header || '-') + '</th>';
                }
            });

            var html = '<thead><tr>' + th1 + '</tr>';
            if (th2 !== '') {
                html += '<tr>' + th2 + '</tr>';
            }
            html += '</thead>';

            var nameToIndex = {};
            var headerMap = {};
            $.each(kolom, function(i, k) {
                var nm = (k.nama_kolom || '').toString().trim().toLowerCase();
                if (nm !== '') nameToIndex[nm] = i;
                var hdr = (k.header_kolom || '').toString().trim();
                headerMap[hdr] = headerMap[hdr] || [];
                headerMap[hdr].push(i);
            });

            // Petakan kode_kolom -> objek kolom agar cell cocok dengan header,
            // terlepas dari urutan penambahan/penghapusan baris & kolom.
            var kolomByCode = {};
            $.each(kolom, function(i, k) {
                kolomByCode[(k.kode_kolom || '').toString()] = k;
            });

            // Petakan kode_baris -> objek baris untuk lookup cell by kode_kolom.
            var barisByCode = {};
            $.each(baris, function(i, b) {
                var cellByCode = {};
                $.each(b.cells || [], function(ci, c) {
                    cellByCode[(c.kode_kolom || '').toString()] = c;
                });
                barisByCode[(b.kode_baris || '').toString()] = { baris: b, cellByCode: cellByCode };
            });

            html += '<tbody>';
            $.each(baris, function(bi, b) {
                var bKey = (b.kode_baris || '').toString();
                var entry = barisByCode[bKey];
                var cellByCode = entry ? entry.cellByCode : {};

                var kapNama = b.kapanewon_nama || '-';
                var cleanNama = b.nama_baris || '';
                if (cleanNama.indexOf(' - ') > -1) {
                    var parts = cleanNama.split(' - ');
                    if (!b.kapanewon_nama) kapNama = parts[0];
                    cleanNama = parts.slice(1).join(' - ');
                }

                html += '<tr>';
                html += '<td class="text-center">' + (bi + 1) + '</td>';
                if (isKalurahan) {
                    html += '<td>' + kapNama + '</td>';
                    html += '<td><strong>' + cleanNama + '</strong></td>';
                } else {
                    html += '<td>' + b.nama_baris + '</td>';
                }
                // Iterasi sesuai urutan kolom (header), ambil cell by kode_kolom.
                $.each(kolom, function(ci, k) {
                    var col = kolomByCode[(k.kode_kolom || '').toString()] || k;
                    var cell = cellByCode[(k.kode_kolom || '').toString()] || null;
                    var rawVal = (cell && cell.val !== null && cell.val !== '') ? cell.val : null;
                    var display = '-';

                    if (col.tipe_kolom && typeof col.tipe_kolom === 'string' && col.tipe_kolom.indexOf('+') > -1) {
                        var tokens = col.tipe_kolom.split('+');
                        var sum = 0;
                        var any = false;
                        $.each(tokens, function(ti, tok) {
                            var key = tok.toString().trim().toLowerCase();
                            var idx = nameToIndex[key];
                            if (typeof idx !== 'undefined') {
                                var colTok = kolom[idx] || {};
                                var tk = (colTok.kode_kolom || '').toString();
                                var cv = (cellByCode[tk] && cellByCode[tk].val) ? cellByCode[tk].val : null;
                                var num = parseFloat(String(cv || '').replace(/,/g, ''));
                                if (!isNaN(num)) { sum += num; any = true; }
                            }
                        });
                        display = any ? sum : '-';
                    } else if (col.tipe_kolom && typeof col.tipe_kolom === 'string' && col.tipe_kolom.toLowerCase() === 'jumlah') {
                        var hdr2 = (col.header_kolom || '').toString().trim();
                        var indices = headerMap[hdr2] || [];
                        var sum2 = 0;
                        var any2 = false;
                        $.each(indices, function(ii, idx2) {
                            var col2 = kolom[idx2] || {};
                            var tk2 = (col2.kode_kolom || '').toString();
                            var cv = (cellByCode[tk2] && cellByCode[tk2].val) ? cellByCode[tk2].val : null;
                            var num = parseFloat(String(cv || '').replace(/,/g, ''));
                            if (!isNaN(num)) { sum2 += num; any2 = true; }
                        });
                        display = any2 ? sum2 : '-';
                    } else if (col.tipe_kolom && typeof col.tipe_kolom === 'string' && col.tipe_kolom.toLowerCase().startsWith('persentase:')) {
                        // Format: persentase:KODE_BIL1+KODE_BIL2/KODE_SEBUT1+KODE_SEBUT2
                        // Hitung % = sum(pembilang) / sum(penyebut) × 100
                        var formula = col.tipe_kolom.substring('persentase:'.length);
                        var two = formula.split('/');
                        var bilTokens = (two[0] || '').split('+');
                        var sebutTokens = (two[1] || '').split('+');

                        // Helper: ambil total cell dari kolom berdasarkan kode_kolom
                        function getSumByKode(codes) {
                            var s = 0, any = false;
                            $.each(codes, function(ti, tok) {
                                var kode = tok.toString().trim().toLowerCase();
                                var obj = kolomByCode[kode] || null;
                                if (obj) {
                                    var tk = (obj.kode_kolom || '').toString();
                                    var cv = (cellByCode[tk] && cellByCode[tk].val) ? cellByCode[tk].val : null;
                                    var num = parseFloat(String(cv || '').replace(/,/g, ''));
                                    if (!isNaN(num)) { s += num; any = true; }
                                }
                            });
                            return { s: s, any: any };
                        }

                        var bil   = getSumByKode(bilTokens);
                        var sebut = getSumByKode(sebutTokens);

                        if (sebut.any && sebut.s > 0) {
                            var ratio = bil.s / sebut.s * 100;
                            display = ratio.toFixed(2) + '%';
                        } else {
                            display = '-';
                        }
                    } else {
                        display = rawVal !== null ? rawVal : '-';
                    }

                    html += '<td class="text-end">' + display + '</td>';
                });
                html += '</tr>';
            });
            html += '</tbody>';

            root.find('#matriksTable').html(html);
        });
    }

    // Refresh matriks pada perubahan tahun
    root.on('change', '#cbTahunMatriks', function() { loadMatriks(); });
    root.on('click', '.btRefreshMatriks', function() { loadMatriks(); });

    // ====================================================================
    // INIT: sembunyikan overlay loading
    // ====================================================================
    root.find('.modal-backdrop').addClass('hide');
    setTimeout(function() {
root.find('.overlay').hide();
    }, 500);
}());

//# sourceURL=DataPilah.js
