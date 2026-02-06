{{-- Business Metrics Section --}}
<div class="row mt-3">
    <div class="col-md-3 col-6">
        <div class="info-box bg-gradient-success">
            <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Avg Revenue per Patient</span>
                <span class="info-box-number">Rp {{ number_format($avgRevenuePerPatient, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="info-box bg-gradient-info">
            <span class="info-box-icon"><i class="fas fa-redo"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Retention Rate</span>
                <span class="info-box-number">{{ number_format($retentionRate, 1) }}%</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="info-box bg-gradient-warning">
            <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Growth Rate (30 hari)</span>
                <span class="info-box-number">{{ number_format($growthRate, 1) }}%</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="info-box bg-gradient-purple">
            <span class="info-box-icon"><i class="fas fa-clock"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jam Tersibuk</span>
                <span class="info-box-number" style="font-size: 16px;">{{ $jamTersibukInfo }}</span>
            </div>
        </div>
    </div>
</div>