@extends('layouts.vehicle_manager')

@section('title', 'AI Mission Control')

@section('content')
<style>
    /* Cyber-Emerald Theme Override */
    section.content {
        background: #050a0a !important; /* Deep Dark Space */
        color: #e0e7ff !important;
        overflow-x: hidden;
    }

    .mission-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.2);
    }

    .glow-text {
        color: #10b981; /* Electric Emerald */
        text-shadow: 0 0 10px rgba(16, 185, 129, 0.5);
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        letter-spacing: 1px;
    }

    /* Glassmorphism Cards */
    .glass-panel {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.8);
        transition: all 0.3s ease;
    }

    .glass-panel:hover {
        border: 1px solid rgba(16, 185, 129, 0.4);
        box-shadow: 0 8px 32px 0 rgba(16, 185, 129, 0.1);
    }

    /* Live Map Area */
    #mission-map {
        height: 600px;
        width: 100%;
        border-radius: 20px;
        z-index: 1;
        border: 2px solid rgba(16, 185, 129, 0.2);
        background: #0f172a; /* Fallback background to show map container */
    }
    
    /* Ensure map container is visible */
    .leaflet-container {
        height: 100%;
        width: 100%;
        background: #0f172a !important;
    }

    /* Custom Scrollbar for Cyber Look */
    .custom-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: #020617;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: #10b981;
        border-radius: 10px;
    }

    /* Status Indicators */
    .status-dot {
        height: 10px;
        width: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }
    .dot-emerald { background-color: #10b981; box-shadow: 0 0 10px #10b981; }
    .dot-amber { background-color: #f59e0b; box-shadow: 0 0 10px #f59e0b; }
    .dot-rose { background-color: #f43f5e; box-shadow: 0 0 10px #f43f5e; }

    /* Floating AI Stats */
    .stat-card {
        text-align: center;
        padding: 15px;
    }
    .stat-value {
        font-size: 24px;
        font-weight: 800;
        color: #10b981;
        display: block;
    }
    .stat-label {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Leaflet Popup Styling */
    .leaflet-popup-content-wrapper {
        background: rgba(15, 23, 42, 0.9) !important;
        color: white !important;
        backdrop-filter: blur(10px);
        border: 1px solid #10b981;
    }
    .leaflet-popup-tip {
        background: #10b981 !important;
    }
    
    .text-emerald { color: #10b981 !important; }
    .text-amber { color: #f59e0b !important; }
    .text-rose { color: #f43f5e !important; }
</style>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="container-fluid">
    <div class="mission-header pt-3">
        <div>
            <h1 class="glow-text mb-0"><i class="fas fa-satellite-dish mr-3"></i>AI MISSION CONTROL</h1>
            <p class="text-muted small mb-0">REAL-TIME FLEET TELEMETRY & INTELLIGENCE</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="mr-4 text-right">
                <span class="d-block small text-muted">SYSTEM STATUS</span>
                <span class="badge badge-outline-success border-success text-success"><i class="fas fa-shield-virus mr-1"></i> OPTIMAL</span>
            </div>
            <div id="live-clock" class="glow-text font-weight-bold" style="font-size: 20px;">00:00:00</div>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Intelligence -->
        <div class="col-lg-3">
            <div class="glass-panel mb-4">
                <h6 class="glow-text small mb-3 text-uppercase"><i class="fas fa-microchip mr-2"></i> Fleet Overview</h6>
                <div class="row no-gutters">
                    <div class="col-6 stat-card border-right border-bottom border-secondary">
                        <span class="stat-value">{{ $cars->count() }}</span>
                        <span class="stat-label">Total Assets</span>
                    </div>
                    <div class="col-6 stat-card border-bottom border-secondary">
                        <span class="stat-value text-emerald">{{ $activeTrips->count() }}</span>
                        <span class="stat-label">On Mission</span>
                    </div>
                    <div class="col-6 stat-card border-right">
                        <span class="stat-value text-amber">{{ $cars->where('is_available', 1)->count() }}</span>
                        <span class="stat-label">Ready</span>
                    </div>
                    <div class="col-6 stat-card">
                        <span class="stat-value text-rose">{{ $cars->where('ai_status', 'critical')->count() }}</span>
                        <span class="stat-label">Critical</span>
                    </div>
                </div>
            </div>

            <div class="glass-panel" style="height: 400px;">
                <h6 class="glow-text small mb-3 text-uppercase"><i class="fas fa-broadcast-tower mr-2"></i> Live Telemetry</h6>
                <div class="custom-scroll" style="height: 330px; overflow-y: auto;">
                    @forelse($activeTrips as $trip)
                    @php
                        $health = $trip->vehicle ? $trip->vehicle->health_score : 100;
                        $ai_status = $trip->vehicle ? $trip->vehicle->ai_status : 'optimal';
                        $color = '#10b981'; // Emerald
                        if ($ai_status === 'warning' || ($health < 75 && health >= 40)) $color = '#f59e0b'; // Amber
                        if ($ai_status === 'critical' || $health < 40) $color = '#f43f5e'; // Rose
                    @endphp
                    <div class="mb-3 p-2 rounded" style="background: rgba(255,255,255,0.05); border-left: 3px solid {{ $color }};">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small font-weight-bold">{{ $trip->vehicle->plate_number ?? 'N/A' }}</span>
                            <span class="badge" style="font-size: 9px; background-color: {{ $color }}; color: #fff;">MOBILE</span>
                        </div>
                        <small class="d-block text-muted">Driver: {{ $trip->driver->name ?? 'N/A' }}</small>
                        <div class="progress mt-2" style="height: 4px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar" style="width: 65%; background-color: {{ $color }};"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center mt-5 text-muted small">
                        <i class="fas fa-radar fa-3x mb-3 opacity-2"></i>
                        <p>No active missions detected.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Main Map Hub -->
        <div class="col-lg-9">
            <div class="glass-panel p-0 overflow-hidden" style="position: relative;">
                <!-- Map UI Overlay -->
                <div style="position: absolute; top: 20px; right: 20px; z-index: 1000;" class="p-2 glass-panel border-0">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="toggleAI" checked>
                        <label class="custom-control-label small glow-text" for="toggleAI">AI HEATMAP</label>
                    </div>
                </div>

                <div id="mission-map"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    $(document).ready(function() {
        console.log('Mission Control: Initializing...');
        
        // 1. Initialize Map with Dark Mode Tiles
        var map = L.map('mission-map').setView([9.0192, 38.7525], 13); // Default to Addis Ababa HQ
        console.log('Mission Control: Map object created');

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);
        console.log('Mission Control: Map tiles loaded');

        // Map layer for active markers
        var markersLayer = L.layerGroup().addTo(map);

        // Fetch Live Locations function
        function fetchLiveLocations() {
            console.log('Mission Control: Fetching live locations...');
            $.ajax({
                url: "{{ route('vehicle_manager.mission_control.live_locations') }}",
                method: "GET",
                success: function(locations) {
                    console.log('Mission Control: Received locations:', locations);
                    markersLayer.clearLayers(); // Clear old locations
                    
                    if (!locations || locations.length === 0) {
                        console.log('Mission Control: No active trips with GPS data');
                        return;
                    }

                    var latlngs = [];

                    locations.forEach(function(trip) {
                        try {
                            var lat = parseFloat(trip.latitude);
                            var lng = parseFloat(trip.longitude);
                            if (isNaN(lat) || isNaN(lng)) return; // Skip invalid
                            
                            latlngs.push([lat, lng]);

                            var statusColor = '#10b981'; // Default Emerald
                            var health = trip.health_score || 100;
                            var ai_status = trip.ai_status || 'optimal';

                            if (ai_status === 'warning' || (health < 75 && health >= 40)) {
                                statusColor = '#f59e0b'; // Amber
                            } else if (ai_status === 'critical' || health < 40) {
                                statusColor = '#f43f5e'; // Rose
                            }

                            var customIcon = L.divIcon({
                                className: 'custom-div-icon',
                                html: `<div style='background-color:${statusColor}; width:14px; height:14px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 15px ${statusColor};'></div>`,
                                iconSize: [14, 14],
                                iconAnchor: [7, 7]
                            });
                            
                            var marker = L.marker([lat, lng], {icon: customIcon}).addTo(markersLayer);
                            
                            var healthClass = health >= 75 ? 'text-success' : (health >= 40 ? 'text-warning' : 'text-danger');
                            var popupContent = `
                                <div style="min-width: 170px; padding: 5px;">
                                    <h6 class="mb-1 font-weight-bold" style="color:${statusColor}">${trip.plate_number}</h6>
                                    <small class="text-muted d-block mb-2 font-weight-bold text-uppercase" style="font-size:9px">${trip.vehicle_type}</small>
                                    <div class="small mb-1 text-white"><strong>Driver:</strong> ${trip.driver_name}</div>
                                    <div class="small text-white"><strong>Condition:</strong> <span class="${healthClass} font-weight-bold">${health}% Health</span></div>
                                    <div class="mt-2 pt-2 border-top border-secondary small text-muted italic">
                                        <i class="fas fa-satellite-dish mr-1"></i> Live GPS
                                    </div>
                                </div>
                            `;
                            marker.bindPopup(popupContent);
                        } catch(e) {
                            console.error('Mission Control: Error adding marker:', e);
                        }
                    });

                    console.log('Mission Control: Added', locations.length, 'markers to map');

                    // Auto-adjust zoom to fit all markers if toggleAI isn't zooming crazy
                    if (latlngs.length > 0 && document.getElementById('toggleAI').checked) {
                        map.fitBounds(latlngs, { padding: [50, 50], maxZoom: 15 });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Mission Control: Failed to fetch locations:', error);
                }
            });
        }

        // Run once immediately, then every 5 seconds
        fetchLiveLocations();
        setInterval(fetchLiveLocations, 5000);
        
        // Force map to refresh size after a moment (fixes rendering issues)
        setTimeout(function() {
            map.invalidateSize();
            console.log('Mission Control: Map size refreshed');
        }, 300);

        // Live Clock
        setInterval(function() {
            var now = new Date();
            var time = now.getHours().toString().padStart(2, '0') + ":" + 
                       now.getMinutes().toString().padStart(2, '0') + ":" + 
                       now.getSeconds().toString().padStart(2, '0');
            $('#live-clock').text(time);
        }, 1000);
    });
</script>
@endsection
