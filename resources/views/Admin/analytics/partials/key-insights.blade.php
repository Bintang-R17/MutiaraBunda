{{-- Key Insights & Recommendations --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="light-bulb" class="w-5 h-5 inline-block text-gray-400" /> Key Insights
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="font-weight-semibold text-gray-900 mb-3">
                    <x-heroicon name="check-circle" class="w-5 h-5 inline-block text-success" /> Strengths
                </h6>
                <ul class="small" style="line-height: 1.8;">
                    @if($growthRate > 0)
                    <li>Growth rate positif: <strong>{{ $growthRate }}%</strong></li>
                    @endif
                    @if($retentionRate > 50)
                    <li>Retention rate baik: <strong>{{ $retentionRate }}%</strong></li>
                    @endif
                    <li>Top diagnosis: <strong>{{ $topDiagnoses->first()->diagnosa ?? 'N/A' }}</strong> 
                        (Rp {{ number_format($topDiagnoses->first()->total_revenue ?? 0, 0, ',', '.') }})</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="font-weight-semibold text-gray-900 mb-3">
                    <x-heroicon name="exclamation-triangle" class="w-5 h-5 inline-block text-warning" /> Action Items
                </h6>
                <ul class="small" style="line-height: 1.8;">
                    @if($churnRiskCount > 0)
                    <li class="text-danger"><strong>URGENT:</strong> {{ $churnRiskCount }} high-value patients at churn risk</li>
                    @endif
                    @if($growthRate < 0)
                    <li class="text-warning">Growth negatif - Review pricing & marketing strategy</li>
                    @endif
                    <li>Optimize staffing di jam {{ $peakHourInsight }}</li>
                    <li>Buat promo untuk hari {{ $worstRevenueDay['label'] ?? 'N/A' }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
