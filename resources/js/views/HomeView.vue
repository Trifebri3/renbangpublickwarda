<script setup>
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import PortalLayout from '@/layouts/PortalLayout.vue';
import ProgramMapCanvas from '@/components/ProgramMapCanvas.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import portalApi from '@/lib/api';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const router = useRouter();

const locations = ref([]);
const agendas = ref([]);
const articles = ref([]);

onMounted(async () => {
    await portal.fetchSummary();
    const [locRes, agendaRes, artRes] = await Promise.all([
        portalApi.get('/map-locations'),
        portalApi.get('/agendas'),
        portalApi.get('/articles'),
    ]);
    locations.value = locRes.data.data || [];
    agendas.value = (agendaRes.data.data || []).slice(0, 3);
    articles.value = (artRes.data.data || []).slice(0, 3);
});

function handleSelectLocation(loc) {
    router.push({ path: '/peta-program', query: { loc: loc.id } });
}
</script>

<template>
    <PortalLayout>
        <section class="bg-gradient-to-br from-slate-900 via-slate-900 to-amber-950 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-semibold mb-4">
                        Gerakan Pramuka Jawa Barat
                    </span>
                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                        Connecting Programs, Mapping Impact, Empowering Communities.
                    </h1>
                    <p class="text-slate-300 mt-4 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl">
                        Informasi kegiatan, rencana program, dan pemetaan dampak Kwartir Daerah Gerakan Pramuka Jawa Barat di seluruh kabupaten dan kota.
                    </p>
                    <div class="mt-6 sm:mt-7 flex flex-col sm:flex-row flex-wrap gap-3">
                        <RouterLink
                            to="/peta-program"
                            class="text-center rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-5 py-3 text-sm transition shadow-lg shadow-amber-500/20"
                        >
                            Jelajahi Peta Program
                        </RouterLink>
                        <RouterLink
                            to="/agenda"
                            class="text-center rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold px-5 py-3 text-sm transition"
                        >
                            Lihat Agenda &amp; Rencana
                        </RouterLink>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4 sm:p-5">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">Bidang Pelaksana</p>
                        <p class="text-2xl sm:text-3xl font-bold text-amber-400 mt-1">{{ portal.summary?.bidang_count ?? 0 }}</p>
                        <p class="text-xs text-slate-400 mt-1">Bidang aktif Kwarda</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4 sm:p-5">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">Program Kerja</p>
                        <p class="text-2xl sm:text-3xl font-bold text-white mt-1">{{ portal.summary?.program_count ?? 0 }}</p>
                        <p class="text-xs text-slate-400 mt-1">Program terdaftar</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4 sm:p-5">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">Titik Lokasi</p>
                        <p class="text-2xl sm:text-3xl font-bold text-emerald-400 mt-1">{{ portal.summary?.location_count ?? 0 }}</p>
                        <p class="text-xs text-slate-400 mt-1">Wilayah Jawa Barat</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-4 sm:p-5">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">Capaian Peserta</p>
                        <p class="text-2xl sm:text-3xl font-bold text-sky-400 mt-1">
                            {{ (portal.summary?.beneficiaries_count ?? 0).toLocaleString('id-ID') }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">Total peserta kegiatan</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5 sm:mb-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Pemetaan Wilayah</p>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Peta Persebaran Program Jawa Barat</h2>
                    <p class="text-sm text-slate-600 mt-1">Pilih titik lokasi untuk melihat detail program, status, dan dampaknya.</p>
                </div>
                <RouterLink
                    to="/peta-program"
                    class="text-sm font-semibold text-amber-700 hover:text-amber-800 shrink-0"
                >
                    Buka Peta &amp; Filter Lengkap &rarr;
                </RouterLink>
            </div>

            <ProgramMapCanvas
                :locations="locations"
                height-class="h-[340px] sm:h-[420px]"
                @select-location="handleSelectLocation"
            />
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Agenda &amp; Rencana</h2>
                    <RouterLink to="/agenda" class="text-xs font-semibold text-amber-700 hover:text-amber-800">
                        Semua Agenda &rarr;
                    </RouterLink>
                </div>
                <div v-if="agendas.length === 0" class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-xs text-slate-500">
                    Belum ada agenda atau rencana yang ditampilkan.
                </div>
                <div v-else class="space-y-3">
                    <div
                        v-for="item in agendas"
                        :key="item.id"
                        class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs"
                    >
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-semibold text-slate-500">{{ item.year }} • {{ item.type }}</span>
                            <StatusBadge :status="item.status" />
                        </div>
                        <h3 class="font-semibold text-slate-900 text-sm">{{ item.title }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ item.description }}</p>
                        <p class="text-[11px] font-medium text-amber-700 mt-2">{{ item.regency }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Berita &amp; Artikel Terbaru</h2>
                    <RouterLink to="/berita" class="text-xs font-semibold text-amber-700 hover:text-amber-800">
                        Semua Artikel &rarr;
                    </RouterLink>
                </div>
                <div v-if="articles.length === 0" class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-xs text-slate-500">
                    Belum ada berita atau artikel yang ditampilkan.
                </div>
                <div v-else class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <RouterLink
                        v-for="art in articles"
                        :key="art.slug"
                        :to="`/berita/${art.slug}`"
                        class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col"
                    >
                        <img :src="art.image" :alt="art.title" class="h-36 w-full object-cover" />
                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-amber-700">{{ art.category }}</span>
                            <h3 class="font-semibold text-slate-900 text-sm mt-1 group-hover:text-amber-700 line-clamp-2">
                                {{ art.title }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-auto pt-3">{{ art.location_label }}</p>
                        </div>
                    </RouterLink>
                </div>
            </div>
        </section>
    </PortalLayout>
</template>
