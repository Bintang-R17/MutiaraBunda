{{-- Patient Behavior Analysis --}}
<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="user-plus" class="w-5 h-5 inline-block text-gray-400" /> New vs Returning
                </h3>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartNewVsReturning"></canvas>
                </div>
                <div class="row mt-3 text-center">
                    <div class="col-6">
                        <h4 class="mb-1 text-primary">{{ $newPatients }}</h4>
                        <small class="text-muted">New Patients</small>
                    </div>
                    <div class="col-6">
                        <h4 class="mb-1 text-gray-900">{{ $returningPatients }}</h4>
                        <small class="text-muted">Returning Visits</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="arrow-path" class="w-5 h-5 inline-block text-gray-400" /> Visit Frequency
                </h3>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartVisitFrequency"></canvas>
                </div>
                <div class="mt-3 p-3 rounded" style="background-color: var(--mb-gray-50, #f9fafb); border-left: 3px solid var(--mb-success, #10b981);">
                    <small class="text-muted font-weight-medium d-block mb-2">
                        <x-heroicon name="star" class="w-4 h-4 inline-block text-gray-400" /> Loyalty Insight
                    </small>
                    <p class="mb-0 small">
                        {{ $visitFrequency->get('6+x', 0) }} pasien loyal (6+ kunjungan).
                        Target mereka untuk referral program!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
