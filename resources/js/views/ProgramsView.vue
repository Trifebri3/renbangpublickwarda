<script setup>
import { onMounted, reactive, ref, watch } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import portalApi from '@/lib/api';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const programs = ref([]);
const loading = ref(false);

const filters = reactive({
    year: '',
    bidang: '',
    status: '',
    q: '',
});

async function loadPrograms() {
    loading.value = true;
    try {
        const { data } = await portalApi.get('/programs', { params: filters });
        programs.value = data.data || [];
    } finally {
        loading.value = false;
    }
}

onMounted(async () => {
    await portal.fetchSummary();
    await loadPrograms();
});

watch(filters, loadPrograms);
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Transparansi Program</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Program Organisasi</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Daftar program publik yang telah terkurasi melalui Public Data Layer REN BANG (tanpa rincian anggaran/dokumen internal).
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <input
                    v-model="filters.q"
                    type="text"
                    placeholder="Cari nama program atau wilayah..."
                    class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none"
                />
                <select v-model="filters.year" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua Tahun</option>
                    <option v-for="y in portal.summary?.years || [2025, 2026, 2027, 2028]" :key="y" :value="y">Tahun {{ y }}</option>
                </select>
                <select v-model="filters.bidang" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua Bidang</option>
                    <option v-for="b in portal.summary?.bidang_list || []" :key="b" :value="b">{{ b }}</option>
                </select>
                <select v-model="filters.status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua Status</option>
                    <option value="Rencana">Rencana</option>
                    <option value="Berjalan">Berjalan</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>

            <div v-if="loading" class="py-12 text-center text-sm text-slate-500">Memuat daftar program...</div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div
                    v-for="prog in programs"
                    :key="prog.id"
                    class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col"
                >
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold text-slate-500">{{ prog.year }} • {{ prog.category }}</span>
                        <StatusBadge :status="prog.status" />
                    </div>
                    <h2 class="text-lg font-bold text-slate-900">{{ prog.title }}</h2>
                    <p class="text-xs font-medium text-amber-700 mt-0.5">{{ prog.bidang }}</p>
                    <p class="text-sm text-slate-600 mt-3 flex-1">{{ prog.description }}</p>

                    <div class="mt-4 rounded-xl bg-slate-50 border border-slate-200 p-3 text-xs space-y-1">
                        <p><span class="text-slate-400">Lokasi:</span> <span class="font-semibold text-slate-700">{{ prog.location_name }}, {{ prog.regency }}</span></p>
                        <p><span class="text-slate-400">Target Output:</span> <span class="font-semibold text-slate-700">{{ prog.output_target }}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
