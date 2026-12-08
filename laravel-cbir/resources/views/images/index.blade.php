@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Gambar</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('images.create') }}" class="btn btn-primary">
            Tambah Gambar
        </a>

        <form action="{{ route('images.reindex') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-secondary">
                Reindex Fitur
            </button>
        </form>
    </div>

    <div class="row">
        @forelse($images as $image)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <img
                        src="{{ asset('storage/' . $image->image_path) }}"
                        class="card-img-top"
                        alt="{{ $image->name }}"
                    >

                    <div class="card-body">
                        <h5>{{ $image->name }}</h5>

                        <p>
                            @if($image->features)
                                <span class="badge bg-success">{{ count($image->features) }} fitur</span>
                            @else
                                <span class="badge bg-secondary">Belum ada</span>
                            @endif
                        </p>

                        <a href="{{ route('images.show', $image->id) }}"
                           class="btn btn-info">
                            Detail
                        </a>

                        <a href="{{ route('images.edit', $image->id) }}"
                           class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('images.destroy', $image->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus gambar ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>Belum ada gambar yang ditambahkan.</p>
        @endforelse
    </div>
</div>
@endsection