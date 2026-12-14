<script setup>
import PortalLayout from '@/layouts/PortalLayout.vue';
import ProgramMapCanvas from '@/components/ProgramMapCanvas.vue';
</script>

<template>
    <PortalLayout>
        <section class="border-b border-[#E8E0D5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 sm:py-9">
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A6512]">
                    Gerakan Pramuka Jawa Barat
                </p>
                <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-[#2D1E12] mt-1.5 leading-tight">
                    Peta Perencanaan &amp; Pengembangan Kwarda Jawa Barat
                </h1>
                <p class="text-sm text-[#6B5B4D] mt-2 max-w-2xl leading-relaxed">
                    Pemetaan wilayah kerja Bidang Perencanaan dan Pengembangan Kwartir Daerah Gerakan Pramuka Jawa Barat di 27 Kabupaten dan Kota.
                </p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
            <ProgramMapCanvas
                :locations="[]"
                height-class="h-[420px] sm:h-[540px] lg:h-[620px]"
            />
        </section>
    </PortalLayout>
</template>
