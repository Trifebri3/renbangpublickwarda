<script setup>
import { onMounted } from 'vue';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();

onMounted(() => {
    portal.fetchSummary();
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#FAF8F4] text-[#241A12]">
        <div class="h-1 bg-gradient-to-r from-[#2D1E12] via-[#C58B2B] to-[#2D1E12]"></div>

        <header class="sticky top-0 z-40 bg-[#FAF8F4]/95 backdrop-blur-md border-b border-[#E8E0D5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 sm:h-[68px] flex items-center justify-between gap-4">
                <RouterLink to="/" class="flex items-center gap-3 shrink-0">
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
                            RENBANG • Perencanaan &amp; Pengembangan
                        </span>
                    </div>
                </RouterLink>

                <div class="hidden sm:inline-flex items-center gap-2 rounded-full bg-[#F4EFE8] border border-[#E2D8CA] px-3.5 py-1.5 text-xs font-semibold text-[#5C3D24]">
                    <span class="w-2 h-2 rounded-full bg-[#1B5E46]"></span>
                    <span>Peta Sebaran Wilayah Jawa Barat</span>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="bg-[#23170E] text-[#D8CFC4] mt-14 border-t border-[#3B291B]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div class="flex items-center gap-3">
                    <img
                        src="/logo.png"
                        alt="Logo Kwarda Jawa Barat"
                        class="h-9 w-9 object-contain"
                    />
                    <div>
                        <span class="font-bold text-white block text-sm">Kwartir Daerah Gerakan Pramuka Jawa Barat</span>
                        <span class="text-xs text-[#B8ABA0] block">Jl. Cikutra No. 276A, Kota Bandung, Jawa Barat</span>
                    </div>
                </div>
                <p class="text-xs text-[#9C8E80]">
                    &copy; {{ new Date().getFullYear() }} Bidang Perencanaan dan Pengembangan Gerakan Pramuka Kwarda Jawa Barat
                </p>
            </div>
        </footer>
    </div>
</template>
