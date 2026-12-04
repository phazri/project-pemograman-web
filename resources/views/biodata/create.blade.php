@extends('layouts.app')

@section('title', 'Tambah Biodata')

@section('content')
<div class="page-head">
    <div>
        <h1>Tambah Biodata</h1>
        <p>Lengkapi formulir di bawah untuk menyimpan data mahasiswa.</p>
    </div>
    <a href="{{ route('biodata.index') }}" class="btn btn-ghost">&larr; Kembali</a>
</div>

<div class="panel">
    <form method="POST" action="{{ route('biodata.store') }}" enctype="multipart/form-data" class="form-stack">
        @csrf
        @include('biodata._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Biodata</button>
            <a href="{{ route('biodata.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
