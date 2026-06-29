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

        

        const stats = data?.stats || {};

        const totalRoutes = formatValue(stats.totalRoutes);

        const activeBuses = formatValue(stats.activeBuses);

        const availableDrivers = formatValue(stats.availableDrivers);

        const fuelConsumption = formatValue(stats.fuelConsumption);



        // Update stats cards

        $('#total-routes').text(totalRoutes);

        $('#active-buses').text(activeBuses);

        $('#available-drivers').text(availableDrivers);

        $('#fuel-consumption').text(

            fuelConsumption === NULL_PLACEHOLDER ? fuelConsumption : `${fuelConsumption}L`

        );

        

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

    

    // Store routes data globally for edit/view

    window.routesData = routes;

    

    routes.forEach(route => {

        const statusBadge = getStatusBadge(formatValue(route.status));

        const assignedBus = formatValue(route.assignedBus);

        const assignedDriver = formatValue(route.assignedDriver);

        

        // Handle both old and new stop formats

        let stopsDisplay = '<span class="text-muted">' + NULL_PLACEHOLDER + '</span>';

        if (Array.isArray(route.stops) && route.stops.length > 0) {

            if (typeof route.stops[0] === 'string') {

                const names = route.stops.slice(0, 2).join(', ');

                stopsDisplay = `

                    <span class="badge bg-info">${route.stops.length} stops</span>

                    <small class="d-block text-muted">${names}</small>

                `;

            } else {

                const stopNames = route.stops.map(stop => stop.name || '-');

                stopsDisplay = `

                    <span class="badge bg-info">${route.stops.length} stops</span>

                    <small class="d-block text-muted">${stopNames.slice(0, 2).join(', ')}</small>

                `;

            }

        }

        

        const row = `

            <tr data-id="${route.id}">

                <td><strong>${formatValue(route.code)}</strong></td>

                <td>${formatValue(route.name)}</td>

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

    

    // Store drivers data globally for edit/view

    window.driversData = drivers;

    

    drivers.forEach(driver => {

        const statusBadge = getStatusBadge(formatValue(driver.status));

        const licenseExpiryDate = driver.licenseExpiry ? new Date(driver.licenseExpiry) : null;

        const isExpiringSoon = licenseExpiryDate ? (licenseExpiryDate - new Date()) < (30 * 24 * 60 * 60 * 1000) : false;

        const expiryClass = isExpiringSoon ? 'text-danger' : '';

        const licenseExpiryText = formatValue(driver.licenseExpiry);

        

        const row = `

            <tr data-id="${driver.id}">

                <td><strong>${formatValue(driver.driverId)}</strong></td>

                <td>${formatValue(driver.employeeId)}</td>

                <td>${formatValue(driver.name)}</td>

                <td>${formatValue(driver.licenseNo)}</td>

                <td>${formatValue(driver.licenseType)}</td>

                <td class="${expiryClass}">

                    ${licenseExpiryText}

                    ${isExpiringSoon ? '<i class="fas fa-exclamation-triangle text-warning" title="Expires soon"></i>' : ''}

                </td>

                <td>

                    <div>${formatValue(driver.phone)}</div>

                    <small class="text-muted">${formatValue(driver.email)}</small>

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

    

    // Store buses data globally for edit/view

    window.busesData = buses;

    

    buses.forEach(bus => {

        const statusBadge = getStatusBadge(formatValue(bus.status));

        const assignedRoute = formatValue(bus.assignedRoute);

        const maintenanceDate = bus.lastMaintenance ? new Date(bus.lastMaintenance).toLocaleDateString() : NULL_PLACEHOLDER;

        const fuelConsumption = bus.fuelConsumptionPerKm ? bus.fuelConsumptionPerKm + ' L/km' : NULL_PLACEHOLDER;

        

        const row = `

            <tr data-id="${bus.id}">

                <td><strong>${formatValue(bus.plateNumber)}</strong></td>

                <td>

                    ${formatValue(bus.model)}

                    <small class="d-block text-muted">${formatValue(bus.year)}</small>

                </td>

                <td>

                    <span class="badge bg-secondary">${formatValue(bus.capacity)} seats</span>

                </td>

                <td>${fuelConsumption}</td>

                <td>${statusBadge}</td>

                <td>${maintenanceDate}</td>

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

        // Load fuel entries from API

        const response = await fetch(`${API_CONFIG.baseUrl}api/fuel`);

        const result = await response.json();

        

        if (result.status === 'success') {

            const fuelEntries = result.data || [];

            updateFuelTable(fuelEntries);

            

            // Calculate statistics from fuel data only

            const calculatedStats = calculateFuelStats(fuelEntries);

            updateFuelStats(calculatedStats);

        } else {

            console.error('API Error:', result.message);

            showAlert('Error loading fuel data', 'warning');

            // Fallback to empty data

            updateFuelTable([]);

            updateFuelStats({});

        }

        

        // Load buses and routes for dropdowns

        await loadFuelDropdowns();

        

    } catch (error) {

        console.error('Error loading fuel data:', error);

        showAlert('Error loading fuel data', 'warning');

        // Fallback to empty data

        updateFuelTable([]);

        updateFuelStats({});

    } finally {

        hideLoadingSpinner();

    }

}



// Load buses and routes for fuel form dropdowns

async function loadFuelDropdowns() {

    try {

        // Load buses

        const busesResponse = await fetch(`${API_CONFIG.baseUrl}api/vehicles`);

        const busesResult = await busesResponse.json();

        

        if (busesResult.status === 'success') {

            const buses = busesResult.data || [];

            populateFuelBusDropdown(buses);

            populateReportBusDropdown(buses); // Add this for report dropdown

        }

        

        // Load routes

        const routesResponse = await fetch(`${API_CONFIG.baseUrl}api/routes`);

        const routesResult = await routesResponse.json();

        

        if (routesResult.status === 'success') {

            const routes = routesResult.data || [];

            populateFuelRouteDropdown(routes);

        }

        

    } catch (error) {

        console.error('Error loading dropdown data:', error);

    }

}



// Populate bus dropdown

function populateFuelBusDropdown(buses) {

    const select = $('#fuel-bus-select');

    select.find('option:not(:first)').remove();

    

    buses.forEach(bus => {

        const option = $('<option>')

            .val(bus.id)

            .text(`${bus.plateNumber || bus.VehicleNo || 'N/A'} - ${bus.model || bus.VehicleModel || 'N/A'}`);

        select.append(option);

    });

}



// Populate route dropdown

function populateFuelRouteDropdown(routes) {

    const select = $('#fuel-route-select');

    select.find('option:not(:first)').remove();

    

    routes.forEach(route => {

        const option = $('<option>')

            .val(route.id)

            .text(`${route.code} - ${route.name}`);

        select.append(option);

    });

}



// Populate report bus dropdown

function populateReportBusDropdown(buses) {

    const select = $('#report-bus-select');

    select.find('option:not(:first)').remove();

    

    buses.forEach(bus => {

        const option = $('<option>')

            .val(bus.id)

            .text(`${bus.plateNumber || bus.VehicleNo || 'N/A'} - ${bus.model || bus.VehicleModel || 'N/A'}`);

        select.append(option);

    });

}



// Get unique buses from fuel entries (kept for compatibility)

function getUniqueBusesFromFuel(entries) {

    const uniqueBuses = [...new Set(entries.map(entry => entry.bus_plate))];

    return uniqueBuses.filter(Boolean).map(plate => ({ plate }));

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

        const date = entry.date ? new Date(entry.date).toLocaleDateString() : NULL_PLACEHOLDER;

        const efficiencyValue = parseFloat(entry.efficiency);

        const efficiency = Number.isFinite(efficiencyValue) ? `${efficiencyValue} km/L` : NULL_PLACEHOLDER;

        const parsedCost = parseFloat(entry.cost);

        const cost = Number.isFinite(parsedCost) ? `Rs.${parsedCost.toFixed(2)}` : NULL_PLACEHOLDER;

        const quantity = formatValue(entry.quantity);

        const odometer = typeof entry.odometer === 'number'

            ? entry.odometer.toLocaleString()

            : formatValue(entry.odometer);

        

        const row = `

            <tr data-id="${entry.id}" data-bus-id="${entry.bus_id}">

                <td>${date}</td>

                <td>

                    <strong>${formatValue(entry.bus_plate)}</strong>

                    <small class="d-block text-muted">${formatValue(entry.fuel_type)}</small>

                </td>

                <td>${quantity === NULL_PLACEHOLDER ? quantity : `${quantity}L`}</td>

                <td>${cost}</td>

                <td>${odometer === NULL_PLACEHOLDER ? odometer : `${odometer} km`}</td>

                <td>

                    <span class="badge ${Number.isFinite(efficiencyValue) ? getEfficiencyBadgeClass(efficiencyValue) : 'bg-secondary'}">${efficiency}</span>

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



function updateFuelStats(stats = {}) {

    const totalCost = parseFloat(stats.totalCost) || 0;

    const avgConsumption = parseFloat(stats.avgConsumption) || 0;

    const monthConsumption = parseFloat(stats.monthConsumption) || 0;

    const alerts = parseInt(stats.alerts) || 0;



    $('#total-fuel-cost').text(

        Number.isFinite(totalCost) && totalCost > 0 ? `$${totalCost.toFixed(2)}` : '$0.00'

    );

    $('#avg-consumption').text(

        Number.isFinite(avgConsumption) && avgConsumption > 0 ? `${avgConsumption.toFixed(2)} L/km` : '0.00 L/km'

    );

    $('#month-consumption').text(

        Number.isFinite(monthConsumption) && monthConsumption > 0 ? `${monthConsumption}L` : '0L'

    );

    $('#fuel-alerts').text(alerts);

}



function calculateFuelStats(entries = []) {

    if (!Array.isArray(entries) || entries.length === 0) {

        return {

            totalCost: 0,

            avgConsumption: 0,

            monthConsumption: 0,

            alerts: 0

        };

    }



    const totals = entries.reduce((acc, entry) => {

        const cost = parseFloat(entry.cost) || 0;

        const quantity = parseFloat(entry.quantity) || 0;

        const efficiency = parseFloat(entry.efficiency);

        

        acc.cost += cost;

        acc.quantity += quantity;

        

        // Count alerts for efficiency below 8 L/km

        if (Number.isFinite(efficiency) && efficiency > 0 && efficiency < 8) {

            acc.alerts += 1;

        }

        

        // Calculate current month consumption

        const entryDate = entry.date ? new Date(entry.date) : null;

        if (entryDate && !isNaN(entryDate)) {

            const now = new Date();

            const daysDiff = (now - entryDate.getTime()) / (1000 * 60 * 60 * 24);

            if (daysDiff <= 30) {

                acc.monthQuantity += quantity;

            }

        }

        

        // Track valid efficiency values for average

        if (Number.isFinite(efficiency) && efficiency > 0) {

            acc.validEfficiencies.push(efficiency);

        }

        

        return acc;

    }, { 

        cost: 0, 

        quantity: 0, 

        monthQuantity: 0, 

        alerts: 0,

        validEfficiencies: []

    });



    // Calculate average efficiency from valid values

    const avgEfficiency = totals.validEfficiencies.length > 0 

        ? totals.validEfficiencies.reduce((sum, eff) => sum + eff, 0) / totals.validEfficiencies.length

        : 0;



    return {

        totalCost: totals.cost,

        avgConsumption: avgEfficiency,

        monthConsumption: totals.monthQuantity,

        alerts: totals.alerts

    };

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



const NULL_PLACEHOLDER = 'null';



function formatValue(value, fallback = NULL_PLACEHOLDER) {

    if (value === null || value === undefined) {

        return fallback;

    }



    if (typeof value === 'string') {

        const trimmed = value.trim();

        return trimmed === '' ? fallback : trimmed;

    }



    if (typeof value === 'number') {

        return Number.isFinite(value) ? value : fallback;

    }



    if (Array.isArray(value)) {

        return value.length === 0 ? fallback : value;

    }



    if (typeof value === 'object') {

        return Object.keys(value).length === 0 ? fallback : value;

    }



    return value;

}



// Modal and form functions

function setupModals() {

    // Set current date for fuel form

    $('#fuelForm input[name="date"]').val(new Date().toISOString().split('T')[0]);

    

    // Load dropdowns when modals are shown

    $('#routeModal').on('show.bs.modal', function() {

        loadRouteFormDropdowns();

    });

    

    // When timeslot is selected, populate start/end time fields

    $(document).on('change', '#route-timeslot-select', function() {

        const selectedOption = $(this).find('option:selected');

        const startTime = selectedOption.data('start');

        const endTime = selectedOption.data('end');

        

        if (startTime) {

            $('#routeForm input[name="start_time"]').val(convertTo24Hour(startTime));

        }

        if (endTime) {

            $('#routeForm input[name="end_time"]').val(convertTo24Hour(endTime));

        }

    });

    

    $('#driverModal').on('show.bs.modal', function() {

        // Driver form dropdowns removed - no assignments needed

    });

    

    $('#busModal').on('show.bs.modal', function() {

        // Bus form dropdowns removed - no assignments needed

    });

    

    // Reset form mode when modals are closed

    $('#routeModal').on('hidden.bs.modal', function() {

        resetFormMode();

        $('#routeForm')[0].reset();

        $('#routeModal .modal-title').text('Add/Edit Route');

        $('#saveRouteBtn').text('Save Route');

    });

    

    $('#driverModal').on('hidden.bs.modal', function() {

        resetFormMode();

        $('#driverForm')[0].reset();

        $('#driverModal .modal-title').text('Add/Edit Driver');

        $('#saveDriverBtn').text('Save Driver');

    });

    

    $('#busModal').on('hidden.bs.modal', function() {

        resetFormMode();

        $('#busForm')[0].reset();

        $('#busModal .modal-title').text('Add/Edit Bus');

        $('#saveBusBtn').text('Save Bus');

    });

    

    $('#fuelModal').on('hidden.bs.modal', function() {

        resetFormMode();

        $('#fuelForm')[0].reset();

        $('#fuelModal .modal-title').text('Add Fuel Entry');

        // Reset date to today

        $('#fuelForm input[name="date"]').val(new Date().toISOString().split('T')[0]);

    });

}



// Load dropdowns for Route form

async function loadRouteFormDropdowns() {

    try {

        // Load buses

        const buses = await window.apiHandler.getBuses();

        const busSelect = $('#route-vehicle-select');

        busSelect.find('option:not(:first)').remove();

        buses.forEach(bus => {

            busSelect.append(`<option value="${bus.id}">${bus.plateNumber} - ${bus.model}</option>`);

        });

        

        // Load drivers

        const drivers = await window.apiHandler.getDrivers();

        const driverSelect = $('#route-driver-select');

        driverSelect.find('option:not(:first)').remove();

        drivers.forEach(driver => {

            driverSelect.append(`<option value="${driver.id}">${driver.driverId} - ${driver.name}</option>`);

        });

        

        // Load time slots

        const timeslots = await fetchTimeSlots();

        const timeslotSelect = $('#route-timeslot-select');

        timeslotSelect.find('option:not(:first)').remove();

        timeslots.forEach(slot => {

            // Display as "startTime - endTime" or just startTime if no endTime

            let displayTime = slot.startTime || slot.time || 'Unknown';

            if (slot.endTime) {

                displayTime = `${slot.startTime} - ${slot.endTime}`;

            }

            timeslotSelect.append(`<option value="${slot.id}" data-start="${slot.startTime || ''}" data-end="${slot.endTime || ''}">${displayTime}</option>`);

        });

    } catch (error) {

        console.error('Error loading route form dropdowns:', error);

    }

}



// Fetch time slots from API

async function fetchTimeSlots() {

    try {

        const response = await fetch(window.baseUrl + 'api/timeslots');

        const result = await response.json();

        return result.status === 'success' ? result.data : [];

    } catch (error) {

        console.error('Error fetching time slots:', error);

        return [];

    }

}



// Create time slot if not exists

async function createTimeSlotIfNotExists(startTime, endTime) {

    try {

        // Format time slot - database expects SlotTime field

        const slotTime = endTime ? `${startTime} - ${endTime}` : startTime;

        

        const response = await fetch(window.baseUrl + 'api/timeslots', {

            method: 'POST',

            headers: {

                'Content-Type': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            },

            body: JSON.stringify({

                SlotTime: slotTime,

                Status: 1

            })

        });

        const result = await response.json();

        return result.status === 'success' ? result.data.Id : null;

    } catch (error) {

        console.error('Error creating time slot:', error);

        return null;

    }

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

async function saveRoute() {

    const formData = new FormData($('#routeForm')[0]);

    const routeData = Object.fromEntries(formData.entries());

    

    // Process stops array from the new format

    const stopNames = $('input[name="stop_name[]"]').map(function() { return $(this).val(); }).get();

    const stopLats = $('input[name="stop_lat[]"]').map(function() { return parseFloat($(this).val()); }).get();

    const stopLngs = $('input[name="stop_lng[]"]').map(function() { return parseFloat($(this).val()); }).get();

    

    // Create stops array with coordinates

    const stops = [];

    for (let i = 0; i < stopNames.length; i++) {

        if (stopNames[i] && !isNaN(stopLats[i]) && !isNaN(stopLngs[i])) {

            stops.push({

                name: stopNames[i].trim(),

                lat: stopLats[i],

                lng: stopLngs[i]

            });

        }

    }

    

    console.log('Saving route:', routeData);

    

    try {

        // Handle time slot - use selected one, or create new if times provided but no slot selected

        let timeSlotId = routeData.time_slot_id || null;

        

        // Only create new time slot if no existing slot selected AND times are provided

        if (!timeSlotId && routeData.start_time) {

            timeSlotId = await createTimeSlotIfNotExists(routeData.start_time, routeData.end_time || '');

            console.log('Created new time slot:', timeSlotId);

        }

        

        // Parse timeSlotId to ensure it's a number or null

        if (timeSlotId && timeSlotId !== '' && timeSlotId !== 'undefined') {

            timeSlotId = parseInt(timeSlotId);

        } else {

            timeSlotId = null;

        }

        

        // Prepare API data

        // Note: RouteName is a foreign key (int) in tblTransportRoutes - we don't update it

        // DriverId is passed to assign driver to vehicle via DriverCode

        const apiData = {

            VehicleId: routeData.vehicle_id || null,

            DriverId: routeData.driver_id || null,

            TimeSlotId: timeSlotId || null,

            Status: routeData.status === 'active' ? 1 : 0,

            stops: stops

        };

        

        let url = window.baseUrl + 'api/routes';

        let method = 'POST';

        

        if (currentEditMode === 'edit' && currentEditId) {

            url = window.baseUrl + `api/routes/${currentEditId}`;

            method = 'PUT';

        }

        

        console.log('API call:', method, url, apiData);

        

        const response = await fetch(url, {

            method: method,

            headers: {

                'Content-Type': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            },

            body: JSON.stringify(apiData)

        });

        

        const result = await response.json();

        console.log('API response:', result);

        

        if (result.status === 'success') {

            showAlert(currentEditMode === 'edit' ? 'Route updated successfully!' : 'Route created successfully!', 'success');

            

            // Reset form and close modal

            $('#routeModal').modal('hide');

            $('#routeForm')[0].reset();

            resetFormMode();

            

            // Clear cache and reload

            window.apiHandler.clearCache();

            loadRoutes();

            loadDashboard();

        } else {

            const errorMsg = result.errors ? Object.values(result.errors).join(', ') : result.message;

            showAlert('Error: ' + errorMsg, 'danger');

        }

        

    } catch (error) {

        console.error('Error saving route:', error);

        showAlert('Error saving route: ' + error.message, 'danger');

    }

}



async function saveDriver() {

    const formData = new FormData($('#driverForm')[0]);

    const driverData = Object.fromEntries(formData.entries());

    

    console.log('Saving driver:', driverData);

    

    try {

        // Prepare data for API - use snake_case for PHP backend

        const apiData = {

            name: driverData.name,

            employee_id: driverData.employee_id || null,

            cnic: driverData.cnic,

            license_no: driverData.license_no,

            license_type: driverData.license_type || 'LTV',

            license_expiry: driverData.license_expiry,

            phone: driverData.phone,

            email: driverData.email || null,

            address: driverData.address || null,

            status: driverData.status || 'available',

            assigned_bus_id: driverData.assigned_bus_id || null,

            assigned_route_id: driverData.assigned_route_id || null

        };

        

        let url = window.baseUrl + 'api/drivers';

        let method = 'POST';

        

        if (currentEditMode === 'edit' && currentEditId) {

            url = window.baseUrl + `api/drivers/${currentEditId}`;

            method = 'PUT';

        }

        

        console.log('API call:', method, url, apiData);

        

        const response = await fetch(url, {

            method: method,

            headers: {

                'Content-Type': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            },

            body: JSON.stringify(apiData)

        });

        

        const result = await response.json();

        console.log('API response:', result);

        

        if (result.status === 'success') {

            showAlert(currentEditMode === 'edit' ? 'Driver updated successfully!' : 'Driver created successfully!', 'success');

            

            // Reset form and close modal

            $('#driverModal').modal('hide');

            $('#driverForm')[0].reset();

            resetFormMode();

            

            // Clear cache and reload

            window.apiHandler.clearCache();

            loadDrivers();

            loadDashboard();

        } else {

            const errorMsg = result.errors ? Object.values(result.errors).join(', ') : result.message;

            showAlert('Error: ' + errorMsg, 'danger');

        }

        

    } catch (error) {

        console.error('Error saving driver:', error);

        showAlert('Error saving driver: ' + error.message, 'danger');

    }

}



async function saveBus() {

    const formData = new FormData($('#busForm')[0]);

    const busData = Object.fromEntries(formData.entries());

    

    console.log('Saving bus:', busData);

    

    try {

        // Prepare data for API - use database field names

        const apiData = {

            VehicleNo: busData.plate_number,

            Model: busData.model,

            Capacity: parseInt(busData.capacity) || 0,

            VehicleName: busData.model,

            Status: busData.status || 'active',

            DriverId: busData.driver_id || null

        };

        

        let url = window.baseUrl + 'api/vehicles';

        let method = 'POST';

        

        if (currentEditMode === 'edit' && currentEditId) {

            url = window.baseUrl + `api/vehicles/${currentEditId}`;

            method = 'PUT';

        }

        

        console.log('API call:', method, url, apiData);

        

        const response = await fetch(url, {

            method: method,

            headers: {

                'Content-Type': 'application/json',

                'X-Requested-With': 'XMLHttpRequest'

            },

            body: JSON.stringify(apiData)

        });

        

        const result = await response.json();

        console.log('API response:', result);

        

        if (result.status === 'success') {

            showAlert(currentEditMode === 'edit' ? 'Bus updated successfully!' : 'Bus created successfully!', 'success');

            

            // Reset form and close modal

            $('#busModal').modal('hide');

            $('#busForm')[0].reset();

            resetFormMode();

            

            // Clear cache and reload

            window.apiHandler.clearCache();

            loadBuses();

            loadDashboard();

        } else {

            const errorMsg = result.errors ? Object.values(result.errors).join(', ') : result.message;

            showAlert('Error: ' + errorMsg, 'danger');

        }

        

    } catch (error) {

        console.error('Error saving bus:', error);

        showAlert('Error saving bus: ' + error.message, 'danger');

    }

}



function saveFuelEntry() {

    const form = $('#fuelForm')[0];

    if (!form.checkValidity()) {

        form.reportValidity();

        return;

    }



    const formData = new FormData(form);

    const fuelData = Object.fromEntries(formData.entries());

    

    // Convert numeric fields

    fuelData.quantity = parseFloat(fuelData.quantity);

    fuelData.cost = parseFloat(fuelData.cost);

    if (fuelData.odometer) {

        fuelData.odometer = parseInt(fuelData.odometer);

    }

    if (fuelData.route_id) {

        fuelData.route_id = parseInt(fuelData.route_id);

    }

    if (fuelData.bus_id) {

        fuelData.bus_id = parseInt(fuelData.bus_id);

    }

    

    console.log('Saving fuel entry:', fuelData);

    

    // Show loading state

    const saveBtn = $('#fuelModal .btn-primary');

    const originalText = saveBtn.text();

    saveBtn.prop('disabled', true).text('Saving...');

    

    // Determine if this is edit or create mode

    const isEdit = currentEditMode === 'edit' && currentEditId;

    const url = isEdit ? `${API_CONFIG.baseUrl}api/fuel/${currentEditId}` : `${API_CONFIG.baseUrl}api/fuel`;

    const method = isEdit ? 'PUT' : 'POST';

    

    fetch(url, {

        method: method,

        headers: {

            'Content-Type': 'application/json',

        },

        body: JSON.stringify(fuelData)

    })

    .then(response => response.json())

    .then(result => {

        if (result.status === 'success') {

            showAlert(isEdit ? 'Fuel entry updated successfully!' : 'Fuel entry created successfully!', 'success');

            

            // Reset form and close modal

            $('#fuelModal').modal('hide');

            form.reset();

            resetFormMode();

            

            // Set today's date for next entry

            $('input[name="date"]').val(new Date().toISOString().split('T')[0]);

            

            // Reload data

            loadFuelData();

            loadDashboard(); // Update dashboard stats

        } else {

            showAlert(result.message || 'Error saving fuel entry', 'danger');

        }

    })

    .catch(error => {

        console.error('Error saving fuel entry:', error);

        showAlert('Error saving fuel entry. Please try again.', 'danger');

    })

    .finally(() => {

        // Restore button state

        saveBtn.prop('disabled', false).text(originalText);

    });

}



// Edit functions

async function editRoute(id) {

    console.log('Editing route with ID:', id);

    showLoadingSpinner();

    

    try {

        // Fetch route from API - use the correct base URL

        let route;

        try {

            const apiUrl = `${API_CONFIG.baseUrl}api/routes/${id}`;

            console.log('Fetching route from:', apiUrl);

            

            const response = await fetch(apiUrl, {

                method: 'GET',

                headers: {

                    'Content-Type': 'application/json',

                }

            });

            

            if (!response.ok) {

                const errorText = await response.text();

                console.error('API Error Response:', response.status, errorText);

                throw new Error(`HTTP ${response.status}: ${errorText}`);

            }

            

            const result = await response.json();

            console.log('API Response:', result);

            

            if (result.status === 'success' && result.data) {

                route = result.data;

            } else if (result.status === 'error') {

                throw new Error(result.message || 'Route not found');

            } else {

                route = result;

            }

        } catch (error) {

            console.error('API fetch failed:', error);

            showAlert('Failed to load route from server: ' + error.message, 'danger');

            hideLoadingSpinner();

            return;

        }

        

        if (!route || !route.id) {

            showAlert('Route not found!', 'danger');

            hideLoadingSpinner();

            return;

        }

        

        console.log('Found route data from API:', route);

        

        // Set edit mode

        currentEditMode = 'edit';

        currentEditId = id;

        

        // Populate form with real data from database (null values will show as empty)

        $('#routeForm input[name="route_code"]').val(formatValue(route.code, ''));

        $('#routeForm input[name="route_name"]').val(formatValue(route.name, ''));

        $('#routeForm textarea[name="description"]').val(formatValue(route.description, ''));

        // Convert time from "7:30 AM" format to "HH:mm" format for HTML5 time input

        $('#routeForm input[name="start_time"]').val(convertTo24Hour(route.startTime));

        $('#routeForm input[name="end_time"]').val(convertTo24Hour(route.endTime));

        

        // Populate stops with REAL data from database (not fake data)

        const stopsContainer = $('#route-stops-container');

        stopsContainer.empty();

        

        if (route.stops && Array.isArray(route.stops) && route.stops.length > 0) {

            console.log('Loading', route.stops.length, 'real stops from database');

            route.stops.forEach((stop) => {

                // Use real database values - if null, show empty

                const stopName = formatValue(stop.name, '');

                const stopLat = stop.lat !== null && stop.lat !== undefined ? stop.lat : '';

                const stopLng = stop.lng !== null && stop.lng !== undefined ? stop.lng : '';

                

                const stopItem = `

                    <div class="route-stop-item mb-2">

                        <div class="row">

                            <div class="col-md-4">

                                <input type="text" class="form-control" placeholder="Stop Name" name="stop_name[]" value="${escapeHtml(stopName)}">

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

            console.log('No stops found for this route');

            // Add one empty stop if no stops exist

            addStop();

        }

        

        console.log('Form populated with REAL route data from database');

        

        // Update modal title

        $('#routeModal .modal-title').text('Edit Route');

        

        $('#routeModal').modal('show');

        

        // Wait for dropdowns to load then set values

        await loadRouteFormDropdowns();

        

        console.log('Setting dropdown values - vehicleId:', route.vehicleId, 'driverId:', route.driverId, 'timeSlotId:', route.timeSlotId);

        

        // Set dropdown values for assignments - use setTimeout to ensure DOM is ready

        setTimeout(() => {

            if (route.vehicleId) {

                $('#route-vehicle-select').val(route.vehicleId);

                console.log('Set vehicle to:', route.vehicleId);

            }

            if (route.driverId) {

                $('#route-driver-select').val(route.driverId);

                console.log('Set driver to:', route.driverId);

            }

            if (route.timeSlotId) {

                $('#route-timeslot-select').val(route.timeSlotId);

                console.log('Set timeslot to:', route.timeSlotId);

            }

            $('#routeForm select[name="status"]').val(route.status === 1 || route.status === 'active' ? 'active' : 'inactive');

        }, 100);

        

        // Update button text

        $('#saveRouteBtn').text('Update Route');

        

    } catch (error) {

        console.error('Error loading route for edit:', error);

        showAlert('Error loading route data: ' + error.message, 'danger');

    } finally {

        hideLoadingSpinner();

    }

}



// Helper function to escape HTML

function escapeHtml(text) {

    if (text === null || text === undefined) return '';

    const map = {

        '&': '&amp;',

        '<': '&lt;',

        '>': '&gt;',

        '"': '&quot;',

        "'": '&#039;'

    };

    return String(text).replace(/[&<>"']/g, m => map[m]);

}



// Helper function to convert "7:30 AM" to "07:30" format for HTML5 time input

function convertTo24Hour(timeStr) {

    if (!timeStr || timeStr === null || timeStr === undefined) return '';

    

    // If already in HH:mm format, return as is

    if (/^\d{2}:\d{2}$/.test(timeStr)) return timeStr;

    

    // Parse "7:30 AM" or "7:30 PM" format

    const match = timeStr.match(/^(\d{1,2}):(\d{2})\s*(AM|PM)?$/i);

    if (!match) return '';

    

    let hours = parseInt(match[1]);

    const minutes = match[2];

    const period = match[3] ? match[3].toUpperCase() : null;

    

    if (period === 'PM' && hours !== 12) {

        hours += 12;

    } else if (period === 'AM' && hours === 12) {

        hours = 0;

    }

    

    return `${hours.toString().padStart(2, '0')}:${minutes}`;

}



async function editDriver(id) {

    console.log('Editing driver with ID:', id);

    

    // Find driver from global data

    const driver = window.driversData ? window.driversData.find(d => d.id == id) : null;

    console.log('Found driver data:', driver);

    

    if (!driver) {

        showAlert('Driver not found! Please refresh the page.', 'danger');

        return;

    }

    

    // Set edit mode

    currentEditMode = 'edit';

    currentEditId = id;

    console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);

    

    // Show modal first

    $('#driverModal').modal('show');

    

    // Populate form with API field names

    $('#driverForm input[name="id"]').val(driver.id || '');

    $('#driverForm input[name="name"]').val(driver.name || '');

    $('#driverForm input[name="employee_id"]').val(driver.employeeId || '');

    $('#driverForm input[name="cnic"]').val(driver.cnic || '');

    $('#driverForm input[name="license_no"]').val(driver.licenseNo || '');

    $('#driverForm select[name="license_type"]').val(driver.licenseType || 'LTV');

    $('#driverForm input[name="license_expiry"]').val(driver.licenseExpiry || '');

    $('#driverForm input[name="phone"]').val(driver.phone || '');

    $('#driverForm input[name="email"]').val(driver.email || '');

    $('#driverForm textarea[name="address"]').val(driver.address || '');

    $('#driverForm select[name="status"]').val(driver.status || 'available');

    

    console.log('Form populated with driver data');

    

    // Update modal title and button text

    $('#driverModal .modal-title').text('Edit Driver');

    $('#saveDriverBtn').text('Update Driver');

}



async function editBus(id) {

    console.log('Editing bus with ID:', id);

    

    // Find bus from global data

    const bus = window.busesData ? window.busesData.find(b => b.id == id) : null;

    console.log('Found bus data:', bus);

    

    if (!bus) {

        showAlert('Bus not found! Please refresh the page.', 'danger');

        return;

    }

    

    // Set edit mode

    currentEditMode = 'edit';

    currentEditId = id;

    console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);

    

    // Show modal first

    $('#busModal').modal('show');

    

    // Populate form

    $('#busForm input[name="plate_number"]').val(bus.plateNumber || '');

    $('#busForm input[name="model"]').val(bus.model || '');

    $('#busForm input[name="capacity"]').val(bus.capacity || '');

    $('#busForm input[name="year"]').val(bus.year || '');

    $('#busForm select[name="status"]').val(bus.status || 'active');

    $('#busForm select[name="fuel_type"]').val(bus.fuelType || 'diesel');

    $('#busForm input[name="fuel_consumption_per_km"]').val(bus.fuelConsumptionPerKm || '');

    

    console.log('Form populated with bus data');

    

    // Update modal title and button text

    $('#busModal .modal-title').text('Edit Bus');

    $('#saveBusBtn').text('Update Bus');

}



async function editFuelEntry(id) {

    console.log('Editing fuel entry with ID:', id);

    

    try {

        // Fetch fuel entry from API

        const response = await fetch(`${API_CONFIG.baseUrl}api/fuel/${id}`);

        const result = await response.json();

        

        if (result.status !== 'success' || !result.data) {

            showAlert('Fuel entry not found!', 'danger');

            return;

        }

        

        const fuelEntry = result.data;

        console.log('Found fuel entry data:', fuelEntry);

        

        // Set edit mode

        currentEditMode = 'edit';

        currentEditId = id;

        console.log('Set edit mode:', currentEditMode, 'ID:', currentEditId);

        

        // Populate form with database field names

        $('#fuelForm select[name="bus_id"]').val(fuelEntry.bus_id || '');

        $('#fuelForm input[name="date"]').val(fuelEntry.date || '');

        $('#fuelForm input[name="quantity"]').val(fuelEntry.quantity || '');

        $('#fuelForm input[name="cost"]').val(fuelEntry.cost || '');

        $('#fuelForm input[name="odometer"]').val(fuelEntry.odometer || '');

        $('#fuelForm select[name="fuel_type"]').val(fuelEntry.fuel_type || 'diesel');

        $('#fuelForm input[name="station"]').val(fuelEntry.station || '');

        $('#fuelForm input[name="attendant"]').val(fuelEntry.attendant || '');

        $('#fuelForm select[name="route_id"]').val(fuelEntry.route_id || '');

        

        console.log('Form populated with fuel entry data');

        

        // Update modal title

        $('#fuelModal .modal-title').text('Edit Fuel Entry');

        

        $('#fuelModal').modal('show');

        

    } catch (error) {

        console.error('Error fetching fuel entry:', error);

        showAlert('Error loading fuel entry for editing', 'danger');

    }

}



// View functions

async function viewRoute(id) {

    console.log('Viewing route with ID:', id);

    showLoadingSpinner();

    

    try {

        // Fetch route from API with real database data

        const apiUrl = `${API_CONFIG.baseUrl}api/routes/${id}`;

        console.log('Fetching route from API:', apiUrl);

        

        const response = await fetch(apiUrl, {

            method: 'GET',

            headers: {

                'Content-Type': 'application/json',

            }

        });

        

        if (!response.ok) {

            const errorText = await response.text();

            console.error('API Error Response:', response.status, errorText);

            throw new Error(`HTTP ${response.status}: Route not found`);

        }

        

        const result = await response.json();

        console.log('API Response for view:', result);

        

        if (result.status === 'error') {

            throw new Error(result.message || 'Route not found');

        }

        

        const route = result.status === 'success' && result.data ? result.data : result;

        

        if (!route || !route.id) {

            throw new Error('Route not found');

        }

        

        console.log('Found route data from API:', route);

        

        // Fetch associated bus, driver, and fuel data from API

        let assignedBus = null;

        let assignedDriver = null;

        let fuelEntries = [];

        

        // Fetch bus/vehicle data

        try {

            const busesResponse = await fetch(`${API_CONFIG.baseUrl}api/vehicles`);

            if (busesResponse.ok) {

                const busesResult = await busesResponse.json();

                const buses = busesResult.status === 'success' && busesResult.data ? busesResult.data : [];

                

                // Find bus by assignedRoute or by vehicle ID from route

                assignedBus = buses.find(b => 

                    b.assignedRoute === route.code || 

                    b.plateNumber === route.assignedBus ||

                    b.id === route.assignedBus

                );

                console.log('Found assigned bus:', assignedBus);

            }

        } catch (e) {

            console.warn('Could not fetch buses:', e);

        }

        

        // Fetch driver data

        try {

            const driversResponse = await fetch(`${API_CONFIG.baseUrl}api/drivers`);

            if (driversResponse.ok) {

                const driversResult = await driversResponse.json();

                const drivers = driversResult.status === 'success' && driversResult.data ? driversResult.data : [];

                

                assignedDriver = drivers.find(d => 

                    d.assignedRoute === route.code ||

                    d.assignedBus === assignedBus?.plateNumber

                );

                console.log('Found assigned driver:', assignedDriver);

            }

        } catch (e) {

            console.warn('Could not fetch drivers:', e);

        }

        

        // Fetch fuel data if bus is assigned

        if (assignedBus && assignedBus.id) {

            try {

                const fuelResponse = await fetch(`${API_CONFIG.baseUrl}api/fuel`);

                if (fuelResponse.ok) {

                    const fuelResult = await fuelResponse.json();

                    const allFuel = fuelResult.status === 'success' && fuelResult.data ? fuelResult.data : [];

                    fuelEntries = allFuel.filter(f => f.busId === assignedBus.id);

                }

            } catch (e) {

                console.warn('Could not fetch fuel data:', e);

            }

        }

        

        // Populate route information with REAL database data

        populateRouteViewModal(route, assignedBus, assignedDriver, fuelEntries);

        

        // Remove any existing event handlers to prevent duplicates

        $('#routeViewModal').off('shown.bs.modal');

        

        // Initialize map after modal is shown with REAL coordinates

        $('#routeViewModal').one('shown.bs.modal', function() {

            console.log('Modal shown, initializing map with real coordinates');

            initializeRouteViewMap(route, assignedBus);

        });

        

        // Show the modal

        $('#routeViewModal').modal('show');

        

    } catch (error) {

        console.error('Error loading route for view:', error);

        showAlert('Failed to load route: ' + error.message, 'danger');

    } finally {

        hideLoadingSpinner();

    }

}



function viewDriver(id) {

    console.log('Viewing driver:', id);

    

    // Find driver from global data

    const driver = window.driversData ? window.driversData.find(d => d.id == id) : null;

    

    if (!driver) {

        showAlert('Driver not found! Please refresh the page.', 'danger');

        return;

    }

    

    // Populate view modal

    $('#view-driver-id').text(driver.driverId || 'N/A');

    $('#view-driver-employee-id').text(driver.employeeId || 'N/A');

    $('#view-driver-name').text(driver.name || 'N/A');

    $('#view-driver-cnic').text(driver.cnic || 'N/A');

    $('#view-driver-license-no').text(driver.licenseNo || 'N/A');

    $('#view-driver-license-type').text(driver.licenseType || 'N/A');

    $('#view-driver-license-expiry').text(driver.licenseExpiry || 'N/A');

    $('#view-driver-phone').text(driver.phone || 'N/A');

    $('#view-driver-email').text(driver.email || 'N/A');

    $('#view-driver-address').text(driver.address || 'N/A');

    $('#view-driver-status').html(getStatusBadge(driver.status || 'N/A'));

    $('#view-driver-experience').text(driver.experience || '0');

    $('#view-driver-rating').text(driver.rating || 'N/A');

    $('#view-driver-total-trips').text(driver.totalTrips || '0');

    

    $('#driverViewModal').modal('show');

}



function viewBus(id) {

    console.log('Viewing bus:', id);

    

    // Find bus from global data

    const bus = window.busesData ? window.busesData.find(b => b.id == id) : null;

    

    if (!bus) {

        showAlert('Bus not found! Please refresh the page.', 'danger');

        return;

    }

    

    // Populate view modal

    $('#view-bus-plate').text(bus.plateNumber || 'N/A');

    $('#view-bus-model').text(bus.model || 'N/A');

    $('#view-bus-year').text(bus.year || 'N/A');

    $('#view-bus-capacity').text(bus.capacity ? bus.capacity + ' seats' : 'N/A');

    $('#view-bus-fuel-type').text(bus.fuelType || 'N/A');

    $('#view-bus-fuel-consumption').text(bus.fuelConsumptionPerKm ? bus.fuelConsumptionPerKm + ' L/km' : 'N/A');

    $('#view-bus-status').html(getStatusBadge(bus.status || 'N/A'));

    $('#view-bus-assigned-route').text(bus.assignedRoute || 'Not Assigned');

    $('#view-bus-assigned-driver').text(bus.assignedDriver || 'Not Assigned');

    $('#view-bus-last-maintenance').text(bus.lastMaintenance || 'N/A');

    $('#view-bus-mileage').text(bus.mileage || 'N/A');

    

    $('#busViewModal').modal('show');

}



// Delete functions

async function deleteRoute(id) {

    if (confirm('Are you sure you want to delete this route?')) {

        try {

            const response = await fetch(window.baseUrl + `api/routes/${id}`, {

                method: 'DELETE',

                headers: {

                    'Content-Type': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest'

                }

            });

            

            const result = await response.json();

            

            if (result.status === 'success') {

                showAlert('Route deleted successfully!', 'success');

                window.apiHandler.clearCache();

                loadRoutes();

                loadDashboard();

            } else {

                showAlert('Error: ' + result.message, 'danger');

            }

        } catch (error) {

            console.error('Error deleting route:', error);

            showAlert('Error deleting route: ' + error.message, 'danger');

        }

    }

}



async function deleteDriver(id) {

    if (confirm('Are you sure you want to delete this driver?')) {

        try {

            const response = await fetch(window.baseUrl + `api/drivers/${id}`, {

                method: 'DELETE',

                headers: {

                    'Content-Type': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest'

                }

            });

            

            const result = await response.json();

            

            if (result.status === 'success') {

                showAlert('Driver deleted successfully!', 'success');

                window.apiHandler.clearCache();

                loadDrivers();

                loadDashboard();

            } else {

                showAlert('Error: ' + result.message, 'danger');

            }

        } catch (error) {

            console.error('Error deleting driver:', error);

            showAlert('Error deleting driver: ' + error.message, 'danger');

        }

    }

}



async function deleteBus(id) {

    if (confirm('Are you sure you want to delete this bus?')) {

        try {

            const response = await fetch(window.baseUrl + `api/vehicles/${id}`, {

                method: 'DELETE',

                headers: {

                    'Content-Type': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest'

                }

            });

            

            const result = await response.json();

            

            if (result.status === 'success') {

                showAlert('Bus deleted successfully!', 'success');

                window.apiHandler.clearCache();

                loadBuses();

                loadDashboard();

            } else {

                showAlert('Error: ' + result.message, 'danger');

            }

        } catch (error) {

            console.error('Error deleting bus:', error);

            showAlert('Error deleting bus: ' + error.message, 'danger');

        }

    }

}



async function deleteFuelEntry(id) {

    if (confirm('Are you sure you want to delete this fuel entry?')) {

        try {

            const response = await fetch(`${API_CONFIG.baseUrl}api/fuel/${id}`, {

                method: 'DELETE'

            });

            

            const result = await response.json();

            

            if (result.status === 'success') {

                showAlert('Fuel entry deleted successfully!', 'success');

                loadFuelData();

                loadDashboard(); // Update dashboard stats

            } else {

                showAlert(result.message || 'Error deleting fuel entry!', 'danger');

            }

        } catch (error) {

            console.error('Error deleting fuel entry:', error);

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

    const activeSectionEl = $('.content-section.active');

    if (activeSectionEl.length && activeSectionEl.attr('id')) {

        const activeSection = activeSectionEl.attr('id').replace('-section', '');

        showSection(activeSection);

    } else {

        // Default to dashboard if no active section

        showSection('dashboard');

    }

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

    console.log('addStop called');

    const container = $('#route-stops-container');

    

    if (container.length === 0) {

        console.error('route-stops-container not found');

        return;

    }

    

    // Always use this implementation (mapFunctions may interfere)

    {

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

    console.log('removeStop called');

    $(button).closest('.route-stop-item').remove();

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

    $('#view-route-code').text(formatValue(route.code));

    $('#view-route-name').text(formatValue(route.name));

    $('#view-route-description').text(formatValue(route.description, 'No description available'));

    $('#view-route-stops-count').text(route.stops ? route.stops.length : 0);

    $('#view-route-distance').text(formatValue(route.distance, 'Not calculated'));

    const startTime = formatValue(route.startTime, NULL_PLACEHOLDER);

    const endTime = formatValue(route.endTime, NULL_PLACEHOLDER);

    $('#view-route-schedule').text(

        startTime === NULL_PLACEHOLDER && endTime === NULL_PLACEHOLDER

            ? NULL_PLACEHOLDER

            : `${startTime} - ${endTime}`

    );

    

    // Bus Information

    if (assignedBus) {

        $('#view-bus-plate').text(formatValue(assignedBus.plateNumber));

        $('#view-bus-model').text(formatValue(assignedBus.model));

        $('#view-bus-year').text(formatValue(assignedBus.year));

        $('#view-bus-capacity').text(

            formatValue(assignedBus.capacity) === NULL_PLACEHOLDER

                ? NULL_PLACEHOLDER

                : `${assignedBus.capacity} seats`

        );

        $('#view-bus-status').html(getStatusBadge(formatValue(assignedBus.status)));

        $('#view-bus-fuel-type').text(formatValue(assignedBus.fuelType));

    } else {

        $('#view-bus-plate').text(NULL_PLACEHOLDER);

        $('#view-bus-model').text(NULL_PLACEHOLDER);

        $('#view-bus-year').text(NULL_PLACEHOLDER);

        $('#view-bus-capacity').text(NULL_PLACEHOLDER);

        $('#view-bus-status').text(NULL_PLACEHOLDER);

        $('#view-bus-fuel-type').text(NULL_PLACEHOLDER);

    }

    

    // Driver Information

    if (assignedDriver) {

        $('#view-driver-name').text(formatValue(assignedDriver.name));

        $('#view-driver-id').text(formatValue(assignedDriver.driverId));

        $('#view-driver-license').text(formatValue(assignedDriver.licenseNo));

        $('#view-driver-phone').text(formatValue(assignedDriver.phone));

        $('#view-driver-experience').text(formatValue(assignedDriver.experience, '0 years'));

        const rating = assignedDriver.rating ? `${assignedDriver.rating}/5` : NULL_PLACEHOLDER;

        $('#view-driver-rating').text(rating);

    } else {

        $('#view-driver-name').text(NULL_PLACEHOLDER);

        $('#view-driver-id').text(NULL_PLACEHOLDER);

        $('#view-driver-license').text(NULL_PLACEHOLDER);

        $('#view-driver-phone').text(NULL_PLACEHOLDER);

        $('#view-driver-experience').text(NULL_PLACEHOLDER);

        $('#view-driver-rating').text(NULL_PLACEHOLDER);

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

            

            const latestEfficiency = latestFuel.efficiency || assignedBus.fuelEfficiency;

            const lastFill = latestFuel.date ? new Date(latestFuel.date).toLocaleDateString() : NULL_PLACEHOLDER;



            $('#view-fuel-efficiency').text(

                latestEfficiency ? `${latestEfficiency} km/L` : NULL_PLACEHOLDER

            );

            $('#view-fuel-last-fill').text(lastFill);

            $('#view-fuel-total-cost').text(

                Number.isFinite(totalCost) ? '$' + totalCost.toFixed(2) : NULL_PLACEHOLDER

            );

            $('#view-fuel-avg-cost').text(

                Number.isFinite(avgCostPerLiter) ? '$' + avgCostPerLiter.toFixed(2) : NULL_PLACEHOLDER

            );

            $('#view-fuel-monthly').text(

                Number.isFinite(monthlyUsage) ? monthlyUsage.toFixed(1) + 'L' : NULL_PLACEHOLDER

            );

        } else {

            const fallbackEfficiency = formatValue(assignedBus.fuelEfficiency, NULL_PLACEHOLDER);

            $('#view-fuel-efficiency').text(

                fallbackEfficiency === NULL_PLACEHOLDER ? fallbackEfficiency : `${fallbackEfficiency}`

            );

            $('#view-fuel-last-fill').text(NULL_PLACEHOLDER);

            $('#view-fuel-total-cost').text(NULL_PLACEHOLDER);

            $('#view-fuel-avg-cost').text(NULL_PLACEHOLDER);

            $('#view-fuel-monthly').text(NULL_PLACEHOLDER);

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

    

    console.log('Populating', stops.length, 'real stops/stations from database');

    

    stops.forEach((stop, index) => {

        // Use real database values - station name from tblTransportStations

        const stopName = formatValue(stop.name, `Stop ${index + 1}`);

        

        // Use real coordinates from database LangLate field (parsed lat/lng)

        let coordinates = NULL_PLACEHOLDER;

        if (stop.lat !== null && stop.lat !== undefined && 

            stop.lng !== null && stop.lng !== undefined &&

            !isNaN(parseFloat(stop.lat)) && !isNaN(parseFloat(stop.lng))) {

            coordinates = `${parseFloat(stop.lat).toFixed(6)}, ${parseFloat(stop.lng).toFixed(6)}`;

        }

        

        const stopCard = `

            <div class="col-md-4 mb-3">

                <div class="card border-primary">

                    <div class="card-body p-3">

                        <h6 class="card-title mb-2">

                            <i class="fas fa-map-marker-alt text-primary"></i> 

                            ${escapeHtml(stopName)}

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

    

    // Add stop markers and create route coordinates with REAL database values

    const routeCoords = [];

    if (Array.isArray(route.stops)) {

        route.stops.forEach((stop, index) => {

            // Only use stops with valid coordinates from database

            if (typeof stop === 'object' && 

                stop.lat !== null && stop.lat !== undefined && 

                stop.lng !== null && stop.lng !== undefined &&

                !isNaN(parseFloat(stop.lat)) && !isNaN(parseFloat(stop.lng))) {

                

                const coord = [parseFloat(stop.lat), parseFloat(stop.lng)];

                routeCoords.push(coord);

                

                // Create stop marker with REAL database coordinates

                const stopMarker = L.circleMarker(coord, {

                    radius: 8,

                    fillColor: '#28a745',

                    color: '#fff',

                    weight: 2,

                    opacity: 1,

                    fillOpacity: 0.8

                }).addTo(routeViewMap);

                

                // Add popup with real station name from database

                const stopName = stop.name || `Stop ${index + 1}`;

                stopMarker.bindPopup(`

                    <div class="text-center">

                        <h6>${escapeHtml(stopName)}</h6>

                        <p class="mb-1"><strong>Stop ${index + 1}</strong></p>

                        <small class="text-muted">Lat: ${stop.lat}, Lng: ${stop.lng}</small>

                    </div>

                `);

                

                routeViewStopMarkers.push(stopMarker);

            } else {

                console.warn(`Skipping stop ${index + 1} - invalid coordinates:`, stop);

            }

        });

    }

    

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



// Route View Tracking Controls (commented out)
/*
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
    
    showAlert('Bus tracking started for route ' + routeViewCurrentRoute.code + '!', 'success');

}

*/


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

