{{-- Peak Analysis Section --}}
<div class="row">
    {{-- PEAK HOURS HEATMAP --}}
    <div class="col-md-6">
        <div class="card card-purple">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clock"></i> Peak Hours Analysis (30 Hari)
                </h3>
            </div>
            <div class="card-body">
                <div style="height: 250px; position: relative;">
                    <canvas id="chartPeakHours"></canvas>
                </div>
                <p class="text-center mt-2 mb-0">
                    <small class="text-muted">Jam tersibuk: <strong>{{ $jamTersibukInfo }}</strong></small>
                </p>
            </div>
        </div>
    </div>

    {{-- PEAK DAYS --}}
    <div class="col-md-6">
        <div class="card card-orange">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-week"></i> Peak Days (30 Hari)
                </h3>
            </div>
            <div class="card-body">
                <div style="height: 250px; position: relative;">
                    <canvas id="chartPeakDays"></canvas>
                </div>
                <p class="text-center mt-2 mb-0">
                    <small class="text-muted">Hari tersibuk: <strong>{{ $hariTersibukInfo }}</strong></small>
                </p>
            </div>
        </div>
    </div>
</div>