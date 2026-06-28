import {
    ClassicEditor,
    Essentials,
    Bold,
    Italic,
    Underline,
    Paragraph,
    Heading,
    List,
    Alignment,
    Undo
} from 'ckeditor5';

window.initEditor = (selector) => {

    ClassicEditor
        .create(document.querySelector(selector), {

            plugins: [
                Essentials,
                Bold,
                Italic,
                Underline,
                Paragraph,
                Heading,
                List,
                Alignment,
                Undo,
            ],

            toolbar: [
                'heading',
                '|',
                'bold',
                'italic',
                'underline',
                '|',
                'bulletedList',
                'numberedList',
                '|',
                'alignment',
                '|',
                'undo',
                'redo'
            ]

        })
        .catch(error => {
            console.error(error);
        });

};
