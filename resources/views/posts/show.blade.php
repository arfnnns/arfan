@extends('layouts.app')


@section('content')
    <div class="card mt-5 p-4">
        <h2>Detail Nilai</h2>
        <hr>

        <div class="mb-3">
            <strong>Nama: </strong>
            {{ $post->title }}
        </div>

        <div class="mb-3">
            <strong>Kelas: </strong>
            {{ $post->kelas }}
        </div>

        <div class="mb-3">
            <strong>Nilai:</strong>
            {{ $post->nilai }}
        </div>
            
        @extends('layouts.app') {{-- sesuaikan dengan layout kamu --}}


<div class="mb-3">
    <strong>Photo:</strong><br>
    @if($post->photo)
        <img src="{{ asset('storage/' . $post->photo) }}" 
             alt="Photo" 
             width="200" 
             class="img-thumbnail mt-2">
    @else
        <p>Tidak ada photo</p>
    @endif
</div>


        <div class="mt-4">
            <a class="btn btn-danger" href="{{ route('posts.index') }}">Back to List</a>
        </div>
    </div>
@endsection
