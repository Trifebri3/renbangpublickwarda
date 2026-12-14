<script setup>
import { onMounted, ref } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import portalApi from '@/lib/api';

const org = ref(null);

onMounted(async () => {
    const { data } = await portalApi.get('/organization');
    org.value = data.data;
});
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div v-if="org" class="space-y-8">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Tentang Organisasi</p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ org.name }}</h1>
                    <p class="text-sm font-medium text-amber-700 mt-1">RENBANG — {{ org.tagline }}</p>
                    <p v-if="org.description" class="text-slate-600 mt-4 leading-relaxed max-w-3xl">{{ org.description }}</p>

                    <div v-if="org.vision || (org.missions && org.missions.length)" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                        <div v-if="org.vision">
                            <h2 class="text-base font-bold text-slate-900 mb-2">Visi</h2>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ org.vision }}</p>
                        </div>
                        <div v-if="org.missions && org.missions.length">
                            <h2 class="text-base font-bold text-slate-900 mb-2">Misi</h2>
                            <ul class="space-y-2 text-sm text-slate-600 list-disc pl-5">
                                <li v-for="m in org.missions" :key="m">{{ m }}</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E8E0D5] p-6 sm:p-8 shadow-xs">
                    <h2 class="text-lg font-bold text-[#2D1E12] mb-4">Bidang Pelaksana</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div
                            v-for="(b, idx) in org.bidang_list"
                            :key="b"
                            class="rounded-xl border border-[#E8E0D5] bg-[#FAF8F4] px-4 py-3 text-sm font-medium text-[#2D1E12] flex items-center gap-3"
                        >
                            <span class="w-6 h-6 rounded-lg bg-[#2D1E12] text-[#E5B869] text-xs font-bold flex items-center justify-center shrink-0">
                                {{ idx + 1 }}
                            </span>
                            <span>{{ b }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
