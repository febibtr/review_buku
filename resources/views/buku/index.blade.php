@extends('layouts.app')

@section('content')
<table class="table table-striped">
    <thead>
        <tr>
            <th>ISBN</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
        </tr>
    </thead>
    <tbody>
        @foreach($buku as $item)
            <tr>
                <td>{{ $item->isbn }}</td>
                <td>
                    <a href="{{ route('buku.show', $item->isbn) }}">
                        {{ $item->judul }}
                    </a>
                </td>
                <td>
                    @foreach($item->penulis as $p)
                        <a href="{{ route('penulis.show', $p->id) }}">
                            {{ $p->nama }}
                        </a>
                    @endforeach
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
