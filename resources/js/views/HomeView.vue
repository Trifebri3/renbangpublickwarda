<script setup>
import { onMounted, ref } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import ProgramMapCanvas from '@/components/ProgramMapCanvas.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import portalApi from '@/lib/api';

const locations = ref([]);
const selectedLocation = ref(null);
const selectedRegionName = ref(null);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await portalApi.get('/map-locations');
        locations.value = data.data || [];
        if (locations.value.length > 0) {
            selectedLocation.value = locations.value[0];
            selectedRegionName.value = locations.value[0].regency || null;
        }
    } finally {
        loading.value = false;
    }
});

function handleSelectLocation(loc) {
    selectedLocation.value = loc;
    selectedRegionName.value = loc.regionName || loc.regency || null;
}

function handleSelectRegion(regionName) {
    selectedLocation.value = null;
    selectedRegionName.value = regionName;
}
</script>

<template>
    <PortalLayout>
        <section class="border-b border-[#E8E0D5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 sm:py-9">
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A6512]">
                    Gerakan Pramuka Jawa Barat
                </p>
                <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-[#2D1E12] mt-1.5 leading-tight">
                    Peta Perencanaan &amp; Pengembangan Kwarda Jawa Barat
                </h1>
                <p class="text-sm text-[#6B5B4D] mt-2 max-w-2xl leading-relaxed">
                    Pemetaan wilayah kerja Bidang Perencanaan dan Pengembangan Kwartir Daerah Gerakan Pramuka Jawa Barat di 27 Kabupaten dan Kota.
                </p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-8">
                    <ProgramMapCanvas
                        :locations="locations"
                        :selected-id="selectedLocation?.id || null"
                        :selected-region-name="selectedRegionName"
                        height-class="h-[400px] sm:h-[520px] lg:h-[600px]"
                        @select-location="handleSelectLocation"
                        @select-region="handleSelectRegion"
                    />
                </div>

                <div class="lg:col-span-4 lg:border-l lg:border-[#E8E0D5] lg:pl-6 lg:max-h-[600px] lg:overflow-y-auto">
                    <div v-if="loading" class="py-12 text-center lg:text-left text-xs text-[#7D6E60]">
                        Memuat data peta...
                    </div>

                    <template v-else-if="selectedLocation">
                        <div class="pb-4 border-b border-[#E8E0D5]">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#9A6512]">Detail Wilayah</span>
                            <h2 class="text-xl font-bold text-[#2D1E12] mt-0.5">{{ selectedLocation.regency }}</h2>
                            <p class="text-xs text-[#6B5B4D]">{{ selectedLocation.name }}</p>
                        </div>

                        <div class="divide-y divide-[#E8E0D5]">
                            <div
                                v-for="prog in selectedLocation.programs"
                                :key="prog.id"
                                class="py-4"
                            >
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-semibold text-[#7D6E60]">Tahun {{ prog.year }}</span>
                                    <StatusBadge :status="prog.status" />
                                </div>
                                <h3 class="font-bold text-[#2D1E12] text-sm leading-snug">{{ prog.title }}</h3>
                                <p class="text-xs font-semibold text-[#9A6512] mt-1">{{ prog.bidang }}</p>
                                <p v-if="prog.description" class="text-xs text-[#5C4B3C] mt-2 leading-relaxed">
                                    {{ prog.description }}
                                </p>
                            </div>
                        </div>
                    </template>

                    <div v-else-if="selectedRegionName" class="py-10 text-center lg:text-left">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#9A6512]">Wilayah Jawa Barat</span>
                        <h2 class="text-xl font-bold text-[#2D1E12] mt-0.5">{{ selectedRegionName }}</h2>
                        <p class="text-xs text-[#7D6E60] mt-2">
                            Belum ada program terjadwal pada wilayah ini.
                        </p>
                    </div>

                    <div v-else class="py-12 text-center lg:text-left text-xs text-[#7D6E60]">
                        Pilih wilayah atau titik lokasi pada peta untuk melihat detail program.
                    </div>
                </div>
            </div>
        </section>
    </PortalLayout>
</template>
