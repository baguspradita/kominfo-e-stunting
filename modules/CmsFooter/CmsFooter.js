(function() {
    MyApp.renderMainTpl();
    if (typeof MyApp.loadModuleCss === 'function') {
        MyApp.loadModuleCss();
    }

    var root = MyApp.$me();
    var editors = {};
    var disclaimerToolbar = ['bold', 'italic', 'underline', 'link', '|', 'undo', 'redo'];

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
        if (editors['footer_disclaimer']) {
            try {
                editors['footer_disclaimer'].destroy();
            } catch (e) {}
            delete editors['footer_disclaimer'];
        }
        var el = root.find('#f_footer_disclaimer')[0];
        var editorKey = el ? (el.name || el.id) : null;
        if (window.AppCKEditor && window.AppCKEditor.instances) {
            if (editorKey && window.AppCKEditor.instances[editorKey]) {
                try {
                    window.AppCKEditor.instances[editorKey].destroy();
                } catch (e) {}
                delete window.AppCKEditor.instances[editorKey];
            }
            if (window.AppCKEditor.instances['f_footer_disclaimer']) {
                try {
                    window.AppCKEditor.instances['f_footer_disclaimer'].destroy();
                } catch (e) {}
                delete window.AppCKEditor.instances['f_footer_disclaimer'];
            }
        }
    }

    function initEditors() {
        destroyEditors();

        ensureCKEditor(function() {
            if (typeof ClassicEditor === 'undefined') return;

            var el = root.find('#f_footer_disclaimer')[0];
            if (!el) return;

            var editorKey = el.name || el.id;

            ClassicEditor
                .create(el, {
                    toolbar: disclaimerToolbar
                })
                .then(function(editor) {
                    editors['footer_disclaimer'] = editor;
                    if (window.AppCKEditor && window.AppCKEditor.instances) {
                        window.AppCKEditor.instances[editorKey] = editor;
                        window.AppCKEditor.instances['f_footer_disclaimer'] = editor;
                    }

                    // Set compact proportional height and font
                    editor.editing.view.change(function(writer) {
                        writer.setStyle('min-height', '110px', editor.editing.view.document.getRoot());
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
                    console.error('Error init compact CKEditor for f_footer_disclaimer', err);
                });
        });
    }

    function syncEditors() {
        if (window.AppCKEditor && typeof window.AppCKEditor.sync === 'function') {
            window.AppCKEditor.sync();
        }
        if (editors['footer_disclaimer']) {
            var el = editors['footer_disclaimer'].sourceElement;
            if (el) {
                el.value = editors['footer_disclaimer'].getData();
            }
        }
    }

    function setEditorData(key, value) {
        if (editors[key]) {
            editors[key].setData(value || '');
        } else if (window.AppCKEditor && typeof window.AppCKEditor.setData === 'function') {
            window.AppCKEditor.setData('f_' + key, value || '');
            window.AppCKEditor.setData('konten_' + key, value || '');
        }
    }

    function loadData() {
        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: {
                Module: 'CmsFooter',
                option: 'admin',
                action: 'get',
                _csrf_token: getCsrf()
            }
        }).done(function(res) {
            if (res && res.success && res.data) {
                $.each(res.data, function(k, v) {
                    var el = root.find('#f_' + k);
                    if (el.length) {
                        el.val(v);
                    }
                    if (k === 'footer_disclaimer') {
                        setEditorData(k, v);
                    }
                });
            }
        }).fail(function() {
            MyApp.notify('danger', 'Gagal memuat data konfigurasi CTA & footer.');
        });
    }

    // Submit form
    root.find('#form-footer').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = root.find('.btn-save-footer');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        // Synchronize rich text editors to textarea before serialization
        syncEditors();

        var formData = $(this).serializeArray();
        formData.push({ name: 'Module', value: 'CmsFooter' });
        formData.push({ name: 'option', value: 'admin' });
        formData.push({ name: 'action', value: 'save' });
        formData.push({ name: '_csrf_token', value: getCsrf() });

        $.ajax({
            url: 'service.php',
            type: 'POST',
            dataType: 'json',
            data: formData
        }).done(function(res) {
            submitBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Perubahan Footer');
            if (res && res.success) {
                swalSuccess(res.msg || 'Data CTA dan footer berhasil disimpan.');
            } else {
                swalError((res && res.msg) ? res.msg : 'Gagal menyimpan data footer.');
            }
        }).fail(function() {
            submitBtn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Simpan Perubahan Footer');
            swalError('Terjadi kesalahan koneksi server saat menyimpan data.');
        });
    });

    // Initial load
    initEditors();
    loadData();
})();
