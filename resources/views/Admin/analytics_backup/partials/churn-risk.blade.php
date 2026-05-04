{{-- Churn Risk Patients --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="exclamation-triangle" class="w-5 h-5 inline-block text-gray-400" /> Churn Risk Patients
        </h3>
        <div class="card-tools">
            <span class="badge" style="background-color: {{ $churnRiskCount > 0 ? 'var(--mb-danger, #ef4444)' : 'var(--mb-success, #10b981)' }}; color: white;">{{ $churnRiskCount }} Patients</span>
        </div>
    </div>
    <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
        <table class="table table-sm table-hover mb-0">
            <thead class="sticky-top bg-white">
                <tr>
                    <th>Nama Pasien</th>
                    <th class="text-center">Last Visit</th>
                    <th class="text-right">LTV</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($churnRiskPatients as $patient)
                <tr>
                    <td>
                        <strong>{{ $patient->nama }}</strong>
                        <br><small class="text-muted">{{ $patient->no_telp }}</small>
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background-color: var(--mb-danger-soft, #fef2f2); color: var(--mb-danger, #ef4444);">
                            {{ $patient->days_ago }} hari
                        </span>
                    </td>
                    <td class="text-right">
                        <strong class="text-success">
                            Rp {{ number_format($patient->lifetime_value, 0, ',', '.') }}
                        </strong>
                        <br><small class="text-muted">{{ $patient->total_visits }}x visit</small>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm" 
                                style="background-color: var(--mb-primary, #147d73); color: white; border: none;"
                                onclick="alert('Follow up: {{ $patient->nama }}\nTelp: {{ $patient->no_telp }}')">
                            <x-heroicon name="phone" class="w-4 h-4 inline-block" /> Call
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-success py-4">
                        <x-heroicon name="check-circle" class="w-12 h-12 inline-block mb-2" />
                        <p class="mb-0">Excellent! Tidak ada churn risk</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb); border-top: 3px solid {{ $churnRiskCount > 0 ? 'var(--mb-danger, #ef4444)' : 'var(--mb-success, #10b981)' }};">
        <small class="text-muted font-weight-medium">
            <x-heroicon name="megaphone" class="w-4 h-4 inline-block text-gray-400" /> Priority Action: 
        </small>
        <small class="text-gray-900">{{ $churnRiskCount > 0 ? 'Follow up ASAP untuk retain high-value customers!' : 'Excellent retention - keep up the good work!' }}</small>
    </div>
</div>
