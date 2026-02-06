@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
@stop

@section('content')

{{-- Quick Actions --}}
@include('Admin.dashboard.section.quick-actions')

{{-- Info Boxes --}}
@include('Admin.dashboard.section.info-boxes')

{{-- Weekly Charts --}}
@include('Admin.dashboard.section.charts-weekly')

{{-- Insights Tables --}}
@include('Admin.dashboard.section.insights-tables')

{{-- Business Metrics --}}
@include('Admin.dashboard.section.business-metrics')

{{-- Peak Analysis --}}
@include('Admin.dashboard.section.peak-analysis')

{{-- Monthly Trends --}}
@include('Admin.dashboard.section.monthly-trends')

{{-- Top Patients & Peak Weeks --}}
@include('Admin.dashboard.section.top-patients-and-weeks')

@stop

@push('js')
@include('Admin.dashboard.section.scripts')
@endpush

