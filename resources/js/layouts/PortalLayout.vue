<script setup>
import { onMounted, ref } from 'vue';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();
const mobileOpen = ref(false);

const navItems = [
    { to: '/', label: 'Beranda' },
    { to: '/peta-program', label: 'Peta Program' },
    { to: '/agenda', label: 'Agenda & Rencana' },
    { to: '/berita', label: 'Berita & Artikel' },
    { to: '/program', label: 'Program Organisasi' },
    { to: '/capaian', label: 'Capaian & Dampak' },
    { to: '/profil', label: 'Profil Organisasi' },
    { to: '/galeri', label: 'Galeri Kegiatan' },
];

onMounted(() => {
    portal.fetchSummary();
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#FAF8F4] text-[#241A12]">
        <div class="h-1 bg-gradient-to-r from-[#2D1E12] via-[#C58B2B] to-[#2D1E12]"></div>

        <header class="sticky top-0 z-40 bg-[#FAF8F4]/92 backdrop-blur-md border-b border-[#E8E0D5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="h-16 sm:h-[68px] flex items-center justify-between gap-3">
                    <RouterLink to="/" class="flex items-center gap-3 shrink-0" @click="mobileOpen = false">
                        <img
                            src="/logo.png"
                            alt="Logo Kwarda Jawa Barat"
                            class="h-9 w-9 sm:h-10 sm:w-10 object-contain"
                        />
                        <div class="leading-tight">
                            <span class="font-bold text-[#2D1E12] block text-sm sm:text-[15px] tracking-tight">
                                Kwarda Jawa Barat
                            </span>
                            <span class="text-[11px] font-semibold text-[#9A6512] tracking-wide block">
                                RENBANG • Gerakan Pramuka
                            </span>
                        </div>
                    </RouterLink>

                    <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1">
                        <RouterLink
                            v-for="item in navItems"
                            :key="item.to"
                            :to="item.to"
                            class="px-2.5 xl:px-3 py-2 rounded-xl text-[13px] font-medium text-[#5C4B3C] hover:text-[#2D1E12] hover:bg-[#EFE9DF] whitespace-nowrap transition"
                            active-class="bg-[#2D1E12] !text-[#FAF8F4] font-semibold shadow-xs"
                        >
                            {{ item.label }}
                        </RouterLink>
                    </nav>

                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        aria-label="Toggle Menu"
                        class="lg:hidden inline-flex items-center gap-1.5 rounded-xl border border-[#DDD2C3] bg-white px-3 py-2 text-xs sm:text-sm font-semibold text-[#2D1E12] hover:bg-[#F4EFE8] active:scale-95 transition"
                    >
                        <svg v-if="!mobileOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>{{ mobileOpen ? 'Tutup' : 'Menu' }}</span>
                    </button>
                </div>

                <nav
                    v-if="mobileOpen"
                    class="lg:hidden pb-4 pt-2 border-t border-[#E8E0D5] grid grid-cols-1 sm:grid-cols-2 gap-1.5"
                >
                    <RouterLink
                        v-for="item in navItems"
                        :key="item.to"
                        :to="item.to"
                        @click="mobileOpen = false"
                        class="px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#4A3B2E] hover:bg-[#EFE9DF] transition"
                        active-class="bg-[#2D1E12] !text-[#FAF8F4] font-semibold"
                    >
                        {{ item.label }}
                    </RouterLink>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="bg-[#23170E] text-[#D8CFC4] mt-16 border-t border-[#3B291B]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <img
                            src="/logo.png"
                            alt="Logo Kwarda Jawa Barat"
                            class="h-10 w-10 object-contain"
                        />
                        <div>
                            <span class="font-bold text-white block text-sm">Kwartir Daerah Jawa Barat</span>
                            <span class="text-xs text-[#D9A74A] block">RENBANG • Gerakan Pramuka</span>
                        </div>
                    </div>
                    <p class="text-sm text-[#B8ABA0] leading-relaxed">
                        Satyaku Kudarmakan, Darmaku Kubaktikan. Membina generasi muda dan menggerakkan pengabdian di 27 Kabupaten dan Kota se-Jawa Barat.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#D9A74A] mb-3">Navigasi</h3>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        <RouterLink v-for="item in navItems" :key="item.to" :to="item.to" class="text-[#C7BCB0] hover:text-white transition">
                            {{ item.label }}
                        </RouterLink>
                    </div>
                </div>

                <div class="sm:col-span-2 lg:col-span-1">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#D9A74A] mb-3">Sekretariat</h3>
                    <p class="text-sm text-[#B8ABA0] leading-relaxed">
                        Kwartir Daerah Gerakan Pramuka Jawa Barat<br />
                        Jl. Cikutra No. 276A, Kota Bandung, Jawa Barat
                    </p>
                    <p class="text-xs text-[#B8ABA0] mt-2.5">
                        Email: <a href="mailto:humas@kwardajabar.id" class="text-[#D9A74A] hover:underline">humas@kwardajabar.id</a>
                    </p>
                </div>
            </div>
            <div class="border-t border-[#362518] py-4 px-4 text-center text-xs text-[#9C8E80]">
                &copy; {{ new Date().getFullYear() }} Bidang Perencanaan dan Pengembangan Gerakan Pramuka Kwarda Jawa Barat
            </div>
        </footer>
    </div>
</template>
