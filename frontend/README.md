# Smart Transport System - Admin Panel

A comprehensive web-based admin panel for managing university transport operations with real-time tracking, route management, driver management, bus fleet management, and fuel monitoring. Built for the University of Gujrat's transportation system with live GPS tracking and interactive mapping capabilities.

## Features

### 🚌 **Dashboard Overview**
- Real-time statistics for routes, buses, drivers, and fuel consumption
- Recent activity feed
- Quick action buttons for common tasks
- Responsive design with modern UI

### 🛣️ **Route Management**
- Create, edit, and delete transport routes with GPS coordinates
- Dynamic route stops management with latitude/longitude
- Assign buses and drivers to routes
- Route status tracking (active/inactive)
- Search and filter functionality
- **Route View Modal**: Comprehensive route details with live tracking
- Interactive route visualization on maps

### 👨‍💼 **Driver Management**
- Complete driver profile management
- License tracking with expiry notifications
- Driver availability status
- Contact information and documentation
- Assignment history and performance tracking

### 🚐 **Bus Management**
- Fleet management with detailed bus records
- Status tracking (active, inactive, maintenance)
- Maintenance scheduling and history
- Capacity and specification management
- Route assignment tracking

### ⛽ **Fuel Management**
- Fuel consumption tracking with detailed analytics
- Cost analysis and reporting with efficiency metrics
- Real-time efficiency monitoring (km/L calculations)
- Theft detection alerts and unusual consumption patterns
- Monthly consumption statistics and trends
- Multi-fuel type support (diesel, petrol, CNG)

### 🗺️ **Live Bus Tracking**
- **Interactive Maps**: Real-time bus tracking with Leaflet.js and OpenStreetMap
- **Route Visualization**: Complete route display with stops and paths
- **Live Animation**: Smooth bus movement simulation along routes
- **Tracking Controls**: Start, pause, stop tracking functionality
- **Progress Monitoring**: Real-time progress bars and ETA calculations
- **Multiple Map Views**: Main live map + route-specific modal maps
- **GPS Integration**: Actual GPS coordinates for all stops and routes

## Technology Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5.3.0
- **JavaScript**: jQuery 3.7.1, Vanilla JS
- **Mapping**: Leaflet.js 1.9.4 with OpenStreetMap tiles
- **Icons**: Font Awesome 6.4.0
- **Data Storage**: Browser LocalStorage with API fallback
- **API**: RESTful API with JSONPlaceholder fallback for testing
- **Responsive**: Mobile-first design approach with full device support

## File Structure

```
frontend/
├── index.html              # Main HTML file with all UI components
├── assets/
│   ├── css/
│   │   └── style.css      # Custom CSS styles and responsive design
│   └── js/
│       ├── data.js        # API handler, static data, and data management
│       ├── app.js         # Main application logic and CRUD operations
│       └── map.js         # Live mapping and tracking functionality
├── README.md              # Project documentation
└── PROJECT_SUMMARY.md     # Comprehensive project summary
```

## Getting Started

### **Quick Start**
1. **Clone or download** the project files
2. **Open** `index.html` in a modern web browser (Chrome, Edge, Firefox, Safari)
3. **Navigate** through different sections using the top navigation
4. **Interact** with the data - all CRUD operations are fully functional

### **Feature Walkthrough**
1. **Dashboard**: View real-time statistics and recent activities
2. **Routes**: Create routes with GPS coordinates, assign buses/drivers
3. **Drivers**: Manage driver profiles, licenses, and assignments
4. **Buses**: Track fleet status, maintenance, and assignments
5. **Fuel**: Record fuel entries and monitor consumption
6. **Live Map**: Track buses in real-time on interactive maps
7. **Route View**: Click the 👁️ icon in routes table for detailed view with live tracking

## API Integration

The application includes a robust API handler that:

- **Attempts to fetch** data from external APIs first
- **Falls back** to static JSON data if API calls fail
- **Caches** API responses for better performance
- **Handles timeouts** and network errors gracefully
- **Transforms** external API data to match our data structure

### API Configuration

```javascript
const API_CONFIG = {
    baseUrl: 'https://jsonplaceholder.typicode.com',
    endpoints: {
        dashboard: '/posts/1',
        routes: '/posts',
        drivers: '/users',
        buses: '/albums',
        fuel: '/photos'
    },
    timeout: 5000
};
```

## Features Implemented

### ✅ **Dashboard**
- Statistics cards with real-time data
- Recent activities feed
- Quick action buttons
- Responsive layout

### ✅ **Route Management**
- Complete CRUD operations
- Route assignment functionality
- Search and filter capabilities
- Status management

### ✅ **Driver Management**
- Driver profile management
- License expiry tracking
- Availability status
- Assignment tracking

### ✅ **Bus Management**
- Fleet management
- Maintenance scheduling
- Status tracking
- Assignment management

### ✅ **Fuel Management**
- Consumption tracking
- Cost analysis
- Efficiency monitoring
- Alert system

## Data Structure

### Routes (Updated with GPS Coordinates)
```javascript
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
}
```

### Drivers
```javascript
{
    id: 1,
    driverId: 'D-001',
    name: 'Ahmed Khan',
    cnic: '12345-6789012-3',
    licenseNo: 'LIC-001-2023',
    licenseExpiry: '2025-12-31',
    phone: '+92-300-1234567',
    email: 'ahmed.khan@transport.ug.edu.pk',
    status: 'available'
}
```

