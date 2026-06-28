<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    📝 Buat Dokumen Baru
                </h2>

                <p class="text-gray-500">
                    Tambahkan dokumen baru.
                </p>
            </div>

            <a href="{{ route('documents.index') }}"
                class="inline-flex items-center px-5 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-xl p-8">

                <form action="{{ route('documents.store') }}" method="POST">

                    @csrf

                    <div class="mb-6">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Dokumen
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    </div>

                    <div class="mb-6">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Isi Dokumen
                        </label>

                        <!-- Textarea ini akan otomatis diubah menjadi Editor Dokumen -->
                        <textarea
                            id="content"
                            name="content"
                            rows="18"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 resize-none focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('content') }}</textarea>

                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

                        💾 Simpan Dokumen

                    </button>

                </form>

            </div>

        </div>
    </div>

    <!-- ================================================================= -->
    <!-- SCRIPT CKEDITOR: Bagian ini yang menambahkan fitur Bold, dll      -->
    <!-- ================================================================= -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mencari textarea dengan id="content"
            const editorElement = document.querySelector('#content');

            if (editorElement) {
                ClassicEditor
                    .create(editorElement, {
                        // Menambahkan menu toolbar sesuai permintaan
                        toolbar: [
                            'heading',
                            '|',
                            'bold', 'italic', 'link', // Fitur tulisan bold, miring, dsb
                            '|',
                            'bulletedList', 'numberedList', 'blockQuote',
                            '|',
                            'undo', 'redo'
                        ],
                        // Teks bantuan saat dokumen masih kosong
                        placeholder: 'Mulai ketik dokumen baru di sini...'
                    })
                    .then(editor => {
                        console.log('Google Doc Editor berhasil dimuat!');
                    })
                    .catch(error => {
                        console.error('Gagal memuat editor:', error);
                    });
            }
        });
    </script>

    <!-- Sedikit CSS tambahan agar area ketik lebih luas -->
    <style>
        .ck-editor__editable_inline {
            min-height: 300px;
        }
    </style>

</x-app-layout>
