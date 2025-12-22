<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-map-marked-alt"></i> Live Bus Tracking</h2>
        <p class="text-muted">Real-time bus tracking with route details</p>
    </div>
</div>

<!-- Route Selection -->
<div class="row mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Select Route</h5>
                <select class="form-select" id="map-route-select" onchange="loadRouteOnMap()">
                    <option value="">Select a route to track</option>
                </select>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Map Controls</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-success" onclick="startTracking()" id="start-tracking-btn">
                        <i class="fas fa-play"></i> Start Tracking
                    </button>
                    <button class="btn btn-warning" onclick="pauseTracking()" id="pause-tracking-btn" disabled>
                        <i class="fas fa-pause"></i> Pause
                    </button>
                    <button class="btn btn-danger" onclick="stopTracking()" id="stop-tracking-btn" disabled>
                        <i class="fas fa-stop"></i> Stop
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Route Details Panel -->
<div class="row mb-4" id="route-details-panel" style="display: none;">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Route Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-card bg-primary text-white">
                            <h6>Route Details</h6>
                            <div id="route-info">
                                <p class="mb-1"><strong>Code:</strong> <span id="route-code">-</span></p>
                                <p class="mb-1"><strong>Name:</strong> <span id="route-name">-</span></p>
                                <p class="mb-1"><strong>Stops:</strong> <span id="route-stops-count">-</span></p>
                                <p class="mb-0"><strong>Distance:</strong> <span id="route-distance">-</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-card bg-success text-white">
                            <h6>Bus Details</h6>
                            <div id="bus-info">
                                <p class="mb-1"><strong>Plate:</strong> <span id="bus-plate">-</span></p>
                                <p class="mb-1"><strong>Model:</strong> <span id="bus-model">-</span></p>
                                <p class="mb-1"><strong>Capacity:</strong> <span id="bus-capacity">-</span></p>
                                <p class="mb-0"><strong>Status:</strong> <span id="bus-status">-</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-card bg-info text-white">
                            <h6>Driver Details</h6>
                            <div id="driver-info">
                                <p class="mb-1"><strong>Name:</strong> <span id="driver-name">-</span></p>
                                <p class="mb-1"><strong>ID:</strong> <span id="driver-id">-</span></p>
                                <p class="mb-1"><strong>License:</strong> <span id="driver-license">-</span></p>
                                <p class="mb-0"><strong>Experience:</strong> <span id="driver-experience">-</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-card bg-warning text-dark">
                            <h6>Fuel Details</h6>
                            <div id="fuel-info">
                                <p class="mb-1"><strong>Efficiency:</strong> <span id="fuel-efficiency">-</span></p>
                                <p class="mb-1"><strong>Last Fill:</strong> <span id="fuel-last-fill">-</span></p>
                                <p class="mb-1"><strong>Cost/km:</strong> <span id="fuel-cost-km">-</span></p>
                                <p class="mb-0"><strong>Type:</strong> <span id="fuel-type">-</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Live Map -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Live Bus Tracking Map</h5>
                <div class="map-status">
                    <span class="badge bg-secondary" id="tracking-status">Stopped</span>
                    <span class="badge bg-info ms-2" id="current-speed">0 km/h</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="live-map" style="height: 500px; width: 100%;"></div>
            </div>
            <div class="card-footer">
                <div class="row text-center">
                    <div class="col-md-3">
                        <small class="text-muted">Current Stop</small>
                        <div class="fw-bold" id="current-stop">-</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Next Stop</small>
                        <div class="fw-bold" id="next-stop">-</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">ETA</small>
                        <div class="fw-bold" id="eta">-</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Progress</small>
                        <div class="progress mt-1">
                            <div class="progress-bar" id="route-progress" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Load live map
    loadLiveMap();
});
</script>
<?= $this->endSection() ?>
