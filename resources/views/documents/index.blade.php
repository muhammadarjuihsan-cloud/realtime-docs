<a href="/dashboard">← Kembali ke Dashboard</a>

<h1>Dokumen Saya</h1>

<a href="/documents/create">
    + Buat Dokumen
</a>

<hr>

@if($documents->count())
    @foreach($documents as $document)
        <div>
            <h3>{{ $document->title }}</h3>
        </div>
    @endforeach
@else
    <p>Belum ada dokumen.</p>
@endif
