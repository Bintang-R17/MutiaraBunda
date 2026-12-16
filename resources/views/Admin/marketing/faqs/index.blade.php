@extends('adminlte::page')

@section('title', 'FAQ')

@section('content_header')
<h1><i class="fas fa-question-circle"></i> Pertanyaan yang Sering Diajukan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar FAQ landing page</h3>
        <div class="card-tools">
            <a href="{{ route('management.faqs.create') }}" class="btn btn-theme-primary btn-sm"><i class="fas fa-plus"></i> Tambah Pertanyaan</a>
        </div>
    </div>
    <div class="card-body">
        @include('Admin.marketing._shared.alerts')

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="70">Urutan</th>
                        <th>Pertanyaan &amp; jawaban</th>
                        <th width="130">Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faqs as $faq)
                    <tr>
                        <td class="text-center">{{ $faq->display_order }}</td>
                        <td><strong>{{ $faq->question }}</strong><br><small class="text-muted">{{ Str::limit($faq->answer, 140) }}</small></td>
                        <td>@include('Admin.marketing._shared.status-badge', ['active' => $faq->is_active])</td>
                        <td>@include('Admin.marketing._shared.row-actions', ['base' => 'management.faqs', 'model' => $faq, 'label' => 'pertanyaan ini'])</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4"><i class="fas fa-info-circle"></i> Belum ada pertanyaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $faqs->links('vendor.pagination.compact-four') }}</div>
</div>
@stop

@push('css')
<style>.table td { vertical-align: middle; }</style>
@endpush
