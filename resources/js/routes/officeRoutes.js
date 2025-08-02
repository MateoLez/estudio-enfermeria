import medicalHistoryCreate from "../views/medicalHistory/create/create.vue";
import medicalHistoryData from "../views/medicalHistory/history/history.vue";
import { useUserStore } from "../stores/user"

const administrationRoutes = [
    {
        path: "/historia-clinica/crear",
        name: "mh-create",
        component: medicalHistoryCreate,
        beforeEnter: (to, from, next) => {
            !useUserStore().isAuth ? next("/") : next();
        },
    },
    {
        path: "/historia-clinica/historico",
        name: "mh-history",
        component: medicalHistoryData,
        beforeEnter: (to, from, next) => {
            !useUserStore().isAuth ? next("/") : next();
        },
    },
]

export default administrationRoutes;