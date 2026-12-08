(function () {
    MyApp.renderMainTpl();

    var root = MyApp.$me();
    var modalFormat = $('#myModalFormatForm');
    var idTahun = modalFormat.find('#idTahun');
    var cbTipe = root.find('#cbTipeWilayahFix');
    var currentDataRow = null;
    var oTable;

    // Load tahun
    MyApp.ajax({ option: 'admin', action: 'tahun' }).done(function (resp) {
        if (resp.success && resp.result) {
            idTahun.html('');
            $.each(resp.result, function (index, val) {
                idTahun.append('<option value="' + val + '">' + val + '</option>');
            });
        }
    });

    // Filter tipe matriks = opsi statis di HTML (tidak lagi memakai admin_instansi)

    oTable = root.find('#tabel-gender-fix').DataTable({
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
                    return '<button class="btn btn-xs btn-info btView"><i class="bx bx-search"></i></button>';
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
            root.find('#tabel-gender-fix_length').appendTo('#datatable-length-fix');
            root.find('#datatable-length-fix label').addClass('d-flex align-items-center gap-2 mb-0');
            root.find('#datatable-length-fix select')
                .addClass('form-select form-select-sm')
                .css({ width: 'auto', minWidth: '82px', display: 'inline-block', color: '#566a7f', backgroundColor: '#fff', minHeight: '34px' });

            // Pindahkan search bar DataTables ke filter bar
            root.find('#tabel-gender-fix_filter').appendTo('#search-fix');
            root.find('#tabel-gender-fix_filter').addClass('d-flex align-items-center');
            root.find('#tabel-gender-fix_filter label').addClass('d-flex align-items-center gap-2 mb-0');
            root.find('#tabel-gender-fix_filter input[type=search]')
                .addClass('form-control')
                .attr('placeholder', 'Cari Data')
                .css({ backgroundColor: '#fff', minHeight: '34px' });
            root.find('#tabel-gender-fix_filter input[type=search]')
                .wrap('<div class="input-group input-group-sm" style="width:230px;"></div>');
            root.find('#tabel-gender-fix_filter input[type=search]')
                .before('<span class="input-group-text"><i class="bx bx-search"></i></span>');
        }
    });

    // Filter buttons
    root.find('#btnTampilFix').on('click', function (e) {
        e.preventDefault();
        oTable.ajax.reload();
    });

    root.find('#btResetFix').on('click', function (e) {
        e.preventDefault();
        cbTipe.val('all');
        oTable.ajax.reload();
    });

    root.find('#btRefreshFix').on('click', function () {
        oTable.ajax.reload();
    });

    // Hapus search bar manual karena DataTables sudah punya
    root.find('#searchTableFix').parent().hide();

    root.find('#tabel-gender-fix').on('click', '.btView', function (e) {
        e.preventDefault();
        var dataRow = oTable.row($(this).closest('tr')).data();
        currentDataRow = dataRow;
        loadFormFormat(currentDataRow, idTahun.val() || '2016');
    });

    modalFormat.on('change', '#idTahun', function () {
        if (currentDataRow) loadFormFormat(currentDataRow, $(this).val());
    });

    var loadFormFormat = function (dataRow, tahun) {
        var curtahun = tahun || '2016';
        idTahun.val(curtahun);

        MyApp.ajax({
            option: 'admin',
            action: 'getDataFormat',
            tahun: curtahun,
            id_data_pilah: dataRow.id || dataRow.id_data_pilah,
            kode_data_pilah: dataRow.kode_data_pilah
        }).done(function (resp) {
            if (!resp.success) { alert(resp.msg); return; }

            var td = '';
            var cell = '';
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
                        kolomChild += "<th class='th-format'>" + (col.nama || '-') + "</th>";
                    });
                } else {
                    var col = group.cols[0];
                    kolomParent += "<th class='th-format' rowspan='2'>" + (col.nama || col.header || '-') + "</th>";
                }
            });

            var kolomHeader = "<tr><th class='th-format' rowspan='3'>No</th>" + (resp.tampilkan_kapanewon ? "<th class='th-format' rowspan='3'>Kapanewon</th>" : "") + "<th class='th-format' rowspan='3'>" + (dataRow.header_baris || 'Nama Baris') + "</th><th class='th-format' colspan='" + colspantahun + "'>" + curtahun + "</th></tr>" +
                "<tr>" + kolomParent + "</tr>" +
                "<tr>" + kolomChild + "</tr>";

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
                            td += "<td><input readonly class='gender-input form-control form-control-sm' data-row='" + index + "' name='" + i + "_" + index + "' value='" + record + "'/></td>";
                        }
                    }
                });
                cell += "<tr>" + td + "</tr>";
                td = '';
            });

            modalFormat.find('.titleDataFormat').html(dataRow.judul_data_pilah);
            modalFormat.find('.renderedFormat').html("<table class='table-bordered table-bordered2'>" + kolomHeader + cell + "</table>");
            modalFormat.modal('show');
        });
    };
}());
// sourceURL=FormatDatagenderFix.js