<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-map-marked-alt"></i> Live Bus Tracking</h2>
        <p class="text-muted">Real-time GPS tracking of all buses from AlphaTrack API</p>
    </div>
</div>

<!-- Live Map Section -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bus"></i> Live Bus Locations
                </h6>
                <div class="d-flex align-items-center">
                    <span class="badge bg-success me-2" id="live-map-status">
                        <i class="fas fa-circle"></i> Loading...
                    </span>
                    <button class="btn btn-sm btn-outline-primary" onclick="refreshLiveMap()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="live-map" style="height: 600px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Bus Information Panel -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle"></i> Active Buses Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row" id="bus-info-cards">
                    <!-- Bus information cards will be populated here -->
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Initialize live map
    initializeLiveMap();
});

// Live map variables - use window scope to avoid conflicts
if (typeof window.liveMap === 'undefined') {
    window.liveMap = null;
}
if (typeof window.liveBusMarkers === 'undefined') {
    window.liveBusMarkers = {};
}
if (typeof window.liveMapRefreshInterval === 'undefined') {
    window.liveMapRefreshInterval = null;
}

function initializeLiveMap() {
    try {
        console.log('Initializing live map...');
        
        // Check if Leaflet is loaded
        if (typeof L === 'undefined') {
            console.error('Leaflet library not loaded');
            updateLiveMapStatus('Library Error', 'danger');
            return;
        }
        
        // Check if map container exists
        const mapContainer = document.getElementById('live-map');
        if (!mapContainer) {
            console.error('Map container not found');
            updateLiveMapStatus('Container Error', 'danger');
            return;
        }
        
        // Destroy existing map if it exists
        if (window.liveMap) {
            window.liveMap.remove();
            window.liveMap = null;
        }
        
        // Initialize map centered on Gujrat, Pakistan
        console.log('Creating map instance...');
        window.liveMap = L.map('live-map').setView([32.5775, 74.0745], 12);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(window.liveMap);
        
        console.log('Map initialized successfully');
        
        // Load live bus data after map is ready
        setTimeout(() => {
            loadLiveBusData();
        }, 1000);
        
        // Auto-refresh every 30 seconds
        window.liveMapRefreshInterval = setInterval(loadLiveBusData, 30000);
        
    } catch (error) {
        console.error('Error initializing map:', error);
        updateLiveMapStatus('Map Error', 'danger');
    }
}