### Buses
```javascript
{
    id: 1,
    plateNumber: 'UG-2023',
    model: 'Hino Rosa',
    capacity: 35,
    year: 2023,
    status: 'active',
    fuelType: 'diesel',
    assignedRoute: 'R-001'
}
```

### Fuel Entries
```javascript
{
    id: 1,
    date: '2024-10-20',
    busId: 1,
    busPlate: 'UG-2023',
    quantity: 45.5,
    cost: 6825.00,
    odometer: 25150,
    efficiency: 11.8
}
```

## Browser Compatibility

- ✅ Chrome (recommended)
- ✅ Microsoft Edge
- ✅ Firefox
- ✅ Safari
- ✅ Opera

## Responsive Design

The admin panel is fully responsive and works on:
- 📱 Mobile devices (320px+)
- 📱 Tablets (768px+)
- 💻 Desktops (1024px+)
- 🖥️ Large screens (1200px+)

## Key Features

### 🔄 **Real-time Updates**
- Automatic data refresh
- Live status updates
- Real-time notifications

### 🎨 **Modern UI/UX**
- Clean, professional design
- Intuitive navigation
- Smooth animations and transitions
- Consistent color scheme

### 🔍 **Search & Filter**
- Global search functionality
- Advanced filtering options
- Real-time search results

### 📊 **Analytics**
- Fuel consumption analytics
- Performance metrics
- Cost analysis
- Efficiency tracking

### 🔐 **Security Features**
- Input validation
- XSS protection
- Secure data handling

## System Relationships & Data Flow

### **Entity Relationships**
```
Routes ←→ Buses ←→ Drivers
   ↓        ↓        ↓
   └── Fuel Entries ←┘
```

### **Data Connections Explained**
1. **Route ↔ Bus**: Each route can be assigned to one bus (`assignedBus` field)
2. **Route ↔ Driver**: Each route can be assigned to one driver (`assignedDriver` field)  
3. **Bus ↔ Driver**: Drivers are assigned to specific buses (`assignedBus` field in driver)
4. **Bus ↔ Fuel**: Fuel entries are linked to buses (`busId` field in fuel entries)
5. **Route ↔ Stops**: Routes contain multiple stops with GPS coordinates for mapping

### **API Integration Flow**
```
User Action → API Call → Success? → Update UI & LocalStorage
                ↓
              Failure → Static Data → Update UI & LocalStorage
```

## Live Tracking System

### **How Live Tracking Works**
1. **Route Selection**: Admin selects a route from dropdown
2. **Map Initialization**: System loads route with stops and GPS coordinates
3. **Bus Simulation**: Animated bus marker moves along the route path
4. **Real-time Updates**: Progress, speed, ETA updated every 2 seconds
5. **Stop Detection**: System detects when bus reaches each stop
6. **Completion**: Bus completes route and tracking stops automatically

### **Route View Modal Features**
- **Comprehensive Details**: Route, bus, driver, and fuel information in one view
- **Interactive Map**: Dedicated map showing only the selected route
- **Live Tracking**: Independent tracking controls for each route
- **Stop Management**: Visual display of all route stops with coordinates
- **Performance Analytics**: Real-time fuel efficiency and cost data

## Future Enhancements

### **Phase 2: Backend Integration**
- 🔄 **Real Database**: Connect to MySQL/PostgreSQL database
- 🔐 **User Authentication**: Role-based access control system
- 📡 **Real GPS Hardware**: Actual GPS tracking devices in buses
- 🔄 **Real-time Sync**: Live data synchronization across devices

### **Phase 3: Advanced Features**
- 📱 **Mobile App**: Student-facing mobile application
- 📧 **Push Notifications**: Real-time alerts and updates
- 📈 **Advanced Analytics**: Machine learning for route optimization
- 🌙 **Dark Mode**: Alternative theme support
- 📊 **Export/Import**: Data export and backup functionality
- 👥 **Multi-campus**: Support for multiple university campuses

## Development Notes

- All JavaScript functions are properly documented
- CSS follows BEM methodology where applicable
- Code is modular and maintainable
- Error handling is implemented throughout
- Performance optimizations included

## Support

For technical support or feature requests, please contact the development team.

## Project Summary

The Smart Transport System Admin Panel is a complete web-based solution for university transport management. It successfully integrates:

- ✅ **Complete CRUD Operations**: Full data management for all entities
- ✅ **Live GPS Tracking**: Real-time bus tracking with interactive maps  
- ✅ **Comprehensive Analytics**: Detailed fuel consumption and performance metrics
- ✅ **Responsive Design**: Works perfectly on all devices and screen sizes
- ✅ **Data Persistence**: LocalStorage with API fallback for reliability
- ✅ **Professional UI**: Modern, intuitive interface with smooth animations
- ✅ **System Integration**: Seamless connections between routes, buses, drivers, and fuel

### **Key Achievements**
1. **Real-time Simulation**: Live bus movement with GPS coordinates
2. **Complete Integration**: All transport entities properly connected
3. **Professional Interface**: Production-ready admin panel
4. **Scalable Architecture**: Ready for backend integration
5. **Comprehensive Features**: All requirements successfully implemented

For detailed technical information, see [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)

---

**Smart Transport System** - University of Gujrat  
*Developed by: Zohaib Suleman (22011598-011), Muhammad Yatoof (22011598-039), Hassan Tanveer (22011598-033)*  
*Department of Software Engineering*  
*Version 1.0 - October 2024*

**🚀 Ready for Production Deployment**
