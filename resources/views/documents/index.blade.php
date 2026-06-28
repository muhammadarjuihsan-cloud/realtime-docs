<x-app-layout>

    <div class="py-8">

        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-5 py-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        📄 Dokumen Saya
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Kelola semua dokumen Anda di sini.
                    </p>
                </div>

                <a href="{{ route('documents.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow">

                    + Buat Dokumen

                </a>

            </div>

            @if($documents->count())

                @foreach($documents as $document)

                    <div class="bg-white rounded-xl shadow p-6 mb-5">

                        <h2 class="text-2xl font-bold text-gray-800">
                            {{ $document->title }}
                        </h2>

                        <p class="text-gray-600 mt-3">
                            {{ \Illuminate\Support\Str::limit($document->content,180) }}
                        </p>

                        <p class="text-sm text-gray-400 mt-4">
                            Dibuat :
                            {{ $document->created_at->format('d M Y H:i') }}
                        </p>

                        <div class="mt-6 flex gap-3">

                            <a href="{{ route('documents.edit',$document) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                                ✏️ Edit

                            </a>

                            <form action="{{ route('documents.destroy',$document) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus dokumen ini?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                    🗑️ Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            @else

                <div class="bg-white rounded-xl shadow p-10 text-center">

                    <div class="text-6xl">
                        📁
                    </div>

                    <h2 class="text-2xl font-bold mt-4">
                        Belum Ada Dokumen
                    </h2>

                    <p class="text-gray-500 mt-2 mb-6">
                        Klik tombol di atas untuk membuat dokumen pertama.
                    </p>

                    <a href="{{ route('documents.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">

                        + Buat Dokumen

                    </a>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
