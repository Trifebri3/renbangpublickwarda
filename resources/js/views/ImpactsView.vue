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
                        class="bg-white rounded-2xl border border-[#E8E0D5] p-5 shadow-xs"
                    >
                        <p class="text-xs font-medium text-[#7D6E60]">{{ item.label }}</p>
                        <p class="text-3xl font-bold text-[#9A6512] mt-1">{{ item.value }}</p>
                        <p class="text-xs text-[#8E7F70] mt-1">{{ item.note }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E8E0D5] p-6 shadow-xs">
                    <h2 class="text-lg font-bold text-[#2D1E12] mb-5">Realisasi &amp; Capaian Peserta per Bidang</h2>
                    <div class="space-y-4">
                        <div v-for="row in impacts.by_bidang" :key="row.bidang">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-sm mb-1.5">
                                <span class="font-semibold text-[#2D1E12]">{{ row.bidang }}</span>
                                <span class="text-xs text-[#6B5B4D]">
                                    {{ row.programs }} program • {{ row.beneficiaries.toLocaleString('id-ID') }} peserta • <strong class="text-[#1B5E46]">{{ row.completion }}%</strong>
                                </span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-[#EFE9DF] overflow-hidden">
                                <div class="h-full rounded-full bg-[#C58B2B]" :style="{ width: `${row.completion}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
