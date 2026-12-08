(function() {
    MyApp.renderMainTpl();
    MyApp.$me.nomor = 0;
    MyApp.$me.index = 0;
    MyApp.$me.dataRow = [];
    var root = MyApp.$me();

    MyApp.$me.selectorTable = root.find('#datatable_fixed_column').DataTable({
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
            data: {
                Module: MyApp.curMod,
                option: 'admin',
                action: 'list'
            }
        },
        columns: [{
                data: 'instansi',
                width: '5%'
            },
            { data: 'instansi' },
            {
                data: 'jml',
                width: '10%',
                className: 'text-center'
            }
        ],
            dom: "<'row mb-3'<'col-sm-4'l><'col-sm-8'f>>rtip",
        preDrawCallback: function() {
            MyApp.$me.index = 0;
            MyApp.$me.dataRow = [];
        },
        rowCallback: function(row, data, index) {
            $('td:eq(0)', row).html(index + 1);
            return row;
        },
        initComplete: function() {
            // Style length select
            root.find('#datatable_fixed_column_length label').addClass('d-inline-flex align-items-center gap-2 mb-0');
            root.find('#datatable_fixed_column_length select')
                .addClass('form-select form-select-sm')
                .css({
                    width: 'auto',
                    minWidth: '82px',
                    display: 'inline-block',
                    color: '#566a7f',
                    backgroundColor: '#fff'
                });

            // Style search input with icon
            var filterArea = root.find('#datatable_fixed_column_filter');
            var cariField = filterArea.find('input[type=search]');
            cariField.addClass('form-control form-control-sm')
                .attr('placeholder', 'Cari Data')
                .css({ backgroundColor: '#fff', minHeight: '34px', lineHeight: '1', padding: '0.375rem 0.75rem' });
            cariField.wrap('<div class="input-group input-group-sm ms-2" style="width:230px;"></div>');
            cariField.before('<span class="input-group-text"><i class="bx bx-search"></i></span>');

            // Add refresh button (orange)
            var button = '<div class="dt-toolbar-actions">' +
                '<button data-aksi="refresh" type="button" class="btn btn-sm btn-warning d-flex align-items-center btTop" style="min-height:34px;line-height:1;padding:0.375rem 0.75rem;">' +
                '<i class="bx bx-refresh"></i> <span> Refresh</span>' +
                '</button>' +
                '</div>';
            filterArea.prepend(button);
            root.find('.btTop').click(function() {
                MyApp.$me.selectorTable.ajax.reload();
            });
        }
    });

    setTimeout(function() {
        root.find('.overlay').hide();
    }, 500);
}());

//# sourceURL=RekapMatrik.js
