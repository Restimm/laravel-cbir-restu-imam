
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Gambar</h1>

    <form action="{{ route('images.update', $image->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Gambar</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ $image->name }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description"
                      class="form-control">{{ $image->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label>
            <br>
            <img src="{{ asset('storage/' . $image->image_path) }}"
                 width="200"
                 alt="{{ $image->name }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar (Opsional)</label>
            <input type="file"
                   name="image"
                   class="form-control"
                   accept="image/jpeg,image/png">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>

        <a href="{{ route('images.index') }}"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
