// Google Maps Integration
function initMap() {
    // Check if map elements exist on the page
    const mainMap = document.getElementById('restaurant-map');
    const smallMap = document.getElementById('restaurant-map-small');
    
    if (mainMap) {
        // Initialize main restaurant map
        const map = new google.maps.Map(mainMap, {
            center: { lat: 33.6844, lng: 73.0479 }, // Coordinates for Rawalpindi
            zoom: 13,
            styles: [
                {
                    "featureType": "poi",
                    "elementType": "labels",
                    "stylers": [
                        {
                            "visibility": "off"
                        }
                    ]
                }
            ]
        });
        
        // Add sample restaurant markers
        const restaurants = [
            {
                name: "Italian Bistro",
                location: { lat: 33.6844, lng: 73.0479 },
                icon: "images/marker1.png"
            },
            {
                name: "Spice Garden",
                location: { lat: 33.6864, lng: 73.0429 },
                icon: "images/marker2.png"
            },
            {
                name: "Burger Joint",
                location: { lat: 33.6824, lng: 73.0529 },
                icon: "images/marker3.png"
            }
        ];
        
        restaurants.forEach(restaurant => {
            new google.maps.Marker({
                position: restaurant.location,
                map: map,
                title: restaurant.name,
                icon: restaurant.icon
            });
        });
    }
    
    if (smallMap) {
        // Initialize small map for restaurant details
        const map = new google.maps.Map(smallMap, {
            center: { lat: 33.6844, lng: 73.0479 }, // Coordinates for the specific restaurant
            zoom: 15,
            disableDefaultUI: true
        });
        
        // Add marker for the specific restaurant
        new google.maps.Marker({
            position: { lat: 33.6844, lng: 73.0479 },
            map: map,
            title: "Italian Bistro"
        });
        
        // Add click event to direction button
        document.querySelector('.btn-direction').addEventListener('click', function(e) {
            e.preventDefault();
            window.open(`https://www.google.com/maps/dir/?api=1&destination=33.6844,73.0479&travelmode=driving`);
        });
    }
}

// Load Google Maps API
function loadGoogleMaps() {
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap`;
    script.defer = true;
    script.async = true;
    document.head.appendChild(script);
}

// Load maps when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Only load maps if needed on the page
    if (document.getElementById('restaurant-map') || document.getElementById('restaurant-map-small')) {
        loadGoogleMaps();
    }
});