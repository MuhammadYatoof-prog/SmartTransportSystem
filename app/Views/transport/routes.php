<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-route"></i> Route Management</h2>
        <p class="text-muted">Manage transport routes, schedules, and assignments</p>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#routeModal">
            <i class="fas fa-plus"></i> Add New Route
        </button>
    </div>
    <div class="col-md-6">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search routes..." id="route-search">
            <button class="btn btn-outline-secondary" type="button">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="routes-table">
                <thead class="table-dark">
                    <tr>
                        <th>Route Code</th>
                        <th>Route Name</th>
                        <th>Stops</th>
                        <th>Assigned Bus</th>
                        <th>Assigned Driver</th>
                        <th>Status</th>
                        <th>Actions</th>
                        <th>Report</th>
                    </tr>
                </thead>
                <tbody id="routes-tbody">
                    <!-- Routes will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Route Modal -->
<div class="modal fade" id="routeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add/Edit Route</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="routeForm">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Route Code</label>
                                <input type="text" class="form-control" name="route_code" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Route Name</label>
                                <input type="text" class="form-control" name="route_name" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Route Stops</label>
                        <div id="route-stops-container">
                            <div class="route-stop-item mb-2">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" placeholder="Stop Name" name="stop_name[]">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.000001" class="form-control" placeholder="Latitude" name="stop_lat[]">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.000001" class="form-control" placeholder="Longitude" name="stop_lng[]">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeStop(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success btn-sm mt-2" onclick="addStop()">
                            <i class="fas fa-plus"></i> Add Stop
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" class="form-control" name="start_time">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" class="form-control" name="end_time">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Assign Bus</label>
                                <select class="form-select" name="vehicle_id" id="route-vehicle-select">
                                    <option value="">Select Bus</option>
                                    <!-- Buses loaded dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Assign Driver</label>
                                <select class="form-select" name="driver_id" id="route-driver-select">
                                    <option value="">Select Driver</option>
                                    <!-- Drivers loaded dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Time Slot</label>
                                <select class="form-select" name="time_slot_id" id="route-timeslot-select">
                                    <option value="">Select Time Slot</option>
                                    <!-- Time slots loaded dynamically -->
                                </select>
                                <small class="text-muted">Or enter new time above to create</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveRouteBtn" onclick="saveRoute()">Save Route</button>
            </div>
        </div>
    </div>
</div>

