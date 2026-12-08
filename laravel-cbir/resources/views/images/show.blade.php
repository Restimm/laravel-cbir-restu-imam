@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Gambar</h1>

    <div class="card" style="max-width: 600px;">
        <div class="card-body">
            <h4>{{ $image->name }}</h4>

            <img
                src="{{ asset('storage/' . $image->image_path) }}"
                class="img-fluid mb-3"
                alt="{{ $image->name }}"
            >

            <p>
                <strong>Deskripsi:</strong>
                {{ $image->description ?? 'Tidak ada deskripsi' }}
            </p>

            <p>
                <strong>Path Gambar:</strong>
                {{ $image->image_path }}
            </p>

            @if($image->features)
                <p><strong>Jumlah fitur:</strong> {{ count($image->features) }}</p>
                <p><strong>10 fitur pertama:</strong></p>
                <code>{{ implode(', ', array_slice($image->features, 0, 10)) }} ...</code>
            @else
                <p class="text-danger">
                    Fitur belum diekstrak. Klik "Reindex Fitur" di halaman daftar.
                </p>
            @endif

            <div class="mt-3">
                <a href="{{ route('images.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <a href="{{ route('images.edit', $image->id) }}"
                   class="btn btn-warning">
                    Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection