{{-- KPI Summary Cards - Clean Professional Design --}}
<div class="row mb-4">
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Growth Rate</span>
                    <x-heroicon name="chart-bar" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold" style="font-size: 2rem; color: {{ $growthRate >= 0 ? 'var(--mb-success, #10b981)' : 'var(--mb-danger, #ef4444)' }};">
                    {{ $growthRate > 0 ? '+' : '' }}{{ $growthRate }}%
                </h2>
                <p class="text-muted small mb-0">
                    <span class="{{ $growthRate >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $growthRate >= 0 ? '↑ Trending up' : '↓ Need attention' }}
                    </span>
                    <span class="text-muted"> • 30 days</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Retention Rate</span>
                    <x-heroicon name="arrow-path" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    {{ $retentionRate }}%
                </h2>
                <p class="text-muted small mb-0">
                    Repeat patients • 60 days
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Avg Revenue</span>
                    <x-heroicon name="currency-dollar" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    Rp {{ number_format($avgRevenue / 1000, 0) }}k
                </h2>
                <p class="text-muted small mb-0">
                    Per patient lifetime value
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Churn Risk</span>
                    <x-heroicon name="exclamation-triangle" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold" style="font-size: 2rem; color: {{ $churnRiskCount > 0 ? 'var(--mb-danger, #ef4444)' : 'var(--mb-success, #10b981)' }};">
                    {{ $churnRiskCount }}
                </h2>
                <p class="text-muted small mb-0">
                    <span class="{{ $churnRiskCount > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $churnRiskCount > 0 ? '⚠ Action required' : '✓ All good' }}
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>
