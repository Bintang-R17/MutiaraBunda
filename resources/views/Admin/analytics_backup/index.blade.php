@extends('adminlte::page')

@section('title', 'Business Analytics')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Business Analytics</h1>
        <p class="text-muted mb-0 small">Data-driven insights untuk keputusan strategis</p>
    </div>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-secondary btn-sm">
            <x-heroicon name="arrow-down-tray" class="w-4 h-4 inline-block" /> Export
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm">
            <x-heroicon name="calendar" class="w-4 h-4 inline-block" /> 30 Days
        </button>
    </div>
</div>
@stop

@section('content')

{{-- Navigation Tabs --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <ul class="nav nav-pills nav-pills-modern">
            <li class="nav-item">
                <a class="nav-link active" href="#overview" data-toggle="tab">
                    <x-heroicon name="chart-pie" class="w-4 h-4 inline-block" /> Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#revenue" data-toggle="tab">
                    <x-heroicon name="currency-dollar" class="w-4 h-4 inline-block" /> Revenue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#patients" data-toggle="tab">
                    <x-heroicon name="users" class="w-4 h-4 inline-block" /> Patients
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#operations" data-toggle="tab">
                    <x-heroicon name="cog" class="w-4 h-4 inline-block" /> Operations
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#insights" data-toggle="tab">
                    <x-heroicon name="light-bulb" class="w-4 h-4 inline-block" /> Insights
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-4">
        <div class="tab-content">
            
            {{-- TAB 1: OVERVIEW --}}
            <div class="active tab-pane" id="overview">
                {{-- KPI Summary Cards --}}
                @include('Admin.analytics.partials.kpi-cards')
                
                {{-- Revenue Trend & Forecast --}}
                @include('Admin.analytics.partials.revenue-analysis')
            </div>
            
            {{-- TAB 2: REVENUE ANALYSIS --}}
            <div class="tab-pane" id="revenue">
                {{-- Revenue by Day & Hour --}}
                @include('Admin.analytics.partials.revenue-by-period')
            </div>
            
            {{-- TAB 3: PATIENT INSIGHTS --}}
            <div class="tab-pane" id="patients">
                {{-- Patient Behavior Analysis --}}
                @include('Admin.analytics.partials.patient-behavior')
                
                {{-- Peak Hours & Days --}}
                @include('Admin.analytics.partials.peak-analysis')
            </div>
            
            {{-- TAB 4: OPERATIONS --}}
            <div class="tab-pane" id="operations">
                {{-- Staff Productivity --}}
                <div class="row">
                    <div class="col-md-12">
                        @include('Admin.analytics.partials.staff-productivity')
                    </div>
                </div>
                
                {{-- Top Diagnoses & Churn Risk --}}
                <div class="row">
                    <div class="col-md-6">
                        @include('Admin.analytics.partials.top-diagnoses')
                    </div>
                    <div class="col-md-6">
                        @include('Admin.analytics.partials.churn-risk')
                    </div>
                </div>
            </div>
            
            {{-- TAB 5: INSIGHTS & RECOMMENDATIONS --}}
            <div class="tab-pane" id="insights">
                @include('Admin.analytics.partials.key-insights')
            </div>
            
        </div>
    </div>
</div>

@stop

@push('css')
<style>
    /* Design System - Professional Dashboard */
    
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .w-6 { width: 1.5rem; }
    .h-6 { height: 1.5rem; }
    .w-10 { width: 2.5rem; }
    .h-10 { height: 2.5rem; }
    .w-12 { width: 3rem; }
    .h-12 { height: 3rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    
    /* Color System - Grayscale Palette */
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-gray-600 { color: var(--mb-gray-600, #4b5563) !important; }
    .text-gray-500 { color: var(--mb-gray-500, #6b7280) !important; }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af) !important; }
    .bg-gray-50 { background-color: var(--mb-gray-50, #f9fafb) !important; }
    .bg-gray-100 { background-color: var(--mb-gray-100, #f3f4f6) !important; }
    .border-gray-200 { border-color: var(--mb-gray-200, #e5e7eb) !important; }
    
    /* Brand Colors - Strategic Use Only */
    .text-primary { color: var(--mb-primary, #147d73) !important; }
    .text-accent { color: var(--mb-success, #10b981) !important; }
    .bg-primary { background-color: var(--mb-primary, #147d73) !important; }
    .bg-accent { background-color: var(--mb-success, #10b981) !important; }
    
    /* Tab Navigation - Modern Clean Style */
    .nav-pills-modern .nav-link {
        border-radius: 0.375rem;
        margin-right: 0.5rem;
        padding: 0.5rem 1rem;
        color: var(--mb-gray-500, #6b7280);
        font-weight: 500;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .nav-pills-modern .nav-link:hover {
        background-color: var(--mb-gray-100, #f3f4f6);
        color: var(--mb-gray-900, #111827);
    }
    .nav-pills-modern .nav-link.active {
        background-color: var(--mb-primary, #147d73);
        color: white;
        border-color: var(--mb-primary, #147d73);
    }
    .nav-pills-modern .nav-link.active:hover {
        background-color: var(--mb-primary-dark, #0f665e);
    }
    
    /* Card Enhancements */
    .card.border-0 {
        border: none !important;
    }
    .card.shadow-sm {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important;
    }
    .card-header.border-bottom {
        border-bottom: 1px solid var(--mb-gray-200, #e5e7eb) !important;
    }
    
    /* Typography Hierarchy */
    .font-weight-medium { font-weight: 500; }
    .font-weight-semibold { font-weight: 600; }
    
    /* Table Styling */
    .table-hover tbody tr:hover {
        background-color: var(--mb-gray-50, #f9fafb);
    }
    
    /* Badge Consistency */
    .badge-secondary {
        background-color: var(--mb-gray-500, #6b7280);
        color: white;
    }
    
    /* Smooth Transitions */
    .card, .nav-link, .btn {
        transition: all 0.2s ease-in-out;
    }
</style>
@endpush

@push('js')
@include('Admin.analytics.partials.scripts')
@endpush
