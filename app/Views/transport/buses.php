<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-bus"></i> Bus Management</h2>
        <p class="text-muted">Manage bus fleet, maintenance, and assignments</p>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#busModal">
            <i class="fas fa-plus"></i> Add New Bus
        </button>
    </div>
    <div class="col-md-6">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search buses..." id="bus-search">
            <button class="btn btn-outline-secondary" type="button">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="buses-table">
                <thead class="table-dark">
                    <tr>
                        <th>Plate Number</th>
                        <th>Model</th>
                        <th>Capacity</th>
                        <th>Fuel Consumption (L/km)</th>
                        <th>Status</th>
                        <th>Last Maintenance</th>
                        <th>Assigned Route</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="buses-tbody">
                    <!-- Buses will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bus Modal -->
<div class="modal fade" id="busModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add/Edit Bus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="busForm">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Plate Number</label>
                                <input type="text" class="form-control" name="plate_number" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Model</label>
                                <input type="text" class="form-control" name="model" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Capacity</label>
                                <input type="number" class="form-control" name="capacity" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Year</label>
                                <input type="number" class="form-control" name="year" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fuel Consumption (Liters per KM)</label>
                                <input type="number" step="0.01" class="form-control" name="fuel_consumption_per_km" placeholder="e.g., 0.15">
                                <small class="text-muted">Average fuel consumption per kilometer</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fuel Type</label>
                                <select class="form-select" name="fuel_type" required>
                                    <option value="diesel">Diesel</option>
                                    <option value="petrol">Petrol</option>
                                    <option value="cng">CNG</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="maintenance">Under Maintenance</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Assign Driver</label>
                                <select class="form-select" name="driver_id" id="bus-driver-select">
                                    <option value="">Select Driver</option>
                                    <!-- Drivers loaded dynamically -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Assign Route</label>
                                <select class="form-select" name="route_id" id="bus-route-select">
                                    <option value="">Select Route</option>
                                    <!-- Routes loaded dynamically -->
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveBusBtn" onclick="saveBus()">Save Bus</button>
            </div>
        </div>
    </div>
</div>

<!-- Bus View Modal -->
<div class="modal fade" id="busViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-bus"></i> Bus Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong><i class="fas fa-info-circle"></i> Vehicle Information</strong>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Plate Number:</th>
                                        <td id="view-bus-plate">-</td>
                                    </tr>
                                    <tr>
                                        <th>Model:</th>
                                        <td id="view-bus-model">-</td>
                                    </tr>
                                    <tr>
                                        <th>Year:</th>
                                        <td id="view-bus-year">-</td>
                                    </tr>
                                    <tr>
                                        <th>Capacity:</th>
                                        <td id="view-bus-capacity">-</td>
                                    </tr>
                                    <tr>
                                        <th>Fuel Type:</th>
                                        <td id="view-bus-fuel-type">-</td>
                                    </tr>
                                    <tr>
                                        <th>Fuel Consumption:</th>
                                        <td id="view-bus-fuel-consumption">-</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong><i class="fas fa-cog"></i> Status & Assignment</strong>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Status:</th>
                                        <td id="view-bus-status">-</td>
                                    </tr>
                                    <tr>
                                        <th>Assigned Route:</th>
                                        <td id="view-bus-assigned-route">-</td>
                                    </tr>
                                    <tr>
                                        <th>Assigned Driver:</th>
                                        <td id="view-bus-assigned-driver">-</td>
                                    </tr>
                                    <tr>
                                        <th>Last Maintenance:</th>
                                        <td id="view-bus-last-maintenance">-</td>
                                    </tr>
                                    <tr>
                                        <th>Mileage:</th>
                                        <td id="view-bus-mileage">-</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Load buses data
    loadBuses();
});
</script>
<?= $this->endSection() ?>
