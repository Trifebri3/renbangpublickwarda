<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import L from 'leaflet';
import 'leaflet.markercluster';

const props = defineProps({
    locations: {
        type: Array,
        default: () => [],
    },
    selectedId: {
        type: [Number, String],
        default: null,
    },
    selectedRegionName: {
        type: String,
        default: null,
    },
    heightClass: {
        type: String,
        default: 'h-[520px]',
    },
});

const emit = defineEmits(['select-location', 'select-region']);

const mapEl = ref(null);
let map = null;
let geoJsonLayer = null;
let clusterGroup = null;
let geoData = null;

function normalizeRegionName(name) {
    return String(name || '')
        .toLowerCase()
        .replace(/^kab\.\s*/i, 'kabupaten ')
        .trim();
}

function findLocationForRegion(regionName) {
    const target = normalizeRegionName(regionName);
    const bareTarget = target.replace(/^(kabupaten|kota)\s+/i, '');

    return props.locations.find((loc) => {
        const reg = normalizeRegionName(loc.regency);
        const locName = normalizeRegionName(loc.name);
        if (reg === target || locName === target) return true;
        if (target.startsWith('kota ') && reg.includes(target)) return true;
        if (target.startsWith('kabupaten ') && !reg.includes('kota ') && reg.includes(bareTarget)) return true;
        return false;
    }) || null;
}

function statusColor(programs) {
    if (!programs || programs.length === 0) return '#64748B';
    const statuses = programs.map((p) => p.status);
    if (statuses.includes('Berjalan')) return '#C58B2B';
    if (statuses.includes('Selesai')) return '#1B5E46';
    return '#5C3D24';
}

function polygonStyle(feature) {
    const regionName = feature?.properties?.nama || '';
    const loc = findLocationForRegion(regionName);
    const hasPrograms = Boolean(loc && loc.programs && loc.programs.length > 0);
    const isSelected = props.selectedRegionName && normalizeRegionName(props.selectedRegionName) === normalizeRegionName(regionName);

    return {
        fillColor: hasPrograms ? statusColor(loc.programs) : '#64748B',
        fillOpacity: isSelected ? 0.72 : (hasPrograms ? 0.55 : 0.35),
        color: isSelected ? '#E5B869' : '#FFFFFF',
        weight: isSelected ? 3 : 1.5,
        opacity: 0.92,
    };
}

function renderGeoJson() {
    if (!map || !geoData) return;

    if (geoJsonLayer) {
        map.removeLayer(geoJsonLayer);
    }

    geoJsonLayer = L.geoJSON(geoData, {
        style: polygonStyle,
        onEachFeature: (feature, layer) => {
            const regionName = feature?.properties?.nama || 'Wilayah Jawa Barat';
            const loc = findLocationForRegion(regionName);
            const count = loc?.programs?.length || 0;

            layer.bindTooltip(
                count > 0
                    ? `<div class="text-xs font-bold">${regionName}</div><div class="text-[11px] text-slate-600">${count} program</div>`
                    : `<div class="text-xs font-bold">${regionName}</div><div class="text-[11px] text-slate-600">Jawa Barat</div>`,
                { sticky: true }
            );

            layer.on('mouseover', () => {
                layer.setStyle({
                    weight: 2.5,
                    color: '#E5B869',
                    fillOpacity: 0.7,
                });
            });

            layer.on('mouseout', () => {
                if (geoJsonLayer) {
                    geoJsonLayer.resetStyle(layer);
                }
            });

            layer.on('click', () => {
                if (loc) {
                    emit('select-location', { ...loc, regionName });
                } else {
                    emit('select-region', regionName);
                }
            });
        },
    }).addTo(map);
}

function createPinIcon(location, isSelected) {
    const color = statusColor(location.programs);
    const count = location.programs?.length || 1;
    const ring = isSelected ? 'ring-4 ring-[#E5B869] scale-110' : '';

    return L.divIcon({
        className: 'custom-renbang-pin',
        html: `<div class="flex items-center justify-center w-8 h-8 rounded-full text-white text-xs font-bold shadow-lg border-2 border-white transition-transform ${ring}" style="background-color:${color}">${count}</div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 16],
    });
}

function renderMarkers() {
    if (!map || !clusterGroup) return;

    clusterGroup.clearLayers();

    props.locations.forEach((loc) => {
        const isSelected = props.selectedId === loc.id;
        const marker = L.marker([loc.lat, loc.lng], {
            icon: createPinIcon(loc, isSelected),
        });

        marker.bindTooltip(
            `<div class="text-xs font-semibold">${loc.name}</div><div class="text-[11px] text-slate-500">${loc.regency} • ${loc.programs.length} program</div>`,
            { direction: 'top', offset: [0, -14] }
        );

        marker.on('click', () => {
            emit('select-location', loc);
        });

        clusterGroup.addLayer(marker);
    });
}

onMounted(async () => {
    map = L.map(mapEl.value, {
        center: [-6.95, 107.62],
        zoom: 8,
        scrollWheelZoom: true,
        zoomControl: false,
    });

    L.control.zoom({ position: 'bottomright' }).addTo(map);

    const satelliteBase = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics',
            maxZoom: 19,
        }
    );

    const satelliteLabels = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 19,
            pane: 'overlayPane',
        }
    );

    const satelliteGroup = L.layerGroup([satelliteBase, satelliteLabels]).addTo(map);

    const streetLayer = L.tileLayer(
        'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png',
        {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            subdomains: 'abcd',
            maxZoom: 19,
        }
    );

    L.control.layers(
        {
            Satelit: satelliteGroup,
            'Peta Wilayah': streetLayer,
        },
        null,
        { position: 'topright' }
    ).addTo(map);

    clusterGroup = L.markerClusterGroup({
        showCoverageOnHover: false,
        maxClusterRadius: 45,
    });

    try {
        const res = await fetch('/geojson/jawa-barat.geojson');
        if (res.ok) {
            geoData = await res.json();
            renderGeoJson();
            if (geoJsonLayer) {
                map.fitBounds(geoJsonLayer.getBounds(), { padding: [16, 16] });
            }
        }
    } catch {
        // GeoJSON unavailable
    }

    map.addLayer(clusterGroup);
    renderMarkers();
});

watch(
    () => [props.locations, props.selectedId, props.selectedRegionName],
    () => {
        renderGeoJson();
        renderMarkers();
    },
    { deep: true }
);

onBeforeUnmount(() => {
    if (map) {
        map.remove();
        map = null;
    }
});
</script>

<template>
    <div class="relative w-full rounded-2xl overflow-hidden" :class="heightClass">
        <div ref="mapEl" class="w-full h-full z-0"></div>

        <div v-if="locations.length > 0" class="hidden sm:block absolute bottom-3 left-3 z-[400] bg-white/95 backdrop-blur-xs rounded-xl border border-[#E8E0D5] px-3.5 py-2.5 shadow-md text-[11px] text-[#241A12]">
            <p class="font-bold uppercase tracking-wider text-[10px] text-[#7D6E60] mb-1.5">Status Program</p>
            <div class="space-y-1">
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#1B5E46]"></span> Selesai</div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#C58B2B]"></span> Berjalan</div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#5C3D24]"></span> Rencana</div>
                <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#64748B]"></span> Belum Ada Program</div>
            </div>
        </div>
    </div>
</template>
