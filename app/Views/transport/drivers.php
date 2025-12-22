<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-user-tie"></i> Driver Management</h2>
        <p class="text-muted">Manage driver profiles, licenses, and assignments</p>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#driverModal">
            <i class="fas fa-user-plus"></i> Add New Driver
        </button>
    </div>
    <div class="col-md-6">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search drivers..." id="driver-search">
            <button class="btn btn-outline-secondary" type="button">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="drivers-table">
                <thead class="table-dark">
                    <tr>
                        <th>Driver ID</th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>License No</th>
                        <th>License Type</th>
                        <th>License Expiry</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="drivers-tbody">
                    <!-- Drivers will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Driver Modal -->
<div class="modal fade" id="driverModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add/Edit Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="driverForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="driver-id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" id="driver-name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Employee ID</label>
                                <input type="text" class="form-control" name="employee_id" id="driver-employee-id" placeholder="e.g., EMP-001">
                                <small class="text-muted">Optional employee identifier</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">CNIC</label>
                                <input type="text" class="form-control" name="cnic" id="driver-cnic" placeholder="xxxxx-xxxxxxx-x" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" id="driver-phone" placeholder="03xx-xxxxxxx" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">License Number</label>
                                <input type="text" class="form-control" name="license_no" id="driver-license-no" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">License Type</label>
                                <select class="form-select" name="license_type" id="driver-license-type" required>
                                    <option value="">Select License Type</option>
                                    <option value="HTV">HTV (Heavy Transport Vehicle)</option>
                                    <option value="LTV">LTV (Light Transport Vehicle)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">License Expiry</label>
                                <input type="date" class="form-control" name="license_expiry" id="driver-license-expiry" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="driver-email">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="driver-address" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="driver-status">
                                    <option value="available">Available</option>
                                    <option value="on_duty">On Duty</option>
                                    <option value="unavailable">Unavailable</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Assign Bus</label>
                                <select class="form-select" name="assigned_bus_id" id="driver-bus-select">
                                    <option value="">Select Bus</option>
                                    <!-- Buses loaded dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Assign Route</label>
                                <select class="form-select" name="assigned_route_id" id="driver-route-select">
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
                <button type="button" class="btn btn-primary" id="saveDriverBtn" onclick="saveDriver()">Save Driver</button>
            </div>
        </div>
    </div>
</div>

<!-- Driver View Modal -->
<div class="modal fade" id="driverViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-user-tie"></i> Driver Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong><i class="fas fa-id-card"></i> Personal Information</strong>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Driver ID:</th>
                                        <td id="view-driver-id">-</td>
                                    </tr>
                                    <tr>
                                        <th>Employee ID:</th>
                                        <td id="view-driver-employee-id">-</td>
                                    </tr>
                                    <tr>
                                        <th>Name:</th>
                                        <td id="view-driver-name">-</td>
                                    </tr>
                                    <tr>
                                        <th>CNIC:</th>
                                        <td id="view-driver-cnic">-</td>
                                    </tr>
                                    <tr>
                                        <th>Phone:</th>
                                        <td id="view-driver-phone">-</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td id="view-driver-email">-</td>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td id="view-driver-address">-</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong><i class="fas fa-id-badge"></i> License Information</strong>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">License No:</th>
                                        <td id="view-driver-license-no">-</td>
                                    </tr>
                                    <tr>
                                        <th>License Type:</th>
                                        <td id="view-driver-license-type">-</td>
                                    </tr>
                                    <tr>
                                        <th>Expiry Date:</th>
                                        <td id="view-driver-license-expiry">-</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header bg-light">
                                <strong><i class="fas fa-chart-bar"></i> Statistics</strong>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Status:</th>
                                        <td id="view-driver-status">-</td>
                                    </tr>
                                    <tr>
                                        <th>Experience:</th>
                                        <td><span id="view-driver-experience">0</span> years</td>
                                    </tr>
                                    <tr>
                                        <th>Rating:</th>
                                        <td><span id="view-driver-rating">-</span> <i class="fas fa-star text-warning"></i></td>
                                    </tr>
                                    <tr>
                                        <th>Total Trips:</th>
                                        <td id="view-driver-total-trips">0</td>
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
    // Load drivers data
    loadDrivers();
});
</script>
<?= $this->endSection() ?>
