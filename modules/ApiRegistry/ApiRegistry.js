(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css');

    var currentRows = [];

    function esc(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    function methodBadge(method) {
        var map = { GET: 'success', POST: 'primary', PUT: 'warning', PATCH: 'info', DELETE: 'danger' };
        var color = map[method] || 'secondary';
        return '<span class="badge bg-label-' + color + '">' + esc(method) + '</span>';
    }

    function authBadge(auth) {
        if (parseInt(auth, 10) === 1) {
            return '<span class="badge bg-label-warning"><i class="bx bx-lock-alt"></i> API Key</span>';
        }
        return '<span class="badge bg-label-success"><i class="bx bx-globe"></i> Public</span>';
    }

    function renderSummary(rows) {
        var protectedCount = 0;
        $.each(rows, function(_, row) {
            if (parseInt(row.auth, 10) === 1) protectedCount++;
        });
        MyApp.$me('.endpoint-count').text(rows.length);
        MyApp.$me('.protected-count').text(protectedCount);
        MyApp.$me('.public-count').text(rows.length - protectedCount);
    }

    function reloadTable() {
        MyApp.$me('.table-api-registry').jsGrid('loadData');
    }

    MyApp.$me('.table-api-registry').jsGrid({
        width: '100%',
        height: MyApp.getContentHeight() - 205,
        noDataContent: 'Belum ada API route yang terdaftar',
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        controller: {
            loadData: function() {
                var d = $.Deferred();
                MyApp.ajax(['registry', 'list']).done(function(resp) {
                    currentRows = resp.result || [];
                    renderSummary(currentRows);
                    d.resolve(currentRows);
                });
                return d.promise();
            }
        },
        fields: [{
            title: 'Endpoint',
            width: 230,
            itemTemplate: function(_, item) {
                return '<div class="d-flex align-items-center gap-2 mb-1">' + methodBadge(item.method) + '<code>/' + esc(item.path) + '</code></div>' +
                    '<div class="text-muted small">Module: ' + esc(item.module) + '</div>';
            }
        }, {
            title: 'Akses',
            width: 95,
            align: 'center',
            itemTemplate: function(_, item) { return authBadge(item.auth); }
        }, {
            title: 'Handler',
            width: 210,
            itemTemplate: function(_, item) {
                return '<div class="fw-semibold">' + esc(item.handler || '-') + '</div>' +
                    '<div class="text-muted small">' + esc(item.file || '-') + '</div>';
            }
        }, {
            title: 'Required',
            width: 130,
            itemTemplate: function(_, item) {
                return item.required ? '<span class="badge bg-label-secondary">' + esc(item.required) + '</span>' : '<span class="text-muted">-</span>';
            }
        }, {
            title: 'Status',
            width: 75,
            align: 'center',
            itemTemplate: function(_, item) {
                return parseInt(item.status, 10) === 1 ? '<span class="badge bg-label-success">Aktif</span>' : '<span class="badge bg-label-secondary">Nonaktif</span>';
            }
        }]
    });

    MyApp.$me('.refresh-registry').off('click.apiregistry').on('click.apiregistry', reloadTable);
    MyApp.$me('.search-registry').off('input.apiregistry').on('input.apiregistry', function() {
        var key = this.value.toLowerCase();
        MyApp.$me('.table-api-registry tbody tr').each(function() {
            $(this).toggle(key.length < 2 || $(this).text().toLowerCase().indexOf(key) !== -1);
        });
    });
})();

//# sourceURL=ApiRegistry.js
