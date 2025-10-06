@extends('layouts.app')

@section('title','Daftar Dosen')
@section('content')
<h1>Daftar Dosen</h1>

<a href="{{ route('dosen.create') }}" class="btn btn-primary mb-2">Tambah Dosen</a>

<form method="GET" action="{{ route('dosen.index') }}" class="mb-3">
    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari dosen..." class="form-control" />
</form>

@if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td>
                <a href="{{ route('dosen.edit',$item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('dosen.destroy',$item->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $items->links() }}
@endsection
