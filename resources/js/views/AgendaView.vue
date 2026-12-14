<script setup>
import { onMounted, ref, watch } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import portalApi from '@/lib/api';

const years = [2026, 2027, 2028];
const statuses = ['', 'Rencana', 'Berjalan', 'Selesai'];

const selectedYear = ref(2027);
const selectedStatus = ref('');
const agendas = ref([]);
const loading = ref(false);

async function loadAgendas() {
    loading.value = true;
    try {
        const { data } = await portalApi.get('/agendas', {
            params: {
                year: selectedYear.value,
                status: selectedStatus.value,
            },
        });
        agendas.value = data.data || [];
    } finally {
        loading.value = false;
    }
}

onMounted(loadAgendas);
watch([selectedYear, selectedStatus], loadAgendas);
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Perencanaan &amp; Jadwal</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Agenda &amp; Rencana Kegiatan Tahunan</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Memisahkan secara jelas antara <span class="font-semibold">Agenda</span>, <span class="font-semibold">Rencana Program</span> (telah disetujui publikasi), dan <span class="font-semibold">Realisasi</span>.
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 mr-1">Tahun:</span>
                    <button
                        v-for="y in years"
                        :key="y"
                        type="button"
                        @click="selectedYear = y"
                        class="px-4 py-2 rounded-xl text-sm font-semibold transition"
                        :class="selectedYear === y ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    >
                        {{ y }}
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 mr-1">Filter Status:</span>
                    <button
                        v-for="s in statuses"
                        :key="s || 'all'"
                        type="button"
                        @click="selectedStatus = s"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition"
                        :class="selectedStatus === s ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50'"
                    >
                        {{ s || 'Semua' }}
                    </button>
                </div>
            </div>

            <div v-if="loading" class="text-sm text-slate-500 py-12 text-center">Memuat daftar agenda &amp; rencana...</div>

            <div v-else-if="agendas.length === 0" class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada agenda atau rencana publikasi untuk filter tahun dan status ini.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="item in agendas"
                    :key="item.id"
                    class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col"
                >
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <StatusBadge :status="item.status" />
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">
                                {{ item.type }}
                            </span>
                        </div>
                        <span class="text-xs font-medium text-slate-500">{{ item.date_label }}</span>
                    </div>

                    <h2 class="text-lg font-bold text-slate-900">{{ item.title }}</h2>
                    <p class="text-sm text-slate-600 mt-1.5 flex-1">{{ item.description }}</p>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-medium text-amber-700">{{ item.bidang }}</span>
                        <span class="font-semibold text-slate-700">{{ item.regency }}</span>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
