(function () {
    (function () {
        var d = Object.getOwnPropertyDescriptor(String.prototype, 'setTokens');
        if (d && d.enumerable) {
            Object.defineProperty(String.prototype, 'setTokens', {
                value: d.value,
                writable: true,
                configurable: true,
                enumerable: false
            });
        }
    })();

    MyApp.renderMainTpl();
    MyApp.$me.index = 0;
    MyApp.$me.nomor = 0;
    MyApp.$me.dataRow = [];
    MyApp.$me.draw = 0;
    MyApp.$me.aksi = 'add';
    MyApp.$me.dataRowFormat = {};

    var root = MyApp.$me();
    var modalFormat = root.find('#myModalFormatForm');
    var idTahun = modalFormat.find('#idTahun');
    var oTable;

    MyApp.ajax({ option: 'admin', action: 'tahun' }).done(function (resp) {
        if (resp.success && resp.result) {
            idTahun.html('');
            $.each(resp.result, function (index, val) {
                idTahun.append('<option value="' + val + '">' + val + '</option>');
            });
        }
    });

    function loadTable() {
        if (oTable) {
            oTable.destroy();
        }

        oTable = root.find('#datatable_fixed_column').DataTable({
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
                    d.data = root.find('#cb-instansi-filter').val() || 'all';
                }
            },
            columns: [
                { data: 'id_data_pilah', width: '5%' },
                {
                    data: null,
                    width: '70px',
                    orderable: false,
                    render: function (data) {
                        return "<a style='color:#00ce7b;padding: 2px;' href='#' title='Input Data' class='btTambahData'>" +
                            "<i class='bx bx-lock-open bx-md'></i></a>";
                    }
                },
                { data: 'judul_data_pilah' },
                { data: 'instansi' }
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
                .wrap('<div class="input-group" style="width:230px;"></div>');
            root.find('#datatable_fixed_column_filter input[type=search]')
                .before('<span class="input-group-text"><i class="bx bx-search"></i></span>');
        }
        });
        MyApp.$me.selectorTable = oTable;
    }

    loadTable();

    // Filter tipe matriks = opsi statis di HTML (tidak lagi memakai admin_instansi)

    root.find('#btTampil').on('click', function (e) {
        e.preventDefault();
        oTable.ajax.reload(null, false);
    });

    root.find('#btReset').on('click', function (e) {
        e.preventDefault();
        root.find('#cb-instansi-filter').val('all').trigger('change');
        oTable.page.len(20).draw(false);
        oTable.ajax.reload(null, false);
    });

    root.find('#btRefresh').on('click', function () {
        oTable.ajax.reload(null, false);
    });

    modalFormat.on('change', '#idTahun', function () {
        var t = $(this).val();
        if (MyApp.$me.dataRowFormat && MyApp.$me.dataRowFormat.kode_data_pilah) {
            loadFormFormat(MyApp.$me.dataRowFormat, t);
        }
    });

    var loadFormFormat = function (dataRow, tahun) {
        // Default tahun terkini: ambil dari dropdown #idTahun (terisi urut DESC,
        // opsi pertama = tahun aktif terbaru); fallback '2016' bila belum terisi
        var curtahun = tahun || idTahun.val() || '2016';
        MyApp.$me.dataRowFormat = dataRow;
        idTahun.val(curtahun);

        MyApp.ajax({
            option: 'admin',
            action: 'getDataFormat',
            tahun: curtahun,
            id_data_pilah: dataRow.id_data_pilah,
            kode_data_pilah: dataRow.kode_data_pilah
        }).done(function (resp) {
            if (!resp.success) {
                alert(resp.msg);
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
                if (hdr === '-' || hdr === '0') {
                    hdr = '';
                }
                var name = k.nama_kolom ? k.nama_kolom.trim() : '';
                var tipe = k.tipe_kolom ? k.tipe_kolom.trim() : '';

                if (currentGroup === null || currentGroup.header !== hdr || hdr === '') {
                    currentGroup = {
                        header: hdr,
                        cols: []
                    };
                    kolomGroups.push(currentGroup);
                }
                currentGroup.cols.push({
                    kode: k.kode_kolom,
                    nama: name,
                    tipe: tipe
                });
                colspantahun++;
            });

            $.each(kolomGroups, function (gi, group) {
                if (group.header !== '') {
                    kolomParent += "<th class='th-format' colspan='" + group.cols.length + "'>" + group.header + "</th>";
                    $.each(group.cols, function (ci, col) {
                        kolomChild += "<th class='th-format'>" + (col.nama || '-') + "</th>";
                    });
                } else {
                    var col = group.cols[0];
                    kolomParent += "<th class='th-format' rowspan='2'>" + (col.nama || col.header || '-') + "</th>";
                }
            });

            var kolomHeader = "<tr><th class='th-format' rowspan='3'>No</th>" +
                (resp.tampilkan_kapanewon ? "<th class='th-format' rowspan='3'>Kapanewon</th>" : "") +
                "<th class='th-format' rowspan='3'>" +
                (dataRow.header_baris || 'Nama Baris') +
                "</th><th class='th-format' colspan='" + colspantahun + "'>" + curtahun + "</th></tr>" +
                "<tr>" + kolomParent + "</tr>" +
                "<tr>" + kolomChild + "</tr>";

            $.each(resp.result, function (index, val) {
                var no = index + 1;
                td += "<td style='text-align: center'>" + no + "</td>";
                $.each(val, function (i, record) {
                    if (record == null) {
                        record = 0;
                    }
                    if (i != 'kode_baris' && i != 'kode_data_pilah') {
                        if (i == 'nama_baris') {
                            td += "<th style='text-align: left;'>" + record + "</th>";
                        } else if (i == 'kapanewon') {
                            td += "<td style='white-space: nowrap;'>" + record + "</td>";
                        } else {
                            var indexKolom = i.substring(0, i.lastIndexOf('_'));
                            var colObj = MyApp.$me.kolom[indexKolom];
                            if (colObj) {
                                var colName = colObj.nama;
                                var colHeader = colObj.header || '';
                                var isTotalCol = (colObj.tipe === 'jumlah');
                                var isPersenCol = (colObj.tipe || '').toLowerCase().indexOf('persentase:') === 0;
                                var safeHeader = btoa(unescape(encodeURIComponent(colHeader))).replace(/=/g, '');

                                if (isTotalCol) {
                                    td += "<td><input readonly class='gender-total form-control form-control-sm' data-row='" + index + "' data-header='" + safeHeader + "' style='width: 100%;' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                                } else if (isPersenCol) {
                                    td += "<td><input readonly class='gender-persen form-control form-control-sm' data-row='" + index + "' data-header='" + safeHeader + "' style='width: 100%;' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                                } else {
                                    td += "<td><input readonly class='gender-input form-control form-control-sm' data-row='" + index + "' data-header='" + safeHeader + "' style='width: 100%;' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                                }
                            } else {
                                td += "<td><input readonly class='form-control form-control-sm' style='width: 100%;' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                            }
                        }
                    }
                });
                cell += "<tr>" + td + "</tr>";
                td = '';
            });
            var $table = "<table class='table-bordered2 table-bordered'>" + kolomHeader +
                cell + "</table>";
            modalFormat.find('.renderedFormat').html($table);

            modalFormat.find('.renderedFormat .gender-total').each(function () {
                var $totalInput = $(this);
                var row = $totalInput.data('row');
                var header = $totalInput.data('header');

                var $inputs = modalFormat.find('.renderedFormat .gender-input[data-row="' + row + '"][data-header="' + header + '"]');
                var sum = 0;
                $inputs.each(function () {
                    sum += parseFloat($(this).val()) || 0;
                });
                $totalInput.val(sum);
            });

            modalFormat.find('.titleDataFormat').html(dataRow.judul_data_pilah);

            MyApp.ajax({
                option: 'admin',
                action: 'getVerifStatus',
                kode_data_pilah: dataRow.kode_data_pilah,
                tahun: curtahun
            }).done(function (resp) {
                var isVerif = false;
                if (resp.success && resp.is_verified == 1) {
                    isVerif = true;
                }
                modalFormat.find('#chkVerifikasi').prop('checked', isVerif);
                // Modul ini view + verifikasi saja: tabel matriks selalu readonly
                modalFormat.find('.gender-input').prop('readonly', true).css({ 'background-color': '#f5f5f5', 'cursor': 'not-allowed' });
                modalFormat.find('.btSimpanDataFormat').hide();
                if (isVerif) {
                    modalFormat.find('#verified-warning').show();
                    modalFormat.find('#operator-status-group').hide();
                } else {
                    modalFormat.find('#verified-warning').hide();
                    modalFormat.find('#operator-status-group').show();
                    // Set radio button readonly
                    var operatorStatus = resp.operator_status || 0;
                    modalFormat.find('input[name="operator_status"]').prop('checked', false);
                    modalFormat.find('input[name="operator_status"][value="' + operatorStatus + '"]').prop('checked', true);
                }
            });

            modalFormat.find('#chkVerifikasi').off('change').on('change', function () {
                var checked = $(this).is(':checked') ? 1 : 0;
                var instansi = root.find('.cb-instansi-toolbar').val() || 0;
                var $chk = $(this);
                MyApp.confirm('Konfirmasi Status', 'Apakah Anda yakin ingin mengubah status verifikasi data ini?', function () {
                    MyApp.ajax({
                        option: 'admin',
                        action: 'toggleVerif',
                        kode_data_pilah: dataRow.kode_data_pilah,
                        tahun: curtahun,
                        is_verified: checked,
                        id_instansi: instansi
                    }).done(function (res) {
                        if (res.success) {
                            MyApp.notify('success', 'Status verifikasi berhasil diubah.');
                            if (checked) {
                                modalFormat.find('#verified-warning').show();
                                modalFormat.find('#operator-status-group').hide();
                            } else {
                                modalFormat.find('#verified-warning').hide();
                                modalFormat.find('#operator-status-group').show();
                            }
                            // tabel tetap readonly
                        } else {
                            MyApp.notify('danger', res.msg || 'Gagal mengubah status verifikasi.');
                            $chk.prop('checked', !checked);
                        }
                    });
                }, {
                    isDanger: false,
                    confirmButtonText: 'Ya, Ubah',
                    cancelButtonText: 'Batal',
                    onCancel: function () {
                        $chk.prop('checked', !checked);
                    }
                });
            });

            modalFormat.modal('show');
        });
    };

    root.find('#datatable_fixed_column').on('click', '.btTambahData', function () {
        var tr = $(this).closest('tr');
        var dataRow = oTable.row(tr).data();
        if (dataRow) {
            loadFormFormat(dataRow);
        }
    });

    modalFormat.on('input', '.gender-input', function () {
        var $el = $(this);
        var row = $el.data('row');
        var header = $el.data('header');

        var $inputs = modalFormat.find('.gender-input[data-row="' + row + '"][data-header="' + header + '"]');
        var $totalInput = modalFormat.find('.gender-total[data-row="' + row + '"][data-header="' + header + '"]');

        if ($totalInput.length > 0) {
            var sum = 0;
            $inputs.each(function () {
                sum += parseFloat($(this).val()) || 0;
            });
            $totalInput.val(sum);
        }
    });

    modalFormat.on('click', '.btSimpanDataFormat', function () {
        var $form = modalFormat.find('form#formDataFormat');
        var dataObj = {};
        var cells = {};
        // Sel matriks dikirim via 1 param JSON `cells` (hindari 414 & max_input_vars)
        $form.find(':input').each(function () {
            var n = $(this).attr('name');
            if (!n) return;
            if ($(this).closest('.renderedFormat').length) {
                cells[n] = $(this).val();
            } else {
                dataObj[n] = $(this).val();
            }
        });
        dataObj['thun'] = idTahun.val();
        var $dataAll = $.extend(dataObj, MyApp.$me.dataRowFormat);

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
            if (resp.success) {
                alert('Berhasil Menyimpan');
                modalFormat.modal('hide');
                loadTable();
            } else {
                alert(resp.msg || 'Gagal menyimpan data.');
            }
        }).fail(function () {
            alert('Terjadi kesalahan saat menyimpan data.');
        });
    });

    root.find('.modal-backdrop').addClass('hide');
    setTimeout(function () {
        root.find('.overlay').hide();
    }, 500);
}());
//# sourceURL=VerifikasiDataMatrix.js
