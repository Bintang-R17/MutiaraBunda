{{-- Analytics Charts JavaScript --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Revenue Trend Chart
    new Chart(document.getElementById('chartRevenueTrend').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueTrend->pluck('date')->map(function($d) { 
                return \Carbon\Carbon::parse($d)->format('d M'); 
            })) !!},
            datasets: [{
                label: 'Revenue (Rp)',
                data: {!! json_encode($revenueTrend->pluck('revenue')) !!},
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6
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
                            return 'Rp ' + (value / 1000000) + 'M';
                        }
                    }
                }
            }
        }
    });

    // Revenue by Day
    new Chart(document.getElementById('chartRevenueByDay').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartRevenueByDay->pluck('label')) !!},
            datasets: [{
                label: 'Revenue (Rp)',
                data: {!! json_encode($chartRevenueByDay->pluck('revenue')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2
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
                            return 'Rp ' + (value / 1000000) + 'M';
                        }
                    }
                }
            }
        }
    });

    // Revenue by Hour
    new Chart(document.getElementById('chartRevenueByHour').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueByHour->pluck('hour')->map(function($h) { return $h . ':00'; })) !!},
            datasets: [{
                label: 'Revenue (Rp)',
                data: {!! json_encode($revenueByHour->pluck('revenue')) !!},
                backgroundColor: 'rgba(255, 193, 7, 0.2)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000) + 'M';
                        }
                    }
                }
            }
        }
    });

    // New vs Returning
    new Chart(document.getElementById('chartNewVsReturning').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['New Patients', 'Returning Visits'],
            datasets: [{
                data: [{{ $newPatients }}, {{ $returningPatients }}],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(23, 162, 184, 0.8)'
                ],
                borderColor: ['#28a745', '#17a2b8'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Visit Frequency
    new Chart(document.getElementById('chartVisitFrequency').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['1 Visit', '2-3 Visits', '4-5 Visits', '6+ Visits'],
            datasets: [{
                label: 'Patients',
                data: [
                    {{ $visitFrequency->get('1x', 0) }},
                    {{ $visitFrequency->get('2-3x', 0) }},
                    {{ $visitFrequency->get('4-5x', 0) }},
                    {{ $visitFrequency->get('6+x', 0) }}
                ],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Peak Hours
    new Chart(document.getElementById('chartPeakHours').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($peakHours->pluck('label')->map(function($h) { return $h . ':00'; })) !!},
            datasets: [{
                label: 'Kunjungan',
                data: {!! json_encode($peakHours->pluck('value')) !!},
                backgroundColor: 'rgba(102, 16, 242, 0.7)',
                borderColor: 'rgba(102, 16, 242, 1)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Peak Days
    new Chart(document.getElementById('chartPeakDays').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartPeakDays->pluck('label')) !!},
            datasets: [{
                label: 'Kunjungan',
                data: {!! json_encode($chartPeakDays->pluck('value')) !!},
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(201, 203, 207, 0.7)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Staff Productivity
    new Chart(document.getElementById('chartStaffProductivity').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($staffProductivity->pluck('nama_pemeriksa')) !!},
            datasets: [{
                label: 'Total Revenue',
                data: {!! json_encode($staffProductivity->pluck('total_revenue')) !!},
                backgroundColor: 'rgba(0, 31, 63, 0.7)',
                borderColor: 'rgba(0, 31, 63, 1)',
                borderWidth: 2,
                yAxisID: 'y'
            }, {
                label: 'Total Visits',
                data: {!! json_encode($staffProductivity->pluck('total_visits')) !!},
                backgroundColor: 'rgba(0, 123, 255, 0.7)',
                borderColor: 'rgba(0, 123, 255, 1)',
                borderWidth: 2,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + (value / 1000000) + 'M';
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        callback: function(value) {
                            return value + ' visits';
                        }
                    }
                }
            }
        }
    });
});
</script>