<!-- Route View Modal -->
<div class="modal fade" id="routeViewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-route"></i> Route Details & Live Tracking
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Route Information Header -->
                <div class="bg-light p-4 border-bottom">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-card bg-primary text-white">
                                <h6><i class="fas fa-route"></i> Route Information</h6>
                                <div id="view-route-info">
                                    <p class="mb-1"><strong>Code:</strong> <span id="view-route-code">-</span></p>
                                    <p class="mb-1"><strong>Name:</strong> <span id="view-route-name">-</span></p>
                                    <p class="mb-1"><strong>Description:</strong> <span id="view-route-description">-</span></p>
                                    <p class="mb-1"><strong>Stops:</strong> <span id="view-route-stops-count">-</span></p>
                                    <p class="mb-1"><strong>Distance:</strong> <span id="view-route-distance">-</span></p>
                                    <p class="mb-0"><strong>Schedule:</strong> <span id="view-route-schedule">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-card bg-success text-white">
                                <h6><i class="fas fa-bus"></i> Assigned Bus</h6>
                                <div id="view-bus-info">
                                    <p class="mb-1"><strong>Plate:</strong> <span id="view-bus-plate">-</span></p>
                                    <p class="mb-1"><strong>Model:</strong> <span id="view-bus-model">-</span></p>
                                    <p class="mb-1"><strong>Year:</strong> <span id="view-bus-year">-</span></p>
                                    <p class="mb-1"><strong>Capacity:</strong> <span id="view-bus-capacity">-</span></p>
                                    <p class="mb-1"><strong>Status:</strong> <span id="view-bus-status">-</span></p>
                                    <p class="mb-0"><strong>Fuel Type:</strong> <span id="view-bus-fuel-type">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-card bg-info text-white">
                                <h6><i class="fas fa-user-tie"></i> Assigned Driver</h6>
                                <div id="view-driver-info">
                                    <p class="mb-1"><strong>Name:</strong> <span id="view-driver-name">-</span></p>
                                    <p class="mb-1"><strong>ID:</strong> <span id="view-driver-id">-</span></p>
                                    <p class="mb-1"><strong>License:</strong> <span id="view-driver-license">-</span></p>
                                    <p class="mb-1"><strong>Phone:</strong> <span id="view-driver-phone">-</span></p>
                                    <p class="mb-1"><strong>Experience:</strong> <span id="view-driver-experience">-</span></p>
                                    <p class="mb-0"><strong>Rating:</strong> <span id="view-driver-rating">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-card bg-warning text-dark">
                                <h6><i class="fas fa-gas-pump"></i> Fuel Information</h6>
                                <div id="view-fuel-info">
                                    <p class="mb-1"><strong>Efficiency:</strong> <span id="view-fuel-efficiency">-</span></p>
                                    <p class="mb-1"><strong>Last Fill:</strong> <span id="view-fuel-last-fill">-</span></p>
                                    <p class="mb-1"><strong>Total Cost:</strong> <span id="view-fuel-total-cost">-</span></p>
                                    <p class="mb-1"><strong>Avg Cost/L:</strong> <span id="view-fuel-avg-cost">-</span></p>
                                    <p class="mb-0"><strong>Monthly Usage:</strong> <span id="view-fuel-monthly">-</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Route Stops List -->
                <div class="p-4 border-bottom">
                    <h6><i class="fas fa-map-marker-alt"></i> Route Stops</h6>
                    <div class="row" id="view-route-stops-list">
                        <!-- Stops will be populated here -->
                    </div>
                </div>

                <!-- Map Controls -->
                <div class="p-3 bg-light border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="mb-0"><i class="fas fa-map-marked-alt"></i> Live Bus Tracking</h6>
                            <small class="text-muted">Real-time simulation of bus movement on this route</small>
                        </div>
                        <div class="col-md-6 text-end">
                            <!-- <div class="btn-group" role="group">
                                <button class="btn btn-success btn-sm" onclick="startRouteViewTracking()" id="view-start-btn">
                                    <i class="fas fa-play"></i> Start
                                </button>
                                <button class="btn btn-warning btn-sm" onclick="pauseRouteViewTracking()" id="view-pause-btn" disabled>
                                    <i class="fas fa-pause"></i> Pause
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="stopRouteViewTracking()" id="view-stop-btn" disabled>
                                    <i class="fas fa-stop"></i> Stop
                                </button>
                            </div> -->
                            <span class="badge bg-secondary ms-2" id="view-tracking-status">Stopped</span>
                            <span class="badge bg-info ms-1" id="view-current-speed">0 km/h</span>
                        </div>
                    </div>
                </div>

                <!-- Live Map -->
                <div class="p-0">
                    <div id="route-view-map" style="height: 400px; width: 100%;"></div>
                </div>

                <!-- Live Status Footer -->
                <div class="p-3 bg-light border-top">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <small class="text-muted">Current Stop</small>
                            <div class="fw-bold" id="view-current-stop">-</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Next Stop</small>
                            <div class="fw-bold" id="view-next-stop">-</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">ETA to Next</small>
                            <div class="fw-bold" id="view-eta">-</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Route Progress</small>
                            <div class="progress mt-1">
                                <div class="progress-bar bg-success" id="view-route-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="generateRoutePDF()">
                    <i class="fas fa-file-pdf"></i> Generate PDF Report
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="openFullMapView()">
                    <i class="fas fa-expand"></i> Open Full Map View
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Load routes data
    loadRoutes();
});
</script>
<?= $this->endSection() ?>
