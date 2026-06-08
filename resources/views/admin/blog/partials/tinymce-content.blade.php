<script src="{{ asset('admin/js/plugins/tinymce/tinymce.min.js') }}"></script>
<script>
    (function () {
        const tinymceBaseUrl = @json(rtrim(asset('admin/js/plugins/tinymce'), '/'));
        const form = document.querySelector('form');

        if (typeof window.tinymce === 'undefined' || !document.getElementById('content')) {
            return;
        }

        window.tinymce.init({
            selector: '#content',
            base_url: tinymceBaseUrl,
            suffix: '.min',
            height: 480,
            menubar: 'edit view insert format tools table',
            branding: false,
            promotion: false,
            plugins: 'lists link image table code wordcount autoresize',
            toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright | bullist numlist outdent indent | link image table | removeformat code',
            block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Blockquote=blockquote',
            content_style: 'body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; font-size: 16px; line-height: 1.7; } img { max-width: 100%; height: auto; }',
            relative_urls: false,
            convert_urls: false,
        });

        if (form) {
            form.addEventListener('submit', function () {
                window.tinymce.triggerSave();
            });
        }
    })();
</script>
