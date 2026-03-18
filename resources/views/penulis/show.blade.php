@extends('layouts.app')

@section('content')
<h1>{{ $penulis->nama }}</h1>
<h2>Buku yang ditulis:</h2>
<ul>
    @foreach ($penulis->buku as $b)
        <li><a href="{{ route('buku.show', $b->isbn) }}">{{ $b->judul }}</a></li>
    @endforeach
</ul>
@endsection
