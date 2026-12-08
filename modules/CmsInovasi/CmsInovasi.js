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
        if (editors['inovasi_pecah_ranting_desc']) {
            try {
                editors['inovasi_pecah_ranting_desc'].destroy();
            } catch (e) {}
            delete editors['inovasi_pecah_ranting_desc'];
        }
        var el = root.find('#i_inovasi_pecah_ranting_desc')[0];
        var editorKey = el ? (el.name || el.id) : null;
        if (window.AppCKEditor && window.AppCKEditor.instances) {
            if (editorKey && window.AppCKEditor.instances[editorKey]) {
                try {
                    window.AppCKEditor.instances[editorKey].destroy();
                } catch (e) {}
                delete window.AppCKEditor.instances[editorKey];
            }
            if (window.AppCKEditor.instances['i_inovasi_pecah_ranting_desc']) {
                try {
                    window.AppCKEditor.instances['i_inovasi_pecah_ranting_desc'].destroy();
                } catch (e) {}
                delete window.AppCKEditor.instances['i_inovasi_pecah_ranting_desc'];
            }
        }
    }

    function initEditors() {
        destroyEditors();

        ensureCKEditor(function() {
            if (typeof ClassicEditor === 'undefined') return;

            var el = root.find('#i_inovasi_pecah_ranting_desc')[0];
            if (!el) return;

            var editorKey = el.name || el.id;

            ClassicEditor
                .create(el, {
                    toolbar: compactToolbar
                })
                .then(function(editor) {
                    editors['inovasi_pecah_ranting_desc'] = editor;
                    if (window.AppCKEditor && window.AppCKEditor.instances) {
                        window.AppCKEditor.instances[editorKey] = editor;
                        window.AppCKEditor.instances['i_inovasi_pecah_ranting_desc'] = editor;
                    }

                    // Set compact proportional height and font
                    editor.editing.view.change(function(writer) {
                        writer.setStyle('min-height', '140px', editor.editing.view.document.getRoot());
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
                    console.error('Error init compact CKEditor for i_inovasi_pecah_ranting_desc', err);
                });
        });
    }

    function syncEditors() {
        if (window.AppCKEditor && typeof window.AppCKEditor.sync === 'function') {
            window.AppCKEditor.sync();
        }
        if (editors['inovasi_pecah_ranting_desc']) {
            var el = editors['inovasi_pecah_ranting_desc'].sourceElement;
            if (el) {
                el.value = editors['inovasi_pecah_ranting_desc'].getData();
            }
        }
    }

    function setEditorData(key, value) {
        if (editors[key]) {
            editors[key].setData(value || '');
        } else if (window.AppCKEditor && typeof window.AppCKEditor.setData === 'function') {
            window.AppCKEditor.setData('i_' + key, value || '');
            window.AppCKEditor.setData('konten_' + key, value || '');
        }
    }

    function cleanHtmlToPlain(str) {
        if (typeof str !== 'string') return str;
        return str.replace(/<[^>]*>/g, '').trim();
    }

    function stripPTags(str) {
        if (typeof str !== 'string') return str;
        return str.replace(/^<p\b[^>]*>/i, '').replace(/<\/p>$/i, '').trim();
    }

    function loadData() {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsInovasi',
                option: 'admin',
                action: 'get',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success && res.data) {
                var plainDescKeys = [
                    'inovasi_genting_desc', 'inovasi_aks_desc', 'inovasi_dashat_desc',
                    'inovasi_pos_gizi_desc', 'inovasi_gambang_desc', 'inovasi_getartala_desc',
                    'inovasi_pandu_desc', 'inovasi_pandu_teman_desc'
                ];

                $.each(res.data, function(k, v) {
                    if (plainDescKeys.indexOf(k) !== -1) {
                        v = stripPTags(v);
                    }
                    var el = root.find('#i_' + k);
                    if (el.length) {
                        if (el.is('input[type="text"]')) {
                            el.val(cleanHtmlToPlain(v));
                        } else {
                            el.val(v);
                        }
                    }
                    if (k === 'inovasi_pecah_ranting_desc') {
                        setEditorData(k, v);
                    }
                });
            }
        }).fail(function() {
            MyApp.notify('danger', 'Gagal memuat data konfigurasi inovasi daerah.');
        });
    }

    // Submit form
    root.find('#form-inovasi').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = root.find('.btn-save-inovasi');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        // Synchronize rich text editors to textarea before serialization
        syncEditors();

        var formData = $(this).serializeArray();
        formData.push({ name: 'Module', value: 'CmsInovasi' });
        formData.push({ name: 'option', value: 'admin' });
        formData.push({ name: 'action', value: 'save' });
        formData.push({ name: '_csrf_token', value: getCsrf() });

        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: formData
        }).done(function(res) {
            submitBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Perubahan Inovasi');
            if (res && res.success) {
                swalSuccess(res.msg || 'Data inovasi daerah dan statistik berhasil disimpan.');
            } else {
                swalError((res && res.msg) ? res.msg : 'Gagal menyimpan data inovasi.');
            }
        }).fail(function() {
            submitBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Perubahan Inovasi');
            swalError('Terjadi kesalahan koneksi server saat menyimpan data.');
        });
    });

    // Initial load
    initEditors();
    loadData();
})();
