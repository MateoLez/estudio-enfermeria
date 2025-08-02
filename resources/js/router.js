import { createRouter, createWebHashHistory } from "vue-router"
import error404 from "./views/error404.vue"
import { useUserStore } from "./stores/user"
import loading from "./views/loading.vue";
import dashboard from "./views/dashboard.vue";
import login from "./views/login.vue";
import officeRoutes from "./routes/officeRoutes"

const routes = [
    {
        path: "/",
        name: "loading",
        component: loading,
    },
    {
        path: "/inicio",
        name: "dashboard",
        component: dashboard,
        beforeEnter: (to, from, next) => {
            !useUserStore().isAuth ? next("/") : next();
        },
    },
    {
        path: "/login",
        name: "login",
        component: login,
        beforeEnter: (to, from, next) => {
            useUserStore().isAuth ? next("/") : next();
            // next("/")
        },
    },
    ...officeRoutes,
    {
        path: "/error-404",
        name: "error404",
        component: error404,
        beforeEnter: (to, from, next) => {
            !useUserStore().isAuth ? next("/") : next();
        },
    },
    { path: "/:pathMatch(.*)*", redirect: "/error-404" },
];

//Exportar Rutas
const router = createRouter({
    history: createWebHashHistory(),
    routes,
    linkActiveClass: "active",
});

export default router;
