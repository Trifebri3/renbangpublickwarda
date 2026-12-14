<script setup>
import { onMounted, ref } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import portalApi from '@/lib/api';

const impacts = ref(null);

onMounted(async () => {
    const { data } = await portalApi.get('/impacts');
    impacts.value = data.data;
});
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Hasil &amp; Kontribusi</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Capaian &amp; Dampak Organisasi</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Ringkasan capaian program dan partisipasi masyarakat di seluruh bidang pelaksana Kwarda Jawa Barat.
                </p>
            </div>

            <div v-if="impacts" class="space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div
                        v-for="item in impacts.highlights"
                        :key="item.label"
                        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm"
                    >
                        <p class="text-xs font-medium text-slate-500">{{ item.label }}</p>
                        <p class="text-3xl font-bold text-amber-600 mt-1">{{ item.value }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ item.note }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 mb-5">Realisasi &amp; Penerima Manfaat per Bidang</h2>
                    <div class="space-y-4">
                        <div v-for="row in impacts.by_bidang" :key="row.bidang">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-sm mb-1.5">
                                <span class="font-semibold text-slate-800">{{ row.bidang }}</span>
                                <span class="text-xs text-slate-500">
                                    {{ row.programs }} program • {{ row.beneficiaries.toLocaleString('id-ID') }} penerima manfaat • <strong class="text-emerald-700">{{ row.completion }}%</strong>
                                </span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-amber-600" :style="{ width: `${row.completion}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
