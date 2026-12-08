window.AppCKEditor = (function() {
    let instances = {};

    function init(selector, customOptions = {}) {
        const elements = document.querySelectorAll(selector);
        
        const defaultOptions = {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable', 'undo', 'redo']
        };

        const options = { ...defaultOptions, ...customOptions };

        elements.forEach(element => {
            const id = element.name || element.id;
            if (!id || instances[id]) return; // Skip if no id/name or already initialized

            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor
                    .create(element, options)
                    .then(editor => {
                        instances[id] = editor;
                        
                        // Set min-height via css to the editable area
                        editor.editing.view.change(writer => {
                            writer.setStyle('min-height', '200px', editor.editing.view.document.getRoot());
                            writer.setStyle('font-family', '"Plus Jakarta Sans", sans-serif', editor.editing.view.document.getRoot());
                        });

                        // Event auto-sync
                        editor.model.document.on('change:data', () => {
                            element.value = editor.getData();
                        });
                    })
                    .catch(error => {
                        console.error('Error initializing CKEditor for', id, error);
                    });
            }
        });
    }

    function sync() {
        for (let id in instances) {
            if (instances.hasOwnProperty(id)) {
                const editor = instances[id];
                const element = editor.sourceElement;
                if (element) {
                    element.value = editor.getData();
                }
            }
        }
    }

    function destroy(selector) {
        if (!selector) {
            // Destroy all if no selector provided
            for (let id in instances) {
                if (instances.hasOwnProperty(id)) {
                    instances[id].destroy().catch(err => console.error(err));
                    delete instances[id];
                }
            }
            return;
        }
        
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            const id = element.name || element.id;
            if (id && instances[id]) {
                instances[id].destroy().catch(err => console.error(err));
                delete instances[id];
            }
        });
    }

    function getData(target) {
        if (instances[target]) {
            return instances[target].getData();
        }
        return null;
    }

    function setData(target, data) {
        if (instances[target]) {
            instances[target].setData(data);
        }
    }

    return {
        instances,
        init,
        sync,
        destroy,
        getData,
        setData
    };
})();
