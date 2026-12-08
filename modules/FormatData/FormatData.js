(function () {
    MyApp.renderMainTpl();
    MyApp.$me.dataRowFormat = {};

    var root = MyApp.$me();
    var cbTipe = root.find('#cbTipeWilayah');
    var modalFormat = root.find('#myModalFormatForm');
    var tbl = root.find('#datatable_fixed_column');
    var idTahun = modalFormat.find('#idTahun');
    var isAdmin = false;
    var userInstansiIds = [];
    var oTable;

    // Load tahun
    MyApp.ajax({ option: 'admin', action: 'tahun' }).done(function (resp) {
        if (resp.success && (resp.result || resp.items)) {
            var items = resp.items || resp.result;
            idTahun.html('');
            $.each(items, function (index, item) {
                if (typeof item === 'object' && item !== null) {
                    var val = item.kode_periode || (item.tahun + '-' + (item.semester || 1));
                    var label = item.label || ('Tahun ' + item.tahun + ' Semester ' + (item.semester || 1));
                    idTahun.append('<option value="' + val + '" data-tahun="' + item.tahun + '" data-semester="' + (item.semester || 1) + '">' + label + '</option>');
                } else {
                    idTahun.append('<option value="' + item + '" data-tahun="' + item + '" data-semester="1">' + item + '</option>');
                }
            });
        }
    });

    // Inisialisasi DataTables server-side
    oTable = tbl.DataTable({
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
            data: function (d) {
                d.Module = MyApp.curMod;
                d.option = 'admin';
                d.action = 'list';
                d.data = cbTipe.val() || 'all';
            }
        },
        columns: [
            { data: 'id_data_pilah', width: '5%' },
            {
                data: null,
                width: '70px',
                orderable: false,
                render: function () {
                    return '<button class="btn btn-xs btn-primary btTambahData"><i class="bx bx-plus"></i></button>';
                }
            },
            { data: 'judul_data_pilah' },
            { data: 'instansi' }
        ],
        dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1);
            return row;
        },
        initComplete: function () {
            // Pindahkan pagination (Show entries) ke filter bar
            root.find('#datatable_fixed_column_length').appendTo('#datatable-length-fix');
            root.find('#datatable-length-fix label').addClass('d-flex align-items-center gap-2 mb-0');
            root.find('#datatable-length-fix select')
                .addClass('form-select form-select-sm')
                .css({ width: 'auto', minWidth: '82px', display: 'inline-block', color: '#566a7f', backgroundColor: '#fff', minHeight: '34px' });

            // Pindahkan search bar DataTables ke filter bar
            root.find('#datatable_fixed_column_filter').appendTo('#search-fix');
            root.find('#datatable_fixed_column_filter').addClass('d-flex align-items-center');
            root.find('#datatable_fixed_column_filter label').addClass('d-flex align-items-center gap-2 mb-0');
            root.find('#datatable_fixed_column_filter input[type=search]')
                .addClass('form-control')
                .attr('placeholder', 'Cari Data')
                .css({ backgroundColor: '#fff', minHeight: '34px' });
            root.find('#datatable_fixed_column_filter input[type=search]')
                .wrap('<div class="input-group input-group-sm" style="width:230px;"></div>');
            root.find('#datatable_fixed_column_filter input[type=search]')
                .before('<span class="input-group-text"><i class="bx bx-search"></i></span>');
        }
    });

    // Cek status user (admin / non-admin) — filter tipe matriks aman utk semua
    // user; scope data non-admin tetap ditegakkan server-side.
    MyApp.ajax({ option: 'admin', action: 'checkUser' }).done(function (resp) {
        if (resp.success) {
            oTable.ajax.reload();
        }
    });

    root.find('#btnTampil').on('click', function (e) {
        e.preventDefault();
        oTable.ajax.reload();
    });

    root.find('#btReset').on('click', function (e) {
        e.preventDefault();
        cbTipe.val('all');
        oTable.ajax.reload();
    });

    root.find('#btRefresh').on('click', function () {
        oTable.ajax.reload();
    });

    modalFormat.on('change', '#idTahun', function () {
        var opt = $(this).find('option:selected');
        var th = opt.data('tahun') || $(this).val();
        var sm = opt.data('semester') || 1;
        loadFormFormat(MyApp.$me.dataRowFormat, th, sm);
    });

    // Download template CSV matriks (mengikuti tahun dan semester yang dipilih di
    // dropdown; sel nilai dikosongkan).
    // POST + _csrf_token via form ke iframe tersembunyi (pola ExportExcel):
    // service.php mewajibkan CSRF untuk semua request non-publik, termasuk GET.
    modalFormat.on('click', '#btTemplateCsv', function () {
        var kode = (MyApp.$me.dataRowFormat.kode_data_pilah || '').trim();
        if (!kode) return;
        var opt = idTahun.find('option:selected');
        var tahun = opt.data('tahun') || idTahun.val() || '';
        var semester = opt.data('semester') || 1;
        var $iframe = $('<iframe>', { name: 'formatCsvFrame', style: 'display:none' }).appendTo('body');
        var $form = $('<form>', { method: 'POST', action: 'service.php', target: 'formatCsvFrame' });
        $('<input>', { type: 'hidden', name: 'Module', value: MyApp.curMod }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'option', value: 'admin' }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'action', value: 'templateCsv' }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'kode_data_pilah', value: kode }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'tahun', value: tahun }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'semester', value: semester }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'kode_periode', value: tahun + '-' + semester }).appendTo($form);
        $('<input>', { type: 'hidden', name: '_csrf_token', value: MyApp.csrfToken }).appendTo($form);
        $('body').append($form);
        $form.submit();
        $form.remove();
        setTimeout(function () { $iframe.remove(); }, 60000);
    });

    // Import CSV: klik tombol = buka file picker; saat file dipilih langsung
    // unggah lewat FormData POST (CSRF otomatis via $.ajaxSetup di app/main.js).
    modalFormat.on('click', '#btImportCsv', function () {
        modalFormat.find('#fileImportCsv').val('').trigger('click');
    });

    modalFormat.on('change', '#fileImportCsv', function () {
        var $input = $(this);
        var file = $input[0] && $input[0].files ? $input[0].files[0] : null;
        if (!file) return;
        var kode = (MyApp.$me.dataRowFormat.kode_data_pilah || '').trim();
        if (!kode) { alert('Matriks belum dipilih.'); return; }

        var opt = idTahun.find('option:selected');
        var tahunVal = opt.data('tahun') || idTahun.val() || '';
        var semVal = opt.data('semester') || 1;

        var fd = new FormData();
        fd.append('Module', MyApp.curMod);
        fd.append('option', 'admin');
        fd.append('action', 'importDataFormat');
        fd.append('kode_data_pilah', kode);
        fd.append('tahun', tahunVal);
        fd.append('semester', semVal);
        fd.append('kode_periode', tahunVal + '-' + semVal);
        fd.append('csv_file', file);

        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            cache: false,
            processData: false,
            contentType: false,
            data: fd
        }).done(function (resp) {
            $input.val('');
            if (resp && resp.success) {
                alert(resp.msg || 'Import selesai.');
                loadFormFormat(MyApp.$me.dataRowFormat, tahunVal, semVal);
                oTable.ajax.reload();
            } else {
                alert((resp && resp.msg) || 'Import gagal.');
            }
        }).fail(function () {
            $input.val('');
            alert('Terjadi kesalahan saat mengirim file.');
        });
    });

    tbl.on('click', '.btTambahData', function () {
        var dataRow = oTable.row($(this).closest('tr')).data();
        var opt = idTahun.find('option:selected');
        var th = opt.data('tahun') || idTahun.val() || '2026';
        var sm = opt.data('semester') || 1;
        loadFormFormat(dataRow, th, sm);
    });

    modalFormat.on('click', '.btSimpanDataFormat', function () {
        var $form = modalFormat.find('form#formDataFormat');
        var dataObj = {};
        var cells = {};
        // Sel matriks (dalam .renderedFormat) dikirim via 1 param JSON `cells`
        // agar tidak melanggar max_input_vars; sisanya tetap via data[].
        $form.find(':input').each(function () {
            var n = $(this).attr('name');
            if (!n) return;
            if ($(this).closest('.renderedFormat').length) {
                cells[n] = $(this).val();
            } else {
                dataObj[n] = $(this).val();
            }
        });
        var opt = idTahun.find('option:selected');
        var saveTahun = (MyApp.$me.curTahun) || opt.data('tahun') || idTahun.val();
        var saveSemester = (MyApp.$me.curSemester) || opt.data('semester') || 1;
        if (typeof saveTahun === 'string' && saveTahun.indexOf('-') !== -1) {
            var sp = saveTahun.split('-');
            saveTahun = sp[0];
            saveSemester = sp[1] || saveSemester;
        }

        dataObj['thun'] = saveTahun;
        dataObj['tahun'] = saveTahun;
        dataObj['semester'] = saveSemester;
        dataObj['kode_periode'] = saveTahun + '-' + saveSemester;
        var $dataAll = $.extend(dataObj, MyApp.$me.dataRowFormat);

        // POST: matriks stunting (86 baris x 13 kolom) melewati batas URI
        // Apache bila dikirim via GET (error 414 Request-URI Too Long).
        // Header X-CSRF-Token otomatis dari $.ajaxSetup di app/main.js.
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            cache: false,
            data: {
                Module: MyApp.curMod,
                option: 'admin',
                action: 'updateDataFormat',
                data: $dataAll,
                cells: JSON.stringify(cells)
            }
        }).done(function (resp) {
            if (resp && resp.success) {
                var msg = resp.msg || 'Berhasil Menyimpan';
                if (resp.unverified === true) {
                    msg += '\n\nStatus verifikasi untuk tahun ini dinonaktifkan karena data diubah. Silakan verifikasi ulang bila perlu.';
                }
                alert(msg);
                modalFormat.modal('hide');
                oTable.ajax.reload();
            } else {
                alert((resp && resp.msg) || 'Gagal menyimpan data.');
            }
        }).fail(function () {
            alert('Terjadi kesalahan saat menyimpan data.');
        });
    });

    // ============================================================
    // AUTO-SUM: Deteksi tipe kolom (jumlah / formula dengan +)
    // ============================================================
    var isJumlahTipe = function (tipe) {
        if (typeof tipe !== 'string') return false;
        tipe = tipe.trim();
        return tipe.toLowerCase() === 'jumlah' || tipe.indexOf('+') > -1;
    };

    // Deteksi kolom persentase: tipe_kolom = "persentase:KODE_BIL/KODE_SEBUT"
    var isPersenTipe = function (tipe) {
        return typeof tipe === 'string' && tipe.trim().toLowerCase().indexOf('persentase:') === 0;
    };

    // Bangun nameToIndex: mapping nama_kolom (lowercase) → index kolom di row
    var buildNameToIndex = function (koloms_raw) {
        var map = {};
        $.each(koloms_raw, function (i, k) {
            var name = (k.nama_kolom || '').trim().toLowerCase();
            if (name) map[name] = i;
        });
        return map;
    };

    // Hitung ulang satu baris — baca langsung dari DOM
    var recalcRow = function (row) {
        var koloms_raw = MyApp.$me.koloms_raw || [];
        var kolom = MyApp.$me.kolom || {};

        modalFormat.find('.renderedFormat .gender-total[data-row="' + row + '"]').each(function () {
            var $totalInput = $(this);
            var tipe = $totalInput.data('tipe') || '';
            var header = $totalInput.data('header') || '';
            var sum = 0;

            if (tipe.indexOf('+') > -1) {
                // Formula spesifik: L+P → cari input yang nama_kolom-nya ada di token
                var tokens = tipe.split('+');
                var tokenNames = {};
                $.each(tokens, function (ti, tok) {
                    tokenNames[tok.toString().trim().toLowerCase()] = true;
                });
                modalFormat.find('.renderedFormat .gender-input[data-row="' + row + '"]').each(function () {
                    var namaLower = ($(this).data('nama') || '').trim().toLowerCase();
                    if (tokenNames[namaLower]) {
                        sum += parseFloat($(this).val()) || 0;
                    }
                });
            } else if (tipe.toLowerCase() === 'jumlah') {
                // Jumlah semua input di baris ini dengan header yang SAMA
                modalFormat.find('.renderedFormat .gender-input[data-row="' + row + '"][data-header="' + header + '"]').each(function () {
                    sum += parseFloat($(this).val()) || 0;
                });
            }
            $totalInput.val(sum);
        });
    };

    // Hitung persentase untuk satu baris — baca nilai pembilang/penyebut dari DOM
    var recalcPersenRow = function (row) {
        modalFormat.find('.renderedFormat .gender-persen[data-row="' + row + '"]').each(function () {
            var $p = $(this);
            var formula = $p.data('persen') || '';
            var parts = formula.split('/');
            var getSum = function (tokens) {
                var s = 0, found = false;
                $.each(tokens, function (ti, tok) {
                    tok = (tok || '').toString().trim();
                    if (!tok) return true;
                    var tokNorm = tok.toLowerCase().replace(/_/g, '.');
                    var tokUnder = tok.toLowerCase().replace(/\./g, '_');
                    modalFormat.find('.renderedFormat input[data-row="' + row + '"]').each(function () {
                        var k = ($(this).attr('data-kode') || '').toString().trim();
                        if (!k) return;
                        var kNorm = k.toLowerCase().replace(/_/g, '.');
                        var kUnder = k.toLowerCase().replace(/\./g, '_');
                        if (k.toLowerCase() === tok.toLowerCase() || kNorm === tokNorm || kUnder === tokUnder) {
                            var v = parseFloat(String($(this).val()).replace(/,/g, '')) || 0;
                            s += v;
                            found = true;
                        }
                    });
                });
                return { s: s, found: found };
            };
            var bil = getSum((parts[0] || '').split('+'));
            var sebut = getSum((parts[1] || '').split('+'));
            if (sebut.found && sebut.s > 0) {
                $p.val(((bil.s / sebut.s) * 100).toFixed(2));
            } else if (sebut.found && sebut.s === 0) {
                $p.val('0.00');
            }
        });
    };

    // Hitung ulang semua baris
    var recalcAllTotals = function () {
        var seen = {};
        modalFormat.find('.renderedFormat .gender-total, .renderedFormat .gender-persen').each(function () {
            var row = $(this).data('row');
            if (!seen[row]) {
                seen[row] = true;
                recalcRow(row);
                recalcPersenRow(row);
            }
        });
    };

    var loadFormFormat = function (dataRow, tahun, semester) {
        if (!dataRow) return;
        var opt = idTahun.find('option:selected');
        var curtahun = tahun || opt.data('tahun') || idTahun.val() || '2026';
        var cursemester = semester || opt.data('semester') || 1;

        if (typeof curtahun === 'string' && curtahun.indexOf('-') !== -1) {
            var parts = curtahun.split('-');
            curtahun = parts[0];
            cursemester = parts[1] || cursemester;
        }

        MyApp.$me.dataRowFormat = dataRow;
        MyApp.$me.curTahun = curtahun;
        MyApp.$me.curSemester = cursemester;
        
        // Reset modal: pilih opsi tahun default dan kosongkan rendering
        var targetVal = curtahun + '-' + cursemester;
        if (idTahun.find('option[value="' + targetVal + '"]').length) {
            idTahun.val(targetVal);
        } else if (idTahun.find('option[value="' + curtahun + '"]').length) {
            idTahun.val(curtahun);
        }
        root.find('.renderedFormat').empty();

        MyApp.ajax({
            option: 'admin',
            action: 'getDataFormat',
            tahun: curtahun,
            semester: cursemester,
            kode_periode: targetVal,
            id_data_pilah: dataRow.id_data_pilah,
            kode_data_pilah: dataRow.kode_data_pilah
        }).done(function (resp) {
            if (!resp.success) {
                alert(resp.msg || 'Gagal memuat format data');
                return;
            }
            var cell = '';
            var td = '';
            MyApp.$me.kolom = resp.kolom;
            var colspantahun = 0;
            var kolomChild = "";
            var kolomParent = "";

            var kolomGroups = [];
            var currentGroup = null;
            $.each(resp.koloms_raw, function (i, k) {
                var hdr = k.header_kolom ? k.header_kolom.trim() : '';
                if (hdr === '-' || hdr === '0') hdr = '';
                var name = k.nama_kolom ? k.nama_kolom.trim() : '';
                var tipe = k.tipe_kolom ? k.tipe_kolom.trim() : '';

                if (currentGroup === null || currentGroup.header !== hdr || hdr === '') {
                    currentGroup = { header: hdr, cols: [] };
                    kolomGroups.push(currentGroup);
                }
                currentGroup.cols.push({ kode: k.kode_kolom, nama: name, tipe: tipe });
                colspantahun++;
            });

            $.each(kolomGroups, function (gi, group) {
                if (group.header !== '') {
                    kolomParent += "<th class='th-format' colspan='" + group.cols.length + "'>" + group.header + "</th>";
                    $.each(group.cols, function (ci, col) {
                        var colStyle = '';
                        if (isPersenTipe(col.tipe) || (col.nama && col.nama.trim() === '%')) {
                            colStyle = " style='min-width: 72px; text-align: center;'";
                        }
                        kolomChild += "<th class='th-format'" + colStyle + ">" + (col.nama || '-') + "</th>";
                    });
                } else {
                    var col = group.cols[0];
                    var colStyle = '';
                    if (isPersenTipe(col.tipe) || (col.nama && col.nama.trim() === '%') || (group.header && group.header.trim() === '%')) {
                        colStyle = " style='min-width: 72px; text-align: center;'";
                    }
                    kolomParent += "<th class='th-format' rowspan='2'" + colStyle + ">" + (col.nama || col.header || '-') + "</th>";
                }
            });

            var headerLabel = 'Tahun ' + curtahun + ' Semester ' + cursemester;
            var kolomHeader = "<tr><th class='th-format' rowspan='3'>No</th>" +
                (resp.tampilkan_kapanewon ? "<th class='th-format' rowspan='3'>Kapanewon</th>" : "") +
                "<th class='th-format' rowspan='3'>" +
                MyApp.$me.dataRowFormat.header_baris +
                "</th><th class='th-format' colspan='" + colspantahun + "'>" + headerLabel + "</th></tr>" +
                "<tr>" + kolomParent + "</tr>" +
                "<tr>" + kolomChild + "</tr>";

            // Map alias kode (dot→underscore) → kode_kolom asli, untuk lookup pembilang/penyebut persentase
            var kodeByAlias = {};
            $.each(resp.koloms_raw || [], function (i, k) {
                var alias = String(k.kode_kolom).replace(/\./g, '_');
                kodeByAlias[alias] = k.kode_kolom;
                kodeByAlias[alias.toLowerCase()] = k.kode_kolom;
                kodeByAlias[alias.toUpperCase()] = k.kode_kolom;
            });

            $.each(resp.result, function (index, val) {
                var no = index + 1;
                td += "<td style='text-align: center'>" + no + "</td>";
                $.each(val, function (i, record) {
                    if (record == null) record = 0;
                    if (i !== 'kode_baris' && i !== 'kode_data_pilah') {
                        if (i === 'nama_baris') {
                            td += "<th style='text-align: left;'>" + record + "</th>";
                        } else if (i === 'kapanewon') {
                            td += "<td style='white-space: nowrap;'>" + record + "</td>";
                        } else {
                            var indexKolom = i.substring(0, i.lastIndexOf('_'));
                            var colObj = MyApp.$me.kolom[indexKolom] || MyApp.$me.kolom[indexKolom.toLowerCase()] || MyApp.$me.kolom[indexKolom.toUpperCase()];
                            if (colObj) {
                                var tipe = colObj.tipe || '';
                                var kodeKolom = kodeByAlias[indexKolom] || kodeByAlias[indexKolom.toLowerCase()] || kodeByAlias[indexKolom.toUpperCase()] || indexKolom;
                                if (isPersenTipe(tipe)) {
                                    var persenFormula = tipe.trim().substring('persentase:'.length);
                                    td += "<td><input readonly class='gender-persen form-control form-control-sm' style='min-width: 72px; text-align: center; font-weight: 600;' data-row='" + index + "' data-kode='" + kodeKolom + "' data-persen='" + persenFormula + "' data-header='" + (colObj.header || '') + "' data-nama='" + (colObj.nama || '') + "' name='" + i + "_" + index + "' value='" + (record != null && record !== '' ? record : '') + "' title=''" + "/></td>";
                                } else if (isJumlahTipe(tipe)) {
                                    td += "<td><input readonly class='gender-total form-control form-control-sm' data-row='" + index + "' data-tipe='" + tipe + "' data-kode='" + kodeKolom + "' data-header='" + (colObj.header || '') + "' data-nama='" + (colObj.nama || '') + "' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                                } else {
                                    td += "<td><input class='gender-input form-control form-control-sm' data-row='" + index + "' data-kode='" + kodeKolom + "' data-header='" + (colObj.header || '') + "' data-nama='" + (colObj.nama || '') + "' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                                }
                            } else {
                                td += "<td><input class='form-control form-control-sm' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                            }
                        }
                    }
                });
                cell += "<tr>" + td + "</tr>";
                td = '';
            });
            root.find('.renderedFormat').html("<table class='table-bordered table-bordered2'>" + kolomHeader + cell + "</table>");

            // Simpan data untuk recalculate
            MyApp.$me.koloms_raw = resp.koloms_raw || [];
            MyApp.$me.lastResult = resp.result || [];
            MyApp.$me.nameToIndex = buildNameToIndex(resp.koloms_raw || []);

            // Bangun headerMap: header → [indices of koloms_raw]
            var hMap = {};
            $.each(resp.koloms_raw || [], function (i, k) {
                var hdr = (k.header_kolom || '').trim();
                if (hdr && hdr !== '-' && hdr !== '0') {
                    if (!hMap[hdr]) hMap[hdr] = [];
                    hMap[hdr].push(i);
                }
            });
            MyApp.$me.headerMap = hMap;

            // Recalculate totals (initial)
            recalcAllTotals();

            // Live recalculate — delegasi dari document
            $(document).off('input.keyupGender keyup.keyupGender', '.gender-input');
            $(document).on('input.keyupGender keyup.keyupGender', '.gender-input', function () {
                var r = $(this).data('row');
                recalcRow(r);
                recalcPersenRow(r);
            });

            root.find('.titleDataFormat').html(MyApp.$me.dataRowFormat.judul_data_pilah);

            // Gate verifikasi pada jalur input matriks sengaja dinonaktifkan
            // (lihat catatan pada admin_updateDataFormat). Status verifikasi
            // tidak lagi mengunci field atau menyembunyikan tombol Simpan.
            MyApp.ajax({
                option: 'admin',
                action: 'getVerifStatus',
                kode_data_pilah: MyApp.$me.dataRowFormat.kode_data_pilah,
                tahun: curtahun,
                semester: cursemester,
                kode_periode: curtahun + '-' + cursemester
            }).done(function (resp) {
                root.find('.gender-input').prop('readonly', false)
                    .css({ 'background-color': '', 'cursor': '' });
                root.find('.btSimpanDataFormat').show();
            });

            modalFormat.modal('show');

            // Matriks siap => aktifkan tombol CSV (download template/import)
            root.find('#btTemplateCsv').prop('disabled', false);
            root.find('#btImportCsv').prop('disabled', false);
        });
    };
    
    setTimeout(function () { root.find('.overlay').hide(); }, 500);
}());
//# sourceURL=FormatData.js