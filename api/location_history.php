<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location History & Route Playback</title>
    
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
        .start-marker {
            background-color: #28a745;
            border: 3px solid white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
        }
        .end-marker {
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
        /* Select2 styling */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1 class="mb-4">🗺️ Location History & Route Playback</h1>
        
        <!-- Control Panel -->
        <div class="control-panel">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label for="employeeSelect" class="form-label">Select Employee:</label>
                    <select id="employeeSelect" class="form-select">
                        <option value="">-- Select Employee --</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="datePicker" class="form-label">Select Date:</label>
                    <input type="date" id="datePicker" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-4">
                    <button id="showRoute" class="btn btn-primary w-100">Show Route</button>
                </div>
            </div>
        </div>
        
        <!-- Stats Panel -->
        <div class="stats-panel">
            <div class="row">
                <div class="col-md-4">
                    <strong>Total Distance:</strong> <span id="totalDistance">0.00</span> KM
                </div>
                <div class="col-md-4">
                    <strong>Total Points:</strong> <span id="totalPoints">0</span>
                </div>
                <div class="col-md-4">
                    <strong>Time Range:</strong> <span id="timeRange">-</span>
                </div>
            </div>
        </div>
        
        <!-- Map Container -->
        <div class="map-container">
            <div id="map"></div>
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
        let routePolyline = null;
        let routeMarkers = [];
        let startMarker = null;
        let endMarker = null;
        
        // Initialize map
        function initMap() {
            // Default center (Mumbai, India)
            map = L.map('map').setView([19.0760, 72.8777], 13);
            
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
                
                const result = await response.json();
                
                if (result.status === 'success' && result.data) {
                    const select = document.getElementById('employeeSelect');
                    select.innerHTML = '<option value="">-- Select Employee --</option>';
                    
                    if (result.data.length === 0) {
                        const option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No employees found';
                        select.appendChild(option);
                    } else {
                        result.data.forEach(emp => {
                            const option = document.createElement('option');
                            option.value = emp.employee_id;
                            let displayText = `${emp.name} (ID: ${emp.employee_id})`;
                            if (emp.shop_name) {
                                displayText += ` - ${emp.shop_name}`;
                            }
                            option.textContent = displayText;
                            // Add data attributes for better search
                            option.setAttribute('data-name', emp.name.toLowerCase());
                            option.setAttribute('data-id', emp.employee_id.toString());
                            option.setAttribute('data-shop', (emp.shop_name || '').toLowerCase());
                            select.appendChild(option);
                        });
                    }
                    
                    // Initialize Select2 with search functionality
                    $('#employeeSelect').select2({
                        theme: 'bootstrap-5',
                        placeholder: 'Search by name or ID...',
                        allowClear: true,
                        width: '100%',
                        matcher: function(params, data) {
                            // If no search term, show all
                            if (!params.term) {
                                return data;
                            }
                            
                            // Get search term in lowercase
                            const term = params.term.toLowerCase().trim();
                            
                            // Search in name, ID, and shop name
                            const name = (data.element.getAttribute('data-name') || '').toLowerCase();
                            const id = (data.element.getAttribute('data-id') || '').toLowerCase();
                            const shop = (data.element.getAttribute('data-shop') || '').toLowerCase();
                            const text = (data.text || '').toLowerCase();
                            
                            // Check if search term matches any field
                            if (name.includes(term) || 
                                id.includes(term) || 
                                shop.includes(term) || 
                                text.includes(term)) {
                                return data;
                            }
                            
                            return null;
                        }
                    });
                } else {
                    console.error('API Error:', result);
                    alert(`Failed to load employees: ${result.message || 'Unknown error'}`);
                }
            } catch (error) {
                console.error('Error loading employees:', error);
                alert(`Failed to load employees: ${error.message}\n\nPlease check:\n1. API endpoint is accessible\n2. Database connection is working\n3. Check browser console for details`);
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
        
        // Calculate total distance from route points
        function calculateTotalDistance(points) {
            if (points.length < 2) return 0;
            
            let totalDistance = 0;
            for (let i = 1; i < points.length; i++) {
                const prev = points[i - 1];
                const curr = points[i];
                totalDistance += calculateDistance(
                    prev.latitude,
                    prev.longitude,
                    curr.latitude,
                    curr.longitude
                );
            }
            return totalDistance;
        }
        
        // Clear existing route
        function clearRoute() {
            // Remove polyline
            if (routePolyline) {
                map.removeLayer(routePolyline);
                routePolyline = null;
            }
            
            // Remove all markers
            routeMarkers.forEach(marker => map.removeLayer(marker));
            routeMarkers = [];
            
            if (startMarker) {
                map.removeLayer(startMarker);
                startMarker = null;
            }
            
            if (endMarker) {
                map.removeLayer(endMarker);
                endMarker = null;
            }
        }
        
        // Draw route on map
        function drawRoute(locationData) {
            // Clear existing route
            clearRoute();
            
            if (locationData.length === 0) {
                alert('No location data found for the selected date');
                return;
            }
            
            // Create array of coordinates for polyline
            const coordinates = locationData.map(point => [point.latitude, point.longitude]);
            
            // Draw polyline
            routePolyline = L.polyline(coordinates, {
                color: '#007bff',
                weight: 4,
                opacity: 0.7
            }).addTo(map);
            
            // Add start marker (green)
            const startPoint = locationData[0];
            startMarker = L.marker([startPoint.latitude, startPoint.longitude], {
                icon: L.divIcon({
                    className: 'start-marker',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                })
            }).addTo(map);
            startMarker.bindPopup(`
                <strong>START</strong><br>
                Time: ${startPoint.created_at}<br>
                Speed: ${startPoint.speed ? startPoint.speed.toFixed(2) : 'N/A'} km/h
            `);
            
            // Add end marker (red)
            const endPoint = locationData[locationData.length - 1];
            endMarker = L.marker([endPoint.latitude, endPoint.longitude], {
                icon: L.divIcon({
                    className: 'end-marker',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                })
            }).addTo(map);
            endMarker.bindPopup(`
                <strong>END</strong><br>
                Time: ${endPoint.created_at}<br>
                Speed: ${endPoint.speed ? endPoint.speed.toFixed(2) : 'N/A'} km/h
            `);
            
            // Add markers for each point (clickable)
            locationData.forEach((point, index) => {
                const marker = L.marker([point.latitude, point.longitude]).addTo(map);
                marker.bindPopup(`
                    <strong>Point ${index + 1}</strong><br>
                    Time: ${point.created_at}<br>
                    Speed: ${point.speed ? point.speed.toFixed(2) : 'N/A'} km/h<br>
                    Lat: ${point.latitude.toFixed(7)}<br>
                    Lng: ${point.longitude.toFixed(7)}
                `);
                routeMarkers.push(marker);
            });
            
            // Fit map to show entire route
            if (coordinates.length > 0) {
                const bounds = L.latLngBounds(coordinates);
                map.fitBounds(bounds, { padding: [50, 50] });
            }
            
            // Calculate and display statistics
            const totalDistance = calculateTotalDistance(locationData);
            document.getElementById('totalDistance').textContent = totalDistance.toFixed(2);
            document.getElementById('totalPoints').textContent = locationData.length;
            
            if (locationData.length > 0) {
                const startTime = locationData[0].created_at;
                const endTime = locationData[locationData.length - 1].created_at;
                document.getElementById('timeRange').textContent = `${startTime} - ${endTime}`;
            }
        }
        
        // Fetch location history
        async function fetchLocationHistory() {
            const employeeId = $('#employeeSelect').val();
            const date = document.getElementById('datePicker').value;
            
            if (!employeeId) {
                alert('Please select an employee');
                return;
            }
            
            if (!date) {
                alert('Please select a date');
                return;
            }
            
            try {
                const response = await fetch(`get_location_history.php?employee_id=${employeeId}&date=${date}`);
                const result = await response.json();
                
                if (result.status === 'success' && result.data) {
                    drawRoute(result.data);
                } else {
                    alert(result.message || 'No location data found');
                    clearRoute();
                    document.getElementById('totalDistance').textContent = '0.00';
                    document.getElementById('totalPoints').textContent = '0';
                    document.getElementById('timeRange').textContent = '-';
                }
            } catch (error) {
                console.error('Error fetching location history:', error);
                alert('Failed to fetch location history');
            }
        }
        
        // Event listeners
        document.getElementById('showRoute').addEventListener('click', fetchLocationHistory);
        
        // Initialize on page load
        window.addEventListener('load', () => {
            initMap();
            loadEmployees();
        });
    </script>
</body>
</html>
