<template>
    <div v-if="!userStore.loggedIn">
        <main class="mt-0 main-content">
            <section>
                <div class="page-header min-vh-100">
                    <div class="container">
                        <div class="row">
                            <div class="mx-auto col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0">
                                <div class="card card-plain">
                                    <div class="pb-0 card-header text-start">
                                        <h4 class="font-weight-bolder">Ingresar</h4>
                                        <p class="mb-0">Bienvenido a Sistema Estudio Enfermeria</p>
                                    </div>
                                    <div class="card-body">
                                        <form @submit.prevent="login">
                                            <div class="mb-3">
                                                <input type="email" class="form-control form-control-lg"
                                                    placeholder="Correo" v-model="form.email" required />
                                            </div>
                                            <div class="mb-3">
                                                <input type="text" class="form-control form-control-lg"
                                                    placeholder="Nombre" v-model="form.name" required />
                                            </div>

                                            <div class="text-center">
                                                <button class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">
                                                    Ingresar
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="top-0 my-auto text-center col-6 d-lg-flex d-none h-100 pe-0 position-absolute end-0 justify-content-center flex-column">
                                <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden"
                                    style="background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=2070&auto=format&fit=crop');
                         background-size: cover;">
                                    <span class="mask bg-gradient-success opacity-6"></span>
                                    <h4 class="mt-5 text-white font-weight-bolder position-relative">
                                        Sistema Estudio Enfermeria
                                    </h4>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

<script>
import { useUserStore } from "@stores/user";
import { useRouter } from "vue-router";

export default {
    setup() {
        const userStore = useUserStore();
        const router = useRouter();

        return {
            userStore,
            router
        };
    },
    data() {
        return {
            form: {
                email: '',
                name: ''
            }
        };
    },
    methods: {
        login() {
            if (!this.form.email || !this.form.name) {
                alert("Por favor ingrese nombre y correo.");
                return;
            }
            this.userStore.signIn(this.form.email, this.form.name);
            this.router.push("/inicio");
        }
    }
};
</script>

<style scoped>
@import '../assets/css/login.css';
.card-header {
    background-color: transparent !important;
    border-bottom: none !important;
}

.card-footer {
    border-top: none !important;
}

.bg-gradient-success {
    background-image: linear-gradient(310deg, #000000 0%, #0d0c35 100%);
}
</style>
