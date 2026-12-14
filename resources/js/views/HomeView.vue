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
        } else if (locations.value.length > 0) {
            selectedLocation.value = locations.value[0];
        }
    } finally {
        loading.value = false;
    }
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
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 sm:pt-7">
            <div class="rounded-3xl bg-gradient-to-br from-[#2D1E12] via-[#3A2718] to-[#1F2E24] text-[#FAF8F4] p-5 sm:p-8 border border-[#4A3423] shadow-lg shadow-[#2D1E12]/10">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#C58B2B]/15 border border-[#C58B2B]/35 text-[#E5B869] text-xs font-semibold mb-3">
                            Gerakan Pramuka Jawa Barat
                        </span>
                        <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-white leading-snug">
                            Peta Perencanaan &amp; Pengembangan Kwarda Jawa Barat
                        </h1>
                        <p class="text-xs sm:text-sm text-[#D8CFC4] mt-2 leading-relaxed">
                            Sebaran program kerja, rencana kegiatan, dan capaian wilayah di seluruh kabupaten dan kota Jawa Barat.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-2.5 sm:gap-3 shrink-0">
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-[#C7BCB0]">Bidang</p>
                            <p class="text-xl font-bold text-[#E5B869] mt-0.5">{{ portal.summary?.bidang_count ?? 0 }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-[#C7BCB0]">Program</p>
                            <p class="text-xl font-bold text-white mt-0.5">{{ portal.summary?.program_count ?? 0 }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-[#C7BCB0]">Lokasi</p>
                            <p class="text-xl font-bold text-[#8FD1B3] mt-0.5">{{ portal.summary?.location_count ?? 0 }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 px-4 py-3">
                            <p class="text-[10px] uppercase tracking-wider text-[#C7BCB0]">Peserta</p>
                            <p class="text-xl font-bold text-[#FAF8F4] mt-0.5">{{ (portal.summary?.beneficiaries_count ?? 0).toLocaleString('id-ID') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
            <div class="bg-white rounded-2xl border border-[#E8E0D5] p-3.5 sm:p-4 mb-5 shadow-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-3">
                    <input
                        v-model="filters.q"
                        type="text"
                        placeholder="Cari wilayah atau program..."
                        class="lg:col-span-2 rounded-xl border border-[#DDD2C3] bg-[#FAF8F4] px-3.5 py-2 text-sm text-[#241A12] placeholder:text-[#8E7F70] focus:border-[#C58B2B] focus:bg-white focus:outline-none"
                    />
                    <select v-model="filters.year" class="rounded-xl border border-[#DDD2C3] bg-[#FAF8F4] px-3 py-2 text-sm text-[#241A12] focus:border-[#C58B2B] focus:outline-none">
                        <option value="">Semua Tahun</option>
                        <option v-for="y in portal.summary?.years || []" :key="y" :value="y">Tahun {{ y }}</option>
                    </select>
                    <select v-model="filters.bidang" class="rounded-xl border border-[#DDD2C3] bg-[#FAF8F4] px-3 py-2 text-sm text-[#241A12] focus:border-[#C58B2B] focus:outline-none">
                        <option value="">Semua Bidang</option>
                        <option v-for="b in portal.summary?.bidang_list || []" :key="b" :value="b">{{ b }}</option>
                    </select>
                    <div class="flex gap-2">
                        <select v-model="filters.status" class="flex-1 rounded-xl border border-[#DDD2C3] bg-[#FAF8F4] px-3 py-2 text-sm text-[#241A12] focus:border-[#C58B2B] focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="Rencana">Rencana</option>
                            <option value="Berjalan">Berjalan</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                        <button
                            type="button"
                            @click="resetFilters"
                            class="rounded-xl border border-[#DDD2C3] bg-white px-3 py-2 text-xs font-semibold text-[#5C3D24] hover:bg-[#F4EFE8] transition"
                        >
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-8">
                    <ProgramMapCanvas
                        :locations="locations"
                        :selected-id="selectedLocation?.id || null"
                        height-class="h-[380px] sm:h-[480px] lg:h-[580px]"
                        @select-location="(loc) => (selectedLocation = loc)"
                    />
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-[#6B5B4D]">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#1B5E46]"></span> Selesai</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#C58B2B]"></span> Berjalan</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#5C3D24]"></span> Rencana</span>
                        <span class="ml-auto font-medium text-[#7D6E60]">
                            {{ loading ? 'Memuat peta...' : `${locations.length} titik lokasi` }}
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white rounded-2xl border border-[#E8E0D5] p-5 shadow-xs lg:max-h-[580px] lg:overflow-y-auto">
                    <template v-if="selectedLocation">
                        <div class="border-b border-[#EFE9DF] pb-3.5 mb-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#9A6512]">Detail Lokasi</span>
                            <h2 class="text-lg font-bold text-[#2D1E12] mt-0.5">{{ selectedLocation.name }}</h2>
                            <p class="text-xs text-[#6B5B4D]">{{ selectedLocation.regency }}</p>
                        </div>

                        <div class="space-y-4">
                            <div
                                v-for="prog in selectedLocation.programs"
                                :key="prog.id"
                                class="rounded-xl border border-[#E8E0D5] bg-[#FAF8F4] p-4"
                            >
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-[11px] font-semibold text-[#7D6E60]">Tahun {{ prog.year }}</span>
                                    <StatusBadge :status="prog.status" />
                                </div>
                                <h3 class="font-bold text-[#2D1E12] text-sm leading-snug">{{ prog.title }}</h3>
                                <p class="text-xs font-semibold text-[#9A6512] mt-1">{{ prog.bidang }}</p>

                                <p v-if="prog.description" class="text-xs text-[#5C4B3C] mt-2.5 leading-relaxed">
                                    {{ prog.description }}
                                </p>

                                <div class="mt-3 rounded-lg bg-white border border-[#E8E0D5] p-2.5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#8E7F70]">Capaian &amp; Sasaran</p>
                                    <p class="text-xs text-[#241A12] mt-0.5">{{ prog.impact }}</p>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div v-else class="py-16 text-center text-xs text-[#7D6E60]">
                        Belum ada titik lokasi yang ditampilkan. Pilih marker pada peta untuk melihat detail program dan rencana kegiatan.
                    </div>
                </div>
            </div>
        </section>
    </PortalLayout>
</template>
