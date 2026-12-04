@extends('layouts.app')

@section('title', 'Ubah Biodata')

@section('content')
<div class="page-head">
    <div>
        <h1>Ubah Biodata</h1>
        <p>Perbarui data <strong>{{ $biodata->nama_lengkap }}</strong> (NIM {{ $biodata->nim }}).</p>
    </div>
    <a href="{{ route('biodata.index') }}" class="btn btn-ghost">&larr; Kembali</a>
</div>

<div class="panel">
    <form method="POST" action="{{ route('biodata.update', $biodata) }}" enctype="multipart/form-data" class="form-stack">
        @csrf
        @method('PUT')
        @include('biodata._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('biodata.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
