@extends('layouts.app')

@section('content')
<h1>Tambah Mata Kuliah</h1>

<form action="{{ route('mata_kuliah.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" />
        @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>SKS</label>
        <input type="number" name="sks" value="{{ old('sks') }}" class="form-control" />
        @error('sks') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Dosen Pengampu</label>
        <select name="dosen_id" class="form-select">
            @foreach($dosens as $d)
                <option value="{{ $d->id }}">{{ $d->nama }}</option>
            @endforeach
        </select>
        @error('dosen_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
