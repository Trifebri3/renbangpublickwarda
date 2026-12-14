<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import PortalLayout from '@/layouts/PortalLayout.vue';
import portalApi from '@/lib/api';

const route = useRoute();
const article = ref(null);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await portalApi.get(`/articles/${route.params.slug}`);
        article.value = data.data;
    } catch {
        article.value = null;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <PortalLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
            <RouterLink to="/berita" class="text-sm font-semibold text-amber-700 hover:underline">
                &larr; Kembali ke Berita &amp; Artikel
            </RouterLink>

            <div v-if="loading" class="py-12 text-center text-sm text-slate-500">Memuat artikel...</div>

            <article v-else-if="article" class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <img :src="article.image" :alt="article.title" class="w-full h-72 sm:h-96 object-cover" />
                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mb-3">
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 font-semibold">{{ article.category }}</span>
                        <span>{{ article.published_at }}</span>
                        <span>• {{ article.author }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">{{ article.title }}</h1>

                    <div class="mt-4 rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <span class="text-slate-400 block">Program Terkait</span>
                            <span class="font-semibold text-slate-800">{{ article.program_title }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Lokasi Kegiatan</span>
                            <span class="font-semibold text-slate-800">{{ article.location_label }}</span>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4 text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ article.content }}
                    </div>
                </div>
            </article>

            <div v-else class="mt-6 bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Artikel tidak ditemukan.
            </div>
        </div>
    </PortalLayout>
</template>
