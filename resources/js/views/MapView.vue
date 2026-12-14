<script setup>
import { onMounted, reactive, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import PortalLayout from '@/layouts/PortalLayout.vue';
import ProgramMapCanvas from '@/components/ProgramMapCanvas.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import portalApi from '@/lib/api';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const route = useRoute();

const locations = ref([]);
const selectedLocation = ref(null);
const loading = ref(false);

const filters = reactive({
    year: '',
    bidang: '',
    category: '',
    status: '',
    q: '',
});

async function loadLocations() {
    loading.value = true;
    try {
        const { data } = await portalApi.get('/map-locations', { params: filters });
        locations.value = data.data || [];

        const queryLocId = Number(route.query.loc);
        if (queryLocId && !selectedLocation.value) {
            selectedLocation.value = locations.value.find((l) => l.id === queryLocId) || null;
        } else if (selectedLocation.value) {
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
    filters.category = '';
    filters.status = '';
    filters.q = '';
}

onMounted(async () => {
    await portal.fetchSummary();
    await loadLocations();
});

watch(filters, () => {
    loadLocations();
});
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Pemetaan Wilayah</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Peta Program &amp; Lokasi Kegiatan</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Jelajahi persebaran program Kwarda Jawa Barat berdasarkan tahun, bidang pelaksana, kategori, dan status kegiatan.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                    <input
                        v-model="filters.q"
                        type="text"
                        placeholder="Cari daerah atau program..."
                        class="lg:col-span-2 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none"
                    />
                    <select v-model="filters.year" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Semua Tahun</option>
                        <option v-for="y in portal.summary?.years || [2025, 2026, 2027, 2028]" :key="y" :value="y">
                            Tahun {{ y }}
                        </option>
                    </select>
                    <select v-model="filters.bidang" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Semua Bidang</option>
                        <option v-for="b in portal.summary?.bidang_list || []" :key="b" :value="b">{{ b }}</option>
                    </select>
                    <select v-model="filters.category" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">Semua Kategori</option>
                        <option v-for="c in portal.summary?.program_categories || []" :key="c" :value="c">{{ c }}</option>
                    </select>
                    <div class="flex gap-2">
                        <select v-model="filters.status" class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="">Semua Status</option>
                            <option value="Rencana">Rencana</option>
                            <option value="Berjalan">Berjalan</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                        <button
                            type="button"
                            @click="resetFilters"
                            class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50"
                        >
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7">
                    <ProgramMapCanvas
                        :locations="locations"
                        :selected-id="selectedLocation?.id || null"
                        height-class="h-[360px] sm:h-[460px] lg:h-[560px]"
                        @select-location="(loc) => (selectedLocation = loc)"
                    />
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-[#6B5B4D]">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#1B5E46]"></span> Selesai</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#C58B2B]"></span> Berjalan</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#5C3D24]"></span> Rencana</span>
                        <span class="ml-auto font-medium text-[#7D6E60]">
                            {{ loading ? 'Memuat...' : `${locations.length} lokasi ditemukan` }}
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm max-h-[600px] overflow-y-auto">
                    <template v-if="selectedLocation">
                        <div class="border-b border-slate-100 pb-4 mb-4">
                            <span class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Detail Lokasi Kegiatan</span>
                            <h2 class="text-xl font-bold text-slate-900 mt-1">{{ selectedLocation.name }}</h2>
                            <p class="text-sm text-slate-600">
                                {{ selectedLocation.district }}, {{ selectedLocation.regency }}
                            </p>
                        </div>

                        <div class="space-y-5">
                            <div
                                v-for="prog in selectedLocation.programs"
                                :key="prog.id"
                                class="rounded-xl border border-slate-200 p-4 bg-slate-50/70"
                            >
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-xs font-semibold text-slate-500">Tahun {{ prog.year }} • {{ prog.category }}</span>
                                    <StatusBadge :status="prog.status" />
                                </div>
                                <h3 class="font-bold text-slate-900 text-base">{{ prog.title }}</h3>
                                <p class="text-xs font-medium text-amber-700 mt-0.5">{{ prog.bidang }}</p>

                                <img
                                    v-if="prog.photo"
                                    :src="prog.photo"
                                    :alt="prog.title"
                                    class="mt-3 w-full h-40 object-cover rounded-xl"
                                />

                                <p class="text-sm text-slate-700 mt-3 leading-relaxed">{{ prog.description }}</p>

                                <div class="mt-3 rounded-lg bg-white border border-slate-200 p-3">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Hasil &amp; Dampak Kegiatan</p>
                                    <p class="text-xs text-slate-700 mt-1">{{ prog.impact }}</p>
                                </div>

                                <div v-if="prog.articles && prog.articles.length" class="mt-3 pt-3 border-t border-slate-200">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Artikel Terkait</p>
                                    <RouterLink
                                        v-for="art in prog.articles"
                                        :key="art.slug"
                                        :to="`/berita/${art.slug}`"
                                        class="block text-xs font-semibold text-amber-700 hover:underline"
                                    >
                                        &rarr; {{ art.title }}
                                    </RouterLink>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div v-else class="py-16 text-center text-sm text-slate-500">
                        Pilih salah satu marker di peta untuk melihat detail program dan dokumentasi lokasi.
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
