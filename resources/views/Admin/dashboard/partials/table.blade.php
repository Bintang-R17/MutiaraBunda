<div class="col-md-4">
    <x-adminlte-card title="{{ $title }}" theme="light">
        <table class="table table-sm table-striped mb-0">
            <thead>
                <tr>
                    <th>{{ ucfirst($field) }}</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->$field ?? 'N/A' }}</td>
                    <td class="text-right">
                        <span class="badge badge-primary">{{ $item->total }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </x-adminlte-card>
</div>
