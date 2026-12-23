@extends('layouts.vehicle_manager')

@section('title', 'Live Driver Tracking')
@section('breadcrumb')
    <span class="bc-active">Live Tracking</span>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-map-marked-alt me-2"></i>Live Driver Tracking
                    </h4>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-success me-3" id="active-drivers-count">
                            <i class="fas fa-circle pulse"></i> 0 Active Drivers
                        </span>
                        <button class="btn btn-light btn-sm" onclick="refreshMap()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Driver List Sidebar -->
                    <div class="row g-0">
                        <div class="col-md-3 border-end" style="max-height: 80vh; overflow-y: auto;">
                            <div class="p-3">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-users"></i> Active Drivers
                                </h6>
                                <div id="driver-list">
                                    <div class="text-center text-muted py-5">
                                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                                        <p>Loading drivers...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Map Container -->
                        <div class="col-md-9">
                            <div id="map" style="height: 80vh; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trip History Card -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> Recent Trip History
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="trip-history-table">
                            <thead>
                                <tr>
                                    <th>Driver</th>
                                    <th>Distance</th>
                                    <th>Duration</th>
                                    <th>Avg Speed</th>
                                    <th>Max Speed</th>
                                    <th>Completed</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="trip-history-body">
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Route Detail Modal -->
<div class="modal fade" id="routeDetailModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Trip Route Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="detail-map" style="height: 500px;"></div>
                <div class="mt-3" id="route-stats"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
.driver-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.driver-card:hover {
    background-color: #f8f9fa;
    border-color: #007bff;
    transform: translateX(5px);
}

.driver-card.active {
    background-color: #e3f2fd;
    border-color: #2196F3;
}

.driver-status {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-right: 8px;
    animation: pulse 2s infinite;
}

.driver-status.online {
    background-color: #4CAF50;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.leaflet-popup-content {
    min-width: 200px;
}
@endsection

@section('javascript')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map;
let markers = {};
let polylines = {};
let selectedDriver = null;
let detailMap = null;

// Initialize map
function initMap() {
    map = L.map('map').setView([9.0320, 38.7469], 12); // Addis Ababa default

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);
}

// Custom marker icons
const driverIcon = L.divIcon({
    className: 'custom-marker',
    html: `<div style="background: #4CAF50; color: white; padding: 8px; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
            <i class="fas fa-car" style="font-size: 18px;"></i>
           </div>`,
    iconSize: [40, 40],
    iconAnchor: [20, 20],
});

