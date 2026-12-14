import { defineStore } from 'pinia';
import { ref } from 'vue';
import portalApi from '@/lib/api';

export const usePortalStore = defineStore('portal', () => {
    const summary = ref(null);
    const source = ref('fallback');
    const loadingSummary = ref(false);

    async function fetchSummary() {
        if (summary.value) {
            return;
        }
        loadingSummary.value = true;
        try {
            const { data } = await portalApi.get('/summary');
            summary.value = data.data;
            source.value = data.source || 'fallback';
        } finally {
            loadingSummary.value = false;
        }
    }

    return {
        summary,
        source,
        loadingSummary,
        fetchSummary,
    };
});
