import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Placeholder from '@tiptap/extension-placeholder';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';

window.createEditor = (element, content = '') => {

    return new Editor({

        element,

        content,

        extensions: [

            StarterKit,

            Placeholder.configure({
                placeholder: 'Mulai mengetik dokumen...',
            }),

            Underline,

            TextAlign.configure({
                types: ['heading', 'paragraph'],
            }),

        ],

        editorProps: {

            attributes: {

                class: 'prose max-w-none min-h-[500px] border border-gray-300 rounded-lg p-4 focus:outline-none',

            },

        },

    });

};
