// Smart Transport System - Live Map and Tracking

// Global map variables
let liveMap = null;
let busMarker = null;
let routePolyline = null;
let stopMarkers = [];
let trackingInterval = null;
let currentRoute = null;
let currentBus = null;
let currentDriver = null;
let busPosition = { lat: 0, lng: 0 };
let currentStopIndex = 0;
let isTracking = false;
let trackingSpeed = 2000; // milliseconds between updates

// Initialize map when live-map section is loaded
function initializeLiveMap() {
    if (liveMap) return; // Already initialized
    
    console.log('Initializing live map...');
    
    // Default center (Gujrat, Pakistan)
    const defaultCenter = [32.1617, 74.1883];
    
    // Initialize Leaflet map
    liveMap = L.map('live-map').setView(defaultCenter, 13);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(liveMap);
    
    // Load routes into select dropdown
    loadRoutesForMap();
    
    console.log('Live map initialized successfully');
}

// Load routes into the map route selector
async function loadRoutesForMap() {
    const select = $('#map-route-select');
    select.find('option:not(:first)').remove();
    
    try {
        // Fetch routes from API
        const response = await fetch(`${API_CONFIG.baseUrl}api/routes`);
        if (response.ok) {
            const result = await response.json();
            const routes = result.status === 'success' && result.data ? result.data : [];
            
            routes.forEach(route => {
                if (route.status === 'active') {
                    select.append(`<option value="${route.id}">${route.code} - ${route.name || 'Unnamed'}</option>`);
                }
            });
        } else {
            // Fallback to local data
            const routes = window.dataManager.getData('routes');
            routes.forEach(route => {
                if (route.status === 'active') {
                    select.append(`<option value="${route.id}">${route.code} - ${route.name}</option>`);
                }
            });
        }
    } catch (error) {
        console.error('Error loading routes for map:', error);
        // Fallback to local data
        const routes = window.dataManager.getData('routes');
        routes.forEach(route => {
            if (route.status === 'active') {
                select.append(`<option value="${route.id}">${route.code} - ${route.name}</option>`);
            }
        });
    }
}

// Load selected route on map
async function loadRouteOnMap() {
    const routeId = $('#map-route-select').val();
    if (!routeId) {
        clearMap();
        $('#route-details-panel').hide();
        return;
    }
    
    showLoadingSpinner();
    
    try {
        // Fetch route from API with real database data
        const response = await fetch(`${API_CONFIG.baseUrl}api/routes/${routeId}`);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        
        const result = await response.json();
        if (result.status === 'success' && result.data) {
            currentRoute = result.data;
        } else {
            throw new Error(result.message || 'Route not found');
        }
        
        console.log('Loaded route from API for map:', currentRoute);
        
        // Fetch associated bus and driver from API
        try {
            const busesResponse = await fetch(`${API_CONFIG.baseUrl}api/vehicles`);
            if (busesResponse.ok) {
                const busesResult = await busesResponse.json();
                const buses = busesResult.status === 'success' && busesResult.data ? busesResult.data : [];
                currentBus = buses.find(b => b.assignedRoute === currentRoute.code || b.id === currentRoute.assignedBus);
            }
        } catch (e) {
            console.warn('Could not fetch buses:', e);
        }
        
        try {
            const driversResponse = await fetch(`${API_CONFIG.baseUrl}api/drivers`);
            if (driversResponse.ok) {
                const driversResult = await driversResponse.json();
                const drivers = driversResult.status === 'success' && driversResult.data ? driversResult.data : [];
                currentDriver = drivers.find(d => d.assignedRoute === currentRoute.code);
            }
        } catch (e) {
            console.warn('Could not fetch drivers:', e);
        }
        
        // Display route on map with REAL coordinates
        displayRouteOnMap();
        
        // Update route details panel
        updateRouteDetailsPanel();
        
        // Show route details panel
        $('#route-details-panel').show();
        
        // Reset tracking state
        resetTracking();
    } catch (error) {
        console.error('Error loading route for map:', error);
        showAlert('Failed to load route: ' + error.message, 'danger');
        // Fallback to local data
        currentRoute = window.dataManager.getById('routes', routeId);
        if (currentRoute) {
            displayRouteOnMap();
            updateRouteDetailsPanel();
            $('#route-details-panel').show();
        }
    } finally {
        hideLoadingSpinner();
    }
}

