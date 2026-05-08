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
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        #map {
            height: 100%;
            width: 100%;
            border-radius: 8px;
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
        .time-filter-info {
            font-size: 0.875rem;
            color: #6c757d;
        }
        .form-label small {
            display: block;
            font-size: 0.75rem;
            margin-top: 2px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1 class="mb-4">📍 Client Visits Report & Route Visualization</h1>
        
        <!-- Control Panel -->
        <div class="control-panel">
            <div class="row align-items-end">
                <div class="col-md-2">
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
                    <input type="time" id="startTimePicker" class="form-control" placeholder="HH:MM">
                    <small class="text-muted">Optional - Filter from this time</small>
                </div>
                <div class="col-md-2">
                    <label for="endTimePicker" class="form-label">End Time:</label>
                    <input type="time" id="endTimePicker" class="form-control" placeholder="HH:MM">
                    <small class="text-muted">Optional - Filter until this time</small>
                </div>
                <div class="col-md-2">
                    <button id="showReport" class="btn btn-primary w-100">Show Report</button>
                    <small id="routeLoading" class="text-muted" style="display: none;">Loading routes...</small>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <small class="text-muted">
                        <strong>💡 Tip:</strong> Leave time fields empty to view all visits for selected dates. 
                        Use time filters to see visits that occurred during specific hours (based on check-in time).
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
            <div id="map"></div>
        </div>
        
        <!-- Visits Table -->
        <div class="visits-table">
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
                                    <th>Check In Time</th>
                                    <th>Check Out Time</th>
                                    <th>Duration</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody id="visitsTableBody">
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Select employee and date range to view visits</td>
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
            // Default center (Nagpur, India - adjust as needed)
            map = L.map('map').setView([21.1458, 79.0882], 13);
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);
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
        async function getRouteFromOSRM(lat1, lon1, lat2, lon2) {
            try {
                // OSRM routing service (using public demo server)
                // Format: /route/v1/driving/{lon1},{lat1};{lon2},{lat2}?overview=full&geometries=geojson
                // Note: OSRM uses longitude,latitude format (not lat,lon)
                const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${lon1},${lat1};${lon2},${lat2}?overview=full&geometries=geojson`;
                
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 5000); // 5 second timeout
                
                const response = await fetch(osrmUrl, {
                    signal: controller.signal
                });
                
                clearTimeout(timeoutId);
                
                if (!response.ok) {
                    throw new Error(`OSRM API error: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    // Extract coordinates from GeoJSON geometry
                    const coordinates = data.routes[0].geometry.coordinates;
                    // Convert from [lon, lat] to [lat, lon] for Leaflet
                    return coordinates.map(coord => [coord[1], coord[0]]);
                } else {
                    throw new Error('No route found');
                }
            } catch (error) {
                if (error.name === 'AbortError') {
                    console.warn('OSRM request timed out, using straight line');
                } else {
                    console.warn('OSRM routing failed:', error.message, '- using straight line');
                }
                // Return straight line as fallback
                return [[lat1, lon1], [lat2, lon2]];
            }
        }
        
        // Draw visits on map
        async function drawVisits(visitsData) {
            clearMap();
            
            if (!visitsData || visitsData.length === 0) {
                alert('No visits found for the selected period');
                return;
            }
            
            const bounds = [];
            let totalDistance = 0;
            let totalMinutes = 0;
            let previousVisit = null;
            
            // Use for...of loop to properly handle async operations
            for (let index = 0; index < visitsData.length; index++) {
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
                
                checkInMarker.bindPopup(`
                    <strong>Check In - Visit #${index + 1}</strong><br>
                    <b>Location:</b> ${visit.location_name || 'Unknown'}<br>
                    <b>Time:</b> ${checkInTime}<br>
                    <b>Duration:</b> ${formatDuration(duration)}<br>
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
                    
                    checkOutMarker.bindPopup(`
                        <strong>Check Out - Visit #${index + 1}</strong><br>
                        <b>Time:</b> ${checkOutTime}<br>
                        <b>Duration:</b> ${formatDuration(duration)}
                    `);
                    visitMarkers.push(checkOutMarker);
                    bounds.push([checkOutLat, checkOutLng]);
                    
                    // Get route from check-in to check-out using OSRM
                    const checkInOutRoute = await getRouteFromOSRM(checkInLat, checkInLng, checkOutLat, checkOutLng);
                    
                    // Draw route line from check-in to check-out (blue dashed)
                    const polyline = L.polyline(checkInOutRoute, {
                        color: '#007bff',
                        weight: 3,
                        opacity: 0.6,
                        dashArray: '5, 10'
                    }).addTo(map);
                    routePolylines.push(polyline);
                    
                    // Calculate distance along route (sum of segments)
                    let routeDistance = 0;
                    for (let i = 0; i < checkInOutRoute.length - 1; i++) {
                        routeDistance += calculateDistance(
                            checkInOutRoute[i][0], checkInOutRoute[i][1],
                            checkInOutRoute[i + 1][0], checkInOutRoute[i + 1][1]
                        );
                    }
                    totalDistance += routeDistance;
                }
                
                // Draw route line from previous visit to current visit
                if (previousVisit && previousVisit.check_out_latitude && previousVisit.check_out_longitude) {
                    const prevLat = parseFloat(previousVisit.check_out_latitude);
                    const prevLng = parseFloat(previousVisit.check_out_longitude);
                    
                    // Get route from previous check-out to current check-in using OSRM
                    const travelRoute = await getRouteFromOSRM(prevLat, prevLng, checkInLat, checkInLng);
                    
                    // Draw travel route (green solid)
                    const routeLine = L.polyline(travelRoute, {
                        color: '#28a745',
                        weight: 4,
                        opacity: 0.7
                    }).addTo(map);
                    routePolylines.push(routeLine);
                    
                    // Calculate distance along route
                    let travelDistance = 0;
                    for (let i = 0; i < travelRoute.length - 1; i++) {
                        travelDistance += calculateDistance(
                            travelRoute[i][0], travelRoute[i][1],
                            travelRoute[i + 1][0], travelRoute[i + 1][1]
                        );
                    }
                    totalDistance += travelDistance;
                }
                
                totalMinutes += duration;
                previousVisit = visit;
            }
            
            // Fit map to show all visits
            if (bounds.length > 0) {
                const boundsGroup = L.latLngBounds(bounds);
                map.fitBounds(boundsGroup, { padding: [50, 50] });
            }
            
            // Update statistics
            document.getElementById('totalVisits').textContent = visitsData.length;
            document.getElementById('totalDistance').textContent = totalDistance.toFixed(2) + ' KM';
            document.getElementById('totalMeetingTime').textContent = formatDuration(totalMinutes);
            
            const avgDuration = visitsData.length > 0 ? Math.round(totalMinutes / visitsData.length) : 0;
            document.getElementById('avgDuration').textContent = formatDuration(avgDuration);
        }
        
        // Populate visits table
        function populateVisitsTable(visitsData) {
            const tbody = document.getElementById('visitsTableBody');
            
            if (!visitsData || visitsData.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No visits found</td></tr>';
                return;
            }
            
            tbody.innerHTML = visitsData.map((visit, index) => {
                const checkInDateTime = new Date(visit.check_in_time);
                const checkInDate = checkInDateTime.toLocaleDateString();
                const checkInTime = checkInDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
                const checkInFull = checkInDateTime.toLocaleString();
                
                let checkOutFull = '<span class="text-warning">Ongoing</span>';
                let checkOutTime = '';
                if (visit.check_out_time) {
                    const checkOutDateTime = new Date(visit.check_out_time);
                    checkOutFull = checkOutDateTime.toLocaleString();
                    checkOutTime = checkOutDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
                }
                
                const duration = formatDuration(visit.duration_minutes || 0);
                const details = visit.details ? (visit.details.length > 50 ? visit.details.substring(0, 50) + '...' : visit.details) : 'N/A';
                
                return `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${checkInDate}</td>
                        <td>${visit.location_name || 'Unknown'}</td>
                        <td>
                            <strong>${checkInTime}</strong><br>
                            <small class="text-muted">${checkInFull}</small>
                        </td>
                        <td>
                            ${visit.check_out_time ? `<strong>${checkOutTime}</strong><br><small class="text-muted">${checkOutFull}</small>` : checkOutFull}
                        </td>
                        <td>${duration}</td>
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
            
            // Validate time range if both times are provided
            if (startTime && endTime) {
                if (startDate === endDate) {
                    // Same day: check if start time is before end time
                    if (startTime > endTime) {
                        alert('Start time must be before end time when filtering same day');
                        return;
                    }
                }
            }
            
            try {
                // Build URL with time parameters
                let url = `get_employee_visits_report.php?employee_id=${employeeId}&start_date=${startDate}&end_date=${endDate}`;
                
                if (startTime) {
                    url += `&start_time=${startTime}`;
                }
                
                if (endTime) {
                    url += `&end_time=${endTime}`;
                }
                
                const response = await fetch(url);
                const result = await response.json();
                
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
                    
                    // Show loading indicator
                    const showBtn = document.getElementById('showReport');
                    const originalText = showBtn.textContent;
                    showBtn.disabled = true;
                    showBtn.textContent = 'Loading routes...';
                    
                    // Show time filter status
                    const timeFilterActive = startTime || endTime;
                    if (timeFilterActive) {
                        let filterMsg = 'Filtered by time: ';
                        if (startTime && endTime) {
                            filterMsg += `${startTime} - ${endTime}`;
                        } else if (startTime) {
                            filterMsg += `from ${startTime}`;
                        } else if (endTime) {
                            filterMsg += `until ${endTime}`;
                        }
                        console.log(filterMsg);
                    }
                    
                    try {
                        // Draw on map (async function)
                        await drawVisits(allVisits);
                        
                        // Populate table
                        populateVisitsTable(allVisits);
                        
                        // Show message if time filter is active
                        if (timeFilterActive && allVisits.length > 0) {
                            // Remove any existing filter info
                            const existingFilter = document.getElementById('timeFilterInfo');
                            if (existingFilter) {
                                existingFilter.remove();
                            }
                            
                            const filterInfo = document.createElement('div');
                            filterInfo.id = 'timeFilterInfo';
                            filterInfo.className = 'alert alert-info alert-dismissible fade show mt-2';
                            let filterText = '<strong>⏰ Time Filter Active:</strong> Showing visits ';
                            if (startTime && endTime) {
                                filterText += `between ${startTime} and ${endTime}`;
                            } else if (startTime) {
                                filterText += `from ${startTime} onwards`;
                            } else if (endTime) {
                                filterText += `until ${endTime}`;
                            }
                            filterInfo.innerHTML = filterText + ` <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
                            
                            const statsPanel = document.querySelector('.stats-panel');
                            if (statsPanel) {
                                statsPanel.insertBefore(filterInfo, statsPanel.firstChild);
                            }
                        } else if (timeFilterActive && allVisits.length === 0) {
                            // Show message when no visits match time filter
                            const existingFilter = document.getElementById('timeFilterInfo');
                            if (existingFilter) {
                                existingFilter.remove();
                            }
                            
                            const filterInfo = document.createElement('div');
                            filterInfo.id = 'timeFilterInfo';
                            filterInfo.className = 'alert alert-warning alert-dismissible fade show mt-2';
                            let filterText = '<strong>⏰ Time Filter Active:</strong> No visits found ';
                            if (startTime && endTime) {
                                filterText += `between ${startTime} and ${endTime}`;
                            } else if (startTime) {
                                filterText += `from ${startTime} onwards`;
                            } else if (endTime) {
                                filterText += `until ${endTime}`;
                            }
                            filterInfo.innerHTML = filterText + ` <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
                            
                            const statsPanel = document.querySelector('.stats-panel');
                            if (statsPanel) {
                                statsPanel.insertBefore(filterInfo, statsPanel.firstChild);
                            }
                        } else {
                            // Remove filter info if time filter is not active
                            const existingFilter = document.getElementById('timeFilterInfo');
                            if (existingFilter) {
                                existingFilter.remove();
                            }
                        }
                    } catch (error) {
                        console.error('Error drawing visits:', error);
                        alert('Error drawing routes on map: ' + error.message);
                    } finally {
                        showBtn.disabled = false;
                        showBtn.textContent = originalText;
                    }
                } else {
                    alert(result.message || 'No visits found');
                    clearMap();
                    document.getElementById('visitsTableBody').innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No visits found</td></tr>';
                }
            } catch (error) {
                console.error('Error fetching visits report:', error);
                alert('Failed to fetch visits report');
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
