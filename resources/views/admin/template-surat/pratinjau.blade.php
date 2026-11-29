@extends('layouts.app')

@section('title', 'Pratinjau Template Surat')
@section('role', 'Admin')
@section('heading', 'Pratinjau Template Surat')
@section('subheading', 'Lihat tampilan surat secara utuh dari kop sampai tanda tangan sebelum dipakai.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $template->nama_template }} <small style="font-weight:500;color:#7A8AA0;">versi {{ $template->versi }}</small></h2>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('admin.template-surat.edit', $template->id) }}" class="btn-solid btn-ikon"><x-ikon name="edit" :size="16" /> Ubah Template</a>
            <a href="{{ route('admin.template-surat.index') }}" class="btn-secondary btn-ikon"><x-ikon name="back" :size="16" /> Kembali</a>
        </div>
    </div>

    @include('admin.template-surat._pratinjau', [
        'identitas'         => $identitas,
        'penandatanganList' => $penandatanganList,
        'isi'               => $template->isi_template,
        'perihal'           => $template->perihal,
    ])
</section>
@endsection
