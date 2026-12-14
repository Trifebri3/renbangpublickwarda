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
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="h-16 flex items-center justify-between gap-4">
                    <RouterLink to="/" class="flex items-center gap-3 shrink-0">
                        <img
                            src="/logo.png"
                            alt="Logo Kwarda Jawa Barat"
                            class="h-10 w-10 object-contain"
                        />
                        <div>
                            <span class="font-bold text-slate-900 block leading-tight text-sm sm:text-base">
                                Kwarda Jabar
                            </span>
                            <span class="text-[11px] font-medium text-amber-700 block leading-tight">
                                REN BANG Public Portal
                            </span>
                        </div>
                    </RouterLink>

                    <nav class="hidden xl:flex items-center gap-1">
                        <RouterLink
                            v-for="item in navItems"
                            :key="item.to"
                            :to="item.to"
                            class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition"
                            active-class="bg-amber-50 text-amber-800 font-semibold"
                        >
                            {{ item.label }}
                        </RouterLink>
                    </nav>

                    <button
                        type="button"
                        @click="mobileOpen = !mobileOpen"
                        class="xl:hidden rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        {{ mobileOpen ? 'Tutup' : 'Menu' }}
                    </button>
                </div>

                <nav v-if="mobileOpen" class="xl:hidden pb-4 pt-2 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                    <RouterLink
                        v-for="item in navItems"
                        :key="item.to"
                        :to="item.to"
                        @click="mobileOpen = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100"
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

        <footer class="bg-slate-900 text-slate-300 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <img
                            src="/logo.png"
                            alt="Logo Kwarda Jawa Barat"
                            class="h-9 w-9 object-contain"
                        />
                        <span class="font-semibold text-white">REN BANG Public Portal</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Connecting Programs, Mapping Impact, Empowering Communities. Portal transparansi spasial Kwartir Daerah Gerakan Pramuka Jawa Barat.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white mb-3">Navigasi Portal</h3>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <RouterLink v-for="item in navItems" :key="item.to" :to="item.to" class="text-slate-400 hover:text-white transition">
                            {{ item.label }}
                        </RouterLink>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white mb-3">Integrasi Public Data Layer</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Portal publik ini tidak menggunakan database lokal. Seluruh data publik ditarik melalui API terkurasi dari <span class="text-amber-400 font-medium">renbang.kwardajabar.id</span>.
                    </p>
                    <p class="text-xs text-slate-500 mt-3">
                        Sumber aktif: <span class="text-slate-300 font-mono">{{ portal.source === 'renbang_api' ? 'Live REN BANG API' : 'Public Data Cache / Preview' }}</span>
                    </p>
                </div>
            </div>
            <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
                &copy; {{ new Date().getFullYear() }} Kwartir Daerah Gerakan Pramuka Jawa Barat
            </div>
        </footer>
    </div>
</template>
