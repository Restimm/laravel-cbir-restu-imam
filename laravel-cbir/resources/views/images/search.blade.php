
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Pencarian dan Pencocokan Gambar</h4>
        </div>

        <div class="card-body">
            <p>
                Unggah gambar untuk mencari gambar yang memiliki
                kemiripan paling tinggi di dalam database.
            </p>

            <form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="image" class="form-label">
                        Pilih Gambar
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept="image/jpeg,image/png"
                        required
                    >

                    @error('image')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Cari Gambar
                </button>

                <a href="{{ route('images.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
