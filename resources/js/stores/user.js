import { defineStore } from "pinia";
import { useRouter } from "vue-router";
import route from "../router";

export const useUserStore = defineStore("user", {
    state: () => ({
        authUser: null, // { email, name }
        loggedIn: false,
    }),
    persist: true, // <-- importante para guardar localmente
    getters: {
        user: (state) => state.authUser,
        isAuth: (state) => state.loggedIn,
    },
    actions: {
        signIn(email, name) {
            this.authUser = { email, name };
            this.loggedIn = true;
            route.push("/inicio");
        },
        logout() {
            this.authUser = null;
            this.loggedIn = false;
            route.push("/login");
        },
    },
});
