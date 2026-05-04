{{-- Top Diagnoses by Revenue --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="heart" class="w-5 h-5 inline-block text-gray-400" /> Top Diagnoses
        </h3>
        <div class="card-tools">
            <span class="badge badge-secondary">by Revenue</span>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Diagnosa</th>
                    <th class="text-center">Kasus</th>
                    <th class="text-right">Total Revenue</th>
                    <th class="text-right">Avg/Kasus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topDiagnoses as $index => $diag)
                <tr>
                    <td>
                        <span class="badge" style="background-color: {{ $index < 3 ? 'var(--mb-success, #10b981)' : 'var(--mb-gray-500, #6b7280)' }}; color: white; font-size: 10px;">
                            #{{ $index + 1 }}
                        </span>
                        {{ Str::limit($diag->diagnosa, 30) }}
                    </td>
                    <td class="text-center">
                        <span class="badge" style="background-color: var(--mb-primary-soft, #e6f4f2); color: var(--mb-primary, #147d73);">{{ $diag->total_cases }}</span>
                    </td>
                    <td class="text-right">
                        <strong>Rp {{ number_format($diag->total_revenue, 0, ',', '.') }}</strong>
                    </td>
                    <td class="text-right text-muted">
                        Rp {{ number_format($diag->avg_revenue, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
        <small class="text-muted">
            <x-heroicon name="information-circle" class="w-4 h-4 inline-block text-gray-400" /> Focus marketing & inventory pada diagnosa top 3
        </small>
    </div>
</div>
