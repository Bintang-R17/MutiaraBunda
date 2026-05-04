{{-- Staff Productivity Analysis --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Staff Productivity
        </h3>
        <div class="card-tools">
            <span class="badge badge-secondary">30 Days</span>
        </div>
    </div>
    <div class="card-body">
        <div style="height: 300px;">
            <canvas id="chartStaffProductivity"></canvas>
        </div>
    </div>
    <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
        <div class="row text-center">
            @foreach($staffProductivity->take(3) as $staff)
            <div class="col-md-4">
                <div class="p-2">
                    <x-heroicon name="trophy" class="w-4 h-4 inline-block text-warning mb-1" />
                    <div><strong class="d-block text-gray-900">{{ $staff->nama_pemeriksa }}</strong></div>
                    <small class="text-muted d-block mt-1">{{ $staff->total_visits }} visits | 
                    Rp {{ number_format($staff->total_revenue / 1000000, 1) }}M revenue</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
