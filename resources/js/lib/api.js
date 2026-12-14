import axios from 'axios';

const portalApi = axios.create({
    baseURL: '/portal-api',
    headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

export default portalApi;
