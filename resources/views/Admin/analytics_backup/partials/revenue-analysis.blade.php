{{-- Revenue Trend & Forecast --}}
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="currency-dollar" class="w-5 h-5 inline-block text-gray-400" /> Revenue Trend
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">30 Days</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="chartRevenueTrend"></canvas>
                </div>
                <div class="row mt-3 text-center">
                    <div class="col-md-4">
                        <div class="border-right">
                            <small class="text-muted d-block mb-2">Avg Daily</small>
                            <strong class="text-gray-900">Rp {{ number_format($avgDailyRevenue, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border-right">
                            <small class="text-muted d-block mb-2">Best Day</small>
                            <strong class="text-success">{{ $bestRevenueDay['label'] ?? 'N/A' }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block mb-2">Worst Day</small>
                        <strong class="text-gray-900">{{ $worstRevenueDay['label'] ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="light-bulb" class="w-5 h-5 inline-block text-gray-400" /> Forecast
                </h3>
            </div>
            <div class="card-body text-center">
                <small class="text-uppercase text-muted d-block mb-2" style="font-size: 11px; letter-spacing: 0.5px;">Next 7 Days Projection</small>
                <h2 class="text-primary mb-3">
                    <strong>Rp {{ number_format($forecastRevenue7Days, 0, ',', '.') }}</strong>
                </h2>
                <small class="text-muted">Based on 30-day average</small>
                <hr class="my-3">
                <div class="progress mb-2" style="height: 20px; background-color: var(--mb-gray-100, #f3f4f6);">
                    <div class="progress-bar" role="progressbar" 
                         style="width: {{ min(($avgDailyRevenue / 5000000) * 100, 100) }}%; background-color: var(--mb-primary, #147d73);">
                        <small class="font-weight-medium">{{ number_format($avgDailyRevenue / 1000000, 1) }}M/day</small>
                    </div>
                </div>
                <small class="text-muted">Daily Target: Rp 5,000,000</small>
            </div>
            <div class="card-footer bg-gray-50">
                <div class="row">
                    <div class="col-6 text-center border-right">
                        <small class="text-muted">Est. Monthly</small>
                        <p class="mb-0"><strong>Rp {{ number_format($avgDailyRevenue * 30, 0, ',', '.') }}</strong></p>
                    </div>
                    <div class="col-6 text-center">
                        <small class="text-muted">Confidence</small>
                        <p class="mb-0"><strong>{{ count($revenueTrend) >= 20 ? 'High' : 'Medium' }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
