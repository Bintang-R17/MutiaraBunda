{{-- Dashboard JavaScript Charts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Chart Pemeriksaan
    new Chart(document.getElementById('chartPemeriksaan').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($chartPemeriksaan->toArray(), 'label')) !!},
            datasets: [{
                label: 'Jumlah Pemeriksaan',
                data: {!! json_encode(array_column($chartPemeriksaan->toArray(), 'value')) !!},
                backgroundColor: 'rgba(0, 123, 255, 0.2)',
                borderColor: 'rgba(0, 123, 255, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart Pendapatan
    new Chart(document.getElementById('chartPendapatan').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($chartPendapatan->toArray(), 'label')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode(array_column($chartPendapatan->toArray(), 'value')) !!},
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Chart Peak Hours
    var peakHoursData = {!! json_encode($heatmapHours) !!};
    new Chart(document.getElementById('chartPeakHours').getContext('2d'), {
        type: 'bar',
        data: {
            labels: peakHoursData.map(h => h.hour + ':00'),
            datasets: [{
                label: 'Kunjungan',
                data: peakHoursData.map(h => h.count),
                backgroundColor: peakHoursData.map(h => {
                    if (h.count === 0) return 'rgba(200, 200, 200, 0.3)';
                    const intensity = Math.min(h.count / Math.max(...peakHoursData.map(x => x.count)), 1);
                    return `rgba(156, 39, 176, ${0.3 + intensity * 0.7})`;
                }),
                borderColor: 'rgba(156, 39, 176, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' kunjungan';
                        }
                    }
                }
            },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart Peak Days
    new Chart(document.getElementById('chartPeakDays').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($chartPeakDays, 'label')) !!},
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: {!! json_encode(array_column($chartPeakDays, 'value')) !!},
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)', 'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)', 'rgba(255, 159, 64, 0.7)',
                    'rgba(201, 203, 207, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)', 'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)', 'rgba(255, 159, 64, 1)',
                    'rgba(201, 203, 207, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart Monthly Visits
    new Chart(document.getElementById('chartMonthlyVisits').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($chartMonthlyVisits, 'label')) !!},
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: {!! json_encode(array_column($chartMonthlyVisits, 'value')) !!},
                backgroundColor: 'rgba(32, 201, 151, 0.2)',
                borderColor: 'rgba(32, 201, 151, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart Monthly Revenue
    new Chart(document.getElementById('chartMonthlyRevenue').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($chartMonthlyRevenue, 'label')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode(array_column($chartMonthlyRevenue, 'value')) !!},
                backgroundColor: 'rgba(102, 16, 242, 0.2)',
                borderColor: 'rgba(102, 16, 242, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000) + 'k';
                        }
                    }
                }
            }
        }
    });

    // Chart Peak Weeks (conditional)
    @if(count($chartPeakWeeks) > 0)
    new Chart(document.getElementById('chartPeakWeeks').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($chartPeakWeeks, 'label')) !!},
            datasets: [{
                label: 'Jumlah Kunjungan',
                data: {!! json_encode(array_column($chartPeakWeeks, 'value')) !!},
                backgroundColor: 'rgba(23, 162, 184, 0.7)',
                borderColor: 'rgba(23, 162, 184, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
    @endif
});
</script>