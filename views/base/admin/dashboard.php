<?php include_once 'layouts/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h3 class="fw-bold mb-4"><i class="bi bi-cpu-fill text-primary"></i> System Dashboard</h3>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4" style="border-left: 5px solid #1c69d4 !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Fleet</h6>
                        <h2 class="fw-bold mb-0"><?= $statistics['total_cars'] ?></h2> 
                    </div>
                    <div class="icon-shape bg-primary text-white rounded-circle p-3">
                        <i class="bi bi-car-front-fill fs-3"></i>
                    </div>
                </div>
                <div class="mt-3 small text-success">
                    <i class="bi bi-check-circle"></i> Status: <span class="text-muted">Online</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4" style="border-left: 5px solid #28a745 !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Parts Inventory</h6>
                        <h2 class="fw-bold mb-0"><?= $statistics['total_parts'] ?></h2>
                    </div>
                    <div class="icon-shape bg-success text-white rounded-circle p-3">
                        <i class="bi bi-tools fs-3"></i>
                    </div>
                </div>
                <div class="mt-3 small">
                    <span class="fw-bold text-danger"><?= $statistics['low_stock_count'] ?></span> low stock items
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4" style="border-left: 5px solid #ffc107 !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">New Projects (Week)</h6>
                        <h2 class="fw-bold mb-0"><?= $statistics['new_orders_count'] ?></h2>
                    </div>
                    <div class="icon-shape bg-warning text-white rounded-circle p-3">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    Syncing with DB...
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4" style="border-left: 5px solid #d12a2a !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Revenue</h6>
                        <h2 class="fw-bold mb-0">$<?= number_format($statistics['total_revenue'] / 1000000, 1) ?>M</h2>
                    </div>
                    <div class="icon-shape bg-danger text-white rounded-circle p-3">
                        <i class="bi bi-currency-dollar fs-3"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted text-truncate">
                    Based on paid invoices
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Model Distribution Analysis</h6>
            </div>
            <div class="card-body">
                <div id="modelChart"></div> 
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Latest Activity</h6>
                <a href="/admin/orders" class="small text-decoration-none">View All</a>
            </div>
            <div class="card-body p-0"> <ul class="list-group list-group-flush">
                    <?php if (empty($recent_orders)): ?>
                        <li class="list-group-item p-4 text-center text-muted">No recent activity detected.</li>
                    <?php else: ?>
                        <?php foreach ($recent_orders as $order): ?>
                        <li class="list-group-item px-4 py-3 border-0 small">
                            <div class="d-flex align-items-center">
                                <div class="bg-light-primary p-2 rounded me-3">
                                    <i class="bi bi-activity text-primary"></i>
                                </div>
                                <div>
                                    Order <strong>#<?= $order['id'] ?></strong> - <strong><?= $order['customer'] ?></strong>
                                    <div class="text-muted">
                                        Amount: $<?= number_format($order['amount']) ?> - 
                                        <span class="badge bg-<?= $order['status'] == 'paid' ? 'success' : 'info' ?>"><?= $order['status'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once 'layouts/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Map the new English keys from chart_data (label and value)
    var modelLabels = <?= json_encode(array_column($chart_data, 'label')) ?>;
    var modelValues = <?= json_encode(array_column($chart_data, 'value')) ?>;

    var options = {
        series: [{
            name: 'Cars in Workshop',
            data: modelValues
        }],
        chart: {
            type: 'bar',
            height: 350,
            fontFamily: 'Plus Jakarta Sans, sans-serif',
            toolbar: { show: false }
        },
        colors: ['#1c69d4'],
        xaxis: {
            categories: modelLabels,
        },
        plotOptions: {
            bar: {
                borderRadius: 8,
                columnWidth: '40%',
                horizontal: false,
            }
        },
        dataLabels: { enabled: false },
        title: {
            text: 'Vehicle Model Statistics',
            align: 'left',
            style: { color: '#6c757d' }
        }
    };

    var chart = new ApexCharts(document.querySelector("#modelChart"), options);
    chart.render();
</script>