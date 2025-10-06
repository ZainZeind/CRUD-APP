@extends('layouts.app')

@section('title','Daftar Mata Kuliah')
@section('content')
<h1>Daftar Mata Kuliah</h1>

<a href="{{ route('mata_kuliah.create') }}" class="btn btn-primary mb-2">Tambah Mata Kuliah</a>

<form method="GET" action="{{ route('mata_kuliah.index') }}" class="mb-3 row">
    <div class="col">
        <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari mata kuliah..." class="form-control" />
    </div>
    <div class="col">
        <select name="dosen_id" class="form-select">
            <option value="">-- Semua Dosen --</option>
            @foreach($dosens as $d)
                <option value="{{ $d->id }}" {{ $dosen_id == $d->id ? 'selected' : '' }}>
                    {{ $d->nama }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col">
        <button class="btn btn-secondary">Filter</button>
    </div>
</form>

@if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr><th>Nama</th><th>SKS</th><th>Dosen</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->sks }}</td>
            <td>{{ $item->dosen->nama }}</td>
            <td>
                <a href="{{ route('mata_kuliah.edit',$item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('mata_kuliah.destroy',$item->id) }}" method="POST" style="display:inline">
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
