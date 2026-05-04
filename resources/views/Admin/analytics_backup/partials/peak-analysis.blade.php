{{-- Peak Hours & Days Analysis --}}
<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="clock" class="w-5 h-5 inline-block text-gray-400" /> Peak Hours
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">Staffing</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartPeakHours"></canvas>
                </div>
                <div class="mt-3 p-3 rounded" style="background-color: var(--mb-gray-50, #f9fafb); border-left: 3px solid var(--mb-primary, #147d73);">
                    <small class="text-muted font-weight-medium d-block mb-2">
                        <x-heroicon name="light-bulb" class="w-4 h-4 inline-block text-gray-400" /> Action Items
                    </small>
                    <ul class="mb-0 pl-3 small">
                        <li>Jam tersibuk: <strong>{{ $peakHourInsight }}</strong></li>
                        <li>Tambah 1-2 staff di peak hours</li>
                        <li>Pastikan stok obat cukup di jam ini</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="calendar-days" class="w-5 h-5 inline-block text-gray-400" /> Peak Days
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">Planning</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartPeakDays"></canvas>
                </div>
                <div class="mt-3 p-3 rounded" style="background-color: var(--mb-gray-50, #f9fafb); border-left: 3px solid var(--mb-success, #10b981);">
                    <small class="text-muted font-weight-medium d-block mb-2">
                        <x-heroicon name="calendar-days" class="w-4 h-4 inline-block text-gray-400" /> Weekly Strategy
                    </small>
                    <ul class="mb-0 pl-3 small">
                        <li>Hari tersibuk: <strong>{{ $peakDayInsight }}</strong></li>
                        <li>Buat promo di hari sepi ({{ $worstRevenueDay['label'] ?? 'N/A' }})</li>
                        <li>Schedule maintenance di off-peak days</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
