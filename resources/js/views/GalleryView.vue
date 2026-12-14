<script setup>
import { onMounted, ref, watch } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import portalApi from '@/lib/api';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const selectedBidang = ref('');
const items = ref([]);

async function loadGallery() {
    const { data } = await portalApi.get('/gallery', {
        params: { bidang: selectedBidang.value },
    });
    items.value = data.data || [];
}

onMounted(async () => {
    await portal.fetchSummary();
    await loadGallery();
});

watch(selectedBidang, loadGallery);
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Dokumentasi Lapangan</p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Galeri Kegiatan</h1>
                    <p class="text-sm text-slate-600 mt-1">Dokumentasi foto kegiatan publik di berbagai wilayah Jawa Barat.</p>
                </div>

                <select v-model="selectedBidang" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    <option value="">Semua Bidang</option>
                    <option v-for="b in portal.summary?.bidang_list || []" :key="b" :value="b">{{ b }}</option>
                </select>
            </div>

            <div v-if="items.length === 0" class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada dokumentasi galeri kegiatan yang dipublikasikan.
            </div>

            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="item in items"
                    :key="item.id"
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm"
                >
                    <img :src="item.image" :alt="item.title" class="h-52 w-full object-cover" />
                    <div class="p-4">
                        <span class="text-[11px] font-semibold text-amber-700">{{ item.bidang }}</span>
                        <h2 class="font-bold text-slate-900 text-sm mt-1">{{ item.title }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ item.location }} • {{ item.year }}</p>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>
