<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-tachometer-alt"></i> Dashboard Overview</h2>
        <p class="text-muted">Welcome to Smart Transport System Admin Panel</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Routes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-routes">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-route fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Buses</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="active-buses">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bus fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Available Drivers</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="available-drivers">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Fuel Consumption</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="fuel-consumption">0L</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-gas-pump fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Recent Activities</h6>
            </div>
            <div class="card-body">
                <div id="recent-activities">
                    <!-- Activities will be loaded here -->
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= base_url('transport/routes') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Route
                    </a>
                    <a href="<?= base_url('transport/drivers') ?>" class="btn btn-success">
                        <i class="fas fa-user-plus"></i> Add New Driver
                    </a>
                    <a href="<?= base_url('transport/buses') ?>" class="btn btn-info">
                        <i class="fas fa-bus"></i> Add New Bus
                    </a>
                    <a href="<?= base_url('transport/fuel') ?>" class="btn btn-warning">
                        <i class="fas fa-gas-pump"></i> Record Fuel Entry
                    </a>
                    <hr>
                    <button class="btn btn-secondary btn-sm" onclick="testEditFunctionality()">
                        <i class="fas fa-bug"></i> Test Edit Functions
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Load dashboard data
    loadDashboard();
});
</script>
<?= $this->endSection() ?>
