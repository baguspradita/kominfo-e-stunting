// Script ini dijalankan setelah template utama *.html selesai diload.
(function() {
    MyApp.renderMainTpl();
    MyApp.loadModuleCss('style.css');
    MyApp.$me('.overlay').hide();

    jsGrid.validators.username = {
        message: 'Username / Group hanya huruf kecil, angka, titik, underscore, atau strip',
        validator: function(value) {
            return /^[a-z0-9._-]+$/.test(value);
        }
    };

    var selectedGroup = { group_id: 'all', description: 'Semua User' };
    var maxH = MyApp.getContentHeight() - 88;
    var unitEnabled = false;
    var unitOptions = [];
    var groupRows = [];
    var groupFormMode = 'add';
    var passwordCheckTimer = null;
    var passwordCheckRequest = 0;

    function getPasswordMessage(input) {
        return input.closest('.form-group').find('.password-check-message');
    }

    function setPasswordMessage(input, state, message) {
        var el = getPasswordMessage(input);
        el.removeClass('text-muted text-danger text-success').addClass(state);
        el.text(message || '');
    }

    function checkPasswordOnServer(input, immediate) {
        var value = input.val();
        var requestId = ++passwordCheckRequest;

        window.clearTimeout(passwordCheckTimer);
        if (!value) {
            setPasswordMessage(input, 'text-muted', '');
            return;
        }

        setPasswordMessage(input, 'text-muted', 'Memeriksa password...');
        passwordCheckTimer = window.setTimeout(function() {
            MyApp.ajax({
                option: 'user',
                action: 'checkPassword',
                data: {
                    password: value
                }
            }).done(function(resp) {
                if (requestId !== passwordCheckRequest) {
                    return;
                }
                setPasswordMessage(input, resp.valid ? 'text-success' : 'text-danger', resp.msg);
            });
        }, immediate ? 0 : 350);
    }

    function setSelectedGroup(group) {
        selectedGroup = group || { group_id: 'all', description: 'Semua User' };
        MyApp.$me('.current-scope').text(selectedGroup.description || 'Semua User');
        MyApp.$me('.scope-users').text(selectedGroup.group_id === 'all' ? 'Semua' : selectedGroup.group_id);
        MyApp.$me('.add-user').toggleClass('disabled', selectedGroup.group_id === 'all');
        MyApp.$me('.edit-group, .delete-group').toggleClass('disabled', selectedGroup.group_id === 'all');
        MyApp.$me('.group-list-item').removeClass('active');
        MyApp.$me('.group-list-item').filter(function() {
            return $(this).attr('data-group-id') === selectedGroup.group_id;
        }).addClass('active');
        reloadUsers();
    }

    function loadUnits() {
        MyApp.ajax({ option: 'user', action: 'unitList' }).done(function(resp) {
            unitEnabled = !!resp.enabled;
            unitOptions = resp.result || [];
            $('.user-unit-row').toggle(unitEnabled);
            renderUnitOptions();
            if (MyApp.$me('.table-users').data('JSGrid')) {
                MyApp.$me('.table-users').jsGrid('fieldOption', 'unit_kerja', 'visible', unitEnabled);
            }
        });
    }

    function renderUnitOptions(selectedValue) {
        var select = $('.id-unit-kerja');
        select.html('<option value="">-- pilih unit --</option>');
        $.each(unitOptions, function(index, unit) {
            var label = (unit.kode_unit_kerja ? unit.kode_unit_kerja + ' - ' : '') + unit.unit_kerja;
            select.append('<option value="' + unit.id_unit_kerja + '">' + label + '</option>');
        });
        if (selectedValue != null && selectedValue !== '') {
            select.val(String(selectedValue));
        }
    }

    function showModal(selector) {
        var el = document.querySelector(selector);
        if (window.bootstrap && window.bootstrap.Modal && el) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
            return;
        }
        $(selector).modal('show');
    }

    function hideModal(selector) {
        var el = document.querySelector(selector);
        if (window.bootstrap && window.bootstrap.Modal && el) {
            window.bootstrap.Modal.getOrCreateInstance(el).hide();
            return;
        }
        $(selector).modal('hide');
    }

    function loadAvailableUsers(groupId) {
        var cbUser = $('.user_terdaftar');
        cbUser.html('<option value="">-- pilih user terdaftar --</option>');

        if (!groupId || groupId === 'all') {
            return;
        }

        MyApp.ajax({
            option: 'user',
            action: 'available',
            group_id: groupId
        }).done(function(resp) {
            $.each(resp.result || [], function(index, val) {
                cbUser.append('<option value="' + val.user_id + '">' + val.nama + '</option>');
            });
        });
    }

    function reloadUsers() {
        MyApp.$me('.table-users').jsGrid('loadData');
    }

    function reloadGroups() {
        MyApp.ajax({ option: 'group', action: 'list' }).done(function(resp) {
            groupRows = resp.result || [];
            MyApp.$me('.group-total').text(groupRows.length);
            renderGroups(groupRows);
        });
    }

    function renderGroups(rows) {
        var wrap = MyApp.$me('.group-list');
        wrap.empty();
        if (!rows.length) {
            wrap.html('<div class="group-empty">Belum ada group</div>');
            return;
        }
        $.each(rows, function(index, group) {
            var item = $('<button type="button" class="group-list-item">')
                .attr('data-group-id', group.group_id)
                .data('item', group)
                .append('<span class="group-name">' + group.description + '</span>')
                .append('<span class="group-meta">' + group.group_id + '</span>')
                .append('<span class="group-count">' + (group.user || 0) + '</span>');
            if (selectedGroup && selectedGroup.group_id === group.group_id) {
                item.addClass('active');
            }
            wrap.append(item);
        });
    }

    function findSelectedGroupRow() {
        if (!selectedGroup || selectedGroup.group_id === 'all') {
            return null;
        }
        for (var i = 0; i < groupRows.length; i++) {
            if (groupRows[i].group_id === selectedGroup.group_id) {
                return groupRows[i];
            }
        }
        return null;
    }

    function openGroupModal(mode, data) {
        groupFormMode = mode;
        data = data || {};
        $('#form-group').trigger('reset');
        $('#group-row-id').val(data.id || '');
        $('#group-id-input').val(data.group_id || '').prop('readonly', mode === 'edit');
        $('#group-description-input').val(data.description || '');
        $('#group-footer-input').val(data.isi_footer || '');
        $('#group-active-input').prop('checked', mode === 'add' || data.active == 1);
        $('.group-modal-title').text(mode === 'add' ? 'Tambah Group' : 'Edit Group');
        showModal('#groupModal');
    }

    function groupBadges(groupsText) {
        if (!groupsText) {
            return '<span class="badge bg-label-secondary">-</span>';
        }
        return $.map(groupsText.split(','), function(group) {
            return '<span class="user-group-badge">' + group + '</span>';
        }).join(' ');
    }

    function actionButtons(item) {
        var removeDisabled = selectedGroup.group_id === 'all' ? ' disabled' : '';
        var removeTitle = selectedGroup.group_id === 'all' ? 'Pilih group untuk mengeluarkan user' : 'Keluarkan dari group';
        return $('<div class="user-actions">')
            .append($('<button type="button" class="btn btn-sm btn-label-success btEditUser" title="Edit user"><i class="bx bx-edit"></i></button>').data('item', item))
            .append($('<button type="button" class="btn btn-sm btn-label-warning btPasswordUser" title="Ubah password"><i class="bx bx-lock"></i></button>').data('item', item))
            .append($('<button type="button" class="btn btn-sm btn-label-danger btRemoveUser' + removeDisabled + '" title="' + removeTitle + '"><i class="bx bx-x"></i></button>').data('item', item));
    }

    MyApp.module.openModal = function(flag, data) {
        if (flag === 'add' && (!selectedGroup || selectedGroup.group_id === 'all')) {
            alert('Pilih group terlebih dahulu dari panel kanan');
            return;
        }

        $('.submit').attr({ type: 'submit', form: 'form-user', value: 'new' });
        $('#form-user').trigger('reset');
        $('#flag').val(flag);
        $('#group-id').val(selectedGroup.group_id || data.group_id || '');
        $('#isadmin').prop('checked', false);
        renderUnitOptions('');
        $('.username').attr('readonly', false);
        $('.password').prop('required', flag === 'add');
        $('.password-row').toggle(flag === 'add');
        $('.existing-user-row').toggle(flag === 'add');
        $('.user-unit-row').toggle(unitEnabled);

        if (flag === 'add') {
            $('.modal-title').text('Tambah User Baru di ' + selectedGroup.description);
        } else {
            MyApp.setFormValues('#form-user', data);
            $('#group-id').val(data.group_id || selectedGroup.group_id || '');
            renderUnitOptions(data.id_unit_kerja);
            $('#flag').val('edit');
            // Handle select dropdown - setFormValues handles select correctly
            var isAdminValue = data.isadmin;
            var isChecked = (isAdminValue === 1 || isAdminValue === '1' || isAdminValue === true || isAdminValue === 'true');
            // Fallback: if isadmin not in data, check if user is in admin group
            if (typeof data.isadmin === 'undefined' && data.user_groups) {
                isChecked = data.user_groups && data.user_groups.indexOf('admin') !== -1;
            }
            $('#isadmin').val(isChecked ? '1' : '0');
            $('.modal-title').text('Edit ' + data.nama);
            $('.password').prop('required', false).val('');
            $('.username').attr('readonly', true);
        }

        $('#myModal')
            .off('shown.bs.modal.usermgmt')
            .on('shown.bs.modal.usermgmt', function() {
                loadAvailableUsers($('#group-id').val());
            })
            .off('hide.bs.modal.usermgmt')
            .on('hide.bs.modal.usermgmt', function() {
                reloadGroups();
                reloadUsers();
            });
        showModal('#myModal');
    };

    function openPasswordModal(data) {
        $('#form-password').trigger('reset');
        $('#password-user-id').val(data.user_id);
        $('.password-user-name').text(data.nama + ' (' + data.username + ')');
        showModal('#passwordModal');
    }

    $('#btAddUser').off('click.usermgmt').on('click.usermgmt', function() {
        var userId = $('.user_terdaftar').val();
        var groupId = $('.group-id').val();

        if (!userId || !groupId) {
            alert('Pilih user terdaftar terlebih dahulu');
            return;
        }

        MyApp.ajax({
            option: 'user',
            action: 'addExisting',
            userid: userId,
            group_id: groupId
        }).done(function(resp) {
            if (resp.success) {
                $('.user_terdaftar').val('');
                alert(resp.msg || 'Berhasil menyimpan data');
                hideModal('#myModal');
            }
        });
    });

    $('#form-user').off('submit.usermgmt').on('submit.usermgmt', function(e) {
        if (e.isDefaultPrevented()) {
            return;
        }

        e.preventDefault();
        var datastring = $('#form-user').serializeArray();
        var flag = $('#flag').val();
        var password = $('#password').val();
        var passwordConfirm = $('#inputPasswordConfirm').val();

        // Pastikan isadmin selalu dikirim (0 atau 1)
        var hasIsadmin = datastring.some(function(item) { return item.name === 'isadmin'; });
        if (!hasIsadmin) {
            datastring.push({ name: 'isadmin', value: '0' });
        }

        // DEBUG - check what data is sent
        console.log('Form submit data:', JSON.stringify(datastring, null, 2));

        if ((flag === 'add' || password !== '') && password !== passwordConfirm) {
            alert('Konfirmasi password tidak cocok');
            $('#inputPasswordConfirm').focus();
            return;
        }

        MyApp.ajax({
            option: 'user',
            action: flag === 'add' ? 'add' : 'edit',
            data: datastring
        }).done(function(resp) {
            if (resp.success) {
                alert(resp.msg || 'Berhasil menyimpan data');
                hideModal('#myModal');
            }
        });
    });

    $('#form-password').off('submit.usermgmt').on('submit.usermgmt', function(e) {
        e.preventDefault();
        var pwd = $('#password-new').val();
        var pwd2 = $('#password-confirm').val();

        if (pwd !== pwd2) {
            alert('Konfirmasi password tidak cocok');
            return;
        }

        MyApp.ajax({
            option: 'user',
            action: 'password',
            data: $('#form-password').serializeArray()
        }).done(function(resp) {
            if (resp.success) {
                alert(resp.msg || 'Password berhasil diperbarui');
                hideModal('#passwordModal');
            }
        });
    });

    $(document)
        .off('keyup.usermgmt-check-password change.usermgmt-check-password', '#password, #password-new')
        .on('keyup.usermgmt-check-password change.usermgmt-check-password', '#password, #password-new', function(e) {
            checkPasswordOnServer($(this), e.type === 'change');
        });

    $(document)
        .off('mousedown.usermgmt-password touchstart.usermgmt-password keydown.usermgmt-password', '.toggle-password')
        .on('mousedown.usermgmt-password touchstart.usermgmt-password keydown.usermgmt-password', '.toggle-password', function(e) {
            if (e.type === 'keydown' && e.which !== 13 && e.which !== 32) {
                return;
            }
            $($(this).attr('data-password-target')).attr('type', 'text');
        })
        .off('mouseup.usermgmt-password mouseleave.usermgmt-password touchend.usermgmt-password touchcancel.usermgmt-password keyup.usermgmt-password blur.usermgmt-password', '.toggle-password')
        .on('mouseup.usermgmt-password mouseleave.usermgmt-password touchend.usermgmt-password touchcancel.usermgmt-password keyup.usermgmt-password blur.usermgmt-password', '.toggle-password', function() {
            $($(this).attr('data-password-target')).attr('type', 'password');
        });

    MyApp.$me('.table-users').jsGrid({
        width: '100%',
        height: maxH,
        noDataContent: 'Tidak ada user',
        inserting: false,
        editing: false,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        controller: {
            loadData: function() {
                var d = $.Deferred();
                var groupId = selectedGroup && selectedGroup.group_id ? selectedGroup.group_id : 'all';
                MyApp.ajax({ option: 'user', action: 'list', par1: groupId }).done(function(resp) {
                    var rows = resp.result || [];
                    var activeRows = 0;
                    $.each(rows, function(index, row) {
                        row._rownum = index + 1;
                        if (row.active == 1) {
                            activeRows++;
                        }
                    });
                    MyApp.$me('.total-users').text(rows.length);
                    MyApp.$me('.active-users').text(activeRows);
                    d.resolve(rows);
                });
                return d.promise();
            }
        },
        fields: [{
            name: 'rownum',
            title: 'No',
            width: 32,
            align: 'center',
            sorting: false,
            itemTemplate: function(_, item) {
                return item._rownum || '';
            }
        }, {
            title: 'Aksi',
            width: 112,
            sorting: false,
            itemTemplate: function(_, item) {
                return actionButtons(item);
            }
        }, {
            name: 'username',
            title: 'Username',
            type: 'text',
            width: 110
        }, {
            name: 'nama',
            title: 'Nama Lengkap',
            type: 'text',
            width: 170
        }, {
            name: 'email',
            title: 'Email',
            type: 'text',
            width: 190
        }, {
            name: 'nohp',
            title: 'No HP',
            type: 'text',
            width: 110
        }, {
            name: 'unit_kerja',
            title: 'Unit',
            type: 'text',
            width: 140,
            visible: unitEnabled
        }, {
            name: 'active',
            title: 'Aktif',
            type: 'checkbox',
            align: 'center',
            width: 48,
            sorting: false
        }, {
            name: 'user_groups',
            title: 'Groups',
            width: 170,
            sorting: false,
            itemTemplate: function(value) {
                return groupBadges(value);
            }
        }],
        rowClick: function(args) {
            MyApp.$me('.table-users tbody tr').removeClass('selected').eq(args.itemIndex).addClass('selected');
        }
    });

    MyApp.$me('.table-users')
        .off('click.usermgmt')
        .on('click.usermgmt', '.btEditUser', function(e) {
            e.stopPropagation();
            var item = $(this).data('item');
            MyApp.module.openModal('edit', item);
        })
        .on('click.usermgmt', '.btPasswordUser', function(e) {
            e.stopPropagation();
            var item = $(this).data('item');
            openPasswordModal(item);
        })
        .on('click.usermgmt', '.btRemoveUser', function(e) {
            e.stopPropagation();
            if ($(this).hasClass('disabled')) {
                alert('Pilih group terlebih dahulu dari panel kanan');
                return;
            }
            var item = $(this).data('item');
            if (!confirm('Keluarkan user ' + item.username + ' dari group ' + selectedGroup.group_id + '?')) {
                return;
            }
            item.group_id = selectedGroup.group_id;
            MyApp.ajax({ option: 'user', action: 'delete', data: item }).done(function(resp) {
                if (resp.success) {
                    reloadUsers();
                    reloadGroups();
                }
            });
        });

    MyApp.$me('.add-user').off('click.usermgmt').on('click.usermgmt', function() {
        MyApp.module.openModal('add', selectedGroup || {});
    });

    MyApp.$me('.refresh-user').off('click.usermgmt').on('click.usermgmt', function() {
        reloadUsers();
        reloadGroups();
    });

    MyApp.$me()
        .off('click.usermgmt-group')
        .on('click.usermgmt-group', '.all-users-filter', function(e) {
            e.preventDefault();
            setSelectedGroup({ group_id: 'all', description: 'Semua User' });
        })
        .on('click.usermgmt-group', '.group-list-item', function(e) {
            e.preventDefault();
            setSelectedGroup($(this).data('item'));
        })
        .on('click.usermgmt-group', '.add-group', function(e) {
            e.preventDefault();
            openGroupModal('add', {});
        })
        .on('click.usermgmt-group', '.edit-group', function(e) {
            e.preventDefault();
            if ($(this).hasClass('disabled')) {
                alert('Pilih group terlebih dahulu');
                return;
            }
            openGroupModal('edit', findSelectedGroupRow());
        })
        .on('click.usermgmt-group', '.delete-group', function(e) {
            e.preventDefault();
            var group = findSelectedGroupRow();
            if (!group) {
                alert('Pilih group terlebih dahulu');
                return;
            }
            if (!confirm('Hapus group ' + group.group_id + '?')) {
                return;
            }
            MyApp.ajax({ option: 'group', action: 'delete', data: group }).done(function(resp) {
                if (resp.success) {
                    setSelectedGroup({ group_id: 'all', description: 'Semua User' });
                    reloadGroups();
                }
            });
        });

    $('#form-group').off('submit.usermgmt').on('submit.usermgmt', function(e) {
        e.preventDefault();
        var data = {};
        $.each($('#form-group').serializeArray(), function(_, row) {
            data[row.name] = row.value;
        });
        data.active = $('#group-active-input').is(':checked') ? 1 : 0;

        MyApp.ajax({
            option: 'group',
            action: groupFormMode === 'add' ? 'add' : 'edit',
            data: data
        }).done(function(resp) {
            if (resp.success) {
                hideModal('#groupModal');
                reloadGroups();
                if (groupFormMode === 'edit') {
                    setSelectedGroup({ group_id: data.group_id, description: data.description });
                }
            }
        });
    });

    MyApp.$me('.search-user').on('input', function() {
        var key = this.value.toLowerCase();
        MyApp.$me('.table-users tbody tr').each(function() {
            $(this).toggle(key.length < 3 || $(this).text().toLowerCase().indexOf(key) !== -1);
        });
    });

    MyApp.$me('.search-group').on('input', function() {
        var key = this.value.toLowerCase();
        var rows = key.length < 3 ? groupRows : $.grep(groupRows, function(group) {
            return ((group.group_id || '') + ' ' + (group.description || '')).toLowerCase().indexOf(key) !== -1;
        });
        renderGroups(rows);
    });

    loadUnits();
    reloadGroups();
    setSelectedGroup(selectedGroup);
})();
//# sourceURL=UserManagement.js
