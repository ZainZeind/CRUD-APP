@extends('layouts.app')

@section('content')
<h1>Tambah Dosen</h1>

<form action="{{ route('dosen.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" />
        @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" />
        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
