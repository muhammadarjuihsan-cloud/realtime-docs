<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">✏️ Edit Dokumen</h2>
                <p class="text-gray-500">Perbarui dokumen Anda.</p>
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

                <!-- [TAMBAHAN BARU]: Area Daftar User Online -->
                <div class="mb-6 bg-blue-50 border border-blue-100 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">👥 Pengguna Online Saat Ini:</h3>
                    <div id="onlineUsersList" class="flex flex-wrap gap-2 text-sm">
                        <span class="text-gray-500 italic">⏳ Memuat data pengguna...</span>
                    </div>
                </div>

                <form action="{{ route('documents.update', $document) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Dokumen
                        </label>

                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title', $document->title) }}"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Isi Dokumen
                        </label>

                        <textarea
                            id="content"
                            name="content"
                            rows="18"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 resize-none focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('content', $document->content) }}</textarea>
                    </div>

                    <!-- Area Status Penyimpanan & Indikator Mengetik -->
                    <div class="mb-6 flex justify-between items-center">
                        <span id="saveStatus" class="text-green-600 font-semibold">
                            🟢 Tersimpan
                        </span>

                        <span id="typingIndicator" class="text-sm text-gray-500 italic transition-opacity duration-300 opacity-0">
                            <!-- Teks indikator mengetik akan muncul di sini secara dinamis -->
                        </span>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        💾 Simpan Perubahan
                    </button>
                </form>

            </div>
        </div>
    </div>

<!-- CSS tambahan agar Editor lebih rapi -->
<style>
    .ck-editor__editable_inline {
        min-height: 300px;
    }
</style>

<!-- Script CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
const title = document.getElementById('title');
const content = document.getElementById('content');
const status = document.getElementById('saveStatus');
const typingIndicator = document.getElementById('typingIndicator');
// [TAMBAHAN BARU]: Elemen daftar user
const onlineUsersList = document.getElementById('onlineUsersList');

let timeout = null;
let whisperTimeout = null;
let editorInstance = null;
// [TAMBAHAN BARU]: Variabel penyimpan data user
let onlineUsers = [];

const currentUserName = "{{ auth()->user()->name ?? 'Pengguna lain' }}";

// [TAMBAHAN BARU]: Fungsi untuk mencetak ulang daftar user yang online
function renderOnlineUsers() {
    if (onlineUsers.length === 0) {
        onlineUsersList.innerHTML = '<span class="text-gray-500 italic">Hanya Anda yang berada di dokumen ini.</span>';
        return;
    }

    // Tampilkan label hijau untuk setiap user yang online
    onlineUsersList.innerHTML = onlineUsers.map(user =>
        `<span class="px-3 py-1 bg-green-100 text-green-700 border border-green-300 rounded-full text-xs font-bold shadow-sm">
            🟢 ${user.name}
        </span>`
    ).join('');
}

function saveDocument() {
    status.innerHTML = "🟡 Menyimpan...";
    status.className = "text-yellow-600 font-semibold";

    if (editorInstance) {
        content.value = editorInstance.getData();
    }

    axios.post("{{ route('documents.autosave', $document) }}", {
        title: title.value,
        content: content.value,
    })
    .then(() => {
        status.innerHTML = "🟢 Tersimpan";
        status.className = "text-green-600 font-semibold";
    })
    .catch(() => {
        status.innerHTML = "🔴 Gagal Menyimpan";
        status.className = "text-red-600 font-semibold";
    });
}

function typing() {
    status.innerHTML = "⌨️ Mengetik...";
    status.className = "text-blue-600 font-semibold";

    clearTimeout(timeout);
    timeout = setTimeout(saveDocument, 500);

    if (window.Echo) {
        // [BERUBAH]: private diganti menjadi join agar whisper dan presence bisa jalan bersamaan
        window.Echo.join("document.{{ $document->id }}")
            .whisper('typing', {
                name: currentUserName
            });
    }
}

title.addEventListener("input", typing);

document.addEventListener("DOMContentLoaded", () => {
    ClassicEditor
        .create(document.querySelector('#content'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', 'link', '|',
                'bulletedList', 'numberedList', 'blockQuote', '|',
                'undo', 'redo'
            ],
            placeholder: 'Mulai ketik atau tulis dokumen di sini...'
        })
        .then(editor => {
            editorInstance = editor;

            editor.model.document.on('change:data', () => {
                if (editor.ui.focusTracker.isFocused) {
                    content.value = editor.getData();
                    typing();
                }
            });
        })
        .catch(error => {
            console.error('Gagal memuat editor:', error);
        });

    if (!window.Echo) {
        console.error("Echo tidak ditemukan");
        return;
    }

    window.Echo
        // [BERUBAH]: private diganti menjadi join untuk mengaktifkan fitur kehadiran (Presence)
        .join("document.{{ $document->id }}")

        // [TAMBAHAN BARU]: Mengecek siapa saja yang sudah ada di dalam saat kita baru masuk
        .here((users) => {
            onlineUsers = users;
            renderOnlineUsers();
        })
        // [TAMBAHAN BARU]: Mendeteksi saat ada user yang baru bergabung (Online)
        .joining((user) => {
            onlineUsers.push(user);
            renderOnlineUsers();
        })
        // [TAMBAHAN BARU]: Mendeteksi saat ada user yang keluar/tutup browser (Offline)
        .leaving((user) => {
            onlineUsers = onlineUsers.filter(u => u.id !== user.id);
            renderOnlineUsers();
        })

        .listen(".document.updated", (e) => {

            if (title.value !== e.title && document.activeElement !== title) {
                title.value = e.title;
            }

            if (editorInstance) {
                const currentData = editorInstance.getData();
                if (currentData !== e.content && !editorInstance.ui.focusTracker.isFocused) {
                    editorInstance.setData(e.content || '');
                }
            } else {
                if (content.value !== e.content && document.activeElement !== content) {
                    content.value = e.content;
                }
            }

            status.innerHTML = "🟢 Disinkronkan";
            status.className = "text-green-600 font-semibold";
        })
        .listenForWhisper('typing', (e) => {
            typingIndicator.innerHTML = `✏️ ${e.name} sedang mengedit dokumen...`;
            typingIndicator.classList.remove('opacity-0');
            typingIndicator.classList.add('opacity-100');

            clearTimeout(whisperTimeout);
            whisperTimeout = setTimeout(() => {
                typingIndicator.classList.remove('opacity-100');
                typingIndicator.classList.add('opacity-0');
            }, 2000);
        });
});
</script>

</x-app-layout>
