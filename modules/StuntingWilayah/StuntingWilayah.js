(function () {
    MyApp.renderMainTpl();
    var root = MyApp.$me();
    var kapData = [];
    var kalData = [];

    function esc(s) {
        return $('<span>').text(s === null || s === undefined ? '' : String(s)).html();
    }

    function slugKey(nama) {
        return String(nama).toUpperCase().replace(/[^A-Z0-9]/g, '');
    }

    function makeTable(sel) {
        var $t = $(sel);
        if ($.fn.DataTable.isDataTable($t)) {
            $t.DataTable().destroy();
        }
        return $t.DataTable({
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            order: [],
            dom: "<'row mb-2'<'col-sm-6'l><'col-sm-6'f>>rtip"
        });
    }

    function fillKalFilter() {
        var $sel = root.find('.kal-filter');
        var cur = $sel.val() || 'all';
        $sel.find('option:not(:first)').remove();
        $.each(kapData, function (i, k) {
            $sel.append('<option value="' + k.id + '">' + esc(k.nama) + '</option>');
        });
        $sel.val(cur);
        if (!$sel.val()) $sel.val('all');
    }

    function loadKap(cb) {
        MyApp.ajax({ option: 'admin', action: 'kapList' }).done(function (resp) {
            if (!resp || resp.success !== true) return;
            kapData = resp.result || [];
            var body = '';
            $.each(kapData, function (i, r) {
                body += '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + esc(r.nama) + '</td>' +
                    '<td><code>' + esc(r.nama_key) + '</code></td>' +
                    '<td class="text-center">' + esc(r.jml_kalurahan) + '</td>' +
                    '<td class="text-center">' + esc(r.jml_sel) + '</td>' +
                    '<td class="text-center">' +
                    '<button type="button" class="btn btn-xs btn-outline-success btn-kap-edit" data-id="' + esc(r.id) + '"><i class="bx bx-edit"></i></button> ' +
                    '<button type="button" class="btn btn-xs btn-outline-danger btn-kap-del" data-id="' + esc(r.id) + '"><i class="bx bx-trash"></i></button>' +
                    '</td></tr>';
            });
            root.find('.kap-table tbody').html(body);
            makeTable(root.find('.kap-table'));
            fillKalFilter();
            loadKal();
            if ($.isFunction(cb)) cb();
        });
    }

    function loadKal() {
        var kap = root.find('.kal-filter').val() || 'all';
        MyApp.ajax({ option: 'admin', action: 'kalList', kapanewon_id: kap }).done(function (resp) {
            if (!resp || resp.success !== true) return;
            kalData = resp.result || [];
            var body = '';
            $.each(kalData, function (i, r) {
                body += '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + esc(r.nama) + ' <div class="small text-muted"><code>' + esc(r.nama_key) + '</code></div></td>' +
                    '<td>' + esc(r.kapanewon) + '</td>' +
                    '<td class="text-center">' + esc(r.puskesmas || '-') + '</td>' +
                    '<td class="text-center">' + esc(r.jml_sel) + '</td>' +
                    '<td class="text-center">' +
                    '<button type="button" class="btn btn-xs btn-outline-success btn-kal-edit" data-id="' + esc(r.id) + '"><i class="bx bx-edit"></i></button> ' +
                    '<button type="button" class="btn btn-xs btn-outline-danger btn-kal-del" data-id="' + esc(r.id) + '"><i class="bx bx-trash"></i></button>' +
                    '</td></tr>';
            });
            root.find('.kal-table tbody').html(body);
            makeTable(root.find('.kal-table'));
        });
    }

    function findKap(id) {
        var row = null;
        $.each(kapData, function (i, k) { if (String(k.id) === String(id)) { row = k; return false; } });
        return row;
    }

    function findKal(id) {
        var row = null;
        $.each(kalData, function (i, k) { if (String(k.id) === String(id)) { row = k; return false; } });
        return row;
    }

    function openForm(jenis, aksi, row) {
        var $f = root.find('.wil-form');
        $f[0].reset();
        $f.find('[name=id]').val(row && row.id ? row.id : '');
        $f.find('[name=aksi]').val(aksi);
        root.find('.kap-fields,.kal-fields').hide();
        if (jenis === 'kap') {
            root.find('.kap-fields').show();
            root.find('#myModal .modal-title').text(row ? 'Edit Kapanewon' : 'Tambah Kapanewon');
            $f.find('[name=nama]').val(row ? row.nama : '');
            $f.find('[name=nama_key]').val(row ? row.nama_key : '');
        } else {
            root.find('.kal-fields').show();
            root.find('#myModal .modal-title').text(row ? 'Edit Kalurahan' : 'Tambah Kalurahan');
            var $opt = $f.find('[name=kapanewon_id]').empty().append('<option value="">--Pilih Kapanewon--</option>');
            $.each(kapData, function (i, k) {
                $opt.append('<option value="' + k.id + '">' + esc(k.nama) + '</option>');
            });
            var defaultKap = root.find('.kal-filter').val();
            $opt.val(row ? row.kapanewon_id : (defaultKap && defaultKap !== 'all' ? defaultKap : ''));
            $f.find('[name=nama]').val(row ? row.nama : '');
            $f.find('[name=nama_key]').val(row ? row.nama_key : '');
            $f.find('[name=puskesmas]').val(row ? (row.puskesmas || '') : '');
            $f.find('[name=kecamatan_legacy]').val(row ? (row.kecamatan_legacy || '') : '');
        }
        root.find('#myModal').modal('show');
    }

    root.on('input', '.wil-form [name=nama]', function () {
        var $f = root.find('.wil-form');
        if (!$f.find('[name=id]').val()) {
            $f.find('[name=nama_key]').val(slugKey($(this).val()));
        }
    });

    root.find('.btn-kap-add').on('click', function () { openForm('kap', 'kapAdd', null); });
    root.find('.btn-kal-add').on('click', function () { openForm('kal', 'kalAdd', null); });
    root.on('click', '.btn-kap-edit', function () { openForm('kap', 'kapUpdate', findKap($(this).data('id'))); });
    root.on('click', '.btn-kal-edit', function () { openForm('kal', 'kalUpdate', findKal($(this).data('id'))); });

    root.find('.btn-save').on('click', function () {
        var $f = root.find('.wil-form');
        var aksi = $f.find('[name=aksi]').val();
        if (!aksi) return;
        var data = { option: 'admin', action: aksi };
        $.each(['id', 'nama', 'nama_key', 'kapanewon_id', 'puskesmas', 'kecamatan_legacy'], function (i, n) {
            var v = $f.find('[name=' + n + ']').val();
            if (v !== '' && v !== null && v !== undefined) data[n] = v;
        });
        MyApp.ajax(data).done(function (resp) {
            if (resp && resp.success) {
                root.find('#myModal').modal('hide');
                loadKap();
            }
        });
    });

    root.on('click', '.btn-kap-del', function () {
        var id = String($(this).data('id'));
        if (!window.confirm('Hapus kapanewon ini?')) return;
        MyApp.ajax({ option: 'admin', action: 'kapDelete', id: id }).done(function () { loadKap(); });
    });

    root.on('click', '.btn-kal-del', function () {
        var id = String($(this).data('id'));
        if (!window.confirm('Hapus kalurahan ini?')) return;
        MyApp.ajax({ option: 'admin', action: 'kalDelete', id: id }).done(function () { loadKap(); });
    });

    root.find('.kal-filter').on('change', function () { loadKal(); });

    root.find('.btn-sync').on('click', function () {
        if (!window.confirm('Tambahkan baris matriks ST92/ST93/ST94/ST95 untuk wilayah yang belum memilikinya?')) return;
        MyApp.ajax({ option: 'admin', action: 'syncBaris' }).done(function (resp) {
            if (resp && resp.success) {
                root.find('.sync-msg').html('<div class="alert alert-success py-2 m-3">' + esc(resp.msg) + '</div>');
                loadKap();
            }
        });
    });

    root.find('#myModal').on('hidden.bs.modal', function () {
        root.find('.modal-backdrop').addClass('hide');
    });

    loadKap();
}());

//# sourceURL=StuntingWilayah.js
