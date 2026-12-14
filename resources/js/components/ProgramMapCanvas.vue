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
        type: Number,
        default: null,
    },
    heightClass: {
        type: String,
        default: 'h-[520px]',
    },
});

const emit = defineEmits(['select-location']);

const mapEl = ref(null);
let map = null;
let clusterGroup = null;

function statusColor(programs) {
    if (!programs || programs.length === 0) return '#5C3D24';
    const statuses = programs.map((p) => p.status);
    if (statuses.includes('Berjalan')) return '#C58B2B';
    if (statuses.includes('Selesai')) return '#1B5E46';
    return '#5C3D24';
}

function createPinIcon(location, isSelected) {
    const color = statusColor(location.programs);
    const count = location.programs?.length || 1;
    const ring = isSelected ? 'ring-4 ring-amber-400 scale-110' : '';

    return L.divIcon({
        className: 'custom-renbang-pin',
        html: `<div class="flex items-center justify-center w-9 h-9 rounded-full text-white text-xs font-bold shadow-lg border-2 border-white transition-transform ${ring}" style="background-color:${color}">${count}</div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 18],
    });
}

function renderMarkers() {
    if (!map || !clusterGroup) return;

    clusterGroup.clearLayers();
    const bounds = [];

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
        bounds.push([loc.lat, loc.lng]);
    });

    if (bounds.length > 0 && !props.selectedId) {
        map.fitBounds(bounds, { padding: [40, 40], maxZoom: 11 });
    }
}

onMounted(() => {
    map = L.map(mapEl.value, {
        center: [-6.95, 107.62],
        zoom: 8,
        scrollWheelZoom: true,
    });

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

    map.addLayer(clusterGroup);
    renderMarkers();
});

watch(
    () => [props.locations, props.selectedId],
    () => {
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
    <div ref="mapEl" class="w-full rounded-2xl overflow-hidden border border-slate-200 z-0" :class="heightClass"></div>
</template>
