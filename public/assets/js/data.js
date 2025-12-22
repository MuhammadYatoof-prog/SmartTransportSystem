// Smart Transport System - Static Data and API Handler

// Static JSON Data for fallback
const STATIC_DATA = {
    dashboard: {
        stats: {
            totalRoutes: 12,
            activeBuses: 8,
            availableDrivers: 15,
            fuelConsumption: 2450
        },
        activities: [
            {
                id: 1,
                type: 'route',
                description: 'New route "Campus to City Center" created',
                time: '2 hours ago',
                icon: 'fas fa-route',
                color: 'primary'
            },
            {
                id: 2,
                type: 'driver',
                description: 'Driver Ahmed Khan assigned to Route R-001',
                time: '4 hours ago',
                icon: 'fas fa-user-tie',
                color: 'success'
            },
            {
                id: 3,
                type: 'bus',
                description: 'Bus UG-2023 maintenance completed',
                time: '6 hours ago',
                icon: 'fas fa-bus',
                color: 'info'
            },
            {
                id: 4,
                type: 'fuel',
                description: 'Fuel alert: Bus UG-2021 consumption above threshold',
                time: '8 hours ago',
                icon: 'fas fa-gas-pump',
                color: 'warning'
            },
            {
                id: 5,
                type: 'system',
                description: 'Daily backup completed successfully',
                time: '12 hours ago',
                icon: 'fas fa-check-circle',
                color: 'success'
            }
        ]
    },
    
    routes: [
        {
            id: 1,
            code: 'R-001',
            name: 'Campus to City Center',
            description: 'Main route connecting university campus to city center',
            stops: [
                { name: 'Main Gate', lat: 32.1617, lng: 74.1883 },
                { name: 'Library', lat: 32.1627, lng: 74.1893 },
                { name: 'Cafeteria', lat: 32.1637, lng: 74.1903 },
                { name: 'Admin Block', lat: 32.1647, lng: 74.1913 },
                { name: 'City Center', lat: 32.1657, lng: 74.1923 }
            ],
            startTime: '07:00',
            endTime: '19:00',
            assignedBus: 'UG-2023',
            assignedDriver: 'Ahmed Khan',
            status: 'active',
            frequency: '30 minutes',
            distance: '15.5 km'
        },
        {
            id: 2,
            code: 'R-002',
            name: 'Hostel Shuttle',
            description: 'Shuttle service between hostels and academic blocks',
            stops: [
                { name: 'Boys Hostel', lat: 32.1607, lng: 74.1873 },
                { name: 'Girls Hostel', lat: 32.1617, lng: 74.1883 },
                { name: 'Engineering Block', lat: 32.1627, lng: 74.1893 },
                { name: 'Science Block', lat: 32.1637, lng: 74.1903 }
            ],
            startTime: '06:30',
            endTime: '22:00',
            assignedBus: 'UG-2022',
            assignedDriver: 'Muhammad Ali',
            status: 'active',
            frequency: '15 minutes',
            distance: '8.2 km'
        },
        {
            id: 3,
            code: 'R-003',
            name: 'Sports Complex Route',
            description: 'Route to sports complex and recreational facilities',
            stops: [
                { name: 'Main Campus', lat: 32.1597, lng: 74.1863 },
                { name: 'Sports Complex', lat: 32.1607, lng: 74.1873 },
                { name: 'Swimming Pool', lat: 32.1617, lng: 74.1883 },
                { name: 'Gymnasium', lat: 32.1627, lng: 74.1893 }
            ],
            startTime: '08:00',
            endTime: '18:00',
            assignedBus: 'UG-2021',
            assignedDriver: 'Hassan Ahmed',
            status: 'active',
            frequency: '45 minutes',
            distance: '12.3 km'
        },
        {
            id: 4,
            code: 'R-004',
            name: 'Medical Center Express',
            description: 'Emergency route to medical facilities',
            stops: ['Campus', 'Medical Center', 'Hospital', 'Pharmacy'],
            startTime: '24/7',
            endTime: '24/7',
            assignedBus: 'UG-2020',
            assignedDriver: 'Fatima Sheikh',
            status: 'active',
            frequency: 'On demand',
            distance: '6.8 km'
        },
        {
            id: 5,
            code: 'R-005',
            name: 'Weekend Special',
            description: 'Weekend service to shopping areas',
            stops: ['Campus', 'Mall', 'Market', 'Recreation Center'],
            startTime: '10:00',
            endTime: '20:00',
            assignedBus: null,
            assignedDriver: null,
            status: 'inactive',
            frequency: '60 minutes',
            distance: '18.7 km'
        }
    ],
    
    drivers: [
        {
            id: 1,
            driverId: 'D-001',
            name: 'Ahmed Khan',
            cnic: '12345-6789012-3',
            licenseNo: 'LIC-001-2023',
            licenseExpiry: '2025-12-31',
            phone: '+92-300-1234567',
            email: 'ahmed.khan@transport.ug.edu.pk',
            address: 'House 123, Street 5, Gujrat',
            status: 'available',
            assignedBus: 'UG-2023',
            assignedRoute: 'R-001',
            experience: '8 years',
            rating: 4.8,
            totalTrips: 1250
        },
        {
            id: 2,
            driverId: 'D-002',
            name: 'Muhammad Ali',
            cnic: '12345-6789012-4',
            licenseNo: 'LIC-002-2023',
            licenseExpiry: '2025-08-15',
            phone: '+92-301-2345678',
            email: 'muhammad.ali@transport.ug.edu.pk',
            address: 'House 456, Street 8, Gujrat',
            status: 'available',
            assignedBus: 'UG-2022',
            assignedRoute: 'R-002',
            experience: '5 years',
            rating: 4.6,
            totalTrips: 890
        },
        {
            id: 3,
            driverId: 'D-003',
            name: 'Hassan Ahmed',
            cnic: '12345-6789012-5',
            licenseNo: 'LIC-003-2023',
            licenseExpiry: '2025-06-20',
            phone: '+92-302-3456789',
            email: 'hassan.ahmed@transport.ug.edu.pk',
            address: 'House 789, Street 12, Gujrat',
            status: 'available',
            assignedBus: 'UG-2021',
            assignedRoute: 'R-003',
            experience: '12 years',
            rating: 4.9,
            totalTrips: 2100
        },
        {
            id: 4,
            driverId: 'D-004',
            name: 'Fatima Sheikh',
            cnic: '12345-6789012-6',
            licenseNo: 'LIC-004-2023',
            licenseExpiry: '2025-03-10',
            phone: '+92-303-4567890',
            email: 'fatima.sheikh@transport.ug.edu.pk',
            address: 'House 321, Street 15, Gujrat',
            status: 'available',
            assignedBus: 'UG-2020',
            assignedRoute: 'R-004',
            experience: '6 years',
            rating: 4.7,
            totalTrips: 1450
        },
        {
            id: 5,
            driverId: 'D-005',
            name: 'Usman Tariq',
            cnic: '12345-6789012-7',
            licenseNo: 'LIC-005-2023',
            licenseExpiry: '2024-11-30',
            phone: '+92-304-5678901',
            email: 'usman.tariq@transport.ug.edu.pk',
            address: 'House 654, Street 20, Gujrat',
            status: 'unavailable',
            assignedBus: null,
            assignedRoute: null,
            experience: '3 years',
            rating: 4.4,
            totalTrips: 560
        }
    ],
    
    buses: [
        {
            id: 1,
            plateNumber: 'UG-2023',
            model: 'Hino Rosa',
            capacity: 35,
            year: 2023,
            status: 'active',
            fuelType: 'diesel',
            assignedRoute: 'R-001',
            assignedDriver: 'Ahmed Khan',
            lastMaintenance: '2024-10-01',
            nextMaintenance: '2024-12-01',
            mileage: 25000,
            fuelEfficiency: '12 km/L',
            condition: 'excellent'
        },
        {
            id: 2,
            plateNumber: 'UG-2022',
            model: 'Toyota Coaster',
            capacity: 30,
            year: 2022,
            status: 'active',
            fuelType: 'diesel',
            assignedRoute: 'R-002',
            assignedDriver: 'Muhammad Ali',
            lastMaintenance: '2024-09-15',
            nextMaintenance: '2024-11-15',
            mileage: 45000,
            fuelEfficiency: '10 km/L',
            condition: 'good'
        },
        {
            id: 3,
            plateNumber: 'UG-2021',
            model: 'Isuzu NPR',
            capacity: 40,
            year: 2021,
            status: 'active',
            fuelType: 'diesel',
            assignedRoute: 'R-003',
            assignedDriver: 'Hassan Ahmed',
            lastMaintenance: '2024-08-20',
            nextMaintenance: '2024-10-20',
            mileage: 65000,
            fuelEfficiency: '9 km/L',
            condition: 'good'
        },
        {
            id: 4,
            plateNumber: 'UG-2020',
            model: 'Suzuki APV',
            capacity: 15,
            year: 2020,
            status: 'active',
            fuelType: 'petrol',
            assignedRoute: 'R-004',
            assignedDriver: 'Fatima Sheikh',
            lastMaintenance: '2024-09-30',
            nextMaintenance: '2024-11-30',
            mileage: 85000,
            fuelEfficiency: '14 km/L',
            condition: 'fair'
        },
        {
            id: 5,
            plateNumber: 'UG-2019',
            model: 'Hino Rosa',
            capacity: 35,
            year: 2019,
            status: 'maintenance',
            fuelType: 'diesel',
            assignedRoute: null,
            assignedDriver: null,
            lastMaintenance: '2024-10-10',
            nextMaintenance: '2024-10-25',
            mileage: 120000,
            fuelEfficiency: '8 km/L',
            condition: 'needs repair'
        },
        {
            id: 6,
            plateNumber: 'UG-2018',
            model: 'Toyota Hiace',
            capacity: 20,
            year: 2018,
            status: 'inactive',
            fuelType: 'petrol',
            assignedRoute: null,
            assignedDriver: null,
            lastMaintenance: '2024-07-15',
            nextMaintenance: '2024-12-15',
            mileage: 150000,
            fuelEfficiency: '12 km/L',
            condition: 'retired'
        }
    ],
    
    fuel: [
        {
            id: 1,
            date: '2024-10-20',
            busId: 1,
            busPlate: 'UG-2023',
            quantity: 45.5,
            cost: 6825.00,
            odometer: 25150,
            efficiency: 11.8,
            fuelType: 'diesel',
            station: 'PSO Main Station',
            attendant: 'Ali Hassan'
        },
        {
            id: 2,
            date: '2024-10-19',
            busId: 2,
            busPlate: 'UG-2022',
            quantity: 38.2,
            cost: 5730.00,
            odometer: 45280,
            efficiency: 10.2,
            fuelType: 'diesel',
            station: 'Shell Station',
            attendant: 'Ahmad Khan'
        },
        {
            id: 3,
            date: '2024-10-18',
            busId: 3,
            busPlate: 'UG-2021',
            quantity: 52.0,
            cost: 7800.00,
            odometer: 65420,
            efficiency: 8.9,
            fuelType: 'diesel',
            station: 'Total Station',
            attendant: 'Usman Ali'
        },
        {
            id: 4,
            date: '2024-10-17',
            busId: 4,
            busPlate: 'UG-2020',
            quantity: 25.8,
            cost: 3870.00,
            odometer: 85150,
            efficiency: 13.5,
            fuelType: 'petrol',
            station: 'PSO Main Station',
            attendant: 'Hassan Ahmed'
        },
        {
            id: 5,
            date: '2024-10-16',
            busId: 1,
            busPlate: 'UG-2023',
            quantity: 47.2,
            cost: 7080.00,
            odometer: 24980,
            efficiency: 12.1,
            fuelType: 'diesel',
            station: 'Shell Station',
            attendant: 'Ali Hassan'
        },
        {
            id: 6,
            date: '2024-10-15',
            busId: 2,
            busPlate: 'UG-2022',
            quantity: 41.5,
            cost: 6225.00,
            odometer: 45050,
            efficiency: 9.8,
            fuelType: 'diesel',
            station: 'Total Station',
            attendant: 'Ahmad Khan'
        }
    ],
    
    fuelStats: {
        totalCost: 37530.00,
        avgConsumption: 10.5,
        monthConsumption: 250.2,
        alerts: 2,
        efficiency: {
            'UG-2023': 12.0,
            'UG-2022': 10.0,
            'UG-2021': 8.9,
            'UG-2020': 13.5
        }
    }
};

