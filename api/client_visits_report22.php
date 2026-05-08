<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Visits Report & Route Visualization</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- Custom Styles -->
    <style>
        body {
            padding: 20px;
            background-color: #f5f5f5;
        }
        .map-container {
            height: 600px;
            min-height: 400px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
            position: relative;
            background-color: #e0e0e0;
        }
        #map {
            height: 100%;
            width: 100%;
            min-height: 400px;
            border-radius: 8px;
            z-index: 1;
        }
        #mapError {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .control-panel {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stats-panel {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .visit-marker {
            background-color: #007bff;
            border: 3px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
        }
        .checkin-marker {
            background-color: #28a745;
            border: 3px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
        }
        .checkout-marker {
            background-color: #dc3545;
            border: 3px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
        }
        .route-line {
            color: #007bff;
            weight: 4;
            opacity: 0.7;
        }
        .visits-table {
            margin-top: 20px;
        }
        .visits-table table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        /* Select2 styling */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .stat-card h5 {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            margin-bottom: 10px;
        }
        .stat-card h3 {
            color: white;
            font-weight: bold;
            margin: 0;
        }
        .distance-label, .route-distance-label {
            pointer-events: none;
        }
        .timeline-entry {
            border-left: 3px solid #007bff;
            padding-left: 10px;
            margin-bottom: 10px;
        }
        .timeline-entry.checkin {
            border-left-color: #28a745;
        }
        .timeline-entry.checkout {
            border-left-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1 class="mb-4">📍 Client Visits Report & Route Visualization</h1>
        
        <!-- Control Panel -->
        <div class="control-panel">
            <div class="row align-items-end mb-3">
                <div class="col-md-3">
                    <label for="employeeSelect" class="form-label">Select Employee:</label>
                    <select id="employeeSelect" class="form-select">
                        <option value="">-- Select Employee --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="startDatePicker" class="form-label">Start Date:</label>
                    <input type="date" id="startDatePicker" class="form-control" value="<?php echo date('Y-m-d', strtotime('-7 days')); ?>">
                </div>
                <div class="col-md-2">
                    <label for="endDatePicker" class="form-label">End Date:</label>
                    <input type="date" id="endDatePicker" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-2">
                    <label for="startTimePicker" class="form-label">Start Time:</label>
                    <input type="time" id="startTimePicker" class="form-control" value="">
                </div>
                <div class="col-md-2">
                    <label for="endTimePicker" class="form-label">End Time:</label>
                    <input type="time" id="endTimePicker" class="form-control" value="">
                </div>
                <div class="col-md-1">
                    <button id="showReport" class="btn btn-primary w-100">Show</button>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> Leave time fields empty to view all visits for selected dates. 
                        Use time filters to see where employee was at specific times.
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Stats Panel -->
        <div class="stats-panel">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h5>Total Visits</h5>
                        <h3 id="totalVisits">0</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <h5>Distance Traveled</h5>
                        <h3 id="totalDistance">0.00 KM</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <h5>Meeting Time</h5>
                        <h3 id="totalMeetingTime">0h 0m</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <h5>Avg Visit Duration</h5>
                        <h3 id="avgDuration">0m</h3>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Map Container -->
        <div class="map-container">
            <div id="map" style="width: 100%; height: 100%; min-height: 400px;"></div>
            <div id="mapError" style="display: none; padding: 20px; text-align: center; color: red;">
                <p>Map failed to load. Please refresh the page.</p>
            </div>
        </div>
        
        <!-- Timeline View -->
        <div class="visits-table mt-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Time-Wise Location Timeline</h5>
                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleTimelineView()">
                        <span id="timelineToggleText">Show Timeline</span>
                    </button>
                </div>
                <div class="card-body p-0" id="timelineView" style="display: none;">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Location</th>
                                    <th>Coordinates</th>
                                    <th>Distance from Previous</th>
                                </tr>
                            </thead>
                            <tbody id="timelineTableBody">
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Timeline will appear here</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Visits Table -->
        <div class="visits-table mt-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Visit Details</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Duration</th>
                                    <th>Distance</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody id="visitsTableBody">
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Select employee and date range to view visits</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        // Global variables
        let map;
        let visitMarkers = [];
        let routePolylines = [];
        
        // Initialize map
        function initMap() {
            try {
                const mapElement = document.getElementById('map');
                if (!mapElement) {
                    console.error('Map element not found');
                    return;
                }
                
                // Check if Leaflet is loaded
                if (typeof L === 'undefined') {
                    console.error('Leaflet library not loaded');
                    alert('Map library not loaded. Please refresh the page.');
                    return;
                }
                
                // Default center (Nagpur, India - adjust as needed)
                map = L.map('map').setView([21.1458, 79.0882], 13);
                
                // Add OpenStreetMap tiles
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);
                
                console.log('Map initialized successfully');
                
                // Hide error message if it was shown
                const mapError = document.getElementById('mapError');
                if (mapError) {
                    mapError.style.display = 'none';
                }
            } catch (error) {
                console.error('Error initializing map:', error);
                const mapError = document.getElementById('mapError');
                if (mapError) {
                    mapError.style.display = 'block';
                    mapError.innerHTML = '<p><strong>Error initializing map:</strong> ' + error.message + '</p><p>Please check browser console for details.</p>';
                }
                const mapContainer = document.getElementById('map');
                if (mapContainer) {
                    mapContainer.style.display = 'none';
                }
            }
        }
        
        // Load employees for dropdown
        async function loadEmployees() {
            try {
                const response = await fetch('get_employees_for_tracking.php');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const jsonData = await response.json();
                
                // Handle both response formats:
                // 1. Wrapped format: {status: 'success', data: [...]}
                // 2. Raw array format: [...]
                let employees = [];
                
                if (Array.isArray(jsonData)) {
                    // Raw array format (fallback)
                    employees = jsonData;
                } else if (jsonData.status === 'success' && jsonData.data && Array.isArray(jsonData.data)) {
                    // Wrapped format (expected)
                    employees = jsonData.data;
                } else if (jsonData.data && Array.isArray(jsonData.data)) {
                    // Data exists but no status check
                    employees = jsonData.data;
                } else {
                    throw new Error('Invalid response format from API');
                }
                
                const select = document.getElementById('employeeSelect');
                select.innerHTML = '<option value="">-- Select Employee --</option>';
                
                if (employees.length === 0) {
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'No employees found';
                    select.appendChild(option);
                } else {
                    employees.forEach(emp => {
                        const option = document.createElement('option');
                        option.value = emp.employee_id || emp.id;
                        let displayText = `${emp.name || 'Employee'}`;
                        if (emp.employee_id || emp.id) {
                            displayText += ` (ID: ${emp.employee_id || emp.id})`;
                        }
                        if (emp.shop_name) {
                            displayText += ` - ${emp.shop_name}`;
                        }
                        option.textContent = displayText;
                        option.setAttribute('data-name', (emp.name || '').toLowerCase());
                        option.setAttribute('data-id', (emp.employee_id || emp.id || '').toString());
                        option.setAttribute('data-shop', (emp.shop_name || '').toLowerCase());
                        select.appendChild(option);
                    });
                    
                    // Initialize Select2 with search functionality
                    $('#employeeSelect').select2({
                        theme: 'bootstrap-5',
                        placeholder: 'Search by name or ID...',
                        allowClear: true,
                        width: '100%',
                        matcher: function(params, data) {
                            if (!params.term) {
                                return data;
                            }
                            
                            const term = params.term.toLowerCase().trim();
                            const name = (data.element.getAttribute('data-name') || '').toLowerCase();
                            const id = (data.element.getAttribute('data-id') || '').toLowerCase();
                            const shop = (data.element.getAttribute('data-shop') || '').toLowerCase();
                            const text = (data.text || '').toLowerCase();
                            
                            if (name.includes(term) || 
                                id.includes(term) || 
                                shop.includes(term) || 
                                text.includes(term)) {
                                return data;
                            }
                            
                            return null;
                        }
                    });
                }
            } catch (error) {
                console.error('Error loading employees:', error);
                alert(`Failed to load employees: ${error.message}`);
            }
        }
        
        // Haversine formula to calculate distance between two points
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Earth's radius in kilometers
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c; // Distance in kilometers
        }
        
        // Format duration
        function formatDuration(minutes) {
            if (!minutes || minutes === 0) return '0m';
            const hours = Math.floor(minutes / 60);
            const mins = minutes % 60;
            if (hours > 0) {
                return `${hours}h ${mins}m`;
            }
            return `${mins}m`;
        }
        
        // Clear existing markers and routes
        function clearMap() {
            visitMarkers.forEach(marker => map.removeLayer(marker));
            visitMarkers = [];
            
            routePolylines.forEach(polyline => map.removeLayer(polyline));
            routePolylines = [];
        }
        
        // Get route from OSRM (Open Source Routing Machine)
        async function getRouteFromOSRM(startLat, startLng, endLat, endLng) {
            try {
                // Using OSRM demo server (free, no API key required)
                // Format: /route/v1/driving/{coordinates}?overview=full&geometries=geojson
                const url = `https://router.project-osrm.org/route/v1/driving/${startLng},${startLat};${endLng},${endLat}?overview=full&geometries=geojson`;
                
                // Add timeout to prevent hanging
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 5000); // 5 second timeout
                
                const response = await fetch(url, {
                    method: 'GET',
                    mode: 'cors',
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                
                clearTimeout(timeoutId);
                
                if (!response.ok) {
                    console.warn('OSRM API response not OK:', response.status);
                    return null;
                }
                
                const data = await response.json();
                
                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const route = data.routes[0];
                    const geometry = route.geometry;
                    
                    if (!geometry || !geometry.coordinates || geometry.coordinates.length === 0) {
                        console.warn('OSRM returned empty geometry');
                        return null;
                    }
                    
                    // Convert GeoJSON coordinates to LatLng array
                    const coordinates = geometry.coordinates.map(coord => [coord[1], coord[0]]);
                    return {
                        coordinates: coordinates,
                        distance: route.distance / 1000, // Convert meters to km
                        duration: route.duration // in seconds
                    };
                } else {
                    console.warn('OSRM returned no route:', data.code, data.message || '');
                }
                return null;
            } catch (error) {
                if (error.name === 'AbortError') {
                    console.warn('OSRM request timeout (will use straight line)');
                } else {
                    console.warn('Error fetching route from OSRM (will use straight line):', error.message);
                }
                return null;
            }
        }
        
        // Draw visits on map
        async function drawVisits(visitsData) {
            try {
                if (!map) {
                    console.error('Map not initialized');
                    alert('Map not initialized. Please refresh the page.');
                    return;
                }
                
                clearMap();
                
                if (!visitsData || visitsData.length === 0) {
                    alert('No visits found for the selected period');
                    return;
                }
                
                console.log('Drawing', visitsData.length, 'visits on map');
                
                const bounds = [];
                let totalDistance = 0;
                let totalMinutes = 0;
                let previousVisit = null;
                
                // Show loading indicator
                const mapContainer = document.getElementById('map').parentElement;
                if (!mapContainer) {
                    console.error('Map container not found');
                    return;
                }
                mapContainer.style.position = 'relative';
                const loadingDiv = document.createElement('div');
                loadingDiv.id = 'routeLoading';
                loadingDiv.style.cssText = 'position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); z-index: 1000; text-align: center;';
                loadingDiv.innerHTML = '<div class="spinner-border text-primary" role="status"></div><div class="mt-2">Calculating routes...</div>';
                mapContainer.appendChild(loadingDiv);
            
            // Process visits and get routes
            for (let index = 0; index < visitsData.length; index++) {
                const visit = visitsData[index];
                const checkInLat = parseFloat(visit.latitude);
                const checkInLng = parseFloat(visit.longitude);
                const duration = visit.duration_minutes || 0;
                const visit = visitsData[index];
                const checkInLat = parseFloat(visit.latitude);
                const checkInLng = parseFloat(visit.longitude);
                
                // Add check-in marker (green)
                const checkInMarker = L.marker([checkInLat, checkInLng], {
                    icon: L.divIcon({
                        className: 'checkin-marker',
                        iconSize: [20, 20],
                        iconAnchor: [10, 10]
                    })
                }).addTo(map);
                
                const checkInTime = new Date(visit.check_in_time).toLocaleString();
                const checkOutTime = visit.check_out_time ? new Date(visit.check_out_time).toLocaleString() : 'Ongoing';
                const duration = visit.duration_minutes || 0;
                
                // Calculate check-in to check-out distance for popup
                let checkInOutDistance = '0.000';
                if (visit.check_in_out_distance_km !== undefined) {
                    checkInOutDistance = visit.check_in_out_distance_km.toFixed(3);
                } else if (visit.check_out_latitude && visit.check_out_longitude) {
                    checkInOutDistance = calculateDistance(
                        checkInLat,
                        checkInLng,
                        parseFloat(visit.check_out_latitude),
                        parseFloat(visit.check_out_longitude)
                    ).toFixed(3);
                }
                
                checkInMarker.bindPopup(`
                    <strong>Check In - Visit #${index + 1}</strong><br>
                    <b>Location:</b> ${visit.location_name || 'Unknown'}<br>
                    <b>Time:</b> ${checkInTime}<br>
                    <b>Duration:</b> ${formatDuration(duration)}<br>
                    <b>Distance:</b> ${checkInOutDistance} km (Check In → Out)<br>
                    <b>Details:</b> ${visit.details ? visit.details.substring(0, 50) + '...' : 'N/A'}
                `);
                visitMarkers.push(checkInMarker);
                bounds.push([checkInLat, checkInLng]);
                
                // Add check-out marker if available (red)
                if (visit.check_out_latitude && visit.check_out_longitude) {
                    const checkOutLat = parseFloat(visit.check_out_latitude);
                    const checkOutLng = parseFloat(visit.check_out_longitude);
                    
                    const checkOutMarker = L.marker([checkOutLat, checkOutLng], {
                        icon: L.divIcon({
                            className: 'checkout-marker',
                            iconSize: [20, 20],
                            iconAnchor: [10, 10]
                        })
                    }).addTo(map);
                    
                    // Calculate distance for checkout popup
                    let checkInOutDistancePopup = '0.000';
                    if (visit.check_in_out_distance_km !== undefined) {
                        checkInOutDistancePopup = visit.check_in_out_distance_km.toFixed(3);
                    } else {
                        checkInOutDistancePopup = calculateDistance(
                            checkInLat,
                            checkInLng,
                            checkOutLat,
                            checkOutLng
                        ).toFixed(3);
                    }
                    
                    checkOutMarker.bindPopup(`
                        <strong>Check Out - Visit #${index + 1}</strong><br>
                        <b>Time:</b> ${checkOutTime}<br>
                        <b>Duration:</b> ${formatDuration(duration)}<br>
                        <b>Distance:</b> ${checkInOutDistancePopup} km (from Check In)
                    `);
                    visitMarkers.push(checkOutMarker);
                    bounds.push([checkOutLat, checkOutLng]);
                    
                    // Calculate check-in to check-out distance
                    const checkInOutDistance = visit.check_in_out_distance_km !== undefined 
                        ? visit.check_in_out_distance_km 
                        : calculateDistance(checkInLat, checkInLng, checkOutLat, checkOutLng);
                    
                    // Try to get route from check-in to check-out using OSRM
                    try {
                        const checkInOutRoute = await getRouteFromOSRM(checkInLat, checkInLng, checkOutLat, checkOutLng);
                        
                        // Draw route along streets (blue dashed line) if available
                        if (checkInOutRoute && checkInOutRoute.coordinates && checkInOutRoute.coordinates.length > 0) {
                            const polyline = L.polyline(checkInOutRoute.coordinates, {
                                color: '#007bff',
                                weight: 3,
                                opacity: 0.6,
                                dashArray: '5, 10'
                            }).addTo(map);
                            routePolylines.push(polyline);
                        } else {
                            // Fallback to straight line if routing fails
                            const polyline = L.polyline(
                                [[checkInLat, checkInLng], [checkOutLat, checkOutLng]],
                                {
                                    color: '#007bff',
                                    weight: 3,
                                    opacity: 0.6,
                                    dashArray: '5, 10'
                                }
                            ).addTo(map);
                            routePolylines.push(polyline);
                        }
                    } catch (error) {
                        console.warn('Error drawing check-in to check-out route:', error);
                        // Fallback to straight line
                        const polyline = L.polyline(
                            [[checkInLat, checkInLng], [checkOutLat, checkOutLng]],
                            {
                                color: '#007bff',
                                weight: 3,
                                opacity: 0.6,
                                dashArray: '5, 10'
                            }
                        ).addTo(map);
                        routePolylines.push(polyline);
                    }
                    
                    // Add distance label in the middle of the route
                    const midLat = (checkInLat + checkOutLat) / 2;
                    const midLng = (checkInLng + checkOutLng) / 2;
                    const distanceLabel = L.marker([midLat, midLng], {
                        icon: L.divIcon({
                            className: 'distance-label',
                            html: `<div style="background: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold; border: 1px solid #007bff;">${checkInOutDistance.toFixed(3)} km</div>`,
                            iconSize: [60, 20],
                            iconAnchor: [30, 10]
                        })
                    }).addTo(map);
                    visitMarkers.push(distanceLabel);
                }
                
                // Draw route line from previous visit to current visit (along streets)
                if (previousVisit && previousVisit.check_out_latitude && previousVisit.check_out_longitude) {
                    const prevLat = parseFloat(previousVisit.check_out_latitude);
                    const prevLng = parseFloat(previousVisit.check_out_longitude);
                    
                    // Calculate straight-line distance first
                    const straightDistance = calculateDistance(prevLat, prevLng, checkInLat, checkInLng);
                    
                    // Try to get route along streets using OSRM
                    try {
                        const travelRoute = await getRouteFromOSRM(prevLat, prevLng, checkInLat, checkInLng);
                        const routeDistance = travelRoute ? travelRoute.distance : straightDistance;
                        
                        // Draw route along streets (green solid line) if available
                        if (travelRoute && travelRoute.coordinates && travelRoute.coordinates.length > 0) {
                            const routeLine = L.polyline(travelRoute.coordinates, {
                                color: '#28a745',
                                weight: 4,
                                opacity: 0.7
                            }).addTo(map);
                            routePolylines.push(routeLine);
                        } else {
                            // Fallback to straight line if routing fails
                            const routeLine = L.polyline(
                                [[prevLat, prevLng], [checkInLat, checkInLng]],
                                {
                                    color: '#28a745',
                                    weight: 4,
                                    opacity: 0.7
                                }
                            ).addTo(map);
                            routePolylines.push(routeLine);
                        }
                        
                        // Add distance label for travel route
                        const routeMidLat = (prevLat + checkInLat) / 2;
                        const routeMidLng = (prevLng + checkInLng) / 2;
                        const routeLabel = L.marker([routeMidLat, routeMidLng], {
                            icon: L.divIcon({
                                className: 'route-distance-label',
                                html: `<div style="background: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold; border: 1px solid #28a745;">${routeDistance.toFixed(3)} km</div>`,
                                iconSize: [60, 20],
                                iconAnchor: [30, 10]
                            })
                        }).addTo(map);
                        visitMarkers.push(routeLabel);
                        
                        // Add distance to total (travel between visits)
                        totalDistance += routeDistance;
                    } catch (error) {
                        console.warn('Error drawing travel route:', error);
                        // Fallback to straight line
                        const routeLine = L.polyline(
                            [[prevLat, prevLng], [checkInLat, checkInLng]],
                            {
                                color: '#28a745',
                                weight: 4,
                                opacity: 0.7
                            }
                        ).addTo(map);
                        routePolylines.push(routeLine);
                        
                        // Add distance label for fallback route
                        const routeMidLat = (prevLat + checkInLat) / 2;
                        const routeMidLng = (prevLng + checkInLng) / 2;
                        const routeLabel = L.marker([routeMidLat, routeMidLng], {
                            icon: L.divIcon({
                                className: 'route-distance-label',
                                html: `<div style="background: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold; border: 1px solid #28a745;">${straightDistance.toFixed(3)} km</div>`,
                                iconSize: [60, 20],
                                iconAnchor: [30, 10]
                            })
                        }).addTo(map);
                        visitMarkers.push(routeLabel);
                        
                        totalDistance += straightDistance;
                    }
                }
                
                totalMinutes += duration;
                previousVisit = visit;
            }
            
            // Remove loading indicator
            const loadingDiv = document.getElementById('routeLoading');
            if (loadingDiv) {
                loadingDiv.remove();
            }
            
            // Fit map to show all visits
            if (bounds.length > 0) {
                try {
                    const boundsGroup = L.latLngBounds(bounds);
                    map.fitBounds(boundsGroup, { padding: [50, 50] });
                } catch (e) {
                    console.warn('Error fitting bounds:', e);
                    // Fallback: center on first visit
                    if (bounds.length > 0) {
                        map.setView(bounds[0], 13);
                    }
                }
            }
            
            // Update statistics
            document.getElementById('totalVisits').textContent = visitsData.length;
            document.getElementById('totalDistance').textContent = totalDistance.toFixed(2) + ' KM';
            document.getElementById('totalMeetingTime').textContent = formatDuration(totalMinutes);
            
            const avgDuration = visitsData.length > 0 ? Math.round(totalMinutes / visitsData.length) : 0;
            document.getElementById('avgDuration').textContent = formatDuration(avgDuration);
            
            console.log('Map drawing completed. Total distance:', totalDistance.toFixed(2), 'km');
            } catch (error) {
                console.error('Error in drawVisits:', error);
                alert('Error drawing map: ' + error.message);
                // Remove loading indicator even on error
                const loadingDiv = document.getElementById('routeLoading');
                if (loadingDiv) {
                    loadingDiv.remove();
                }
            }
        }
        
        // Toggle timeline view
        function toggleTimelineView() {
            const timelineView = document.getElementById('timelineView');
            const toggleText = document.getElementById('timelineToggleText');
            if (timelineView.style.display === 'none') {
                timelineView.style.display = 'block';
                toggleText.textContent = 'Hide Timeline';
            } else {
                timelineView.style.display = 'none';
                toggleText.textContent = 'Show Timeline';
            }
        }
        
        // Populate timeline table
        function populateTimelineTable(visitsData) {
            const tbody = document.getElementById('timelineTableBody');
            
            if (!visitsData || visitsData.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No visits found</td></tr>';
                return;
            }
            
            // Create timeline entries (check-in and check-out for each visit)
            const timelineEntries = [];
            let previousLocation = null;
            
            visitsData.forEach((visit, index) => {
                const checkInTime = new Date(visit.check_in_time);
                const checkOutTime = visit.check_out_time ? new Date(visit.check_out_time) : null;
                
                // Check-in entry
                let distanceFromPrevious = '0.000';
                if (previousLocation) {
                    distanceFromPrevious = calculateDistance(
                        previousLocation.lat,
                        previousLocation.lng,
                        parseFloat(visit.latitude),
                        parseFloat(visit.longitude)
                    ).toFixed(3);
                }
                
                timelineEntries.push({
                    time: checkInTime,
                    status: 'Check In',
                    statusClass: 'success',
                    location: visit.location_name || 'Unknown',
                    lat: parseFloat(visit.latitude),
                    lng: parseFloat(visit.longitude),
                    distance: distanceFromPrevious,
                    visitIndex: index + 1
                });
                
                // Check-out entry
                if (checkOutTime && visit.check_out_latitude && visit.check_out_longitude) {
                    const checkInOutDistance = visit.check_in_out_distance_km !== undefined
                        ? visit.check_in_out_distance_km.toFixed(3)
                        : calculateDistance(
                            parseFloat(visit.latitude),
                            parseFloat(visit.longitude),
                            parseFloat(visit.check_out_latitude),
                            parseFloat(visit.check_out_longitude)
                        ).toFixed(3);
                    
                    timelineEntries.push({
                        time: checkOutTime,
                        status: 'Check Out',
                        statusClass: 'danger',
                        location: visit.location_name || 'Unknown',
                        lat: parseFloat(visit.check_out_latitude),
                        lng: parseFloat(visit.check_out_longitude),
                        distance: checkInOutDistance + ' (from Check In)',
                        visitIndex: index + 1
                    });
                    
                    previousLocation = {
                        lat: parseFloat(visit.check_out_latitude),
                        lng: parseFloat(visit.check_out_longitude)
                    };
                } else {
                    previousLocation = {
                        lat: parseFloat(visit.latitude),
                        lng: parseFloat(visit.longitude)
                    };
                }
            });
            
            // Sort by time
            timelineEntries.sort((a, b) => a.time - b.time);
            
            tbody.innerHTML = timelineEntries.map(entry => {
                const timeStr = entry.time.toLocaleString();
                return `
                    <tr>
                        <td><strong>${timeStr}</strong></td>
                        <td><span class="badge bg-${entry.statusClass}">${entry.status}</span> #${entry.visitIndex}</td>
                        <td>${entry.location}</td>
                        <td><small>${entry.lat.toFixed(6)}, ${entry.lng.toFixed(6)}</small></td>
                        <td><strong>${entry.distance} km</strong></td>
                    </tr>
                `;
            }).join('');
        }
        
        // Populate visits table
        function populateVisitsTable(visitsData) {
            const tbody = document.getElementById('visitsTableBody');
            
            if (!visitsData || visitsData.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No visits found</td></tr>';
                return;
            }
            
            tbody.innerHTML = visitsData.map((visit, index) => {
                const checkInTime = new Date(visit.check_in_time).toLocaleString();
                const checkOutTime = visit.check_out_time ? new Date(visit.check_out_time).toLocaleString() : '<span class="text-warning">Ongoing</span>';
                const duration = formatDuration(visit.duration_minutes || 0);
                const visitDate = new Date(visit.check_in_time).toLocaleDateString();
                const details = visit.details ? (visit.details.length > 50 ? visit.details.substring(0, 50) + '...' : visit.details) : 'N/A';
                
                // Calculate check-in to check-out distance
                let checkInOutDistance = '0.000';
                if (visit.check_in_out_distance_km !== undefined) {
                    checkInOutDistance = visit.check_in_out_distance_km.toFixed(3);
                } else if (visit.check_out_latitude && visit.check_out_longitude) {
                    checkInOutDistance = calculateDistance(
                        parseFloat(visit.latitude),
                        parseFloat(visit.longitude),
                        parseFloat(visit.check_out_latitude),
                        parseFloat(visit.check_out_longitude)
                    ).toFixed(3);
                }
                
                return `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${visitDate}</td>
                        <td>${visit.location_name || 'Unknown'}</td>
                        <td>${checkInTime}</td>
                        <td>${checkOutTime}</td>
                        <td>${duration}</td>
                        <td><strong>${checkInOutDistance} km</strong><br><small class="text-muted">Check In → Out</small></td>
                        <td><small>${details}</small></td>
                    </tr>
                `;
            }).join('');
        }
        
        // Fetch visits report
        async function fetchVisitsReport() {
            const employeeId = $('#employeeSelect').val();
            const startDate = document.getElementById('startDatePicker').value;
            const endDate = document.getElementById('endDatePicker').value;
            const startTime = document.getElementById('startTimePicker').value;
            const endTime = document.getElementById('endTimePicker').value;
            
            if (!employeeId) {
                alert('Please select an employee');
                return;
            }
            
            if (!startDate || !endDate) {
                alert('Please select date range');
                return;
            }
            
            if (new Date(startDate) > new Date(endDate)) {
                alert('Start date must be before end date');
                return;
            }
            
            if (startTime && endTime && startTime > endTime) {
                alert('Start time must be before end time');
                return;
            }
            
            try {
                // Show loading state
                document.getElementById('showReport').disabled = true;
                document.getElementById('showReport').textContent = 'Loading...';
                
                let url = `get_employee_visits_report.php?employee_id=${employeeId}&start_date=${startDate}&end_date=${endDate}`;
                if (startTime) url += `&start_time=${startTime}`;
                if (endTime) url += `&end_time=${endTime}`;
                
                console.log('Fetching URL:', url);
                const response = await fetch(url);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('API Response:', result);
                
                if (result.status === 'success' && result.data) {
                    // Use flat visits array if available, otherwise extract from daily_stats
                    let allVisits = [];
                    if (result.data.visits && result.data.visits.length > 0) {
                        allVisits = result.data.visits;
                    } else if (result.data.daily_stats) {
                        result.data.daily_stats.forEach(day => {
                            if (day.visit_details) {
                                allVisits = allVisits.concat(day.visit_details);
                            }
                        });
                        // Sort by check-in time
                        allVisits.sort((a, b) => new Date(a.check_in_time) - new Date(b.check_in_time));
                    }
                    
                    console.log('Total visits to display:', allVisits.length);
                    
                    if (allVisits.length === 0) {
                        alert('No visits found for the selected criteria');
                        clearMap();
                        document.getElementById('visitsTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No visits found</td></tr>';
                        document.getElementById('timelineTableBody').innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No visits found</td></tr>';
                    } else {
                        // Draw on map (async function)
                        try {
                            await drawVisits(allVisits);
                        } catch (mapError) {
                            console.error('Error drawing map:', mapError);
                            alert('Error drawing map routes. Check console for details.');
                        }
                        
                        // Populate tables
                        populateVisitsTable(allVisits);
                        populateTimelineTable(allVisits);
                    }
                } else {
                    alert(result.message || 'No visits found');
                    clearMap();
                    document.getElementById('visitsTableBody').innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No visits found</td></tr>';
                    document.getElementById('timelineTableBody').innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No visits found</td></tr>';
                }
            } catch (error) {
                console.error('Error fetching visits report:', error);
                alert('Failed to fetch visits report: ' + error.message);
                clearMap();
            } finally {
                // Restore button state
                document.getElementById('showReport').disabled = false;
                document.getElementById('showReport').textContent = 'Show';
            }
        }
        
        // Event listeners
        document.getElementById('showReport').addEventListener('click', fetchVisitsReport);
        
        // Initialize on page load
        window.addEventListener('load', () => {
            initMap();
            loadEmployees();
        });
    </script>
</body>
</html>