// Load active drivers
async function loadActiveDrivers() {
    try {
        const response = await fetch('/api/mobile/active-drivers');
        const drivers = await response.json();

        const driverList = document.getElementById('driver-list');
        const countBadge = document.getElementById('active-drivers-count');

        countBadge.innerHTML = `<i class="fas fa-circle pulse"></i> ${drivers.length} Active Drivers`;

        if (drivers.length === 0) {
            driverList.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                    <p>No active drivers at the moment</p>
                </div>
            `;
            return;
        }

        let html = '';
        drivers.forEach(driver => {
            html += `
                <div class="driver-card" onclick="selectDriver(${driver.id}, '${driver.name}')">
                    <div class="d-flex align-items-center">
                        <span class="driver-status online"></span>
                        <div class="flex-grow-1">
                            <strong>${driver.name}</strong>
                            <div class="small text-muted">
                                ${driver.vehicle_plate || 'No vehicle'}
                            </div>
                            <div class="small text-success">
                                <i class="fas fa-clock"></i> ${formatTimeAgo(driver.last_seen)}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        driverList.innerHTML = html;

        // Load first driver's location if available
        if (drivers.length > 0) {
            selectDriver(drivers[0].id, drivers[0].name);
        }

    } catch (error) {
        console.error('Error loading drivers:', error);
    }
}

// Select driver and load their route
async function selectDriver(driverId, driverName) {
    selectedDriver = driverId;

    // Highlight selected driver
    document.querySelectorAll('.driver-card').forEach(card => {
        card.classList.remove('active');
    });
    event.target.closest('.driver-card')?.classList.add('active');

    try {
    // Get locations from last 10 minutes (not just 5)
        const response = await fetch(`/api/mobile/driver-locations?driver_id=${driverId}`);
        const locations = await response.json();

        // Clear existing markers and polylines
        Object.values(markers).forEach(marker => map.removeLayer(marker));
        Object.values(polylines).forEach(polyline => map.removeLayer(polyline));
        markers = {};
        polylines = {};

        if (locations.length === 0) {
            alert('No location data available for this driver');
            return;
        }

        // Create route polyline
        const routePoints = locations.map(loc => [loc.latitude, loc.longitude]);
        const polyline = L.polyline(routePoints, {
            color: '#2196F3',
            weight: 4,
            opacity: 0.7,
        }).addTo(map);

        polylines[driverId] = polyline;

        // Add marker for current location (latest)
        const latest = locations[0];
        const marker = L.marker([latest.latitude, latest.longitude], { icon: driverIcon })
            .addTo(map)
            .bindPopup(`
                <div style="min-width: 200px;">
                    <h6><i class="fas fa-user"></i> ${latest.driver_name}</h6>
                    <p class="mb-1"><strong>Speed:</strong> ${latest.speed.toFixed(1)} km/h</p>
                    <p class="mb-1"><strong>Vehicle:</strong> ${latest.vehicle_plate || 'N/A'}</p>
                    <p class="mb-0"><strong>Last Update:</strong> ${formatTimeAgo(latest.recorded_at)}</p>
                </div>
            `)
            .openPopup();

        markers[driverId] = marker;

        // Fit map to route bounds
        map.fitBounds(polyline.getBounds(), { padding: [50, 50] });

    } catch (error) {
        console.error('Error loading driver location:', error);
    }
}

// Load trip history
async function loadTripHistory() {
    try {
        const response = await fetch('/api/mobile/trip-history');
        const trips = await response.json();

        const tbody = document.getElementById('trip-history-body');

        if (trips.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No trip history available</td></tr>';
            return;
        }

        let html = '';
        trips.forEach(trip => {
            html += `
                <tr>
                    <td>${trip.driver_name}</td>
                    <td>${trip.total_distance.toFixed(2)} km</td>
                    <td>${trip.duration}</td>
                    <td>${trip.average_speed.toFixed(1)} km/h</td>
                    <td>${trip.max_speed.toFixed(1)} km/h</td>
                    <td>${new Date(trip.completed_at).toLocaleString()}</td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="viewRouteDetails(${trip.id})">
                            <i class="fas fa-route"></i> View Route
                        </button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

    } catch (error) {
        console.error('Error loading trip history:', error);
    }
}

// View route details in modal
async function viewRouteDetails(tripId) {
    try {
        const response = await fetch(`/api/mobile/trip-history/${tripId}`);
        const trip = await response.json();

        // Initialize modal map if not exists
        if (!detailMap) {
            const modal = new bootstrap.Modal(document.getElementById('routeDetailModal'));
            modal.show();

            setTimeout(() => {
                detailMap = L.map('detail-map').setView([0, 0], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19,
                }).addTo(detailMap);

                // Draw route
                const routePoints = trip.route_points.map(p => [p.latitude, p.longitude]);
                const polyline = L.polyline(routePoints, {
                    color: '#4CAF50',
                    weight: 4,
                }).addTo(detailMap);

                // Add start and end markers
                L.marker(routePoints[0], {
                    icon: L.divIcon({
                        className: 'custom-marker',
                        html: '<div style="background: #f44336; color: white; padding: 8px; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid white;">S</div>',
                    })
                }).addTo(detailMap);

                L.marker(routePoints[routePoints.length - 1], {
                    icon: L.divIcon({
                        className: 'custom-marker',
                        html: '<div style="background: #4CAF50; color: white; padding: 8px; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid white;">E</div>',
                    })
                }).addTo(detailMap);

                detailMap.fitBounds(polyline.getBounds());

                // Show stats
                document.getElementById('route-stats').innerHTML = `
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3>${trip.total_distance.toFixed(2)}</h3>
                                    <p class="text-muted mb-0">Distance (km)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3>${trip.duration}</h3>
                                    <p class="text-muted mb-0">Duration</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3>${trip.average_speed.toFixed(1)}</h3>
                                    <p class="text-muted mb-0">Avg Speed (km/h)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h3>${trip.max_speed.toFixed(1)}</h3>
                                    <p class="text-muted mb-0">Max Speed (km/h)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }, 300);
        }

    } catch (error) {
        console.error('Error loading route details:', error);
    }
}

// Refresh map
function refreshMap() {
    loadActiveDrivers();
    if (selectedDriver) {
        selectDriver(selectedDriver, '');
    }
}

// Format time ago
function formatTimeAgo(timestamp) {
    const now = new Date();
    const time = new Date(timestamp);
    const diff = Math.floor((now - time) / 1000); // seconds

    if (diff < 60) return `${diff}s ago`;
    if (diff < 3600) return `${Math.floor(diff / 60)}m ago`;
    if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
    return `${Math.floor(diff / 86400)}d ago`;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initMap();
    loadActiveDrivers();
    loadTripHistory();

    // Auto-refresh every 1 second for TRUE LIVE tracking
    setInterval(refreshMap, 1000);
});
</script>
@endsection
