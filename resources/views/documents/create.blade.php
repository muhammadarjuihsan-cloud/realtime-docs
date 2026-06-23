<a href="/documents">← Kembali</a>

<h1>Buat Dokumen Baru</h1>

<form action="{{ route('documents.store') }}" method="POST">
    @csrf

    <div>
        <label>Judul Dokumen</label><br>
        <input type="text" name="title" required>
    </div>

    <br>

    <div>
        <label>Isi Dokumen</label><br>
        <textarea name="content" rows="10" cols="50"></textarea>
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>
</form>
