@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Data Post</h2>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Ada kesalahan input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Nama Lengkap</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input type="text" id="kelas" name="kelas" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" id="nilai" name="nilai" class="form-control" required>
        </div>

        <div class="card shadow-lg rounded-3 mt-4">
            <div class="card-header bg-primary text-white text-center">
                <h4>Upload Fotomu disini</h4>
            </div>
            <div class="card-body text-center">

                {{-- Preview Foto --}}
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" 
                         alt="Foto Profil" 
                         class="rounded-circle mb-3" 
                         width="150" height="150"
                         style="object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/150" 
                         alt="Default Foto" 
                         class="rounded-circle mb-3">
                @endif

                {{-- Input Upload --}}
                <div class="mb-3">
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                {{-- Pesan sukses/error --}}
                @if(session('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif
                @error('image')
                    <div class="alert alert-danger mt-3">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-between">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-upload"></i> Submit
            </button>
        </div>
    </form>
</div>
@endsection
