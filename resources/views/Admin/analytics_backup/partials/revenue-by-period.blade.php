{{-- Revenue by Day & Hour --}}
<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="calendar-days" class="w-5 h-5 inline-block text-gray-400" /> Revenue by Day
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">Weekly Pattern</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartRevenueByDay"></canvas>
                </div>
                <div class="mt-3 p-3 rounded" style="background-color: var(--mb-gray-50, #f9fafb); border-left: 3px solid var(--mb-primary, #147d73);">
                    <small class="text-muted font-weight-medium d-block mb-2">
                        <x-heroicon name="light-bulb" class="w-4 h-4 inline-block text-gray-400" /> Business Insight
                    </small>
                    <p class="mb-0 small">
                        <strong>{{ $worstRevenueDay['label'] ?? 'N/A' }}</strong> memiliki revenue terendah 
                        (Rp {{ number_format($worstRevenueDay['revenue'] ?? 0, 0, ',', '.') }}).
                        Pertimbangkan promo khusus atau penyesuaian jam operasional.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="clock" class="w-5 h-5 inline-block text-gray-400" /> Revenue by Hour
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">Staffing Guide</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartRevenueByHour"></canvas>
                </div>
                <div class="mt-3 p-3 rounded" style="background-color: var(--mb-gray-50, #f9fafb); border-left: 3px solid var(--mb-success, #10b981);">
                    <small class="text-muted font-weight-medium d-block mb-2">
                        <x-heroicon name="users" class="w-4 h-4 inline-block text-gray-400" /> Staffing Recommendation
                    </small>
                    <p class="mb-0 small">
                        Peak revenue jam <strong>{{ $peakHourInsight }}</strong>.
                        Allocate lebih banyak staff di periode ini untuk maximize service quality.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
