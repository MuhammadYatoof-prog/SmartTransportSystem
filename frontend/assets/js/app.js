// Smart Transport System - Main Application JavaScript

$(document).ready(function() {
    console.log('Smart Transport System Admin Panel Loaded');
    
    // Initialize the application
    initializeApp();
});

// Application initialization
function initializeApp() {
    setupNavigation();
    loadDashboard();
    setupEventListeners();
    setupModals();
    
    // Load initial data
    refreshAllData();
}

// Navigation setup
function setupNavigation() {
    $('.navbar-nav .nav-link[data-section]').on('click', function(e) {
        e.preventDefault();
        
        const section = $(this).data('section');
        showSection(section);
        
        // Update active nav item
        $('.navbar-nav .nav-link').removeClass('active');
        $(this).addClass('active');
    });
    
    // Quick action buttons
    $('.btn[data-section]').on('click', function() {
        const section = $(this).data('section');
        showSection(section);
        
        // Update nav
        $('.navbar-nav .nav-link').removeClass('active');
        $(`.navbar-nav .nav-link[data-section="${section}"]`).addClass('active');
    });
}

// Show specific section
function showSection(sectionName) {
    // Hide all sections
    $('.content-section').removeClass('active');
    
    // Show target section
    $(`#${sectionName}-section`).addClass('active');
    
    // Load section-specific data
    switch(sectionName) {
        case 'dashboard':
            loadDashboard();
            break;
        case 'routes':
            loadRoutes();
            break;
        case 'drivers':
            loadDrivers();
            break;
        case 'buses':
            loadBuses();
            break;
        case 'fuel':
            loadFuelData();
            break;
        case 'live-map':
            loadLiveMap();
            break;
    }
}

// Global variables for form state
let currentEditMode = 'create';
let currentEditId = null;

// Dashboard functions
async function loadDashboard() {
    showLoadingSpinner();
    
    try {
        // Try API first, fallback to local data
        let data;
        try {
            data = await window.apiHandler.getDashboardData();
        } catch (error) {
            // Use local data manager for stats
            const stats = window.dataManager.getDashboardStats();
            data = {
                stats: stats,
                activities: STATIC_DATA.dashboard.activities
            };
        }
        
        // Update stats cards
        $('#total-routes').text(data.stats.totalRoutes);
        $('#active-buses').text(data.stats.activeBuses);
        $('#available-drivers').text(data.stats.availableDrivers);
        $('#fuel-consumption').text(data.stats.fuelConsumption + 'L');
        
        // Update recent activities
        updateRecentActivities(data.activities);
        
    } catch (error) {
        console.error('Error loading dashboard:', error);
        showAlert('Error loading dashboard data', 'danger');
    } finally {
        hideLoadingSpinner();
    }
}

function updateRecentActivities(activities) {
    const container = $('#recent-activities');
    container.empty();
    
    activities.forEach(activity => {
        const activityHtml = `
            <div class="activity-item border-left-${activity.color}">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="${activity.icon} text-${activity.color}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="activity-description">${activity.description}</div>
                        <div class="activity-time">${activity.time}</div>
                    </div>
                </div>
            </div>
        `;
        container.append(activityHtml);
    });
}

// Routes functions
async function loadRoutes() {
    showLoadingSpinner();
    
    try {
        // Try API first, fallback to local data
        let routes;
        try {
            routes = await window.apiHandler.getRoutes();
        } catch (error) {
            routes = window.dataManager.getData('routes');
        }
        updateRoutesTable(routes);
    } catch (error) {
        console.error('Error loading routes:', error);
        showAlert('Error loading routes data', 'danger');
    } finally {
        hideLoadingSpinner();
    }
}

