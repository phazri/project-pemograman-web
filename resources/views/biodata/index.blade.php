@extends('layouts.app')

@section('title', 'Data Biodata — Portal Mahasiswa')

@section('content')
<div class="page-head">
    <div>
        <h1>Data Biodata Mahasiswa</h1>
        <p>Kelola profil mahasiswa Diploma III.</p>
    </div>
    <a href="{{ route('biodata.create') }}" class="btn btn-primary">+ Tambah Biodata</a>
</div>

<form method="GET" action="{{ route('biodata.index') }}" class="search-form">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari NIM, nama, atau program studi...">
    <button type="submit" class="btn btn-ghost">Cari</button>
    @if (request('q'))
        <a href="{{ route('biodata.index') }}" class="btn btn-ghost">Reset</a>
    @endif
</form>

@if ($biodatas->isEmpty())
    <div class="empty">Belum ada biodata. Klik <strong>+ Tambah Biodata</strong> untuk membuat data pertama.</div>
@else
    <div class="grid-cards">
        @foreach ($biodatas as $biodata)
            <article class="card">
                <div class="card-top">
                    @if ($biodata->foto)
                        <img class="avatar" src="{{ asset('storage/'.$biodata->foto) }}" alt="Foto {{ $biodata->nama_lengkap }}">
                    @else
                        <div class="avatar avatar-placeholder">{{ strtoupper(substr($biodata->nama_lengkap, 0, 1)) }}</div>
                    @endif
                    <div>
                        <div class="card-name">{{ $biodata->nama_lengkap }}</div>
                        <div class="card-nim">NIM: {{ $biodata->nim }}</div>
                    </div>
                </div>

                <div class="badges">
                    <span class="badge badge-prodi">{{ $biodata->program_studi }} &middot; {{ $biodata->program_studi_lengkap }}</span>
                    <span class="badge badge-jk">{{ $biodata->jenis_kelamin_lengkap }}</span>
                </div>

                <dl class="detail-list">
                    <div><dt>Tanggal Lahir</dt><dd>{{ $biodata->tanggal_lahir?->format('d M Y') }}</dd></div>
                    <div><dt>No. HP</dt><dd>{{ $biodata->no_hp }}</dd></div>
                    <div><dt>Alamat</dt><dd>{{ \Illuminate\Support\Str::limit($biodata->alamat, 45) }}</dd></div>
                </dl>

                <div class="card-actions">
                    <a href="{{ route('biodata.show', $biodata) }}" class="btn btn-ghost btn-sm">Detail</a>
                    <a href="{{ route('biodata.edit', $biodata) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('biodata.destroy', $biodata) }}"
                          onsubmit="return confirm('Yakin ingin menghapus biodata {{ $biodata->nama_lengkap }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    {{ $biodatas->links() }}
@endif
@endsection
