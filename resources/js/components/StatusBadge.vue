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
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'Berjalan':
            return 'bg-sky-50 text-sky-700 border-sky-200';
        case 'Rencana':
            return 'bg-amber-50 text-amber-800 border-amber-200';
        default:
            return 'bg-slate-100 text-slate-700 border-slate-200';
    }
});
</script>

<template>
    <span
        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border"
        :class="badgeClass"
    >
        {{ status }}
    </span>
</template>
