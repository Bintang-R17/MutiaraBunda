{{-- Top Patients & Peak Weeks Section --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-star"></i> Top 5 Patients by Revenue
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th class="text-center">Kunjungan</th>
                            <th class="text-right">Total Spent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topPatients as $patient)
                        <tr>
                            <td>{{ $patient->pasien->nama ?? 'N/A' }}</td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $patient->total_visits }}x</span>
                            </td>
                            <td class="text-right">
                                <strong>Rp {{ number_format($patient->total_spent, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-cyan">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar"></i> Peak Weeks Bulan Ini
                </h3>
            </div>
            <div class="card-body">
                @if(count($chartPeakWeeks) > 0)
                <div style="height: 250px; position: relative;">
                    <canvas id="chartPeakWeeks"></canvas>
                </div>
                <p class="text-center mt-2 mb-0">
                    <small class="text-muted">Minggu tersibuk: <strong>{{ $mingguTersibukInfo }}</strong></small>
                </p>
                @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-2"></i>
                    <p>Belum ada data untuk bulan ini</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>