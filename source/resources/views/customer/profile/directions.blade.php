<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directions - KELLBELL Cleaning Services</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/customer/img/favicon.ico') }}"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        html, body {
            height: 100%;
            padding: 0;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        #map {
            height: 100vh;
            width: 100%;
        }
        
        .map-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: linear-gradient(135deg, rgba(13, 122, 198, 0.95) 0%, rgba(59, 130, 246, 0.95) 100%);
            color: white;
            padding: 1rem;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .directions-info {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .location-marker {
            background: #0D7AC6;
            border: 3px solid white;
            border-radius: 50%;
            width: 12px;
            height: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        
        @media (max-width: 768px) {
            .map-overlay {
                padding: 0.75rem;
            }
            
            .directions-info {
                margin: 0.5rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header Overlay -->
    <div class="map-overlay">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-route text-xl"></i>
                        <h1 class="text-xl md:text-2xl font-bold">Route Directions</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-2 text-sm opacity-90">
                        <i class="fas fa-map-marker-alt text-green-400"></i>
                        <span>Cleaner Location</span>
                    </div>
                    <div class="hidden md:flex items-center space-x-2 text-sm opacity-90">
                        <i class="fas fa-home text-blue-400"></i>
                        <span>Customer Location</span>
                    </div>
                    <button onclick="window.close()" class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Container -->
    <div id="map" class="relative">
        <!-- Loading Indicator -->
        <div id="loading" class="absolute inset-0 bg-gray-100 flex items-center justify-center z-50">
            <div class="text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-300 border-t-[#0D7AC6] mx-auto mb-4"></div>
                <p class="text-gray-600 font-medium">Loading route directions...</p>
            </div>
        </div>
    </div>

    <!-- Route Information Panel -->
    <div id="route-info" class="fixed bottom-4 left-4 right-4 md:right-auto md:w-96 directions-info p-4 text-gray-800 hidden">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-lg flex items-center">
                <i class="fas fa-info-circle text-[#0D7AC6] mr-2"></i>
                Route Information
            </h3>
            <button onclick="toggleRouteInfo()" class="p-1 hover:bg-gray-100 rounded">
                <i class="fas fa-times text-gray-500"></i>
            </button>
        </div>
        
        <div class="space-y-3">
            <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg">
                <div class="location-marker bg-green-500"></div>
                <div class="flex-1">
                    <p class="font-medium text-sm text-green-800">Starting Point</p>
                    <p class="text-xs text-green-600" id="cleaner-address">Cleaner Location</p>
                </div>
            </div>
            
            <div class="flex items-center justify-center">
                <div class="flex-1 border-t-2 border-dashed border-gray-300"></div>
                <i class="fas fa-arrow-down text-gray-400 mx-2"></i>
                <div class="flex-1 border-t-2 border-dashed border-gray-300"></div>
            </div>
            
            <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg">
                <div class="location-marker bg-blue-500"></div>
                <div class="flex-1">
                    <p class="font-medium text-sm text-blue-800">Destination</p>
                    <p class="text-xs text-blue-600" id="customer-address">Customer Location</p>
                </div>
            </div>
            
            <div class="border-t pt-3 mt-3">
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="text-center p-2 bg-gray-50 rounded">
                        <i class="fas fa-clock text-gray-500 mb-1"></i>
                        <p class="font-medium" id="route-duration">Loading...</p>
                        <p class="text-gray-500">Duration</p>
                    </div>
                    <div class="text-center p-2 bg-gray-50 rounded">
                        <i class="fas fa-route text-gray-500 mb-1"></i>
                        <p class="font-medium" id="route-distance">Loading...</p>
                        <p class="text-gray-500">Distance</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Toggle Button -->
    <div class="fixed bottom-4 right-4 md:hidden">
        <button onclick="toggleRouteInfo()" id="info-toggle" 
                class="bg-[#0D7AC6] text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-info text-lg"></i>
        </button>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('public/customer/vendor/jquery/jquery.min.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true&key=AIzaSyAanhw7BegykdDCrUZxmEEm3dd1HrOhhjU&libraries=places,drawing" type="text/javascript"></script>

    <script>
        var cleanerlat = parseFloat('{{$cleanerlat}}');
        var cleanerlng = parseFloat('{{$cleanerlng}}');
        var customerlat = parseFloat('{{$customerlat}}');
        var customerlng = parseFloat('{{$customerlng}}');
        var customer_address = '{{$customeraddress}}';
        var cleaner_address = '{{$cleaneraddress}}';
        var map;
        var directionsService;
        var directionsDisplay;

        function initMap() {
            // Calculate center point between locations
            var map_center_lat = (cleanerlat + customerlat) / 2;
            var map_center_lng = (cleanerlng + customerlng) / 2;
            
            var myLatLng = {lat: map_center_lat, lng: map_center_lng};
            var customer = {lat: customerlat, lng: customerlng};
            var cleaner = {lat: cleanerlat, lng: cleanerlng};

            directionsService = new google.maps.DirectionsService();
            directionsDisplay = new google.maps.DirectionsRenderer({
                suppressMarkers: false,
                polylineOptions: {
                    strokeColor: '#0D7AC6',
                    strokeWeight: 4,
                    strokeOpacity: 0.8
                }
            });

            map = new google.maps.Map(document.getElementById('map'), {
                center: myLatLng,
                zoom: 12,
                styles: [
                    {
                        featureType: 'all',
                        elementType: 'geometry.fill',
                        stylers: [{saturation: -20}]
                    },
                    {
                        featureType: 'water',
                        elementType: 'geometry.fill',
                        stylers: [{color: '#a2daf2'}]
                    }
                ],
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true,
                zoomControl: true
            });

            directionsDisplay.setMap(map);

            // Update address displays
            document.getElementById('cleaner-address').textContent = cleaner_address;
            document.getElementById('customer-address').textContent = customer_address;

            // Calculate and display route
            calculateAndDisplayRoute(directionsService, directionsDisplay);
        }

        function calculateAndDisplayRoute(directionsService, directionsDisplay) {
            directionsService.route({
                origin: cleaner_address,
                destination: customer_address,
                optimizeWaypoints: true,
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                // Hide loading indicator
                document.getElementById('loading').style.display = 'none';
                
                if (status === 'OK') {
                    directionsDisplay.setDirections(response);
                    var route = response.routes[0];
                    
                    // Update route information
                    if (route.legs.length > 0) {
                        var leg = route.legs[0];
                        document.getElementById('route-duration').textContent = leg.duration.text;
                        document.getElementById('route-distance').textContent = leg.distance.text;
                        
                        // Show route info panel
                        setTimeout(() => {
                            document.getElementById('route-info').classList.remove('hidden');
                        }, 1000);
                    }
                } else {
                    console.error('Directions request failed due to ' + status);
                    document.getElementById('loading').innerHTML = `
                        <div class="text-center">
                            <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                            <p class="text-red-600 font-medium">Unable to load route directions</p>
                            <p class="text-gray-500 text-sm mt-2">Status: ${status}</p>
                        </div>
                    `;
                }
            });
        }

        function toggleRouteInfo() {
            var routeInfo = document.getElementById('route-info');
            var toggleBtn = document.getElementById('info-toggle');
            
            if (routeInfo.classList.contains('hidden')) {
                routeInfo.classList.remove('hidden');
                if (toggleBtn) toggleBtn.innerHTML = '<i class="fas fa-times text-lg"></i>';
            } else {
                routeInfo.classList.add('hidden');
                if (toggleBtn) toggleBtn.innerHTML = '<i class="fas fa-info text-lg"></i>';
            }
        }

        // Initialize map when page loads
        $(document).ready(function() {
            initMap();
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (map) {
                google.maps.event.trigger(map, 'resize');
            }
        });
    </script>
</body>
</html>







