{{-- 
    KPI Card Component
    
    Usage:
    <x-kpi-card 
        title="Total Revenue" 
        value="Rp 12.500.000" 
        icon="fa-money-bill-wave" 
        color="success" 
    />
    
    Props:
    - title: Card title/label (required)
    - value: Main KPI value to display (required)
    - icon: Font Awesome icon class (optional)
    - color: Bootstrap color variant: primary|success|info|warning|danger (default: primary)
    - subtitle: Small text below value (optional)
--}}

@props([
    'title',
    'value',
    'icon' => null,
    'color' => 'primary',
    'subtitle' => null
])

<div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="card border-0 shadow-sm h-100 kpi-card kpi-card-{{ $color }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="flex-grow-1">
                    <p class="text-muted text-uppercase mb-1 small fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        {{ $title }}
                    </p>
                </div>
                @if($icon)
                    <div class="kpi-icon">
                        <i class="fas {{ $icon }} fa-2x text-{{ $color }} opacity-75"></i>
                    </div>
                @endif
            </div>
            
            <div class="kpi-value">
                <h2 class="mb-0 fw-bold text-dark" style="font-size: 1.75rem;">
                    {{ $value }}
                </h2>
            </div>
            
            @if($subtitle)
                <div class="mt-2">
                    <small class="text-muted">{{ $subtitle }}</small>
                </div>
            @endif
        </div>
        <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
            <div class="kpi-accent bg-{{ $color }}"></div>
        </div>
    </div>
</div>

<style>
    .kpi-card {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .kpi-card .kpi-icon {
        opacity: 0.2;
        position: absolute;
        right: 15px;
        top: 15px;
    }
    
    .kpi-card .kpi-value {
        position: relative;
        z-index: 2;
    }
    
    .kpi-accent {
        height: 4px;
        width: 50px;
        border-radius: 2px;
        margin-top: -10px;
    }
    
    .kpi-card-primary .kpi-accent { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .kpi-card-success .kpi-accent { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
    .kpi-card-info .kpi-accent { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
    .kpi-card-warning .kpi-accent { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); }
    .kpi-card-danger .kpi-accent { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
    
    @media (max-width: 576px) {
        .kpi-card .kpi-value h2 {
            font-size: 1.5rem !important;
        }
    }
</style>
