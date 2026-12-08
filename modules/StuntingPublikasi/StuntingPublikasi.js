(function () {
    MyApp.renderMainTpl();
    var root = MyApp.$me();

    function esc(s) {
        return $('<span>').text(s === null || s === undefined ? '' : String(s)).html();
    }

    function showMsg(sel, type, html) {
        root.find(sel).html('<div class="alert alert-' + type + ' py-2 mb-2">' + html + '</div>');
    }

    function loadStatus() {
        MyApp.ajax({ option: 'admin', action: 'status' }).done(function (resp) {
            if (!resp || resp.success !== true) return;

            var $ds = root.find('.ds-body').empty();
            $.each(resp.datasets || [], function (i, d) {
                $ds.append(
                    '<tr>' +
                    '<td><b>' + esc(d.kode_data_pilah) + '</b></td>' +
                    '<td>' + esc(d.judul_data_pilah) + '</td>' +
                    '<td class="text-center">' + esc(d.jml_sel) + '</td>' +
                    '<td>' + esc(d.tahun_terverifikasi || '-') + '</td>' +
                    '<td class="text-center">' +
                    '<button type="button" class="btn btn-sm btn-outline-primary btn-publish-one" data-kode="' + esc(d.kode_data_pilah) + '">' +
                    '<i class="bx bx-save"></i> Snapshot</button></td>' +
                    '</tr>');
            });

            var $gj = root.find('.gj-body').empty();
            $.each(resp.geojson || [], function (i, g) {
                $gj.append(
                    '<tr>' +
                    '<td>' + esc(g.jenis) + '</td>' +
                    '<td>' + esc(g.versi_tahun) + '</td>' +
                    '<td>' + esc(g.jumlah_feature) + '</td>' +
                    '<td>' + esc(g.updated_at) + '</td>' +
                    '<td class="text-center">' +
                    '<button type="button" class="btn btn-sm btn-outline-danger btn-gj-del" data-jenis="' + esc(g.jenis) + '" data-versi="' + esc(g.versi_tahun) + '">' +
                    '<i class="bx bx-trash"></i></button></td>' +
                    '</tr>');
            });

            var $info = root.find('#lastPublishInfo');
            if (resp.last_publish) {
                var txt = resp.last_publish;
                try {
                    var lp = JSON.parse(resp.last_publish);
                    txt = 'Snapshot terakhir: ' + lp.waktu + ' oleh ' + lp.oleh;
                } catch (e) { /* pakai teks mentah */ }
                $info.show().text(txt);
            } else {
                $info.hide();
            }
        });
    }

    function doPublish(kode) {
        if (!window.confirm('Simpan snapshot (arsip) dataset ' + kode + ' ke tabel stunting_*?')) return;
        root.find('.overlay').show();
        MyApp.ajax({ option: 'admin', action: 'publish', only: kode }).done(function (resp) {
            if (resp && resp.success) {
                showMsg('.pub-msg', 'success', esc(resp.msg));
            } else {
                showMsg('.pub-msg', 'danger', esc(resp && resp.msg ? resp.msg : 'Gagal menyimpan snapshot'));
            }
        }).always(function () {
            root.find('.overlay').hide();
            loadStatus();
        });
    }

    root.on('click', '.btn-publish-one', function () {
        doPublish(String($(this).data('kode')));
    });

    root.find('[data-aksi="publish-all"]').on('click', function () {
        doPublish('ALL');
    });

    root.find('[data-aksi="refresh"]').on('click', function () {
        root.find('.pub-msg,.gj-msg').empty();
        loadStatus();
    });

    root.find('.gj-versi').val(String(new Date().getFullYear()));

    root.find('.gj-upload').on('click', function () {
        var fileEl = root.find('.gj-file')[0];
        if (!fileEl || !fileEl.files || !fileEl.files.length) {
            showMsg('.gj-msg', 'danger', 'Pilih file .json terlebih dahulu');
            return;
        }
        var fd = new FormData();
        fd.append('Module', MyApp.curMod);
        fd.append('option', 'admin');
        fd.append('action', 'uploadGeojson');
        fd.append('jenis', root.find('.gj-jenis').val());
        fd.append('versi_tahun', root.find('.gj-versi').val());
        fd.append('geojson', fileEl.files[0]);
        showMsg('.gj-msg', 'secondary', '<span class="text-muted">Mengunggah…</span>');
        $.ajax({
            url: 'service.php',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function (resp) {
            if (resp && resp.success) {
                var w = $.map(resp.warnings || [], function (x) { return '<li>' + esc(x) + '</li>'; }).join('');
                showMsg('.gj-msg', 'success', esc(resp.msg) + (w ? '<ul class="mb-0 mt-1 small">' + w + '</ul>' : ''));
                fileEl.value = '';
                loadStatus();
            } else {
                showMsg('.gj-msg', 'danger', esc(resp && resp.msg ? resp.msg : 'Upload gagal'));
            }
        }).fail(function (xhr) {
            var msg = 'Upload gagal (HTTP ' + xhr.status + ')';
            try {
                var j = JSON.parse(xhr.responseText);
                if (j && j.msg) msg = j.msg;
            } catch (e) { /* noop */ }
            showMsg('.gj-msg', 'danger', esc(msg));
        });
    });

    root.on('click', '.btn-gj-del', function () {
        var jenis = String($(this).data('jenis'));
        var versi = String($(this).data('versi'));
        if (!window.confirm('Hapus geojson ' + jenis + ' versi ' + versi + '?')) return;
        MyApp.ajax({ option: 'admin', action: 'deleteGeojson', jenis: jenis, versi_tahun: versi }).done(function (resp) {
            if (resp && resp.success) {
                showMsg('.gj-msg', 'success', esc(resp.msg));
                loadStatus();
            }
        });
    });

    loadStatus();
    setTimeout(function () {
        root.find('.overlay').hide();
    }, 400);
}());

//# sourceURL=StuntingPublikasi.js