// Display route and stops on map with REAL database coordinates
function displayRouteOnMap() {
    if (!currentRoute || !liveMap) return;
    
    // Clear existing markers and polylines
    clearMapElements();
    
    // Add stop markers with REAL coordinates from database
    const routeCoords = [];
    if (currentRoute.stops && Array.isArray(currentRoute.stops)) {
        currentRoute.stops.forEach((stop, index) => {
            // Only add stops with valid coordinates from database
            if (stop.lat !== null && stop.lat !== undefined && 
                stop.lng !== null && stop.lng !== undefined &&
                !isNaN(parseFloat(stop.lat)) && !isNaN(parseFloat(stop.lng))) {
                
                const coord = [parseFloat(stop.lat), parseFloat(stop.lng)];
                routeCoords.push(coord);
        
                // Create stop marker with REAL coordinates
                const stopMarker = L.circleMarker(coord, {
                    radius: 8,
                    fillColor: '#28a745',
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(liveMap);
                
                // Add popup with stop info from database
                const stopName = stop.name || `Stop ${index + 1}`;
                stopMarker.bindPopup(`
                    <div class="text-center">
                        <h6>${escapeHtml(stopName)}</h6>
                        <p class="mb-1"><strong>Stop ${index + 1}</strong></p>
                        <small class="text-muted">Lat: ${stop.lat}, Lng: ${stop.lng}</small>
                    </div>
                `);
                
                stopMarkers.push(stopMarker);
            } else {
                console.warn(`Skipping stop ${index + 1} - invalid coordinates:`, stop);
            }
        });
    }
    
    // Create route polyline
    if (routeCoords.length > 1) {
        routePolyline = L.polyline(routeCoords, {
            color: '#007bff',
            weight: 4,
            opacity: 0.7,
            dashArray: '10, 5'
        }).addTo(liveMap);
        
        // Fit map to route bounds
        liveMap.fitBounds(routePolyline.getBounds(), { padding: [20, 20] });
    }
    
    // Initialize bus position at first stop
    if (currentRoute.stops.length > 0) {
        busPosition = {
            lat: currentRoute.stops[0].lat,
            lng: currentRoute.stops[0].lng
        };
        currentStopIndex = 0;
        
        // Create bus marker
        createBusMarker();
    }
}

// Create animated bus marker
function createBusMarker() {
    if (!liveMap) return;
    
    // Remove existing bus marker
    if (busMarker) {
        liveMap.removeLayer(busMarker);
    }
    
    // Create custom bus icon
    const busIcon = L.divIcon({
        className: 'bus-marker-icon',
        html: '<i class="fas fa-bus" style="color: white; font-size: 16px; line-height: 30px;"></i>',
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });
    
    // Create bus marker
    busMarker = L.marker([busPosition.lat, busPosition.lng], {
        icon: busIcon,
        zIndexOffset: 1000
    }).addTo(liveMap);
    
    // Add popup with bus info
    const busInfo = currentBus ? `
        <div class="text-center">
            <h6><i class="fas fa-bus"></i> ${currentBus.plateNumber}</h6>
            <p class="mb-1"><strong>${currentBus.model}</strong></p>
            <p class="mb-1">Capacity: ${currentBus.capacity} seats</p>
            <p class="mb-0">Status: <span class="badge bg-success">Active</span></p>
        </div>
    ` : '<div class="text-center"><h6>Bus Information</h6><p>No bus assigned</p></div>';
    
    busMarker.bindPopup(busInfo);
}

// Update route details panel
function updateRouteDetailsPanel() {
    if (!currentRoute) return;
    
    // Route details
    $('#route-code').text(currentRoute.code);
    $('#route-name').text(currentRoute.name);
    $('#route-stops-count').text(currentRoute.stops.length);
    $('#route-distance').text(currentRoute.distance);
    
    // Bus details
    if (currentBus) {
        $('#bus-plate').text(currentBus.plateNumber);
        $('#bus-model').text(currentBus.model);
        $('#bus-capacity').text(currentBus.capacity + ' seats');
        $('#bus-status').text(currentBus.status);
    } else {
        $('#bus-plate').text('Not assigned');
        $('#bus-model').text('-');
        $('#bus-capacity').text('-');
        $('#bus-status').text('-');
    }
    
    // Driver details
    if (currentDriver) {
        $('#driver-name').text(currentDriver.name);
        $('#driver-id').text(currentDriver.driverId);
        $('#driver-license').text(currentDriver.licenseNo);
        $('#driver-experience').text(currentDriver.experience);
    } else {
        $('#driver-name').text('Not assigned');
        $('#driver-id').text('-');
        $('#driver-license').text('-');
        $('#driver-experience').text('-');
    }
    
    // Fuel details
    if (currentBus) {
        const fuelEntries = window.dataManager.getData('fuel');
        const busFuelEntries = fuelEntries.filter(f => f.busId === currentBus.id);
        
        if (busFuelEntries.length > 0) {
            const latestFuel = busFuelEntries[busFuelEntries.length - 1];
            $('#fuel-efficiency').text(latestFuel.efficiency + ' km/L');
            $('#fuel-last-fill').text(new Date(latestFuel.date).toLocaleDateString());
            $('#fuel-cost-km').text('$' + (latestFuel.cost / latestFuel.quantity).toFixed(2));
            $('#fuel-type').text(latestFuel.fuelType);
        } else {
            $('#fuel-efficiency').text(currentBus.fuelEfficiency || '10 km/L');
            $('#fuel-last-fill').text('-');
            $('#fuel-cost-km').text('-');
            $('#fuel-type').text(currentBus.fuelType);
        }
    } else {
        $('#fuel-efficiency').text('-');
        $('#fuel-last-fill').text('-');
        $('#fuel-cost-km').text('-');
        $('#fuel-type').text('-');
    }
}

// Start bus tracking
function startTracking() {
    if (!currentRoute || !currentRoute.stops.length) {
        showAlert('Please select a route first!', 'warning');
        return;
    }
    
    isTracking = true;
    currentStopIndex = 0;
    
    // Update UI
    $('#start-tracking-btn').prop('disabled', true);
    $('#pause-tracking-btn').prop('disabled', false);
    $('#stop-tracking-btn').prop('disabled', false);
    $('#tracking-status').text('Running').removeClass('bg-secondary').addClass('bg-success');
    
    // Start tracking interval
    trackingInterval = setInterval(updateBusPosition, trackingSpeed);
    
    console.log('Bus tracking started');
    showAlert('Bus tracking started!', 'success');
}

// Pause bus tracking
function pauseTracking() {
    if (trackingInterval) {
        clearInterval(trackingInterval);
        trackingInterval = null;
    }
    
    isTracking = false;
    
    // Update UI
    $('#start-tracking-btn').prop('disabled', false);
    $('#pause-tracking-btn').prop('disabled', true);
    $('#tracking-status').text('Paused').removeClass('bg-success').addClass('bg-warning');
    
    console.log('Bus tracking paused');
    showAlert('Bus tracking paused!', 'info');
}

// Stop bus tracking
function stopTracking() {
    if (trackingInterval) {
        clearInterval(trackingInterval);
        trackingInterval = null;
    }
    
    isTracking = false;
    resetTracking();
    
    console.log('Bus tracking stopped');
    showAlert('Bus tracking stopped!', 'info');
}

// Reset tracking state
function resetTracking() {
    // Update UI
    $('#start-tracking-btn').prop('disabled', false);
    $('#pause-tracking-btn').prop('disabled', true);
    $('#stop-tracking-btn').prop('disabled', true);
    $('#tracking-status').text('Stopped').removeClass('bg-success bg-warning').addClass('bg-secondary');
    $('#current-speed').text('0 km/h');
    $('#current-stop').text('-');
    $('#next-stop').text('-');
    $('#eta').text('-');
    $('#route-progress').css('width', '0%');
    
    // Reset bus position to first stop
    if (currentRoute && currentRoute.stops.length > 0) {
        busPosition = {
            lat: currentRoute.stops[0].lat,
            lng: currentRoute.stops[0].lng
        };
        currentStopIndex = 0;
        
        if (busMarker) {
            busMarker.setLatLng([busPosition.lat, busPosition.lng]);
        }
    }
}

// Update bus position during tracking
function updateBusPosition() {
    if (!currentRoute || !currentRoute.stops.length || !isTracking) return;
    
    const stops = currentRoute.stops;
    const totalStops = stops.length;
    
    // Calculate progress
    const progress = (currentStopIndex / (totalStops - 1)) * 100;
    $('#route-progress').css('width', progress + '%');
    
    // Update current and next stop info
    $('#current-stop').text(stops[currentStopIndex].name);
    $('#next-stop').text(currentStopIndex < totalStops - 1 ? stops[currentStopIndex + 1].name : 'End of route');
    
    // Generate random speed between 20-60 km/h
    const speed = Math.floor(Math.random() * 40) + 20;
    $('#current-speed').text(speed + ' km/h');
    
    // Calculate ETA (random between 2-10 minutes)
    const eta = Math.floor(Math.random() * 8) + 2;
    $('#eta').text(eta + ' min');
    
    // Move bus towards next stop
    if (currentStopIndex < totalStops - 1) {
        const currentStop = stops[currentStopIndex];
        const nextStop = stops[currentStopIndex + 1];
        
        // Calculate movement step (small random movement towards next stop)
        const latDiff = nextStop.lat - currentStop.lat;
        const lngDiff = nextStop.lng - currentStop.lng;
        
        // Move 10% of the way to next stop each update
        const moveStep = 0.1;
        const newLat = busPosition.lat + (latDiff * moveStep);
        const newLng = busPosition.lng + (lngDiff * moveStep);
        
        // Add small random variation for realistic movement
        const randomLat = (Math.random() - 0.5) * 0.0001;
        const randomLng = (Math.random() - 0.5) * 0.0001;
        
        busPosition.lat = newLat + randomLat;
        busPosition.lng = newLng + randomLng;
        
        // Update bus marker position
        if (busMarker) {
            busMarker.setLatLng([busPosition.lat, busPosition.lng]);
        }
        
        // Check if bus reached next stop (within small threshold)
        const distance = Math.sqrt(
            Math.pow(busPosition.lat - nextStop.lat, 2) + 
            Math.pow(busPosition.lng - nextStop.lng, 2)
        );
        
        if (distance < 0.0005) { // Approximately 50 meters
            currentStopIndex++;
            busPosition = { lat: nextStop.lat, lng: nextStop.lng };
            
            // Show notification for reaching stop
            showAlert(`Bus reached: ${nextStop.name}`, 'info');
            
            // If reached final stop, stop tracking
            if (currentStopIndex >= totalStops - 1) {
                setTimeout(() => {
                    stopTracking();
                    showAlert('Bus completed the route!', 'success');
                }, 2000);
            }
        }
    }
}

// Clear map elements
function clearMapElements() {
    if (!liveMap) return;
    
    // Remove stop markers
    stopMarkers.forEach(marker => {
        liveMap.removeLayer(marker);
    });
    stopMarkers = [];
    
    // Remove route polyline
    if (routePolyline) {
        liveMap.removeLayer(routePolyline);
        routePolyline = null;
    }
    
    // Remove bus marker
    if (busMarker) {
        liveMap.removeLayer(busMarker);
        busMarker = null;
    }
}

// Clear entire map
function clearMap() {
    clearMapElements();
    currentRoute = null;
    currentBus = null;
    currentDriver = null;
    resetTracking();
}

// Route stops management functions
function addStop() {
    const container = $('#route-stops-container');
    const stopItem = `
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
    `;
    container.append(stopItem);
}

function removeStop(button) {
    $(button).closest('.route-stop-item').remove();
}

// Generate random coordinates near a base location
function generateRandomCoordinates(baseLat, baseLng, radiusKm = 5) {
    const radiusInDegrees = radiusKm / 111; // Rough conversion
    
    const randomLat = baseLat + (Math.random() - 0.5) * 2 * radiusInDegrees;
    const randomLng = baseLng + (Math.random() - 0.5) * 2 * radiusInDegrees;
    
    return {
        lat: parseFloat(randomLat.toFixed(6)),
        lng: parseFloat(randomLng.toFixed(6))
    };
}

// Initialize map when live-map section is shown
$(document).ready(function() {
    // Initialize map when live-map section is first shown
    $(document).on('click', '[data-section="live-map"]', function() {
        setTimeout(() => {
            if (!liveMap) {
                initializeLiveMap();
            }
        }, 100);
    });
});

// Export functions for global access
window.mapFunctions = {
    initializeLiveMap,
    loadRouteOnMap,
    startTracking,
    pauseTracking,
    stopTracking,
    addStop,
    removeStop,
    generateRandomCoordinates
};
