import 'bootstrap';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const editorEl = document.querySelector('#editor');
const bodyInput = document.querySelector('#blog-form input[name="body"]');
const blogForm = document.querySelector('#blog-form');

if (editorEl && bodyInput && blogForm) {
    const icons = Quill.import('ui/icons');
    icons.undo = `<svg viewBox="0 0 18 18">
        <polygon class="ql-fill ql-stroke" points="6 10 4 12 2 10 6 10"></polygon>
        <path class="ql-stroke" d="M8.09,13.91A4.6,4.6,0,0,0,9,14,5,5,0,1,0,4,9"></path>
    </svg>`;
    icons.redo = `<svg viewBox="0 0 18 18">
        <polygon class="ql-fill ql-stroke" points="12 10 14 12 16 10 12 10"></polygon>
        <path class="ql-stroke" d="M9.91,13.91A4.6,4.6,0,0,1,9,14a5,5,0,1,1,5-5"></path>
    </svg>`;

    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            history: {
                delay: 1000,
                maxStack: 100,
                userOnly: true,
            },
            toolbar: {
                container: [
                    ['bold', 'italic', 'strike'],
                    ['link'],
                    [{ header: [1, 2, 3, false] }],
                    ['blockquote'],
                    [{ list: 'bullet' }, { list: 'ordered' }],
                    ['undo', 'redo'],
                ],
                handlers: {
                    undo() {
                        this.quill.history.undo();
                    },
                    redo() {
                        this.quill.history.redo();
                    },
                },
            },
        },
    });

    const existing = bodyInput.value;
    if (existing && editorEl.innerHTML.trim() === '') {
        quill.clipboard.dangerouslyPasteHTML(existing);
    }

    blogForm.addEventListener('submit', () => {
        bodyInput.value = quill.root.innerHTML;
    });
}
