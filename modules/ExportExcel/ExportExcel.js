(function () {
    MyApp.renderMainTpl();
    var root = MyApp.$me();

    var loadDropdowns = function () {
        // 1. Dinas / Instansi
        MyApp.ajax({ option: 'admin', action: 'getDinas' }).done(function (resp) {
            var $dinas = root.find('#idDinas');
            $dinas.empty().append('<option value="">-- Pilih Dinas / Instansi --</option>');
            if (resp && resp.result && $.isArray(resp.result)) {
                $.each(resp.result, function (idx, val) {
                    $dinas.append('<option value="' + val.instansi + '">' + val.instansi + '</option>');
                });
            }
        });

        // 2. Tahun
        MyApp.ajax({ option: 'admin', action: 'getTahun' }).done(function (resp) {
            var $tahun = root.find('#idTahun');
            $tahun.empty().append('<option value="">-- Pilih Tahun --</option>');
            if (resp && resp.result && $.isArray(resp.result)) {
                $.each(resp.result, function (idx, val) {
                    $tahun.append('<option value="' + val.tahun + '">' + val.tahun + '</option>');
                });
            }
        });
    };

    loadDropdowns();

    // Ekspor: POST ke service.php via iframe tersembunyi agar
    // download file tidak meninggalkan halaman & CSRF token terkirim.
    root.find('#btnProsesExport').on('click', function () {
        var dinas = root.find('#idDinas').val();
        var tahun = root.find('#idTahun').val();

        if (!dinas) {
            alert('Silakan pilih Dinas / Instansi terlebih dahulu!');
            return;
        }
        if (!tahun) {
            alert('Silakan pilih Tahun terlebih dahulu!');
            return;
        }

        var $iframe = $('<iframe>', { name: 'exportExcelFrame', style: 'display:none' }).appendTo('body');
        var $form = $('<form>', { method: 'POST', action: 'service.php', target: 'exportExcelFrame' });
        $('<input>', { type: 'hidden', name: 'Module', value: MyApp.curMod }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'option', value: 'admin' }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'action', value: 'excel' }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'dinas', value: dinas }).appendTo($form);
        $('<input>', { type: 'hidden', name: 'tahun', value: tahun }).appendTo($form);
        $('<input>', { type: 'hidden', name: '_csrf_token', value: MyApp.csrfToken }).appendTo($form);
        $('body').append($form);
        $form.submit();
        $form.remove();
        setTimeout(function () { $iframe.remove(); }, 60000);
    });

    root.find('.overlay').hide();
})();
