<script setup>
import { onMounted, ref, watch } from 'vue';
import PortalLayout from '@/layouts/PortalLayout.vue';
import portalApi from '@/lib/api';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const selectedCategory = ref('');
const search = ref('');
const articles = ref([]);
const loading = ref(false);

async function loadArticles() {
    loading.value = true;
    try {
        const { data } = await portalApi.get('/articles', {
            params: {
                category: selectedCategory.value,
                q: search.value,
            },
        });
        articles.value = data.data || [];
    } finally {
        loading.value = false;
    }
}

onMounted(async () => {
    await portal.fetchSummary();
    await loadArticles();
});

watch([selectedCategory, search], loadArticles);
</script>

<template>
    <PortalLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Kanal Editorial</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Berita, Artikel &amp; Publikasi</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Dokumentasi lapangan, cerita dampak program, opini, dan publikasi resmi organisasi.
                </p>
            </div>

            <div class="flex flex-col md:flex-row gap-3 mb-6">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari artikel atau lokasi..."
                    class="md:w-80 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-amber-500 focus:outline-none"
                />
                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        @click="selectedCategory = ''"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition"
                        :class="selectedCategory === '' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-600 border-slate-300'"
                    >
                        Semua
                    </button>
                    <button
                        v-for="cat in portal.summary?.article_categories || []"
                        :key="cat"
                        type="button"
                        @click="selectedCategory = cat"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition"
                        :class="selectedCategory === cat ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50'"
                    >
                        {{ cat }}
                    </button>
                </div>
            </div>

            <div v-if="loading" class="py-12 text-center text-sm text-slate-500">Memuat artikel...</div>

            <div v-else-if="articles.length === 0" class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada berita atau artikel yang dipublikasikan.
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <RouterLink
                    v-for="art in articles"
                    :key="art.slug"
                    :to="`/berita/${art.slug}`"
                    class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col"
                >
                    <img :src="art.image" :alt="art.title" class="h-48 w-full object-cover" />
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="font-semibold text-amber-700">{{ art.category }}</span>
                            <span class="text-slate-400">{{ art.published_at }}</span>
                        </div>
                        <h2 class="font-bold text-slate-900 group-hover:text-amber-700 leading-snug">
                            {{ art.title }}
                        </h2>
                        <p class="text-sm text-slate-600 mt-2 line-clamp-3 flex-1">{{ art.excerpt }}</p>
                        <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
                            Lokasi: <span class="font-medium text-slate-700">{{ art.location_label }}</span>
                        </div>
                    </div>
                </RouterLink>
            </div>
        </div>
    </PortalLayout>
</template>