// API Configuration
const API_CONFIG = {
    baseUrl: 'http://localhost/code/public/', // CodeIgniter public path
    endpoints: {
        dashboard: 'api/dashboard/stats',
        activities: 'api/dashboard/activities',
        routes: 'api/routes',
        drivers: 'api/drivers',
        buses: 'api/vehicles',
        vehicles: 'api/vehicles',
        fuel: 'api/fuel',
        stations: 'api/stations',
        timeslots: 'api/timeslots',
        zones: 'api/zones'
    },
    timeout: 30000 // 30 seconds timeout for database queries
};

// API Handler Class
class APIHandler {
    constructor() {
        this.cache = new Map();
        this.cacheTimeout = 5 * 60 * 1000; // 5 minutes cache
        this.pendingRequests = new Map(); // Track pending requests to avoid duplicates
    }

    // Generic API call with fallback to static data
    async fetchData(endpoint, fallbackData, useCache = true) {
        const cacheKey = endpoint;
        
        // Check cache first
        if (useCache && this.cache.has(cacheKey)) {
            const cached = this.cache.get(cacheKey);
            if (Date.now() - cached.timestamp < this.cacheTimeout) {
                console.log(`Using cached data for ${endpoint}`);
                return cached.data;
            }
        }
        
        // Check if there's already a pending request for this endpoint
        if (this.pendingRequests.has(cacheKey)) {
            console.log(`Waiting for pending request: ${endpoint}`);
            try {
                return await this.pendingRequests.get(cacheKey);
            } catch (error) {
                // If pending request failed, continue to make a new one
            }
        }

        // Create the fetch promise
        const fetchPromise = (async () => {
            try {
                console.log(`Attempting to fetch from API: ${endpoint}`);
                
                const response = await fetch(API_CONFIG.baseUrl + endpoint, {
                    headers: {
                        'Content-Type': 'application/json',
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log(`API call successful for ${endpoint}`);
                
                // Cache the result
                if (useCache) {
                    this.cache.set(cacheKey, {
                        data: data,
                        timestamp: Date.now()
                    });
                }
                
                return data;
                
            } catch (error) {
                console.warn(`API call failed for ${endpoint}:`, error.message);
                console.log(`Using static fallback data for ${endpoint}`);
                
                // Return static fallback data
                return fallbackData;
            } finally {
                // Remove from pending requests
                this.pendingRequests.delete(cacheKey);
            }
        })();
        
        // Store as pending request
        this.pendingRequests.set(cacheKey, fetchPromise);
        
        return fetchPromise;
    }

    // Dashboard data
    async getDashboardData() {
        try {
            // Get stats from CodeIgniter API
            const statsResponse = await this.fetchData(API_CONFIG.endpoints.dashboard, STATIC_DATA.dashboard.stats);
            
            // Get activities from CodeIgniter API
            const activitiesResponse = await this.fetchData(API_CONFIG.endpoints.activities, STATIC_DATA.dashboard.activities);
            
            return {
                stats: statsResponse.data || statsResponse,
                activities: activitiesResponse.data || activitiesResponse
            };
        } catch (error) {
            console.warn('Dashboard API failed, using static data:', error);
            return STATIC_DATA.dashboard;
        }
    }

    // Routes data
    async getRoutes() {
        try {
            const response = await this.fetchData(API_CONFIG.endpoints.routes, STATIC_DATA.routes);
            
            // Check if it's our CodeIgniter API response
            if (response && response.status === 'success' && response.data) {
                return response.data;
            }
            
            // Check if it's direct data array
            if (Array.isArray(response)) {
                return response;
            }
            
            return STATIC_DATA.routes;
        } catch (error) {
            console.warn('Routes API failed, using static data:', error);
            return STATIC_DATA.routes;
        }
    }

    // Drivers data
    async getDrivers() {
        try {
            const response = await this.fetchData(API_CONFIG.endpoints.drivers, STATIC_DATA.drivers);
            
            if (response && response.status === 'success' && response.data) {
                return response.data;
            }
            
            if (Array.isArray(response)) {
                return response;
            }
            
            return STATIC_DATA.drivers;
        } catch (error) {
            console.warn('Drivers API failed, using static data:', error);
            return STATIC_DATA.drivers;
        }
    }

    // Buses data
    async getBuses() {
        try {
            const response = await this.fetchData(API_CONFIG.endpoints.buses, STATIC_DATA.buses);
            
            // Check if it's our CodeIgniter API response
            if (response && response.status === 'success' && response.data) {
                return response.data;
            }
            
            // Check if it's direct data array
            if (Array.isArray(response)) {
                return response;
            }
            
            return STATIC_DATA.buses;
        } catch (error) {
            console.warn('Buses API failed, using static data:', error);
            return STATIC_DATA.buses;
        }
    }

    // Fuel data
    async getFuelData() {
        try {
            const response = await this.fetchData(API_CONFIG.endpoints.fuel, STATIC_DATA.fuel);
            
            if (response && response.status === 'success' && response.data) {
                return response.data;
            }
            
            if (Array.isArray(response)) {
                return response;
            }
            
            return STATIC_DATA.fuel;
        } catch (error) {
            console.warn('Fuel API failed, using static data:', error);
            return STATIC_DATA.fuel;
        }
    }

    // Get fuel statistics
    async getFuelStats() {
        // Always return static data for stats as it's calculated data
        return STATIC_DATA.fuelStats;
    }

    // Clear cache
    clearCache() {
        this.cache.clear();
        console.log('API cache cleared');
    }

    // Get cache status
    getCacheStatus() {
        return {
            size: this.cache.size,
            keys: Array.from(this.cache.keys()),
            timeout: this.cacheTimeout
        };
    }
}

// Data Management Class for CRUD operations
class DataManager {
    constructor() {
        this.data = {
            routes: [...STATIC_DATA.routes],
            drivers: [...STATIC_DATA.drivers],
            buses: [...STATIC_DATA.buses],
            fuel: [...STATIC_DATA.fuel]
        };
        this.loadFromStorage();
    }

    // Load data from localStorage
    loadFromStorage() {
        try {
            const stored = localStorage.getItem('transportSystemData');
            if (stored) {
                const parsedData = JSON.parse(stored);
                this.data = { ...this.data, ...parsedData };
            }
        } catch (error) {
            console.warn('Error loading data from storage:', error);
        }
    }

    // Save data to localStorage
    saveToStorage() {
        try {
            localStorage.setItem('transportSystemData', JSON.stringify(this.data));
        } catch (error) {
            console.warn('Error saving data to storage:', error);
        }
    }

    // Get data by type
    getData(type) {
        return this.data[type] || [];
    }

    // Get single item by ID
    getById(type, id) {
        return this.data[type]?.find(item => item.id == id);
    }

    // Add new item
    add(type, item) {
        if (!this.data[type]) this.data[type] = [];
        
        // Generate new ID
        const maxId = Math.max(0, ...this.data[type].map(i => i.id || 0));
        item.id = maxId + 1;
        
        this.data[type].push(item);
        this.saveToStorage();
        return item;
    }

    // Update existing item
    update(type, id, updatedItem) {
        const index = this.data[type]?.findIndex(item => item.id == id);
        if (index !== -1) {
            this.data[type][index] = { ...this.data[type][index], ...updatedItem, id: parseInt(id) };
            this.saveToStorage();
            return this.data[type][index];
        }
        return null;
    }

    // Delete item
    delete(type, id) {
        const index = this.data[type]?.findIndex(item => item.id == id);
        if (index !== -1) {
            const deleted = this.data[type].splice(index, 1)[0];
            this.saveToStorage();
            return deleted;
        }
        return null;
    }

    // Get dashboard stats
    getDashboardStats() {
        return {
            totalRoutes: this.data.routes.length,
            activeBuses: this.data.buses.filter(b => b.status === 'active').length,
            availableDrivers: this.data.drivers.filter(d => d.status === 'available').length,
            fuelConsumption: this.data.fuel.reduce((sum, f) => sum + parseFloat(f.quantity || 0), 0)
        };
    }
}

// Create global API handler instance
window.apiHandler = new APIHandler();

// Create global data manager instance
window.dataManager = new DataManager();

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { APIHandler, DataManager, STATIC_DATA, API_CONFIG };
}
