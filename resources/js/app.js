import './bootstrap';
import '../sass/app.scss';
import '../css/intranet.css';

//VUE.JS
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import adminDashboard from "./components/adminDashboard.vue";
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate'; // <-- aquí

//Loading
import Loading from 'vue-loading-overlay'
import 'vue-loading-overlay/dist/css/index.css'

//DATA PICKER
import Datepicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'

//VUE ROUTER
import router from "./router.js";

//vue3-easy-data-table
import Vue3EasyDataTable from 'vue3-easy-data-table';
import 'vue3-easy-data-table/dist/style.css';

import CKEditor from '@ckeditor/ckeditor5-vue';

const app = createApp({});

app.component('Datepicker', Datepicker)
app.component('admin-dashboard', adminDashboard);

//vue3-easy-data-table
app.component('EasyDataTable', Vue3EasyDataTable);

//Select 2
import vSelect from 'vue-select'
app.component('v-select', vSelect)

app.component('loading', Loading)
app.use(CKEditor)
app.use(router)

const pinia = createPinia()
pinia.use(piniaPluginPersistedstate)
app.use(pinia)
app.mount('#app')
