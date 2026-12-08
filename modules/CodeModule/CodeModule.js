// Script ini akan dijalankan setelah template utama *.html selesai di load
(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css');
    MyApp.$me('.overlay').hide();

    // Custom validator untuk field
    jsGrid.validators.moduleClass = {
        message: "Nama Module hanya huruf saja (a-zA-Z) dengan CamelCase",
        validator: function(value, item) {
            return /^[a-zA-Z]+$/.test(value);
        }
    }

    jsGrid.validators.moduleId = {
        message: 'Module ID harus lowercase, pemisah tanda strip',
        validator: function(value, item) {
            return /^[a-z-]+$/.test(value);
        }
    }

    function setJsGridButtonLabels(gridSelector) {
        var grid = MyApp.$me(gridSelector);
        grid.find('.jsgrid-insert-mode-button').val('+').attr('title', 'Tambah baris');
        grid.find('.jsgrid-insert-button').val('OK').attr('title', 'Simpan data baru');
        grid.find('.jsgrid-edit-button').val('Edit').attr('title', 'Edit data');
        grid.find('.jsgrid-update-button').val('OK').attr('title', 'Simpan perubahan');
        grid.find('.jsgrid-cancel-edit-button, .jsgrid-cancel-insert-button').val('X').attr('title', 'Batal');
        grid.find('.jsgrid-delete-button').val('Del').attr('title', 'Hapus data');
        grid.find('.jsgrid-search-mode-button, .jsgrid-search-button').val('Cari').attr('title', 'Cari data');
        grid.find('.jsgrid-clear-filter-button').val('X').attr('title', 'Bersihkan filter');
    }

    function refreshJsGridButtonLabels() {
        setJsGridButtonLabels('.table-modules');
        setJsGridButtonLabels('.table-actions');
    }

    // inisialisasi jsGrid tabel modules
    MyApp.$me('.table-modules').jsGrid({
        width: '100%',
        height: '300px',
        inserting: true,
        editing: true,
        sorting: true,
        // paging: true,
        autoload: true,
        deleteConfirm: "Yakin akan menghapus data yg dipilih?\n" +
            "Jangan khawatir, Aksi ini tidak akan menghapus data sebenarnya..",
        invalidMessage: "Ada data yang tidak valid!",
        controller: {
            loadData: function() {
                var d = $.Deferred();
                MyApp.ajax(['module', 'list']).done(function(resp) {
                    d.resolve(resp.result);
                });
                return d.promise();
            },
            updateItem: function(item, editedItem) {
                var d = $.Deferred();
                MyApp.ajax({
                    option: 'module',
                    action: 'edit',
                    data: item
                }).done(function(resp) {
                    if (resp.success) {
                        d.resolve(item);
                    } else {
                        d.resolve(MyApp.$me.previousItemModule);
                        alert("Update Gagal\n" + resp.msg);
                    }
                });
                return d.promise();
            },
            insertItem: function(item) {
                var d = $.Deferred();

                var params = {
                    option: 'insert',
                    action: 'module',
                    data: item
                }
                MyApp.ajax(params).done(function(resp) {
                    if (resp.success) {
                        d.resolve(item);
                        alert(resp.msg);
                        MyApp.$me(".table-modules").jsGrid("loadData");
                    }
                });
                return d.promise();
            },
        },
        fields: [
            { title: 'Aksi', type: 'action', width: 70},
            { name: "module_id", type: "text", width: 80, editing: true, visible: true, validate: 'moduleId' },
            { name: "module", type: "text", width: 80, validate: "moduleClass" },
            { name: "name", type: "text", title: "Nama Menu", width: 150, validate: "required" },
            { name: "description", type: "text", width: 190 },
            { name: "menu", type: "text", title : "Folder menu", width: 100 },
            { name: "icon", type: "text", width: 80 },
            { name: "iconcls", type: "text", width: 100 },
            { name: "active", type: "checkbox", title: "Aktif", sorting: true, width: 50 },
            { name: "onmenu", type: "checkbox", title: "Menu", width: 50 },
            // { type: "control", width: 100 }
        ],
        // before controller.updateItem, simpan item sebelum edit terjadi
        onItemUpdating: function(args) {
            MyApp.$me.previousItemModule = args.previousItem;
        },
        onRefreshed: function() {
            setJsGridButtonLabels('.table-modules');
        },
        rowClick: function(args) {
            var tr = MyApp.$me('.table-modules tbody tr');
            tr.removeClass('selected2');
            tr.eq(args.itemIndex).addClass('selected2');
            if (!args.event.target.classList.contains('action-field')) {
                // Jalankan jika bukan field action yg di klik
                MyApp.$me('.overlay').show();
                MyApp.$me('.table-actions').jsGrid('loadData', args).done(function() {
                    MyApp.$me('.overlay').hide();
                })
            }
        },
        rowDoubleClick: function(args) {
            this.editItem(args.item);
        }
    }); // EndOf inisialisasi jsGrid
    jsGrid.setActionFieldEvent('.table-modules');


    // karena belum tahu cara filter banyak kolom di js grid, maka manual
    MyApp.$me('.search-module').on('input', function(e) {
        // loop semua row di tabel modules
        var key = this.value;
        MyApp.$me('.table-modules tbody tr').each(function(index) {
            if (key.length < 3) {
                $(this).show();
            } else {
                if ($(this).text().toLowerCase().indexOf(key) === -1) {
                    $(this).hide();
                } else {
                    $(this).show();
                }
            }
        })
    });

    // filter actions
    // ini bisa dijadikan method di global aplikasi MyApp
    MyApp.$me('.search-action').on('input', function(e) {
        // loop semua row di tabel modules
        var key = this.value;
        MyApp.$me('.table-actions tbody tr').each(function(index) {
            if (key.length < 3) {
                $(this).show();
            } else {
                if ($(this).text().toLowerCase().indexOf(key) === -1) {
                    $(this).hide();
                } else {
                    $(this).show();
                }
            }
        })
    });

    // inisialisasi jsGrid tabel modules
    MyApp.$me('.table-actions').jsGrid({
        width: '100%',
        // height: 'auto',
        inserting: true,
        editing: true,
        sorting: true,
        // paging: true,
        autoload: false,
        deleteConfirm: "Yakin akan menghapus data yg dipilih?\n" +
            "Jangan khawatir, Aksi ini tidak akan menghapus data sebenarnya..",
        invalidMessage: "Ada data yang tidak valid!",
        noDataContent: "Klik module diatas untuk menampilkan daftar actions",
        controller: {
            loadData: function(filter) {
                var d = $.Deferred();
                MyApp.ajax(['action', 'list', filter.item.module_id]).done(function(resp) {
                    d.resolve(resp.result);
                });
                return d.promise();
            },
            updateItem: function(item, editedItem) {
                var d = $.Deferred();
                MyApp.ajax({
                    option: 'action',
                    action: 'edit',
                    data: item
                }).done(function(resp) {
                    if (resp.success) {
                        d.resolve(item);
                    } else {
                        d.resolve(MyApp.$me.previousItemAction);
                        alert("Update Gagal\n" + resp.msg);
                    }
                });
                return d.promise();
            },
            insertItem: function(item) {
                var d = $.Deferred();

                var params = {
                    option: 'insert',
                    action: 'action',
                    data: item
                }
                MyApp.ajax(params).done(function(resp) {
                    if (resp.success) {
                        d.resolve(item);
                        alert(resp.msg);
                        //$(".table-actions").jsGrid("loadData");
                    }
                });
                return d.promise();
            },
        },
        fields: [
            { type: 'action', width : 70},
            { name: "module_id", type: "text", width: 100, editing: false }, {
                name: "action_id",
                type: "text",
                width: 120,
                validate: {
                    message: 'Action ID harus huruf abjad dengan pemisah underscore',
                    validator: function(value) {
                        return /^[a-zA-Z_]+$/.test(value);
                    }
                }
            },
            { name: "option", type: "text", width: 80 },
            { name: "action", type: "text", width: 80 },
            { name: "description", type: "textarea", width: 250 },
            { name: "log", type: "checkbox", title: "Log", sorting: false, width: 50 },
            // { type: "control", width: 100 }
        ],
        // before controller.updateItem, simpan item sebelum edit terjadi
        onItemUpdating: function(args) {
            MyApp.$me.previousItemAction = args.previousItem;
        },
        onRefreshed: function() {
            setJsGridButtonLabels('.table-actions');
        }
    }); // EndOf inisialisasi jsGrid
    jsGrid.setActionFieldEvent('.table-actions');
    refreshJsGridButtonLabels();

    function openInsertRow(gridSelector) {
        var grid = MyApp.$me(gridSelector);
        var insertButton = grid.find('.jsgrid-insert-mode-button');

        if (insertButton.length > 0) {
            if (!insertButton.hasClass('jsgrid-mode-on-button')) {
                insertButton.trigger('click');
            }
            grid.find('.jsgrid-insert-row input:visible, .jsgrid-insert-row textarea:visible').first().focus();
        }
    }

    MyApp.$me('.btn-add-module').click(function(e) {
        e.preventDefault();
        openInsertRow('.table-modules');
    })

    MyApp.$me('.btn-add-action').click(function(e) {
        e.preventDefault();
        openInsertRow('.table-actions');
    })

    // ketika sidebar toggle, refresh untuk calculate ulang kolom
    $('.sidebar-toggle, .layout-menu-toggle').click(function() {
        setTimeout(function() {
            MyApp.$me('.table-modules').jsGrid("refresh");
            MyApp.$me('.table-actions').jsGrid("refresh");
        }, 300);
    })

})();

//# sourceURL=CodeModule.js
