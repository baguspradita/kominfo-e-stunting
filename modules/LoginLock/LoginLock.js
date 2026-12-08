// Script ini dijalankan setelah template utama *.html selesai diload.
(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css');

    var maxH = MyApp.getContentHeight() - 188;
    var currentRows = [];

    function statusBadge(item) {
        if (parseInt(item.locked, 10) === 1) {
            return '<span class="badge bg-label-danger">Terkunci</span>';
        }
        return '<span class="badge bg-label-warning">Belum terkunci</span>';
    }

    function waitText(item) {
        if (parseInt(item.locked, 10) !== 1) {
            return '-';
        }

        var minute = parseInt(item.wait_minutes, 10);
        return (minute > 0 ? minute : 1) + ' menit';
    }

    function renderSummary(rows, config) {
        var locked = 0;
        var warning = 0;

        $.each(rows, function(_, row) {
            if (parseInt(row.locked, 10) === 1) {
                locked++;
            } else {
                warning++;
            }
        });

        MyApp.$me('.locked-count').text(locked);
        MyApp.$me('.warning-count').text(warning);
        MyApp.$me('.max-failed').text(config.max_failed || 3);
        MyApp.$me('.lock-minutes').text(config.lock_minutes || 15);
    }

    function reloadTable() {
        MyApp.$me('.table-login-lock').jsGrid('loadData');
    }

    MyApp.$me('.table-login-lock').jsGrid({
        width: '100%',
        height: maxH,
        noDataContent: 'Tidak ada lock login aktif',
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        controller: {
            loadData: function() {
                var d = $.Deferred();
                MyApp.ajax(['lock', 'list']).done(function(resp) {
                    currentRows = resp.result || [];
                    renderSummary(currentRows, resp.config || {});
                    d.resolve(currentRows);
                });
                return d.promise();
            }
        },
        fields: [{
            title: 'Status',
            width: 78,
            sorting: false,
            itemTemplate: function(_, item) {
                return statusBadge(item) + '<div class="attempt-count">' + item.attempt_count + ' gagal</div>';
            }
        }, {
            title: 'IP / User Dicoba / Device',
            width: 180,
            itemTemplate: function(_, item) {
                return '<strong>' + (item.remote_addr || item.http_client_ip || item.http_x_forwarded_for || '-') + '</strong>' +
                    '<div class="text-muted small">' + (item.usernames || '-') + '</div>' +
                    '<div class="ua-text">' + (item.http_user_agent || '-') + '</div>';
            }
        }, {
            title: 'Waktu',
            width: 150,
            itemTemplate: function(_, item) {
                return '<div>Awal: ' + item.first_failed_at + '</div>' +
                    '<div>Akhir: ' + item.last_failed_at + '</div>' +
                    '<div class="wait-text">Tunggu: ' + waitText(item) + '</div>';
            }
        }, {
            title: 'Aksi',
            width: 74,
            align: 'center',
            sorting: false,
            itemTemplate: function(_, item) {
                return $('<button type="button" class="btn btn-sm btn-label-danger reset-lock" title="Reset lock login"><i class="bx bx-lock-open"></i></button>')
                    .data('item', item);
            }
        }]
    });

    MyApp.$me('.refresh-lock').off('click.loginlock').on('click.loginlock', function() {
        reloadTable();
    });

    MyApp.$me('.clear-expired-lock').off('click.loginlock').on('click.loginlock', function() {
        if (!confirm('Bersihkan log gagal login yang sudah expired?')) {
            return;
        }

        MyApp.ajax(['lock', 'clearExpired']).done(function(resp) {
            if (resp.success) {
                alert(resp.msg || 'Log expired berhasil dibersihkan');
                reloadTable();
            }
        });
    });

    MyApp.$me('.table-login-lock')
        .off('click.loginlock')
        .on('click.loginlock', '.reset-lock', function(e) {
            e.stopPropagation();
            var item = $(this).data('item');
            var identity = item.remote_addr || item.http_client_ip || item.http_x_forwarded_for || 'IP ini';
            if (!confirm('Reset lock login untuk ' + identity + '?')) {
                return;
            }

            MyApp.ajax({
                option: 'lock',
                action: 'reset',
                data: item
            }).done(function(resp) {
                if (resp.success) {
                    alert(resp.msg || 'Lock login berhasil direset');
                    reloadTable();
                }
            });
        });

    MyApp.$me('.search-lock').off('input.loginlock').on('input.loginlock', function() {
        var key = this.value.toLowerCase();
        MyApp.$me('.table-login-lock tbody tr').each(function() {
            $(this).toggle(key.length < 2 || $(this).text().toLowerCase().indexOf(key) !== -1);
        });
    });
})();

//# sourceURL=LoginLock.js
