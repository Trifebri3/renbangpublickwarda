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
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 sm:pt-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#2D1E12] via-[#3A2718] to-[#1F2E24] text-[#FAF8F4] p-6 sm:p-10 lg:p-12 shadow-xl shadow-[#2D1E12]/10 border border-[#4A3423]">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#C58B2B]/15 border border-[#C58B2B]/35 text-[#E5B869] text-xs font-semibold mb-4">
                            Kwartir Daerah Gerakan Pramuka Jawa Barat
                        </div>
                        <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-[1.15] text-white">
                            Membangun Generasi Muda, Menggerakkan Pengabdian di Jawa Barat.
                        </h1>
                        <p class="text-[#D8CFC4] mt-4 text-sm sm:text-base leading-relaxed max-w-2xl">
                            Telusuri program kerja, agenda kegiatan, dan persebaran wilayah pengabdian Kwartir Daerah Gerakan Pramuka Jawa Barat secara terbuka dan terstruktur.
                        </p>
                        <div class="mt-7 flex flex-col sm:flex-row flex-wrap gap-3">
                            <RouterLink
                                to="/peta-program"
                                class="text-center rounded-xl bg-[#C58B2B] hover:bg-[#B47A1E] text-white font-semibold px-5 py-3 text-sm transition shadow-md shadow-black/20"
                            >
                                Jelajahi Peta Program
                            </RouterLink>
                            <RouterLink
                                to="/agenda"
                                class="text-center rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-[#FAF8F4] font-semibold px-5 py-3 text-sm transition"
                            >
                                Lihat Agenda &amp; Rencana
                            </RouterLink>
                        </div>
                    </div>

                    <div class="lg:col-span-5 grid grid-cols-2 gap-3 sm:gap-4">
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 p-4 sm:p-5 backdrop-blur-xs">
                            <p class="text-[11px] uppercase tracking-wider text-[#C7BCB0]">Bidang Pelaksana</p>
                            <p class="text-2xl sm:text-3xl font-bold text-[#E5B869] mt-1.5">{{ portal.summary?.bidang_count ?? 0 }}</p>
                            <p class="text-xs text-[#B8ABA0] mt-1">Bidang aktif Kwarda</p>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 p-4 sm:p-5 backdrop-blur-xs">
                            <p class="text-[11px] uppercase tracking-wider text-[#C7BCB0]">Program Kerja</p>
                            <p class="text-2xl sm:text-3xl font-bold text-white mt-1.5">{{ portal.summary?.program_count ?? 0 }}</p>
                            <p class="text-xs text-[#B8ABA0] mt-1">Program terdaftar</p>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 p-4 sm:p-5 backdrop-blur-xs">
                            <p class="text-[11px] uppercase tracking-wider text-[#C7BCB0]">Titik Lokasi</p>
                            <p class="text-2xl sm:text-3xl font-bold text-[#8FD1B3] mt-1.5">{{ portal.summary?.location_count ?? 0 }}</p>
                            <p class="text-xs text-[#B8ABA0] mt-1">Wilayah Jawa Barat</p>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] border border-white/10 p-4 sm:p-5 backdrop-blur-xs">
                            <p class="text-[11px] uppercase tracking-wider text-[#C7BCB0]">Capaian Peserta</p>
                            <p class="text-2xl sm:text-3xl font-bold text-[#FAF8F4] mt-1.5">
                                {{ (portal.summary?.beneficiaries_count ?? 0).toLocaleString('id-ID') }}
                            </p>
                            <p class="text-xs text-[#B8ABA0] mt-1">Peserta kegiatan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#9A6512]">Pemetaan Wilayah</p>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#2D1E12] mt-1">Peta Persebaran Program Jawa Barat</h2>
                    <p class="text-sm text-[#6B5B4D] mt-1">Pilih titik lokasi untuk melihat detail program, status, dan dampaknya.</p>
                </div>
                <RouterLink
                    to="/peta-program"
                    class="text-sm font-semibold text-[#9A6512] hover:text-[#7C4F0C] shrink-0"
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

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-4 sm:py-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-[#2D1E12]">Agenda &amp; Rencana</h2>
                    <RouterLink to="/agenda" class="text-xs font-semibold text-[#9A6512] hover:text-[#7C4F0C]">
                        Semua Agenda &rarr;
                    </RouterLink>
                </div>
                <div v-if="agendas.length === 0" class="bg-white rounded-2xl border border-[#E8E0D5] p-6 text-center text-xs text-[#7D6E60]">
                    Belum ada agenda atau rencana yang ditampilkan.
                </div>
                <div v-else class="space-y-3">
                    <div
                        v-for="item in agendas"
                        :key="item.id"
                        class="bg-white rounded-2xl border border-[#E8E0D5] p-4 shadow-xs hover:border-[#D4C6B4] transition"
                    >
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-semibold text-[#7D6E60]">{{ item.year }} • {{ item.type }}</span>
                            <StatusBadge :status="item.status" />
                        </div>
                        <h3 class="font-semibold text-[#2D1E12] text-sm">{{ item.title }}</h3>
                        <p class="text-xs text-[#6B5B4D] mt-1">{{ item.description }}</p>
                        <p class="text-[11px] font-semibold text-[#9A6512] mt-2">{{ item.regency }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg sm:text-xl font-bold text-[#2D1E12]">Berita &amp; Artikel Terbaru</h2>
                    <RouterLink to="/berita" class="text-xs font-semibold text-[#9A6512] hover:text-[#7C4F0C]">
                        Semua Artikel &rarr;
                    </RouterLink>
                </div>
                <div v-if="articles.length === 0" class="bg-white rounded-2xl border border-[#E8E0D5] p-6 text-center text-xs text-[#7D6E60]">
                    Belum ada berita atau artikel yang ditampilkan.
                </div>
                <div v-else class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <RouterLink
                        v-for="art in articles"
                        :key="art.slug"
                        :to="`/berita/${art.slug}`"
                        class="group bg-white rounded-2xl border border-[#E8E0D5] overflow-hidden shadow-xs hover:shadow-md transition flex flex-col"
                    >
                        <img :src="art.image" :alt="art.title" class="h-36 w-full object-cover" />
                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-[#9A6512]">{{ art.category }}</span>
                            <h3 class="font-semibold text-[#2D1E12] text-sm mt-1 group-hover:text-[#9A6512] line-clamp-2">
                                {{ art.title }}
                            </h3>
                            <p class="text-xs text-[#7D6E60] mt-auto pt-3">{{ art.location_label }}</p>
                        </div>
                    </RouterLink>
                </div>
            </div>
        </section>
    </PortalLayout>
</template>
