{{-- Monthly Trends Section --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-teal">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-alt"></i> Trend Kunjungan Bulanan (6 Bulan)
                </h3>
            </div>
            <div class="card-body">
                <div style="height: 250px; position: relative;">
                    <canvas id="chartMonthlyVisits"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-indigo">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-dollar-sign"></i> Trend Pendapatan Bulanan (6 Bulan)
                </h3>
            </div>
            <div class="card-body">
                <div style="height: 250px; position: relative;">
                    <canvas id="chartMonthlyRevenue"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>