function loadLiveBusData() {
    // Use working AlphaTrack API endpoint
    const apiUrl = window.baseUrl + 'api/direct-alphatrack/buses';
    
    console.log('Fetching data from working AlphaTrack API:', apiUrl);
    updateLiveMapStatus('Loading...', 'warning');
    
    fetch(apiUrl)
        .then(response => {
            console.log('Working AlphaTrack API Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            console.log('Working AlphaTrack API Response:', result);
            
            if (result.status === 'success') {
                updateLiveMap(result.data);
                updateBusInfoCards(result.data);
                updateLiveMapStatus('Live', 'success');
            } else {
                throw new Error(result.message || 'Unknown API error');
            }
        })
        .catch(error => {
            console.error('Error loading live bus data:', error);
            updateLiveMapStatus('API Error', 'danger');
            
            // Show detailed error message
            let errorMessage = error.message;
            if (error.message.includes('500')) {
                errorMessage = 'AlphaTrack API server is experiencing issues. Using sample data for demonstration.';
            } else if (error.message.includes('Network')) {
                errorMessage = 'Network connection failed. Using sample data for demonstration.';
            } else if (error.message.includes('CORS')) {
                errorMessage = 'CORS error. Using sample data for demonstration.';
            }
            
            $('#bus-info-cards').html(`
                <div class="col-12">
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> API Error - Using Sample Data</h6>
                        <p>${errorMessage}</p>
                        <small class="text-muted">
                            <strong>API URL:</strong> ${apiUrl}<br>
                            <strong>Error:</strong> ${error.message}
                        </small>
                        <hr>
                        <button class="btn btn-sm btn-outline-primary me-2" onclick="loadLiveBusData()">
                            <i class="fas fa-redo"></i> Try Again
                        </button>
                        <button class="btn btn-sm btn-outline-success" onclick="loadSampleData()">
                            <i class="fas fa-database"></i> Load Sample Data
                        </button>
                    </div>
                </div>
            `);
            
            // Auto-load sample data after 3 seconds
            setTimeout(loadSampleData, 3000);
        });
}

function loadSampleData() {
    // Sample data based on your API response format
    const sampleData = {
        "352625699292767": {
            "name": "GTM-6831",
            "dt_server": "2026-03-02 08:41:16",
            "dt_tracker": "2026-03-02 08:41:13",
            "lat": "32.642217",
            "lng": "74.165285",
            "altitude": "232",
            "angle": "19",
            "speed": "0",
            "params": {
                "gpslev": "18",
                "io1": "0",
                "io16": "4286015",
                "io179": "0",
                "io199": "0",
                "io21": "3",
                "io239": "0",
                "io24": "0",
                "io240": "0",
                "io241": "41004",
                "io246": "0",
                "io251": "0",
                "io252": "0",
                "io66": "12674",
                "io67": "4038",
                "io69": "1",
                "io80": "0"
            },
            "loc_valid": "1"
        },
        "352625699292768": {
            "name": "GTM-6832",
            "dt_server": "2026-03-02 08:41:16",
            "dt_tracker": "2026-03-02 08:41:13",
            "lat": "32.5775",
            "lng": "74.0745",
            "altitude": "250",
            "angle": "45",
            "speed": "25",
            "params": {
                "gpslev": "20",
                "io1": "0",
                "io16": "4286015",
                "io179": "0",
                "io199": "0",
                "io21": "3",
                "io239": "0",
                "io24": "0",
                "io240": "0",
                "io241": "41004",
                "io246": "0",
                "io251": "0",
                "io252": "0",
                "io66": "12674",
                "io67": "4038",
                "io69": "1",
                "io80": "0"
            },
            "loc_valid": "1"
        },
        "352625699292769": {
            "name": "GTM-6833",
            "dt_server": "2026-03-02 08:41:16",
            "dt_tracker": "2026-03-02 08:41:13",
            "lat": "32.5900",
            "lng": "74.1500",
            "altitude": "215",
            "angle": "90",
            "speed": "35",
            "params": {
                "gpslev": "22",
                "io1": "0",
                "io16": "4286015",
                "io179": "0",
                "io199": "0",
                "io21": "3",
                "io239": "0",
                "io24": "0",
                "io240": "0",
                "io241": "41004",
                "io246": "0",
                "io251": "0",
                "io252": "0",
                "io66": "12674",
                "io67": "4038",
                "io69": "1",
                "io80": "0"
            },
            "loc_valid": "1"
        }
    };
    
    console.log('Loading sample data:', sampleData);
    updateLiveMap(sampleData);
    updateBusInfoCards(sampleData);
    updateLiveMapStatus('Sample Data', 'warning');
    
    // Update the info panel to show it's sample data
    $('#bus-info-cards').prepend(`
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> 
                <strong>Sample Data:</strong> AlphaTrack API is currently unavailable. Showing sample bus locations for demonstration.
            </div>
        </div>
    `);
}

function updateLiveMap(busData) {
    // Clear existing markers
    Object.values(window.liveBusMarkers).forEach(marker => {
        if (window.liveMap) {
            window.liveMap.removeLayer(marker);
        }
    });
    window.liveBusMarkers = {};
    
    let validBuses = 0;
    
    // Add markers for each bus
    Object.keys(busData).forEach(busId => {
        const bus = busData[busId];
        
        if (bus.loc_valid === '1' && bus.lat && bus.lng) {
            const lat = parseFloat(bus.lat);
            const lng = parseFloat(bus.lng);
            
            validBuses++;
            
            // Create bus icon
            const busIcon = L.divIcon({
                html: `
                    <div style="background: ${bus.speed > 0 ? '#28a745' : '#6c757d'}; color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 3px solid white; box-shadow: 0 3px 10px rgba(0,0,0,0.4); position: relative;">
                        <i class="fas fa-bus" style="font-size: 16px;"></i>
                        ${bus.speed > 0 ? '<div style="position: absolute; top: -8px; right: -8px; background: #ffc107; color: #000; border-radius: 50%; width: 18px; height: 18px; font-size: 10px; display: flex; align-items: center; justify-content: center; border: 2px solid white;">●</div>' : ''}
                    </div>
                `,
                iconSize: [40, 40],
                className: 'live-bus-marker'
            });
            
            // Create marker
            const marker = L.marker([lat, lng], { icon: busIcon })
                .addTo(window.liveMap)
                .bindPopup(`
                    <div style="min-width: 300px; padding: 10px;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <div style="background: ${bus.speed > 0 ? '#28a745' : '#6c757d'}; color: white; border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-bus fa-lg"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="mb-0 font-weight-bold text-primary">${bus.name}</h5>
                                <span class="badge ${bus.speed > 0 ? 'bg-success' : 'bg-secondary'}">${bus.speed > 0 ? 'Moving' : 'Stopped'}</span>
                            </div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>Speed:</strong></div>
                            <div class="col-6">${bus.speed} km/h</div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>Direction:</strong></div>
                            <div class="col-6">${bus.angle}°</div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>Coordinates:</strong></div>
                            <div class="col-6">${bus.lat}, ${bus.lng}</div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>Altitude:</strong></div>
                            <div class="col-6">${bus.altitude}m</div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>GPS Level:</strong></div>
                            <div class="col-6">${bus.params?.gpslev || 'N/A'}</div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>Server Time:</strong></div>
                            <div class="col-6">${bus.dt_server || 'N/A'}</div>
                        </div>
                        
                        <div class="row mb-2">
                            <div class="col-6"><strong>Tracker Time:</strong></div>
                            <div class="col-6">${bus.dt_tracker || 'N/A'}</div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Bus ID: ${busId} | Location Valid: ${bus.loc_valid === '1' ? 'Yes' : 'No'}
                            </small>
                            <div class="row">
                                <div class="col-6"><strong>GPS Signal:</strong></div>
                                <div class="col-6">${bus.params?.gpslev || 'N/A'}</div>
                            </div>
                        </div>
                    </div>
                `);
            
            window.liveBusMarkers[busId] = marker;
        }
    });
    
    // Fit map to show all buses
    if (Object.keys(window.liveBusMarkers).length > 0 && window.liveMap) {
        const group = new L.featureGroup(Object.values(window.liveBusMarkers));
        window.liveMap.fitBounds(group.getBounds().pad(0.1));
    }
    
    // Update status with bus count
    updateLiveMapStatus(`Live (${validBuses} buses)`, 'success');
}

function updateBusInfoCards(busData) {
    const busInfoContainer = $('#bus-info-cards');
    busInfoContainer.empty();
    
    let validBuses = 0;
    let movingBuses = 0;
    let stoppedBuses = 0;
    
    // Create bus cards
    Object.keys(busData).forEach(busId => {
        const bus = busData[busId];
        
        if (bus.loc_valid === '1' && bus.lat && bus.lng) {
            validBuses++;
            if (bus.speed > 0) {
                movingBuses++;
            } else {
                stoppedBuses++;
            }
            
            const busCard = `
                <div class="col-md-4 col-lg-3 mb-3">
                    <div class="card border-left-${bus.speed > 0 ? 'success' : 'secondary'} shadow h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-3">
                                    <div style="background: ${bus.speed > 0 ? '#28a745' : '#6c757d'}; color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-bus"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0 font-weight-bold">${bus.name}</h6>
                                    <span class="badge ${bus.speed > 0 ? 'bg-success' : 'bg-secondary'}">${bus.speed > 0 ? 'Moving' : 'Stopped'}</span>
                                </div>
                            </div>
                            <div class="small">
                                <div class="row">
                                    <div class="col-6"><strong>Speed:</strong></div>
                                    <div class="col-6">${bus.speed} km/h</div>
                                </div>
                                <div class="row">
                                    <div class="col-6"><strong>Direction:</strong></div>
                                    <div class="col-6">${bus.angle}°</div>
                                </div>
                                <div class="row">
                                    <div class="col-6"><strong>GPS:</strong></div>
                                    <div class="col-6">${bus.params?.gpslev || 'N/A'}</div>
                                </div>
                                <div class="row">
                                    <div class="col-6"><strong>Update:</strong></div>
                                    <div class="col-6">${bus.dt_tracker}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            busInfoContainer.append(busCard);
        }
    });
    
    // Add summary card
    const summaryCard = `
        <div class="col-md-4 col-lg-3 mb-3">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="text-center">
                        <h5 class="font-weight-bold text-primary">${validBuses}</h5>
                        <p class="mb-0">Total Buses</p>
                        <div class="mt-2">
                            <span class="badge bg-success me-1">${movingBuses} Moving</span>
                            <span class="badge bg-secondary">${stoppedBuses} Stopped</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    busInfoContainer.prepend(summaryCard);
}

function updateLiveMapStatus(status, type) {
    const statusElement = document.getElementById('live-map-status');
    if (statusElement) {
        statusElement.className = `badge bg-${type} me-2`;
        statusElement.innerHTML = `<i class="fas fa-circle"></i> ${status}`;
    }
    console.log('Status updated:', status, type);
}

function refreshLiveMap() {
    loadLiveBusData();
}

// Cleanup on page unload
$(window).on('beforeunload', function() {
    if (window.liveMapRefreshInterval) {
        clearInterval(window.liveMapRefreshInterval);
        window.liveMapRefreshInterval = null;
    }
    if (window.liveMap) {
        window.liveMap.remove();
        window.liveMap = null;
    }
});
</script>
<?= $this->endSection() ?>
