@extends('layout')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Post</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="p-4 shadow rounded bg-light">
        @csrf 
        @method('PUT')

        {{-- Nama Siswa --}}
        <div class="mb-3">
            <label for="title" class="form-label">Nama Siswa</label>
            <input type="text" id="title" name="title" value="{{ $post->title }}" class="form-control" required>
        </div>

        {{-- Nilai --}}
        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" id="nilai" name="nilai" class="form-control" value="{{ $post->nilai ?? '' }}" required>
        </div>

        {{-- Kelas --}}
        <div class="mb-3">
            <label for="genre" class="form-label">Kelas</label>
            <select name="genre" id="genre" class="form-select">
                <option value="10 PPLG 1" {{ $post->genre == '10 PPLG 1' ? 'selected' : '' }}>10 PPLG 1</option>
                <option value="10 PPLG 2" {{ $post->genre == '10 PPLG 2' ? 'selected' : '' }}>10 PPLG 2</option>
                <option value="10 DKV 1" {{ $post->genre == '10 DKV 1' ? 'selected' : '' }}>10 DKV 1</option>
                <option value="10 DKV 2" {{ $post->genre == '10 DKV 2' ? 'selected' : '' }}>10 DKV 2</option>
                <option value="11 PPLG 1" {{ $post->genre == '11 PPLG 1' ? 'selected' : '' }}>11 PPLG 1</option>
                <option value="11 PPLG 2" {{ $post->genre == '11 PPLG 2' ? 'selected' : '' }}>11 PPLG 2</option>
                <option value="11 DKV 1" {{ $post->genre == '11 DKV 1' ? 'selected' : '' }}>11 DKV 1</option>
                <option value="11 DKV 2" {{ $post->genre == '11 DKV 2' ? 'selected' : '' }}>11 DKV 2</option>
            </select>
        </div>

        {{-- Upload Foto --}}
        <div class="mb-3">
            <label for="photo" class="form-label">Upload Foto</label>
            <input type="file" name="photo" id="photo" class="form-control" accept=".jpg,.jpeg,.png">
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Perubahan
        </button>
    </form>
</div>
@endsection
