(function() {
    MyApp.renderMainTpl();
    if (typeof MyApp.loadModuleCss === 'function') {
        MyApp.loadModuleCss();
    }

    var root = MyApp.$me();
    var editors = {};
    var compactToolbar = [
        'bold', 'italic', 'underline', 'link', '|',
        'bulletedList', 'numberedList', '|',
        'undo', 'redo'
    ];

    function getCsrf() {
        return $('meta[name="csrf-token"]').attr('content') || MyApp.csrfToken || '';
    }

    function swalSuccess(msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: msg,
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            MyApp.notify('success', msg);
        }
    }

    function swalError(msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: msg
            });
        } else {
            MyApp.notify('danger', msg);
        }
    }

    function ensureCKEditor(callback) {
        if (typeof ClassicEditor !== 'undefined') {
            if (callback) callback();
            return;
        }
        $.getScript('plugins/ckeditor5/ckeditor.js', function() {
            if (typeof window.AppCKEditor === 'undefined') {
                $.getScript('app/ckeditor-helper.js', function() {
                    if (callback) callback();
                });
            } else if (callback) {
                callback();
            }
        });
    }

    function destroyEditors() {
        var targets = ['definisi_stunting_quote', 'definisi_stunting_penjelasan'];
        targets.forEach(function(key) {
            if (editors[key]) {
                try {
                    editors[key].destroy();
                } catch (e) {}
                delete editors[key];
            }
            var el = root.find('#p_' + key)[0];
            var editorKey = el ? (el.name || el.id) : null;
            if (window.AppCKEditor && window.AppCKEditor.instances) {
                if (editorKey && window.AppCKEditor.instances[editorKey]) {
                    try {
                        window.AppCKEditor.instances[editorKey].destroy();
                    } catch (e) {}
                    delete window.AppCKEditor.instances[editorKey];
                }
                if (window.AppCKEditor.instances['p_' + key]) {
                    try {
                        window.AppCKEditor.instances['p_' + key].destroy();
                    } catch (e) {}
                    delete window.AppCKEditor.instances['p_' + key];
                }
            }
        });
    }

    function initEditors() {
        destroyEditors();

        ensureCKEditor(function() {
            if (typeof ClassicEditor === 'undefined') return;

            var configs = [
                { id: 'p_definisi_stunting_quote', key: 'definisi_stunting_quote', minHeight: '130px' },
                { id: 'p_definisi_stunting_penjelasan', key: 'definisi_stunting_penjelasan', minHeight: '120px' }
            ];

            configs.forEach(function(cfg) {
                var el = root.find('#' + cfg.id)[0];
                if (!el) return;

                var editorKey = el.name || el.id;

                ClassicEditor
                    .create(el, {
                        toolbar: compactToolbar
                    })
                    .then(function(editor) {
                        editors[cfg.key] = editor;
                        if (window.AppCKEditor && window.AppCKEditor.instances) {
                            window.AppCKEditor.instances[editorKey] = editor;
                            window.AppCKEditor.instances[cfg.id] = editor;
                        }

                        // Set compact proportional height and font
                        editor.editing.view.change(function(writer) {
                            writer.setStyle('min-height', cfg.minHeight, editor.editing.view.document.getRoot());
                            writer.setStyle('font-family', '"Plus Jakarta Sans", sans-serif', editor.editing.view.document.getRoot());
                        });

                        // Two-way sync on typing
                        editor.model.document.on('change:data', function() {
                            el.value = editor.getData();
                        });

                        // If element already had value loaded prior to editor ready, populate editor
                        if (el.value && editor.getData() !== el.value) {
                            editor.setData(el.value);
                        }
                    })
                    .catch(function(err) {
                        console.error('Error init compact CKEditor for ' + cfg.id, err);
                    });
            });
        });
    }

    function syncEditors() {
        if (window.AppCKEditor && typeof window.AppCKEditor.sync === 'function') {
            window.AppCKEditor.sync();
        }
        for (var k in editors) {
            if (editors.hasOwnProperty(k) && editors[k]) {
                var el = editors[k].sourceElement;
                if (el) {
                    el.value = editors[k].getData();
                }
            }
        }
    }

    function setEditorData(key, value) {
        if (editors[key]) {
            editors[key].setData(value || '');
        } else if (window.AppCKEditor && typeof window.AppCKEditor.setData === 'function') {
            window.AppCKEditor.setData('p_' + key, value || '');
            window.AppCKEditor.setData('konten_' + key, value || '');
        }
    }

    function loadData() {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsProfil',
                option: 'admin',
                action: 'get',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success && res.data) {
                $.each(res.data, function(k, v) {
                    var el = root.find('#p_' + k);
                    if (el.length) {
                        el.val(v);
                    }
                    if (k === 'definisi_stunting_quote' || k === 'definisi_stunting_penjelasan') {
                        setEditorData(k, v);
                    }
                });
            }
        }).fail(function() {
            MyApp.notify('danger', 'Gagal memuat data konfigurasi profil stunting.');
        });
    }

    // Submit form
    root.find('#form-profil').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = root.find('.btn-save-profil');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        // Synchronize rich text editors to textarea elements before serialization
        syncEditors();

        var formData = $(this).serializeArray();
        formData.push({ name: 'Module', value: 'CmsProfil' });
        formData.push({ name: 'option', value: 'admin' });
        formData.push({ name: 'action', value: 'save' });
        formData.push({ name: '_csrf_token', value: getCsrf() });

        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: formData
        }).done(function(res) {
            submitBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Perubahan Profil');
            if (res && res.success) {
                swalSuccess(res.msg || 'Data profil stunting berhasil disimpan.');
            } else {
                swalError((res && res.msg) ? res.msg : 'Gagal menyimpan data.');
            }
        }).fail(function() {
            submitBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Perubahan Profil');
            swalError('Terjadi kesalahan koneksi server saat menyimpan data.');
        });
    });

    // Initialize compact editors and load data
    initEditors();
    loadData();
})();
