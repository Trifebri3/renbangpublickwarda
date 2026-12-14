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
    <div class="min-h-screen flex flex-col bg-slate-50 text-slate-900">
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="h-16 flex items-center justify-between gap-3">
                    <RouterLink to="/" class="flex items-center gap-2.5 shrink-0" @click="mobileOpen = false">
                        <img
                            src="/logo.png"
                            alt="Logo Kwarda Jawa Barat"
                            class="h-9 w-9 sm:h-10 sm:w-10 object-contain"
                        />
                        <div class="leading-tight">
                            <span class="font-bold text-slate-900 block text-sm sm:text-[15px] tracking-tight">
                                Kwarda Jabar
                            </span>
                            <span class="text-[11px] font-semibold text-amber-700 block">
                                RENBANG • Gerakan Pramuka
                            </span>
                        </div>
                    </RouterLink>

                    <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1">
                        <RouterLink
                            v-for="item in navItems"
                            :key="item.to"
                            :to="item.to"
                            class="px-2.5 xl:px-3 py-2 rounded-lg text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 whitespace-nowrap transition"
                            active-class="bg-amber-50 text-amber-800 font-semibold"
                        >
                            {{ item.label }}
                        </RouterLink>
                    </nav>

                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        aria-label="Toggle Menu"
                        class="lg:hidden inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 active:scale-95 transition"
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
                    class="lg:hidden pb-4 pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-1.5"
                >
                    <RouterLink
                        v-for="item in navItems"
                        :key="item.to"
                        :to="item.to"
                        @click="mobileOpen = false"
                        class="px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition"
                        active-class="bg-amber-50 text-amber-800 font-semibold"
                    >
                        {{ item.label }}
                    </RouterLink>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="bg-slate-900 text-slate-300 mt-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <img
                            src="/logo.png"
                            alt="Logo Kwarda Jawa Barat"
                            class="h-9 w-9 object-contain"
                        />
                        <div>
                            <span class="font-semibold text-white block text-sm">Kwartir Daerah Jawa Barat</span>
                            <span class="text-xs text-amber-400 block">RENBANG • Gerakan Pramuka</span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Menghubungkan program, memetakan dampak, dan memberdayakan masyarakat melalui kegiatan kepramukaan di seluruh Jawa Barat.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white mb-3">Jelajahi</h3>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        <RouterLink v-for="item in navItems" :key="item.to" :to="item.to" class="text-slate-400 hover:text-white transition">
                            {{ item.label }}
                        </RouterLink>
                    </div>
                </div>

                <div class="sm:col-span-2 lg:col-span-1">
                    <h3 class="text-sm font-semibold text-white mb-3">Sekretariat</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Kwartir Daerah Gerakan Pramuka Jawa Barat<br />
                        Jl. Cikutra No. 276A, Kota Bandung, Jawa Barat
                    </p>
                    <p class="text-xs text-slate-400 mt-2">
                        Email: <a href="mailto:humas@kwardajabar.id" class="text-amber-400 hover:underline">humas@kwardajabar.id</a>
                    </p>
                </div>
            </div>
            <div class="border-t border-slate-800 py-4 px-4 text-center text-xs text-slate-500">
                &copy; {{ new Date().getFullYear() }} Bidang Perencanaan dan Pengembangan Gerakan Pramuka Kwarda Jawa Barat
            </div>
        </footer>
    </div>
</template>
