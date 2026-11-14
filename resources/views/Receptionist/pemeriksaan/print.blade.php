@extends('adminlte::page')

@section('title', 'Preview Struk Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1 font-weight-bold">Preview Struk Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Periksa tampilan struk, lalu cetak PDF atau kembali ke tabel pemeriksaan.</p>
    </div>
    <div class="d-flex align-items-center" style="gap: 0.5rem;">
        <button type="button"
                onclick="window.print()"
                class="btn btn-flat btn-flat-primary btn-sm">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-flat btn-flat-neutral btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Tabel
        </a>
    </div>
</div>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card border-0 shadow-sm preview-card">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-semibold mb-0">
            <i class="fas fa-receipt text-muted"></i> Struk Pemeriksaan
        </h3>
        <div class="d-flex align-items-center" style="gap: 0.5rem;">
            <span class="badge" style="background-color: #fef3c7; color: #92400e; text-transform: uppercase;">
                {{ $pemeriksaan->status ?? 'pending' }}
            </span>
            <span class="badge" style="background-color: #f3f4f6; color: #374151;">
                {{ $pemeriksaan->id_pemeriksaan }}
            </span>
        </div>
    </div>
    <div class="card-body d-flex justify-content-center">
        <div class="receipt">
            @include('Receptionist.pemeriksaan.partials.receipt')
        </div>
    </div>
</div>
@stop

@push('css')
<style>
    .receipt {
        width: 105mm;
        min-height: 148mm;
        padding: 5mm;
        background: #fff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
    }

    .receipt pre {
        margin: 0;
        white-space: pre-wrap;
        word-wrap: break-word;
        font-family: 'Courier New', Courier, monospace;
        font-size: 13px;
        line-height: 1.3;
        color: #111827;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }

        body {
            background: #fff !important;
        }

        .main-sidebar,
        .main-header,
        .content-header,
        .main-footer,
        .preview-card .card-header,
        .alert {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
        }

        .content {
            padding: 0 !important;
        }

        .preview-card {
            border: 0 !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        .preview-card .card-body {
            padding: 0 !important;
        }

        .receipt {
            width: 105mm;
            min-height: 148mm;
            border: 0;
            box-shadow: none;
            padding: 5mm;
        }
    }
</style>
@endpush
