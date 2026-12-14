import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '@/views/HomeView.vue';
import MapView from '@/views/MapView.vue';
import AgendaView from '@/views/AgendaView.vue';
import ArticlesView from '@/views/ArticlesView.vue';
import ArticleDetailView from '@/views/ArticleDetailView.vue';
import ProgramsView from '@/views/ProgramsView.vue';
import ImpactsView from '@/views/ImpactsView.vue';
import ProfileView from '@/views/ProfileView.vue';
import GalleryView from '@/views/GalleryView.vue';

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/peta-program', name: 'map', component: MapView },
    { path: '/agenda', name: 'agenda', component: AgendaView },
    { path: '/berita', name: 'articles', component: ArticlesView },
    { path: '/berita/:slug', name: 'article-detail', component: ArticleDetailView },
    { path: '/program', name: 'programs', component: ProgramsView },
    { path: '/capaian', name: 'impacts', component: ImpactsView },
    { path: '/profil', name: 'profile', component: ProfileView },
    { path: '/galeri', name: 'gallery', component: GalleryView },
    { path: '/:pathMatch(.*)*', redirect: '/' },
];

export default createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});
