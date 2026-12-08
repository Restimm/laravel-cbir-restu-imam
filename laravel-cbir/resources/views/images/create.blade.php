
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Gambar</h1>

    <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Gambar</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Pilih Gambar</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
