<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Employee Tracking</title>
    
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
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .status-active {
            background-color: #28a745;
            animation: pulse 2s infinite;
        }
        .status-inactive {
            background-color: #dc3545;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .info-panel {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .vehicle-icon {
            width: 30px;
            height: 30px;
            background: #007bff;
            border: 3px solid white;
            border-radius: 50% 50% 50% 0;
            transform-origin: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            position: relative;
        }
        .vehicle-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 12px solid white;
            transform: translate(-50%, -50%) translateY(-8px);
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
        <h1 class="mb-4">📍 Live Employee Tracking</h1>
        
        <!-- Control Panel -->
        <div class="control-panel">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <label for="employeeSelect" class="form-label">Select Employee:</label>
                    <select id="employeeSelect" class="form-select">
                        <option value="">-- Select Employee --</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status:</label>
                    <div>
                        <span class="status-indicator status-inactive" id="statusIndicator"></span>
                        <span id="statusText">Not Tracking</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <button id="startTracking" class="btn btn-primary" disabled>Start Tracking</button>
                    <button id="stopTracking" class="btn btn-danger" disabled style="display:none;">Stop Tracking</button>
                </div>
            </div>
        </div>
        
        <!-- Map Container -->
        <div class="map-container">
            <div id="map"></div>
        </div>
        
        <!-- Info Panel -->
        <div class="info-panel">
            <div class="row">
                <div class="col-md-3">
                    <strong>Employee ID:</strong> <span id="infoEmployeeId">-</span>
                </div>
                <div class="col-md-3">
                    <strong>Latitude:</strong> <span id="infoLatitude">-</span>
                </div>
                <div class="col-md-3">
                    <strong>Longitude:</strong> <span id="infoLongitude">-</span>
                </div>
                <div class="col-md-3">
                    <strong>Speed:</strong> <span id="infoSpeed">-</span> km/h
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <strong>Last Update:</strong> <span id="infoLastUpdate">-</span>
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
        let employeeMarker = null;
        let trackingInterval = null;
        let currentEmployeeId = null;
        let lastPosition = null;
        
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
                        
                        document.getElementById('startTracking').disabled = false;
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
        
        // Calculate direction angle between two points
        function calculateDirection(p1, p2) {
            var dy = p2.lat - p1.lat;
            var dx = p2.lng - p1.lng;
            return Math.atan2(dy, dx) * 180 / Math.PI;
        }
        
        // Create custom rotating vehicle icon
        function createVehicleIcon(angle) {
            return L.divIcon({
                className: 'vehicle-marker',
                html: `<div class="vehicle-icon" style="transform: rotate(${angle + 90}deg);"></div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });
        }
        
        // Update marker position
        function updateMarker(locationData) {
            const lat = locationData.latitude;
            const lng = locationData.longitude;
            const speed = locationData.speed || 0;
            const createdAt = locationData.created_at;
            
            // Calculate direction if we have previous position
            let angle = 0;
            if (lastPosition) {
                angle = calculateDirection(
                    { lat: lastPosition.latitude, lng: lastPosition.longitude },
                    { lat: lat, lng: lng }
                );
            }
            
            // Create or update marker
            if (employeeMarker) {
                // Remove old marker
                map.removeLayer(employeeMarker);
            }
            
            // Create new marker with updated position and rotation
            employeeMarker = L.marker([lat, lng], {
                icon: createVehicleIcon(angle)
            }).addTo(map);
            
            // Update popup
            const popupContent = `
                <div style="text-align: center;">
                    <strong>Employee ID: ${currentEmployeeId}</strong><br>
                    Speed: ${speed.toFixed(2)} km/h<br>
                    Last Update: ${createdAt}
                </div>
            `;
            employeeMarker.bindPopup(popupContent);
            
            // Open popup only on first load, not on every update
            if (!lastPosition) {
                employeeMarker.openPopup();
            }
            
            // Center map on marker (smooth pan)
            map.panTo([lat, lng]);
            
            // Update info panel
            document.getElementById('infoEmployeeId').textContent = currentEmployeeId;
            document.getElementById('infoLatitude').textContent = lat.toFixed(7);
            document.getElementById('infoLongitude').textContent = lng.toFixed(7);
            document.getElementById('infoSpeed').textContent = speed.toFixed(2);
            document.getElementById('infoLastUpdate').textContent = createdAt;
            
            // Store current position for next direction calculation
            lastPosition = { latitude: lat, longitude: lng };
        }
        
        // Fetch latest location
        async function fetchLatestLocation() {
            if (!currentEmployeeId) return;
            
            try {
                const response = await fetch(`get_latest_location.php?employee_id=${currentEmployeeId}`);
                const result = await response.json();
                
                if (result.status === 'success' && result.data) {
                    updateMarker(result.data);
                    
                    // Update status
                    document.getElementById('statusIndicator').className = 'status-indicator status-active';
                    document.getElementById('statusText').textContent = 'Tracking Active';
                } else {
                    console.warn('No location data:', result.message);
                    document.getElementById('statusIndicator').className = 'status-indicator status-inactive';
                    document.getElementById('statusText').textContent = 'No Location Data';
                }
            } catch (error) {
                console.error('Error fetching location:', error);
                document.getElementById('statusIndicator').className = 'status-indicator status-inactive';
                document.getElementById('statusText').textContent = 'Error Fetching Location';
            }
        }
        
        // Start tracking
        function startTracking() {
            const employeeId = $('#employeeSelect').val();
            
            if (!employeeId) {
                alert('Please select an employee');
                return;
            }
            
            currentEmployeeId = employeeId;
            lastPosition = null;
            
            // Remove existing marker
            if (employeeMarker) {
                map.removeLayer(employeeMarker);
                employeeMarker = null;
            }
            
            // Fetch immediately
            fetchLatestLocation();
            
            // Set up interval (every 5 seconds)
            trackingInterval = setInterval(fetchLatestLocation, 15000);
            
            // Update UI
            document.getElementById('startTracking').style.display = 'none';
            document.getElementById('stopTracking').style.display = 'inline-block';
            $('#employeeSelect').prop('disabled', true);
        }
        
        // Stop tracking
        function stopTracking() {
            if (trackingInterval) {
                clearInterval(trackingInterval);
                trackingInterval = null;
            }
            
            currentEmployeeId = null;
            lastPosition = null;
            
            // Update UI
            document.getElementById('startTracking').style.display = 'inline-block';
            document.getElementById('stopTracking').style.display = 'none';
            $('#employeeSelect').prop('disabled', false);
            document.getElementById('statusIndicator').className = 'status-indicator status-inactive';
            document.getElementById('statusText').textContent = 'Not Tracking';
            
            // Clear info panel
            document.getElementById('infoEmployeeId').textContent = '-';
            document.getElementById('infoLatitude').textContent = '-';
            document.getElementById('infoLongitude').textContent = '-';
            document.getElementById('infoSpeed').textContent = '-';
            document.getElementById('infoLastUpdate').textContent = '-';
        }
        
        // Event listeners
        document.getElementById('startTracking').addEventListener('click', startTracking);
        document.getElementById('stopTracking').addEventListener('click', stopTracking);
        
        // Initialize on page load
        window.addEventListener('load', () => {
            initMap();
            loadEmployees();
        });
        
        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (trackingInterval) {
                clearInterval(trackingInterval);
            }
        });
    </script>
</body>
</html>
