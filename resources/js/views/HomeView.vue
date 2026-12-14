<script setup>
import { onMounted, reactive, ref, watch } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import ProgramMapCanvas from '@/components/ProgramMapCanvas.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import portalApi from '@/lib/api';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const locations = ref([]);
const selectedLocation = ref(null);
const selectedRegionName = ref(null);
const loading = ref(false);

const filters = reactive({
    year: '',
    bidang: '',
    status: '',
    q: '',
});

async function loadLocations() {
    loading.value = true;
    try {
        const { data } = await portalApi.get('/map-locations', { params: filters });
        locations.value = data.data || [];

        if (selectedLocation.value) {
            selectedLocation.value = locations.value.find((l) => l.id === selectedLocation.value.id) || locations.value[0] || null;
        } else if (locations.value.length > 0 && !selectedRegionName.value) {
            selectedLocation.value = locations.value[0];
        }
    } finally {
        loading.value = false;
    }
}

function handleSelectLocation(loc) {
    selectedLocation.value = loc;
    selectedRegionName.value = loc.regionName || loc.regency || null;
}

function handleSelectRegion(regionName) {
    selectedLocation.value = null;
    selectedRegionName.value = regionName;
}

function resetFilters() {
    filters.year = '';
    filters.bidang = '';
    filters.status = '';
    filters.q = '';
}

onMounted(async () => {
    await portal.fetchSummary();
    await loadLocations();
});

watch(filters, loadLocations);
</script>

<template>
    <PortalLayout>
        <section class="border-b border-[#E8E0D5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 sm:py-9 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#9A6512]">
                        Gerakan Pramuka Jawa Barat
                    </p>
                    <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-[#2D1E12] mt-1.5 leading-tight">
                        Peta Perencanaan &amp; Pengembangan
                    </h1>
                    <p class="text-sm text-[#6B5B4D] mt-2 leading-relaxed">
                        Sebaran program kerja, rencana kegiatan, dan capaian wilayah di seluruh kabupaten dan kota Jawa Barat.
                    </p>
                </div>

                <div class="grid grid-cols-4 divide-x divide-[#E2D8CA] text-left sm:text-center lg:text-right shrink-0">
                    <div class="pr-4 sm:px-5">
                        <p class="text-[11px] uppercase tracking-wider text-[#8E7F70]">Bidang</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#2D1E12] mt-0.5">{{ portal.summary?.bidang_count ?? 0 }}</p>
                    </div>
                    <div class="px-4 sm:px-5">
                        <p class="text-[11px] uppercase tracking-wider text-[#8E7F70]">Program</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#9A6512] mt-0.5">{{ portal.summary?.program_count ?? 0 }}</p>
                    </div>
                    <div class="px-4 sm:px-5">
                        <p class="text-[11px] uppercase tracking-wider text-[#8E7F70]">Lokasi</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#1B5E46] mt-0.5">{{ portal.summary?.location_count ?? 0 }}</p>
                    </div>
                    <div class="pl-4 sm:pl-5">
                        <p class="text-[11px] uppercase tracking-wider text-[#8E7F70]">Peserta</p>
                        <p class="text-xl sm:text-2xl font-bold text-[#2D1E12] mt-0.5">{{ (portal.summary?.beneficiaries_count ?? 0).toLocaleString('id-ID') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 pb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 pb-5">
                <input
                    v-model="filters.q"
                    type="text"
                    placeholder="Cari wilayah atau program..."
                    class="lg:col-span-2 rounded-xl border border-[#DDD2C3] bg-white/80 px-3.5 py-2 text-sm text-[#241A12] placeholder:text-[#8E7F70] focus:border-[#C58B2B] focus:bg-white focus:outline-none"
                />
                <select v-model="filters.year" class="rounded-xl border border-[#DDD2C3] bg-white/80 px-3 py-2 text-sm text-[#241A12] focus:border-[#C58B2B] focus:outline-none">
                    <option value="">Semua Tahun</option>
                    <option v-for="y in portal.summary?.years || []" :key="y" :value="y">Tahun {{ y }}</option>
                </select>
                <select v-model="filters.bidang" class="rounded-xl border border-[#DDD2C3] bg-white/80 px-3 py-2 text-sm text-[#241A12] focus:border-[#C58B2B] focus:outline-none">
                    <option value="">Semua Bidang</option>
                    <option v-for="b in portal.summary?.bidang_list || []" :key="b" :value="b">{{ b }}</option>
                </select>
                <div class="flex gap-2">
                    <select v-model="filters.status" class="flex-1 rounded-xl border border-[#DDD2C3] bg-white/80 px-3 py-2 text-sm text-[#241A12] focus:border-[#C58B2B] focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="Rencana">Rencana</option>
                        <option value="Berjalan">Berjalan</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                    <button
                        type="button"
                        @click="resetFilters"
                        class="rounded-xl border border-[#DDD2C3] px-3 py-2 text-xs font-semibold text-[#5C3D24] hover:bg-[#EFE9DF] transition"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-8">
                    <ProgramMapCanvas
                        :locations="locations"
                        :selected-id="selectedLocation?.id || null"
                        :selected-region-name="selectedRegionName"
                        height-class="h-[380px] sm:h-[480px] lg:h-[600px]"
                        @select-location="handleSelectLocation"
                        @select-region="handleSelectRegion"
                    />
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-[#6B5B4D] sm:hidden">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#1B5E46]"></span> Selesai</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#C58B2B]"></span> Berjalan</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#5C3D24]"></span> Rencana</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#64748B]"></span> Belum Ada</span>
                    </div>
                </div>

                <div class="lg:col-span-4 lg:border-l lg:border-[#E8E0D5] lg:pl-6 lg:max-h-[620px] lg:overflow-y-auto">
                    <template v-if="selectedLocation">
                        <div class="pb-4 border-b border-[#E8E0D5]">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#9A6512]">Detail Lokasi</span>
                            <h2 class="text-xl font-bold text-[#2D1E12] mt-0.5">{{ selectedLocation.name }}</h2>
                            <p class="text-xs text-[#6B5B4D]">{{ selectedLocation.regency }}</p>
                        </div>

                        <div class="divide-y divide-[#E8E0D5]">
                            <div
                                v-for="prog in selectedLocation.programs"
                                :key="prog.id"
                                class="py-4 first:pt-4"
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

                                <p class="text-xs text-[#241A12] mt-2.5">
                                    <span class="font-semibold text-[#6B5B4D]">Capaian:</span> {{ prog.impact }}
                                </p>
                            </div>
                        </div>
                    </template>

                    <div v-else-if="selectedRegionName" class="py-10 text-center lg:text-left">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#9A6512]">Wilayah Jawa Barat</span>
                        <h2 class="text-xl font-bold text-[#2D1E12] mt-0.5">{{ selectedRegionName }}</h2>
                        <p class="text-xs text-[#7D6E60] mt-2">
                            Belum ada program NPHD yang tercatat pada wilayah ini untuk filter yang dipilih.
                        </p>
                    </div>

                    <div v-else class="py-12 text-center lg:text-left text-xs text-[#7D6E60]">
                        Pilih wilayah atau titik lokasi pada peta untuk melihat detail program dan rencana kegiatan.
                    </div>
                </div>
            </div>
        </section>
    </PortalLayout>
</template>
