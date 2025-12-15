// Admin CKEditor initializer
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

export default function initAdminCKEditor(selector = 'textarea[name="description"], textarea#description, textarea.description') {
    const el = document.querySelector(selector);
    if (!el) return;

    ClassicEditor.create(el, {
        toolbar: [
            'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote',
            '|', 'undo', 'redo', 'imageUpload', 'insertTable'
        ]
    }).catch(error => {
        console.error('CKEditor init error:', error);
    });
}
