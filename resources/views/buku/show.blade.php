@extends('layouts.app')

@section('content')
<h1>{{ $buku->judul }}</h1>
<p><strong>Penulis:</strong> 
    @foreach ($buku->penulis as $p)
        <a href="{{ route('penulis.show', $p->id) }}">{{ $p->nama }}</a>
    @endforeach
</p>

<h2>Reviews</h2>
@foreach ($buku->reviews as $r)
    <p>Rating: {{ $r->rating }}</p>
    <p>{{ $r->komentar }}</p>
@endforeach
@endsection
