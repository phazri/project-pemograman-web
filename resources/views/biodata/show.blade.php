@extends('layouts.app')

@section('title', 'Detail Biodata')

@section('content')
<div class="page-head">
    <div>
        <h1>Detail Biodata</h1>
        <p>Data lengkap mahasiswa.</p>
    </div>
    <a href="{{ route('biodata.index') }}" class="btn btn-ghost">&larr; Kembali ke Daftar</a>
</div>

<div class="detail-card">
    <div class="detail-photo">
        @if ($biodata->foto)
            <img src="{{ asset('storage/'.$biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}">
        @else
            <div class="avatar-placeholder" style="aspect-ratio:3/4;font-size:52px;border-radius:12px;">
                {{ strtoupper(substr($biodata->nama_lengkap, 0, 1)) }}
            </div>
        @endif
    </div>

    <div>
        <table class="detail-table">
            <tr><th>NIM</th><td>{{ $biodata->nim }}</td></tr>
            <tr><th>Nama Lengkap</th><td>{{ $biodata->nama_lengkap }}</td></tr>
            <tr><th>Program Studi</th><td>{{ $biodata->program_studi }} &mdash; {{ $biodata->program_studi_lengkap }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $biodata->jenis_kelamin_lengkap }}</td></tr>
            <tr><th>Tanggal Lahir</th><td>{{ $biodata->tanggal_lahir?->format('d F Y') }}</td></tr>
            <tr><th>No. HP / WhatsApp</th><td>{{ $biodata->no_hp }}</td></tr>
            <tr><th>Alamat</th><td>{{ $biodata->alamat }}</td></tr>
            <tr><th>Dibuat</th><td>{{ $biodata->created_at?->format('d M Y H:i') }}</td></tr>
        </table>

        <div class="form-actions">
            <a href="{{ route('biodata.edit', $biodata) }}" class="btn btn-warning">Edit</a>
            <form method="POST" action="{{ route('biodata.destroy', $biodata) }}"
                  onsubmit="return confirm('Yakin ingin menghapus biodata {{ $biodata->nama_lengkap }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