function updateRoutesTable(routes) {
    const tbody = $('#routes-tbody');
    tbody.empty();
    
    routes.forEach(route => {
        const statusBadge = getStatusBadge(route.status);
        const assignedBus = route.assignedBus || '<span class="text-muted">Not assigned</span>';
        const assignedDriver = route.assignedDriver || '<span class="text-muted">Not assigned</span>';
        
        // Handle both old and new stop formats
        let stopsDisplay = '';
        if (Array.isArray(route.stops)) {
            if (route.stops.length > 0) {
                if (typeof route.stops[0] === 'string') {
                    // Old format: array of strings
                    stopsDisplay = `
                        <span class="badge bg-info">${route.stops.length} stops</span>
                        <small class="d-block text-muted">${route.stops.slice(0, 2).join(', ')}...</small>
                    `;
                } else {
                    // New format: array of objects with name, lat, lng
                    const stopNames = route.stops.map(stop => stop.name);
                    stopsDisplay = `
                        <span class="badge bg-info">${route.stops.length} stops</span>
                        <small class="d-block text-muted">${stopNames.slice(0, 2).join(', ')}...</small>
                    `;
                }
            }
        }
        
        const row = `
            <tr data-id="${route.id}">
                <td><strong>${route.code}</strong></td>
                <td>${route.name}</td>
                <td>${stopsDisplay}</td>
                <td>${assignedBus}</td>
                <td>${assignedDriver}</td>
                <td>${statusBadge}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editRoute(${route.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-info" onclick="viewRoute(${route.id})" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteRoute(${route.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

// Drivers functions
async function loadDrivers() {
    showLoadingSpinner();
    
    try {
        // Try API first, fallback to local data
        let drivers;
        try {
            drivers = await window.apiHandler.getDrivers();
        } catch (error) {
            drivers = window.dataManager.getData('drivers');
        }
        updateDriversTable(drivers);
    } catch (error) {
        console.error('Error loading drivers:', error);
        showAlert('Error loading drivers data', 'danger');
    } finally {
        hideLoadingSpinner();
    }
}

function updateDriversTable(drivers) {
    const tbody = $('#drivers-tbody');
    tbody.empty();
    
    drivers.forEach(driver => {
        const statusBadge = getStatusBadge(driver.status);
        const licenseExpiry = new Date(driver.licenseExpiry);
        const isExpiringSoon = (licenseExpiry - new Date()) < (30 * 24 * 60 * 60 * 1000);
        const expiryClass = isExpiringSoon ? 'text-danger' : '';
        
        const row = `
            <tr data-id="${driver.id}">
                <td><strong>${driver.driverId}</strong></td>
                <td>
                    ${driver.name}
                    <small class="d-block text-muted">${driver.experience}</small>
                </td>
                <td>${driver.licenseNo}</td>
                <td class="${expiryClass}">
                    ${driver.licenseExpiry}
                    ${isExpiringSoon ? '<i class="fas fa-exclamation-triangle text-warning" title="Expires soon"></i>' : ''}
                </td>
                <td>
                    <div>${driver.phone}</div>
                    <small class="text-muted">${driver.email}</small>
                </td>
                <td>${statusBadge}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editDriver(${driver.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-info" onclick="viewDriver(${driver.id})" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteDriver(${driver.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

// Buses functions
async function loadBuses() {
    showLoadingSpinner();
    
    try {
        // Try API first, fallback to local data
        let buses;
        try {
            buses = await window.apiHandler.getBuses();
        } catch (error) {
            buses = window.dataManager.getData('buses');
        }
        updateBusesTable(buses);
        updateFuelFilterOptions(buses);
    } catch (error) {
        console.error('Error loading buses:', error);
        showAlert('Error loading buses data', 'danger');
    } finally {
        hideLoadingSpinner();
    }
}

function updateBusesTable(buses) {
    const tbody = $('#buses-tbody');
    tbody.empty();
    
    buses.forEach(bus => {
        const statusBadge = getStatusBadge(bus.status);
        const assignedRoute = bus.assignedRoute || '<span class="text-muted">Not assigned</span>';
        const maintenanceDate = new Date(bus.lastMaintenance).toLocaleDateString();
        
        const row = `
            <tr data-id="${bus.id}">
                <td><strong>${bus.plateNumber}</strong></td>
                <td>
                    ${bus.model} (${bus.year})
                    <small class="d-block text-muted">${bus.fuelType}</small>
                </td>
                <td>
                    <span class="badge bg-secondary">${bus.capacity} seats</span>
                </td>
                <td>${statusBadge}</td>
                <td>
                    ${maintenanceDate}
                    <small class="d-block text-muted">${bus.condition}</small>
                </td>
                <td>${assignedRoute}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editBus(${bus.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-info" onclick="viewBus(${bus.id})" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-outline-warning" onclick="scheduleMaintenance(${bus.id})" title="Maintenance">
                            <i class="fas fa-wrench"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteBus(${bus.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

// Fuel functions
async function loadFuelData() {
    showLoadingSpinner();
    
    try {
        // Try API first, fallback to local data
        let fuelEntries, fuelStats;
        try {
            [fuelEntries, fuelStats] = await Promise.all([
                window.apiHandler.getFuelData(),
                window.apiHandler.getFuelStats()
            ]);
        } catch (error) {
            fuelEntries = window.dataManager.getData('fuel');
            fuelStats = STATIC_DATA.fuelStats;
        }
        
        updateFuelTable(fuelEntries);
        updateFuelStats(fuelStats);
    } catch (error) {
        console.error('Error loading fuel data:', error);
        showAlert('Error loading fuel data', 'danger');
    } finally {
        hideLoadingSpinner();
    }
}

// Live Map functions
async function loadLiveMap() {
    console.log('Loading live map section...');
    
    // Initialize map if not already done
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.initializeLiveMap();
    } else {
        console.warn('Map functions not loaded yet');
        setTimeout(() => {
            if (typeof window.mapFunctions !== 'undefined') {
                window.mapFunctions.initializeLiveMap();
            }
        }, 1000);
    }
}

function updateFuelTable(fuelEntries) {
    const tbody = $('#fuel-tbody');
    tbody.empty();
    
    fuelEntries.forEach(entry => {
        const date = new Date(entry.date).toLocaleDateString();
        const efficiency = entry.efficiency ? `${entry.efficiency} km/L` : 'N/A';
        const cost = `$${parseFloat(entry.cost).toFixed(2)}`;
        
        const row = `
            <tr data-id="${entry.id}" data-bus-id="${entry.busId}">
                <td>${date}</td>
                <td>
                    <strong>${entry.busPlate}</strong>
                    <small class="d-block text-muted">${entry.fuelType}</small>
                </td>
                <td>${entry.quantity}L</td>
                <td>${cost}</td>
                <td>${entry.odometer.toLocaleString()} km</td>
                <td>
                    <span class="badge ${getEfficiencyBadgeClass(entry.efficiency)}">${efficiency}</span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editFuelEntry(${entry.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="deleteFuelEntry(${entry.id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

function updateFuelStats(stats) {
    $('#total-fuel-cost').text(`$${stats.totalCost.toFixed(2)}`);
    $('#avg-consumption').text(`${stats.avgConsumption} L/km`);
    $('#month-consumption').text(`${stats.monthConsumption}L`);
    $('#fuel-alerts').text(stats.alerts);
}

function updateFuelFilterOptions(buses) {
    const select = $('#fuel-filter');
    select.find('option:not(:first)').remove();
    
    buses.forEach(bus => {
        select.append(`<option value="${bus.id}">${bus.plateNumber}</option>`);
    });
    
    // Also update fuel modal bus options
    const fuelBusSelect = $('#fuelForm select[name="bus_id"]');
    fuelBusSelect.find('option:not(:first)').remove();
    
    buses.filter(bus => bus.status === 'active').forEach(bus => {
        fuelBusSelect.append(`<option value="${bus.id}">${bus.plateNumber} - ${bus.model}</option>`);
    });
}

// Utility functions
function getStatusBadge(status) {
    const badges = {
        'active': '<span class="badge bg-success">Active</span>',
        'inactive': '<span class="badge bg-secondary">Inactive</span>',
        'maintenance': '<span class="badge bg-warning">Maintenance</span>',
        'available': '<span class="badge bg-success">Available</span>',
        'unavailable': '<span class="badge bg-danger">Unavailable</span>',
        'expired': '<span class="badge bg-danger">Expired</span>'
    };
    return badges[status] || `<span class="badge bg-secondary">${status}</span>`;
}

function getEfficiencyBadgeClass(efficiency) {
    if (efficiency > 12) return 'bg-success';
    if (efficiency > 8) return 'bg-warning';
    return 'bg-danger';
}

// Modal and form functions
function setupModals() {
    // Set current date for fuel form
    $('#fuelForm input[name="date"]').val(new Date().toISOString().split('T')[0]);
    
    // Reset form mode when modals are closed
    $('#routeModal').on('hidden.bs.modal', function() {
        resetFormMode();
        $('#routeForm')[0].reset();
        $('#routeModal .modal-title').text('Add/Edit Route');
    });
    
    $('#driverModal').on('hidden.bs.modal', function() {
        resetFormMode();
        $('#driverForm')[0].reset();
        $('#driverModal .modal-title').text('Add/Edit Driver');
    });
    
    $('#busModal').on('hidden.bs.modal', function() {
        resetFormMode();
        $('#busForm')[0].reset();
        $('#busModal .modal-title').text('Add/Edit Bus');
    });
    
    $('#fuelModal').on('hidden.bs.modal', function() {
        resetFormMode();
        $('#fuelForm')[0].reset();
        $('#fuelModal .modal-title').text('Add Fuel Entry');
        // Reset date to today
        $('#fuelForm input[name="date"]').val(new Date().toISOString().split('T')[0]);
    });
}

// Reset form mode to create
function resetFormMode() {
    currentEditMode = 'create';
    currentEditId = null;
}

function setupEventListeners() {
    // Search functionality
    $('#route-search').on('input', function() {
        filterTable('routes-table', $(this).val());
    });
    
    $('#driver-search').on('input', function() {
        filterTable('drivers-table', $(this).val());
    });
    
    $('#bus-search').on('input', function() {
        filterTable('buses-table', $(this).val());
    });
    
    // Fuel filter
    $('#fuel-filter').on('change', function() {
        const busId = $(this).val();
        filterFuelTable(busId);
    });
}

function filterTable(tableId, searchTerm) {
    const table = $(`#${tableId} tbody tr`);
    
    if (!searchTerm) {
        table.show();
        return;
    }
    
    table.each(function() {
        const text = $(this).text().toLowerCase();
        if (text.includes(searchTerm.toLowerCase())) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
}

function filterFuelTable(busId) {
    const rows = $('#fuel-table tbody tr');
    
    if (!busId) {
        rows.show();
        return;
    }
    
    rows.each(function() {
        const rowBusId = $(this).data('bus-id');
        if (rowBusId == busId) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
}

// CRUD Operations
function saveRoute() {
    const formData = new FormData($('#routeForm')[0]);
    const routeData = Object.fromEntries(formData.entries());
    
    // Process stops array from the new format
    const stopNames = $('input[name="stop_name[]"]').map(function() { return $(this).val(); }).get();
    const stopLats = $('input[name="stop_lat[]"]').map(function() { return parseFloat($(this).val()); }).get();
    const stopLngs = $('input[name="stop_lng[]"]').map(function() { return parseFloat($(this).val()); }).get();
    
    // Create stops array with coordinates
    routeData.stops = [];
    for (let i = 0; i < stopNames.length; i++) {
        if (stopNames[i] && !isNaN(stopLats[i]) && !isNaN(stopLngs[i])) {
            routeData.stops.push({
                name: stopNames[i].trim(),
                lat: stopLats[i],
                lng: stopLngs[i]
            });
        }
    }
    
    console.log('Saving route:', routeData);
    
    try {
        let result;
        if (currentEditMode === 'edit' && currentEditId) {
            // Update existing route - map form fields to data structure
            const updatedRoute = {
                code: routeData.route_code,
                name: routeData.route_name,
                description: routeData.description || '',
                stops: routeData.stops || [],
                startTime: routeData.start_time || '07:00',
                endTime: routeData.end_time || '19:00'
            };
            result = window.dataManager.update('routes', currentEditId, updatedRoute);
            showAlert('Route updated successfully!', 'success');
        } else {
            // Create new route
            // Generate route code if not provided
            if (!routeData.route_code) {
                const routes = window.dataManager.getData('routes');
                const maxCode = Math.max(0, ...routes.map(r => {
                    const match = r.code?.match(/R-(\d+)/);
                    return match ? parseInt(match[1]) : 0;
                }));
                routeData.route_code = `R-${String(maxCode + 1).padStart(3, '0')}`;
            }
            
            // Set default values
            routeData.status = 'active';
            routeData.assignedBus = null;
            routeData.assignedDriver = null;
            routeData.frequency = '30 minutes';
            routeData.distance = '0 km';
            
            // Map form fields to data structure
            const newRoute = {
                code: routeData.route_code,
                name: routeData.route_name,
                description: routeData.description || '',
                stops: routeData.stops || [],
                startTime: routeData.start_time || '07:00',
                endTime: routeData.end_time || '19:00',
                status: routeData.status,
                assignedBus: routeData.assignedBus,
                assignedDriver: routeData.assignedDriver,
                frequency: routeData.frequency,
                distance: routeData.distance
            };
            
            result = window.dataManager.add('routes', newRoute);
            showAlert('Route created successfully!', 'success');
        }
        
        // Reset form and close modal
        $('#routeModal').modal('hide');
        $('#routeForm')[0].reset();
        resetFormMode();
        loadRoutes();
        loadDashboard(); // Update dashboard stats
        
    } catch (error) {
        console.error('Error saving route:', error);
        showAlert('Error saving route. Please try again.', 'danger');
    }
}

function saveDriver() {
    const formData = new FormData($('#driverForm')[0]);
    const driverData = Object.fromEntries(formData.entries());
    
    console.log('Saving driver:', driverData);
    
    try {
        let result;
        if (currentEditMode === 'edit' && currentEditId) {
            // Update existing driver - map form fields to data structure
            const updatedDriver = {
                name: driverData.name,
                cnic: driverData.cnic,
                licenseNo: driverData.license_no,
                licenseExpiry: driverData.license_expiry,
                phone: driverData.phone,
                email: driverData.email || '',
                address: driverData.address || ''
            };
            result = window.dataManager.update('drivers', currentEditId, updatedDriver);
            showAlert('Driver updated successfully!', 'success');
        } else {
            // Create new driver
            // Generate driver ID if not provided
            const drivers = window.dataManager.getData('drivers');
            const maxId = Math.max(0, ...drivers.map(d => {
                const match = d.driverId?.match(/D-(\d+)/);
                return match ? parseInt(match[1]) : 0;
            }));
            
            // Map form fields to data structure
            const newDriver = {
                driverId: `D-${String(maxId + 1).padStart(3, '0')}`,
                name: driverData.name,
                cnic: driverData.cnic,
                licenseNo: driverData.license_no,
                licenseExpiry: driverData.license_expiry,
                phone: driverData.phone,
                email: driverData.email || '',
                address: driverData.address || '',
                status: 'available',
                assignedBus: null,
                assignedRoute: null,
                experience: '0 years',
                rating: 4.0,
                totalTrips: 0
            };
            
            result = window.dataManager.add('drivers', newDriver);
            showAlert('Driver created successfully!', 'success');
        }
        
        // Reset form and close modal
        $('#driverModal').modal('hide');
        $('#driverForm')[0].reset();
        resetFormMode();
        loadDrivers();
        loadDashboard(); // Update dashboard stats
        
    } catch (error) {
        console.error('Error saving driver:', error);
        showAlert('Error saving driver. Please try again.', 'danger');
    }
}

function saveBus() {
    const formData = new FormData($('#busForm')[0]);
    const busData = Object.fromEntries(formData.entries());
    
    console.log('Saving bus:', busData);
    
    try {
        let result;
        if (currentEditMode === 'edit' && currentEditId) {
            // Update existing bus - map form fields to data structure
            const updatedBus = {
                plateNumber: busData.plate_number,
                model: busData.model,
                capacity: parseInt(busData.capacity),
                year: parseInt(busData.year),
                status: busData.status,
                fuelType: busData.fuel_type
            };
            result = window.dataManager.update('buses', currentEditId, updatedBus);
            showAlert('Bus updated successfully!', 'success');
        } else {
            // Create new bus
            // Map form fields to data structure
            const newBus = {
                plateNumber: busData.plate_number,
                model: busData.model,
                capacity: parseInt(busData.capacity),
                year: parseInt(busData.year),
                status: busData.status,
                fuelType: busData.fuel_type,
                assignedRoute: null,
                assignedDriver: null,
                lastMaintenance: new Date().toISOString().split('T')[0],
                nextMaintenance: new Date(Date.now() + 60 * 24 * 60 * 60 * 1000).toISOString().split('T')[0], // 60 days from now
                mileage: 0,
                fuelEfficiency: '10 km/L',
                condition: 'excellent'
            };
            
            result = window.dataManager.add('buses', newBus);
            showAlert('Bus created successfully!', 'success');
        }
        
        // Reset form and close modal
        $('#busModal').modal('hide');
        $('#busForm')[0].reset();
        resetFormMode();
        loadBuses();
        loadDashboard(); // Update dashboard stats
        
    } catch (error) {
        console.error('Error saving bus:', error);
        showAlert('Error saving bus. Please try again.', 'danger');
    }
}

function saveFuelEntry() {
    const formData = new FormData($('#fuelForm')[0]);
    const fuelData = Object.fromEntries(formData.entries());
    
    console.log('Saving fuel entry:', fuelData);
    
    try {
        let result;
        if (currentEditMode === 'edit' && currentEditId) {
            // Update existing fuel entry - map form fields to data structure
            const buses = window.dataManager.getData('buses');
            const selectedBus = buses.find(b => b.id == fuelData.bus_id);
            
            const updatedFuelEntry = {
                date: fuelData.date,
                busId: parseInt(fuelData.bus_id),
                busPlate: selectedBus ? selectedBus.plateNumber : 'Unknown',
                quantity: parseFloat(fuelData.quantity),
                cost: parseFloat(fuelData.cost),
                odometer: parseInt(fuelData.odometer) || 0,
                fuelType: selectedBus ? selectedBus.fuelType : 'diesel'
            };
            result = window.dataManager.update('fuel', currentEditId, updatedFuelEntry);
            showAlert('Fuel entry updated successfully!', 'success');
        } else {
            // Create new fuel entry
            const buses = window.dataManager.getData('buses');
            const selectedBus = buses.find(b => b.id == fuelData.bus_id);
            
            // Map form fields to data structure
            const newFuelEntry = {
                date: fuelData.date,
                busId: parseInt(fuelData.bus_id),
                busPlate: selectedBus ? selectedBus.plateNumber : 'Unknown',
                quantity: parseFloat(fuelData.quantity),
                cost: parseFloat(fuelData.cost),
                odometer: parseInt(fuelData.odometer) || 0,
                efficiency: selectedBus ? parseFloat(selectedBus.fuelEfficiency) || 10 : 10,
                fuelType: selectedBus ? selectedBus.fuelType : 'diesel',
                station: 'Main Station',
                attendant: 'System Admin'
            };
            
            result = window.dataManager.add('fuel', newFuelEntry);
            showAlert('Fuel entry created successfully!', 'success');
        }
        
        // Reset form and close modal
        $('#fuelModal').modal('hide');
        $('#fuelForm')[0].reset();
        resetFormMode();
        // Reset date to today
        $('#fuelForm input[name="date"]').val(new Date().toISOString().split('T')[0]);
        loadFuelData();
        loadDashboard(); // Update dashboard stats
        
    } catch (error) {
        console.error('Error saving fuel entry:', error);
        showAlert('Error saving fuel entry. Please try again.', 'danger');
    }
}

// Edit functions
function editRoute(id) {
    console.log('Editing route with ID:', id);
    
    const route = window.dataManager.getById('routes', id);
    console.log('Found route data:', route);
    
    if (!route) {
        showAlert('Route not found!', 'danger');
        return;
    }
    
    // Set edit mode
    currentEditMode = 'edit';
    currentEditId = id;
    console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);
    
    // Populate form
    $('#routeForm input[name="route_code"]').val(route.code || '');
    $('#routeForm input[name="route_name"]').val(route.name || '');
    $('#routeForm textarea[name="description"]').val(route.description || '');
    $('#routeForm input[name="start_time"]').val(route.startTime || '');
    $('#routeForm input[name="end_time"]').val(route.endTime || '');
    
    // Populate stops with new format
    const stopsContainer = $('#route-stops-container');
    stopsContainer.empty();
    
    if (route.stops && route.stops.length > 0) {
        route.stops.forEach((stop, index) => {
            let stopName = '', stopLat = '', stopLng = '';
            
            if (typeof stop === 'string') {
                // Old format: just stop name
                stopName = stop;
                // Generate random coordinates near Gujrat
                const coords = window.mapFunctions ? 
                    window.mapFunctions.generateRandomCoordinates(32.1617, 74.1883) :
                    { lat: 32.1617 + (Math.random() - 0.5) * 0.01, lng: 74.1883 + (Math.random() - 0.5) * 0.01 };
                stopLat = coords.lat;
                stopLng = coords.lng;
            } else {
                // New format: object with name, lat, lng
                stopName = stop.name || '';
                stopLat = stop.lat || '';
                stopLng = stop.lng || '';
            }
            
            const stopItem = `
                <div class="route-stop-item mb-2">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Stop Name" name="stop_name[]" value="${stopName}">
                        </div>
                        <div class="col-md-3">
                            <input type="number" step="0.000001" class="form-control" placeholder="Latitude" name="stop_lat[]" value="${stopLat}">
                        </div>
                        <div class="col-md-3">
                            <input type="number" step="0.000001" class="form-control" placeholder="Longitude" name="stop_lng[]" value="${stopLng}">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeStop(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            stopsContainer.append(stopItem);
        });
    } else {
        // Add one empty stop if no stops exist
        addStop();
    }
    
    console.log('Form populated with route data');
    
    // Update modal title
    $('#routeModal .modal-title').text('Edit Route');
    
    $('#routeModal').modal('show');
}

function editDriver(id) {
    console.log('Editing driver with ID:', id);
    
    const driver = window.dataManager.getById('drivers', id);
    console.log('Found driver data:', driver);
    
    if (!driver) {
        showAlert('Driver not found!', 'danger');
        return;
    }
    
    // Set edit mode
    currentEditMode = 'edit';
    currentEditId = id;
    console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);
    
    // Populate form
    $('#driverForm input[name="name"]').val(driver.name || '');
    $('#driverForm input[name="cnic"]').val(driver.cnic || '');
    $('#driverForm input[name="license_no"]').val(driver.licenseNo || '');
    $('#driverForm input[name="license_expiry"]').val(driver.licenseExpiry || '');
    $('#driverForm input[name="phone"]').val(driver.phone || '');
    $('#driverForm input[name="email"]').val(driver.email || '');
    $('#driverForm textarea[name="address"]').val(driver.address || '');
    
    console.log('Form populated with driver data');
    
    // Update modal title
    $('#driverModal .modal-title').text('Edit Driver');
    
    $('#driverModal').modal('show');
}

function editBus(id) {
    console.log('Editing bus with ID:', id);
    
    const bus = window.dataManager.getById('buses', id);
    console.log('Found bus data:', bus);
    
    if (!bus) {
        showAlert('Bus not found!', 'danger');
        return;
    }
    
    // Set edit mode
    currentEditMode = 'edit';
    currentEditId = id;
    console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);
    
    // Populate form
    $('#busForm input[name="plate_number"]').val(bus.plateNumber || '');
    $('#busForm input[name="model"]').val(bus.model || '');
    $('#busForm input[name="capacity"]').val(bus.capacity || '');
    $('#busForm input[name="year"]').val(bus.year || '');
    $('#busForm select[name="status"]').val(bus.status || 'active');
    $('#busForm select[name="fuel_type"]').val(bus.fuelType || 'diesel');
    
    console.log('Form populated with bus data');
    
    // Update modal title
    $('#busModal .modal-title').text('Edit Bus');
    
    $('#busModal').modal('show');
}

function editFuelEntry(id) {
    console.log('Editing fuel entry with ID:', id);
    
    const fuelEntry = window.dataManager.getById('fuel', id);
    console.log('Found fuel entry data:', fuelEntry);
    
    if (!fuelEntry) {
        showAlert('Fuel entry not found!', 'danger');
        return;
    }
    
    // Set edit mode
    currentEditMode = 'edit';
    currentEditId = id;
    console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);
    
    // Populate form
    $('#fuelForm select[name="bus_id"]').val(fuelEntry.busId || '');
    $('#fuelForm input[name="date"]').val(fuelEntry.date || '');
    $('#fuelForm input[name="quantity"]').val(fuelEntry.quantity || '');
    $('#fuelForm input[name="cost"]').val(fuelEntry.cost || '');
    $('#fuelForm input[name="odometer"]').val(fuelEntry.odometer || '');
    
    console.log('Form populated with fuel entry data');
    
    // Update modal title
    $('#fuelModal .modal-title').text('Edit Fuel Entry');
    
    $('#fuelModal').modal('show');
}

// View functions
function viewRoute(id) {
    console.log('Viewing route with ID:', id);
    
    const route = window.dataManager.getById('routes', id);
    if (!route) {
        showAlert('Route not found!', 'danger');
        return;
    }
    
    // Get associated bus and driver data
    const buses = window.dataManager.getData('buses');
    const drivers = window.dataManager.getData('drivers');
    const fuelEntries = window.dataManager.getData('fuel');
    
    const assignedBus = buses.find(b => b.assignedRoute === route.code);
    const assignedDriver = drivers.find(d => d.assignedRoute === route.code);
    
    // Populate route information
    populateRouteViewModal(route, assignedBus, assignedDriver, fuelEntries);
    
    // Show the modal
    $('#routeViewModal').modal('show');
    
    // Initialize map after modal is shown
    $('#routeViewModal').on('shown.bs.modal', function() {
        initializeRouteViewMap(route, assignedBus);
    });
}

function viewDriver(id) {
    console.log('Viewing driver:', id);
    showAlert('Driver profile view - Feature coming soon!', 'info');
}

function viewBus(id) {
    console.log('Viewing bus:', id);
    showAlert('Bus details view - Feature coming soon!', 'info');
}

// Delete functions
function deleteRoute(id) {
    if (confirm('Are you sure you want to delete this route?')) {
        const deleted = window.dataManager.delete('routes', id);
        if (deleted) {
            showAlert('Route deleted successfully!', 'success');
            loadRoutes();
            loadDashboard(); // Update dashboard stats
        } else {
            showAlert('Error deleting route!', 'danger');
        }
    }
}

function deleteDriver(id) {
    if (confirm('Are you sure you want to delete this driver?')) {
        const deleted = window.dataManager.delete('drivers', id);
        if (deleted) {
            showAlert('Driver deleted successfully!', 'success');
            loadDrivers();
            loadDashboard(); // Update dashboard stats
        } else {
            showAlert('Error deleting driver!', 'danger');
        }
    }
}

function deleteBus(id) {
    if (confirm('Are you sure you want to delete this bus?')) {
        const deleted = window.dataManager.delete('buses', id);
        if (deleted) {
            showAlert('Bus deleted successfully!', 'success');
            loadBuses();
            loadDashboard(); // Update dashboard stats
        } else {
            showAlert('Error deleting bus!', 'danger');
        }
    }
}

function deleteFuelEntry(id) {
    if (confirm('Are you sure you want to delete this fuel entry?')) {
        const deleted = window.dataManager.delete('fuel', id);
        if (deleted) {
            showAlert('Fuel entry deleted successfully!', 'success');
            loadFuelData();
            loadDashboard(); // Update dashboard stats
        } else {
            showAlert('Error deleting fuel entry!', 'danger');
        }
    }
}

// Special functions
function scheduleMaintenance(id) {
    console.log('Scheduling maintenance for bus:', id);
    showAlert('Maintenance scheduled - Feature coming soon!', 'info');
}

// Utility functions
function showAlert(message, type = 'info') {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Remove existing alerts
    $('.alert').remove();
    
    // Add new alert at the top of main content
    $('.main-content').prepend(alertHtml);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        $('.alert').fadeOut();
    }, 5000);
}

function showLoadingSpinner() {
    if ($('.spinner-overlay').length === 0) {
        $('body').append(`
            <div class="spinner-overlay">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `);
    }
}

function hideLoadingSpinner() {
    $('.spinner-overlay').remove();
}

function refreshAllData() {
    console.log('Refreshing all data...');
    
    // Clear API cache
    window.apiHandler.clearCache();
    
    // Reload current section
    const activeSection = $('.content-section.active').attr('id').replace('-section', '');
    showSection(activeSection);
}

// Test function for debugging edit functionality
function testEditFunctionality() {
    console.log('🧪 Testing Edit Functionality...');
    
    // Test if data manager is available
    if (!window.dataManager) {
        showAlert('❌ Data Manager not found!', 'danger');
        return;
    }
    
    // Get first route and test edit
    const routes = window.dataManager.getData('routes');
    if (routes.length > 0) {
        const firstRoute = routes[0];
        console.log('Testing edit for route:', firstRoute);
        showAlert(`✅ Testing edit for route: ${firstRoute.name}`, 'info');
        
        // Call edit function
        editRoute(firstRoute.id);
    } else {
        showAlert('❌ No routes found for testing!', 'danger');
    }
}

// Global functions for route stops management
function addStop() {
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.addStop();
    } else {
        // Fallback implementation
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
}

function removeStop(button) {
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.removeStop(button);
    } else {
        // Fallback implementation
        $(button).closest('.route-stop-item').remove();
    }
}

// Map control functions
function loadRouteOnMap() {
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.loadRouteOnMap();
    }
}

function startTracking() {
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.startTracking();
    }
}

function pauseTracking() {
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.pauseTracking();
    }
}

function stopTracking() {
    if (typeof window.mapFunctions !== 'undefined') {
        window.mapFunctions.stopTracking();
    }
}

// Route View Modal Functions
function populateRouteViewModal(route, assignedBus, assignedDriver, fuelEntries) {
    // Route Information
    $('#view-route-code').text(route.code || '-');
    $('#view-route-name').text(route.name || '-');
    $('#view-route-description').text(route.description || 'No description available');
    $('#view-route-stops-count').text(route.stops ? route.stops.length : 0);
    $('#view-route-distance').text(route.distance || 'Not calculated');
    $('#view-route-schedule').text(`${route.startTime || '00:00'} - ${route.endTime || '23:59'}`);
    
    // Bus Information
    if (assignedBus) {
        $('#view-bus-plate').text(assignedBus.plateNumber);
        $('#view-bus-model').text(assignedBus.model);
        $('#view-bus-year').text(assignedBus.year);
        $('#view-bus-capacity').text(assignedBus.capacity + ' seats');
        $('#view-bus-status').html(getStatusBadge(assignedBus.status));
        $('#view-bus-fuel-type').text(assignedBus.fuelType);
    } else {
        $('#view-bus-plate').text('Not assigned');
        $('#view-bus-model').text('-');
        $('#view-bus-year').text('-');
        $('#view-bus-capacity').text('-');
        $('#view-bus-status').text('-');
        $('#view-bus-fuel-type').text('-');
    }
    
    // Driver Information
    if (assignedDriver) {
        $('#view-driver-name').text(assignedDriver.name);
        $('#view-driver-id').text(assignedDriver.driverId);
        $('#view-driver-license').text(assignedDriver.licenseNo);
        $('#view-driver-phone').text(assignedDriver.phone);
        $('#view-driver-experience').text(assignedDriver.experience || '0 years');
        $('#view-driver-rating').text(assignedDriver.rating ? assignedDriver.rating + '/5' : 'Not rated');
    } else {
        $('#view-driver-name').text('Not assigned');
        $('#view-driver-id').text('-');
        $('#view-driver-license').text('-');
        $('#view-driver-phone').text('-');
        $('#view-driver-experience').text('-');
        $('#view-driver-rating').text('-');
    }
    
    // Fuel Information
    if (assignedBus) {
        const busFuelEntries = fuelEntries.filter(f => f.busId === assignedBus.id);
        
        if (busFuelEntries.length > 0) {
            const latestFuel = busFuelEntries[busFuelEntries.length - 1];
            const totalCost = busFuelEntries.reduce((sum, f) => sum + parseFloat(f.cost || 0), 0);
            const totalQuantity = busFuelEntries.reduce((sum, f) => sum + parseFloat(f.quantity || 0), 0);
            const avgCostPerLiter = totalQuantity > 0 ? (totalCost / totalQuantity) : 0;
            
            // Calculate monthly usage (last 30 days)
            const thirtyDaysAgo = new Date();
            thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
            const monthlyEntries = busFuelEntries.filter(f => new Date(f.date) >= thirtyDaysAgo);
            const monthlyUsage = monthlyEntries.reduce((sum, f) => sum + parseFloat(f.quantity || 0), 0);
            
            $('#view-fuel-efficiency').text(latestFuel.efficiency ? latestFuel.efficiency + ' km/L' : assignedBus.fuelEfficiency || '10 km/L');
            $('#view-fuel-last-fill').text(new Date(latestFuel.date).toLocaleDateString());
            $('#view-fuel-total-cost').text('$' + totalCost.toFixed(2));
            $('#view-fuel-avg-cost').text('$' + avgCostPerLiter.toFixed(2));
            $('#view-fuel-monthly').text(monthlyUsage.toFixed(1) + 'L');
        } else {
            $('#view-fuel-efficiency').text(assignedBus.fuelEfficiency || '10 km/L');
            $('#view-fuel-last-fill').text('No records');
            $('#view-fuel-total-cost').text('$0.00');
            $('#view-fuel-avg-cost').text('$0.00');
            $('#view-fuel-monthly').text('0L');
        }
    } else {
        $('#view-fuel-efficiency').text('-');
        $('#view-fuel-last-fill').text('-');
        $('#view-fuel-total-cost').text('-');
        $('#view-fuel-avg-cost').text('-');
        $('#view-fuel-monthly').text('-');
    }
    
    // Populate route stops list
    populateRouteStopsList(route.stops);
}

function populateRouteStopsList(stops) {
    const container = $('#view-route-stops-list');
    container.empty();
    
    if (!stops || stops.length === 0) {
        container.html('<div class="col-12"><p class="text-muted">No stops defined for this route.</p></div>');
        return;
    }
    
    stops.forEach((stop, index) => {
        let stopName = '';
        let coordinates = '';
        
        if (typeof stop === 'string') {
            stopName = stop;
            coordinates = 'Coordinates not available';
        } else {
            stopName = stop.name || `Stop ${index + 1}`;
            coordinates = `${stop.lat}, ${stop.lng}`;
        }
        
        const stopCard = `
            <div class="col-md-4 mb-3">
                <div class="card border-primary">
                    <div class="card-body p-3">
                        <h6 class="card-title mb-2">
                            <i class="fas fa-map-marker-alt text-primary"></i> 
                            ${stopName}
                        </h6>
                        <p class="card-text small mb-1">
                            <strong>Stop ${index + 1}</strong>
                        </p>
                        <p class="card-text small text-muted mb-0">
                            ${coordinates}
                        </p>
                    </div>
                </div>
            </div>
        `;
        container.append(stopCard);
    });
}

// Route View Map Functions
let routeViewMap = null;
let routeViewBusMarker = null;
let routeViewPolyline = null;
let routeViewStopMarkers = [];
let routeViewTrackingInterval = null;
let routeViewBusPosition = { lat: 0, lng: 0 };
let routeViewCurrentStopIndex = 0;
let routeViewIsTracking = false;
let routeViewCurrentRoute = null;

function initializeRouteViewMap(route, assignedBus) {
    console.log('Initializing route view map for route:', route.code);
    
    // Store current route
    routeViewCurrentRoute = route;
    
    // Clear existing map if it exists
    if (routeViewMap) {
        routeViewMap.remove();
        routeViewMap = null;
    }
    
    // Initialize map
    const defaultCenter = route.stops && route.stops.length > 0 ? 
        [route.stops[0].lat || 32.1617, route.stops[0].lng || 74.1883] : 
        [32.1617, 74.1883];
    
    routeViewMap = L.map('route-view-map').setView(defaultCenter, 13);
    
    // Add tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(routeViewMap);
    
    // Display route on map
    displayRouteViewOnMap(route);
    
    // Reset tracking controls
    resetRouteViewTracking();
}

function displayRouteViewOnMap(route) {
    if (!route || !route.stops || !routeViewMap) return;
    
    // Clear existing elements
    clearRouteViewMapElements();
    
    // Add stop markers and create route coordinates
    const routeCoords = [];
    route.stops.forEach((stop, index) => {
        if (typeof stop === 'object' && stop.lat && stop.lng) {
            const coord = [stop.lat, stop.lng];
            routeCoords.push(coord);
            
            // Create stop marker
            const stopMarker = L.circleMarker(coord, {
                radius: 8,
                fillColor: '#28a745',
                color: '#fff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(routeViewMap);
            
            // Add popup
            stopMarker.bindPopup(`
                <div class="text-center">
                    <h6>${stop.name}</h6>
                    <p class="mb-1"><strong>Stop ${index + 1}</strong></p>
                    <small class="text-muted">Lat: ${stop.lat}, Lng: ${stop.lng}</small>
                </div>
            `);
            
            routeViewStopMarkers.push(stopMarker);
        }
    });
    
    // Create route polyline
    if (routeCoords.length > 1) {
        routeViewPolyline = L.polyline(routeCoords, {
            color: '#007bff',
            weight: 4,
            opacity: 0.7,
            dashArray: '10, 5'
        }).addTo(routeViewMap);
        
        // Fit map to route bounds
        routeViewMap.fitBounds(routeViewPolyline.getBounds(), { padding: [20, 20] });
    }
    
    // Initialize bus position at first stop
    if (routeCoords.length > 0) {
        routeViewBusPosition = {
            lat: routeCoords[0][0],
            lng: routeCoords[0][1]
        };
        routeViewCurrentStopIndex = 0;
        
        // Create bus marker
        createRouteViewBusMarker();
    }
}

function createRouteViewBusMarker() {
    if (!routeViewMap) return;
    
    // Remove existing bus marker
    if (routeViewBusMarker) {
        routeViewMap.removeLayer(routeViewBusMarker);
    }
    
    // Create bus icon
    const busIcon = L.divIcon({
        className: 'bus-marker-icon',
        html: '<i class="fas fa-bus" style="color: white; font-size: 14px; line-height: 24px;"></i>',
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });
    
    // Create bus marker
    routeViewBusMarker = L.marker([routeViewBusPosition.lat, routeViewBusPosition.lng], {
        icon: busIcon,
        zIndexOffset: 1000
    }).addTo(routeViewMap);
    
    // Add popup with bus info
    const busInfo = `
        <div class="text-center">
            <h6><i class="fas fa-bus"></i> Live Bus</h6>
            <p class="mb-1"><strong>Route: ${routeViewCurrentRoute.code}</strong></p>
            <p class="mb-0">Status: <span class="badge bg-success">Tracking</span></p>
        </div>
    `;
    
    routeViewBusMarker.bindPopup(busInfo);
}

function clearRouteViewMapElements() {
    if (!routeViewMap) return;
    
    // Remove stop markers
    routeViewStopMarkers.forEach(marker => {
        routeViewMap.removeLayer(marker);
    });
    routeViewStopMarkers = [];
    
    // Remove route polyline
    if (routeViewPolyline) {
        routeViewMap.removeLayer(routeViewPolyline);
        routeViewPolyline = null;
    }
    
    // Remove bus marker
    if (routeViewBusMarker) {
        routeViewMap.removeLayer(routeViewBusMarker);
        routeViewBusMarker = null;
    }
}

// Route View Tracking Controls
function startRouteViewTracking() {
    if (!routeViewCurrentRoute || !routeViewCurrentRoute.stops.length) {
        showAlert('No route data available for tracking!', 'warning');
        return;
    }
    
    routeViewIsTracking = true;
    routeViewCurrentStopIndex = 0;
    
    // Update UI
    $('#view-start-btn').prop('disabled', true);
    $('#view-pause-btn').prop('disabled', false);
    $('#view-stop-btn').prop('disabled', false);
    $('#view-tracking-status').text('Running').removeClass('bg-secondary').addClass('bg-success');
    
    // Start tracking interval
    routeViewTrackingInterval = setInterval(updateRouteViewBusPosition, 2000);
    
    console.log('Route view tracking started');
    showAlert('Bus tracking started for route ' + routeViewCurrentRoute.code + '!', 'success');
}

function pauseRouteViewTracking() {
    if (routeViewTrackingInterval) {
        clearInterval(routeViewTrackingInterval);
        routeViewTrackingInterval = null;
    }
    
    routeViewIsTracking = false;
    
    // Update UI
    $('#view-start-btn').prop('disabled', false);
    $('#view-pause-btn').prop('disabled', true);
    $('#view-tracking-status').text('Paused').removeClass('bg-success').addClass('bg-warning');
    
    console.log('Route view tracking paused');
}

function stopRouteViewTracking() {
    if (routeViewTrackingInterval) {
        clearInterval(routeViewTrackingInterval);
        routeViewTrackingInterval = null;
    }
    
    routeViewIsTracking = false;
    resetRouteViewTracking();
    
    console.log('Route view tracking stopped');
}

function resetRouteViewTracking() {
    // Update UI
    $('#view-start-btn').prop('disabled', false);
    $('#view-pause-btn').prop('disabled', true);
    $('#view-stop-btn').prop('disabled', true);
    $('#view-tracking-status').text('Stopped').removeClass('bg-success bg-warning').addClass('bg-secondary');
    $('#view-current-speed').text('0 km/h');
    $('#view-current-stop').text('-');
    $('#view-next-stop').text('-');
    $('#view-eta').text('-');
    $('#view-route-progress').css('width', '0%');
    
    // Reset bus position to first stop
    if (routeViewCurrentRoute && routeViewCurrentRoute.stops.length > 0) {
        const firstStop = routeViewCurrentRoute.stops[0];
        if (typeof firstStop === 'object' && firstStop.lat && firstStop.lng) {
            routeViewBusPosition = {
                lat: firstStop.lat,
                lng: firstStop.lng
            };
            routeViewCurrentStopIndex = 0;
            
            if (routeViewBusMarker) {
                routeViewBusMarker.setLatLng([routeViewBusPosition.lat, routeViewBusPosition.lng]);
            }
        }
    }
}

function updateRouteViewBusPosition() {
    if (!routeViewCurrentRoute || !routeViewCurrentRoute.stops.length || !routeViewIsTracking) return;
    
    const stops = routeViewCurrentRoute.stops;
    const totalStops = stops.length;
    
    // Calculate progress
    const progress = (routeViewCurrentStopIndex / (totalStops - 1)) * 100;
    $('#view-route-progress').css('width', progress + '%');
    
    // Update current and next stop info
    $('#view-current-stop').text(stops[routeViewCurrentStopIndex].name || `Stop ${routeViewCurrentStopIndex + 1}`);
    $('#view-next-stop').text(routeViewCurrentStopIndex < totalStops - 1 ? 
        (stops[routeViewCurrentStopIndex + 1].name || `Stop ${routeViewCurrentStopIndex + 2}`) : 
        'End of route');
    
    // Generate random speed and ETA
    const speed = Math.floor(Math.random() * 40) + 20;
    const eta = Math.floor(Math.random() * 8) + 2;
    $('#view-current-speed').text(speed + ' km/h');
    $('#view-eta').text(eta + ' min');
    
    // Move bus towards next stop
    if (routeViewCurrentStopIndex < totalStops - 1) {
        const currentStop = stops[routeViewCurrentStopIndex];
        const nextStop = stops[routeViewCurrentStopIndex + 1];
        
        if (typeof currentStop === 'object' && typeof nextStop === 'object' && 
            currentStop.lat && currentStop.lng && nextStop.lat && nextStop.lng) {
            
            // Calculate movement step
            const latDiff = nextStop.lat - currentStop.lat;
            const lngDiff = nextStop.lng - currentStop.lng;
            
            // Move 10% of the way to next stop each update
            const moveStep = 0.1;
            const newLat = routeViewBusPosition.lat + (latDiff * moveStep);
            const newLng = routeViewBusPosition.lng + (lngDiff * moveStep);
            
            // Add small random variation
            const randomLat = (Math.random() - 0.5) * 0.0001;
            const randomLng = (Math.random() - 0.5) * 0.0001;
            
            routeViewBusPosition.lat = newLat + randomLat;
            routeViewBusPosition.lng = newLng + randomLng;
            
            // Update bus marker position
            if (routeViewBusMarker) {
                routeViewBusMarker.setLatLng([routeViewBusPosition.lat, routeViewBusPosition.lng]);
            }
            
            // Check if bus reached next stop
            const distance = Math.sqrt(
                Math.pow(routeViewBusPosition.lat - nextStop.lat, 2) + 
                Math.pow(routeViewBusPosition.lng - nextStop.lng, 2)
            );
            
            if (distance < 0.0005) {
                routeViewCurrentStopIndex++;
                routeViewBusPosition = { lat: nextStop.lat, lng: nextStop.lng };
                
                // Show notification
                showAlert(`Bus reached: ${nextStop.name || 'Stop ' + (routeViewCurrentStopIndex + 1)}`, 'info');
                
                // If reached final stop, stop tracking
                if (routeViewCurrentStopIndex >= totalStops - 1) {
                    setTimeout(() => {
                        stopRouteViewTracking();
                        showAlert('Bus completed the route!', 'success');
                    }, 2000);
                }
            }
        }
    }
}

function openFullMapView() {
    // Close the modal and switch to live map section
    $('#routeViewModal').modal('hide');
    showSection('live-map');
    
    // Set the route in the main live map
    setTimeout(() => {
        if (routeViewCurrentRoute) {
            $('#map-route-select').val(routeViewCurrentRoute.id);
            if (typeof loadRouteOnMap === 'function') {
                loadRouteOnMap();
            }
        }
    }, 500);
}

// Export functions for global access
window.transportApp = {
    showSection,
    loadDashboard,
    loadRoutes,
    loadDrivers,
    loadBuses,
    loadFuelData,
    loadLiveMap,
    refreshAllData,
    saveRoute,
    saveDriver,
    saveBus,
    saveFuelEntry,
    editRoute,
    editDriver,
    editBus,
    editFuelEntry,
    viewRoute,
    viewDriver,
    viewBus,
    deleteRoute,
    deleteDriver,
    deleteBus,
    deleteFuelEntry,
    scheduleMaintenance,
    testEditFunctionality,
    addStop,
    removeStop,
    loadRouteOnMap,
    startTracking,
    pauseTracking,
    stopTracking,
    populateRouteViewModal,
    populateRouteStopsList,
    initializeRouteViewMap,
    startRouteViewTracking,
    pauseRouteViewTracking,
    stopRouteViewTracking,
    openFullMapView
};
