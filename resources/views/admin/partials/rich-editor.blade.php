{{--
    Éditeur de texte simple (Quill, gratuit, sans clé). Remplace TinyMCE.
    Utilisation : <textarea name="description" data-rich-editor>...</textarea> puis @include('admin.partials.rich-editor')
--}}
@once
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
.ad-editor { border: 1px solid var(--ad-line); border-radius: 12px; overflow: hidden; background: #fff; }
.ad-editor:focus-within { border-color: var(--ad-petrol); box-shadow: 0 0 0 .2rem rgba(63, 180, 229, .22); }
.ad-editor .ql-toolbar.ql-snow { border: 0; border-bottom: 1px solid var(--ad-line); background: #FAFBFC; font-family: inherit; }
.ad-editor .ql-container.ql-snow { border: 0; font-family: inherit; font-size: .975rem; }
.ad-editor .ql-editor { min-height: 220px; line-height: 1.6; }
.ad-editor.is-invalid { border-color: #C0392B; }
</style>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Quill) return; // pas d'accès au CDN : la zone de texte simple reste utilisable
    document.querySelectorAll('textarea[data-rich-editor]').forEach(function (textarea) {
        var wrap = document.createElement('div');
        wrap.className = 'ad-editor' + (textarea.classList.contains('is-invalid') ? ' is-invalid' : '');
        var box = document.createElement('div');
        wrap.appendChild(box);
        textarea.after(wrap);
        textarea.hidden = true;
        textarea.removeAttribute('required'); // un champ masqué « requis » bloquerait l'envoi
        var quill = new Quill(box, {
            theme: 'snow',
            placeholder: textarea.getAttribute('placeholder') || '',
            modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['link', 'blockquote'], ['clean']] }
        });
        quill.clipboard.dangerouslyPasteHTML(textarea.value || '');
        var sync = function () { textarea.value = quill.getText().trim() ? quill.getSemanticHTML() : ''; };
        quill.on('text-change', sync);
        textarea.form && textarea.form.addEventListener('submit', sync);
    });
});
</script>
@endonce
