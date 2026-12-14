<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const badgeClass = computed(() => {
    switch (props.status) {
        case 'Selesai':
            return 'bg-[#EAF4EF] text-[#1B5E46] border-[#C5E0D3]';
        case 'Berjalan':
            return 'bg-[#FBF3E4] text-[#9A6512] border-[#EBD6AE]';
        case 'Rencana':
            return 'bg-[#F4EFE8] text-[#5C3D24] border-[#DDD2C3]';
        default:
            return 'bg-[#F4EFE8] text-[#5C3D24] border-[#DDD2C3]';
    }
});
</script>

<template>
    <span
        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border"
        :class="badgeClass"
    >
        {{ status }}
    </span>
</template>
