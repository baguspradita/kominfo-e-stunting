(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css');

    var modalEl = MyApp.$me('.api-client-modal');
    var modal = new bootstrap.Modal(modalEl[0]);
    var editingId = null;

    function showKey(resp) {
        if (!resp.api_key) return;
        MyApp.$me('.api-key-value').text(resp.api_key);
        MyApp.$me('.api-key-alert').removeClass('d-none');
    }

    function formData() {
        return {
            id: editingId || '',
            client_name: modalEl.find('[name="client_name"]').val(),
            rate_limit_per_minute: modalEl.find('[name="rate_limit_per_minute"]').val(),
            active: modalEl.find('[name="active"]').is(':checked') ? 1 : 0,
            allowed_ips: modalEl.find('[name="allowed_ips"]').val(),
            allowed_routes: modalEl.find('[name="allowed_routes"]').val()
        };
    }

    function fillForm(item) {
        editingId = item ? item.id : null;
        modalEl.find('[name="client_name"]').val(item ? item.client_name : '');
        modalEl.find('[name="rate_limit_per_minute"]').val(item ? item.rate_limit_per_minute : 60);
        modalEl.find('[name="active"]').prop('checked', item ? parseInt(item.active, 10) === 1 : true);
        modalEl.find('[name="allowed_ips"]').val(item ? item.allowed_ips : '');
        modalEl.find('[name="allowed_routes"]').val(item ? item.allowed_routes : '*');
        modal.show();
    }

    function reloadClients() { MyApp.$me('.table-api-client').jsGrid('loadData'); }
    function reloadLogs() { MyApp.$me('.table-api-log').jsGrid('loadData'); }

    MyApp.$me('.table-api-client').jsGrid({
        width: '100%',
        height: MyApp.getContentHeight() - 230,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        noDataContent: 'Belum ada API client',
        controller: {
            loadData: function() {
                var d = $.Deferred();
                MyApp.ajax(['client', 'list']).done(function(resp) { d.resolve(resp.result || []); });
                return d.promise();
            }
        },
        fields: [{
            title: 'Client',
            width: 170,
            itemTemplate: function(_, item) {
                var status = parseInt(item.active, 10) === 1 ? '<span class="badge bg-label-success">Aktif</span>' : '<span class="badge bg-label-secondary">Nonaktif</span>';
                return '<div class="fw-semibold">' + item.client_name + '</div><div class="text-muted small">' + item.api_key_prefix + '...</div>' + status;
            }
        }, {
            title: 'Akses',
            width: 220,
            itemTemplate: function(_, item) {
                return '<div><strong>IP:</strong> ' + (item.allowed_ips || '*') + '</div>' +
                    '<div><strong>Routes:</strong> ' + (item.allowed_routes || '*') + '</div>' +
                    '<div><strong>Rate:</strong> ' + item.rate_limit_per_minute + '/menit</div>';
            }
        }, {
            name: 'last_used_at',
            title: 'Terakhir',
            width: 120
        }, {
            title: 'Aksi',
            width: 130,
            align: 'center',
            sorting: false,
            itemTemplate: function(_, item) {
                return $('<div class="d-flex gap-1 justify-content-center"></div>')
                    .append($('<button type="button" class="btn btn-sm btn-label-primary" title="Edit"><i class="bx bx-edit"></i></button>').on('click', function() { fillForm(item); }))
                    .append($('<button type="button" class="btn btn-sm btn-label-warning" title="Regenerate key"><i class="bx bx-key"></i></button>').on('click', function() { regenerate(item); }));
            }
        }]
    });

    MyApp.$me('.table-api-log').jsGrid({
        width: '100%',
        height: MyApp.getContentHeight() - 230,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        noDataContent: 'Belum ada log API',
        controller: {
            loadData: function() {
                var d = $.Deferred();
                MyApp.ajax(['log', 'list']).done(function(resp) { d.resolve(resp.result || []); });
                return d.promise();
            }
        },
        fields: [
            { name: 'created_at', title: 'Waktu', width: 130 },
            { name: 'client_name', title: 'Client', width: 120 },
            { name: 'route', title: 'Route', width: 180 },
            { name: 'response_status', title: 'Status', width: 80 },
            { name: 'duration_ms', title: 'ms', width: 60 }
        ]
    });

    function regenerate(item) {
        if (!confirm('Regenerate API key untuk ' + item.client_name + '? Key lama langsung tidak berlaku.')) return;
        MyApp.ajax({ option: 'client', action: 'regenerate', data: { id: item.id } }).done(function(resp) {
            showKey(resp);
            reloadClients();
        });
    }

    MyApp.$me('.add-client').on('click', function() { fillForm(null); });
    MyApp.$me('.refresh-client').on('click', function() { reloadClients(); reloadLogs(); });
    MyApp.$me('.save-client').on('click', function() {
        MyApp.ajax({ option: 'client', action: editingId ? 'update' : 'create', data: formData() }).done(function(resp) {
            if (resp.success) {
                showKey(resp);
                modal.hide();
                reloadClients();
            }
        });
    });
})();

//# sourceURL=ApiClient.js