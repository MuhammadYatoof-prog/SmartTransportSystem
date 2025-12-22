<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-gas-pump"></i> Fuel Management</h2>
        <p class="text-muted">Monitor fuel consumption, costs, and efficiency</p>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#fuelModal">
            <i class="fas fa-plus"></i> Add Fuel Entry
        </button>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#monthlyReportModal">
            <i class="fas fa-file-pdf"></i> Monthly Report
        </button>
    </div>
    <div class="col-md-4">
        <div class="input-group">
            <select class="form-select" id="fuel-filter">
                <option value="">All Buses</option>
            </select>
            <button class="btn btn-outline-secondary" type="button">
                <i class="fas fa-filter"></i>
            </button>
        </div>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-info" onclick="estimateFuelForRoute()">
            <i class="fas fa-calculator"></i> Estimate Fuel
        </button>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Fuel Cost</h5>
                <h3 id="total-fuel-cost">$0</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Average Consumption</h5>
                <h3 id="avg-consumption">0 L/km</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>This Month</h5>
                <h3 id="month-consumption">0L</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5>Alerts</h5>
                <h3 id="fuel-alerts">0</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="fuel-table">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Bus</th>
                        <th>Quantity (L)</th>
                        <th>Cost</th>
                        <th>Odometer</th>
                        <th>Efficiency</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="fuel-tbody">
                    <!-- Fuel entries will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Fuel Modal -->
<div class="modal fade" id="fuelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Fuel Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="fuelForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Bus</label>
                        <select class="form-select" name="bus_id" id="fuel-bus-select" required>
                            <option value="">Select Bus</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Route</label>
                        <select class="form-select" name="route_id" id="fuel-route-select">
                            <option value="">Select Route (Optional)</option>
                        </select>
                        <small class="text-muted">Select route to estimate fuel consumption</small>
                    </div>
                    <div class="mb-3" id="fuel-estimation-box" style="display: none;">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-calculator"></i> Fuel Estimation</h6>
                            <p class="mb-1"><strong>Route Distance:</strong> <span id="est-distance">0</span> km</p>
                            <p class="mb-1"><strong>Vehicle Consumption:</strong> <span id="est-consumption-rate">0</span> L/km</p>
                            <p class="mb-0"><strong>Estimated Fuel Required:</strong> <span id="est-fuel">0</span> Liters</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Quantity (Liters)</label>
                                <input type="number" step="0.01" class="form-control" name="quantity" id="fuel-quantity" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cost (Rs.)</label>
                                <input type="number" step="0.01" class="form-control" name="cost" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Odometer Reading</label>
                        <input type="number" class="form-control" name="odometer">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveFuelEntry()">Save Entry</button>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Report Modal -->
<div class="modal fade" id="monthlyReportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Monthly Fuel Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="monthlyReportForm">
                    <div class="mb-3">
                        <label class="form-label">Select Bus</label>
                        <select class="form-select" name="bus_id" id="report-bus-select" required>
                            <option value="">Select Bus</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Month</label>
                                <select class="form-select" name="month" required>
                                    <option value="1">January</option>
                                    <option value="2">February</option>
                                    <option value="3">March</option>
                                    <option value="4">April</option>
                                    <option value="5">May</option>
                                    <option value="6">June</option>
                                    <option value="7">July</option>
                                    <option value="8">August</option>
                                    <option value="9">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Year</label>
                                <input type="number" class="form-control" name="year" value="<?= date('Y') ?>" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="generateMonthlyReport()">
                    <i class="fas fa-file-pdf"></i> Generate PDF
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Load fuel data
    loadFuelData();
    
    // Set current month in report modal
    $('select[name="month"]').val(<?= date('n') ?>);
});
</script>
<?= $this->endSection() ?>
