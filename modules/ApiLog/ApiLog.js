(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css');

    function esc(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    function statusBadge(item) {
        var code = parseInt(item.http_status, 10);
        var color = code >= 200 && code < 300 ? 'success' : 'danger';
        return '<span class="badge bg-label-' + color + '">' + esc(item.http_status || '-') + '</span>';
    }

    function loadSummary() {
        MyApp.ajax(['log', 'summary']).done(function(resp) {
            var row = resp.result || {};
            MyApp.$me('.total-request').text(row.total_request || 0);
            MyApp.$me('.total-success').text(row.total_success || 0);
            MyApp.$me('.total-error').text(row.total_error || 0);
            MyApp.$me('.avg-duration').text(row.avg_duration || 0);
        });
    }

    function reloadTable() {
        loadSummary();
        MyApp.$me('.table-api-log-list').jsGrid('loadData');
    }

    MyApp.$me('.table-api-log-list').jsGrid({
        width: '100%',
        height: MyApp.getContentHeight() - 225,
        noDataContent: 'Belum ada log API',
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        controller: {
            loadData: function() {
                var d = $.Deferred();
                MyApp.ajax(['log', 'list']).done(function(resp) { d.resolve(resp.result || []); });
                return d.promise();
            }
        },
        fields: [{
            title: 'Waktu / Client',
            width: 160,
            itemTemplate: function(_, item) {
                return '<div class="fw-semibold">' + esc(item.created_at || '-') + '</div>' +
                    '<div class="text-muted small">' + esc(item.client_name || 'Public/Unknown') + '</div>';
            }
        }, {
            title: 'Endpoint',
            width: 220,
            itemTemplate: function(_, item) {
                return '<div class="d-flex align-items-center gap-2 mb-1"><span class="badge bg-label-secondary">' + esc(item.http_method || '-') + '</span><code>/' + esc(item.route || '-') + '</code></div>' +
                    '<div class="text-muted small">IP: ' + esc(item.ip_address || '-') + '</div>';
            }
        }, {
            title: 'Status',
            width: 95,
            align: 'center',
            itemTemplate: function(_, item) {
                return statusBadge(item) + '<div class="text-muted small">' + esc(item.response_status || '-') + '</div>';
            }
        }, {
            title: 'Durasi',
            width: 75,
            align: 'center',
            itemTemplate: function(_, item) { return '<span class="fw-semibold">' + esc(item.duration_ms || 0) + '</span><div class="text-muted small">ms</div>'; }
        }, {
            title: 'User Agent',
            width: 210,
            itemTemplate: function(_, item) { return '<div class="ua-text">' + esc(item.user_agent || '-') + '</div>'; }
        }]
    });

    loadSummary();
    MyApp.$me('.refresh-log').off('click.apilog').on('click.apilog', reloadTable);
    MyApp.$me('.search-log').off('input.apilog').on('input.apilog', function() {
        var key = this.value.toLowerCase();
        MyApp.$me('.table-api-log-list tbody tr').each(function() {
            $(this).toggle(key.length < 2 || $(this).text().toLowerCase().indexOf(key) !== -1);
        });
    });
})();

//# sourceURL=ApiLog.js
