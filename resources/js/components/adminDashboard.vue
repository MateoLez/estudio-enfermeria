<template>
    <div class="wrapper" v-bind:class="{ sidebar_minimize: isMinimize }">
        <div class="main-header">
            <div class="logo-header" data-background-color="blue">
                <a target="_blank" class="logo">
                    <img src="/img/logo_logo_negativo.png" class="navbar-brand" style="height: 80%" />
                </a>
                <button ref="btnNavbar" class="navbar-toggler sidenav-toggler ml-auto" type="button"
                    data-toggle="collapse" @click="sidebar(true)">
                    <span class="navbar-toggler-icon">
                        <i class="icon-menu"></i>
                    </span>
                </button>
                <button class="topbar-toggler more" @click="topbar()">
                    <i class="icon-options-vertical"></i>
                </button>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar" @click="minimize()">
                        <i class="icon-menu"></i>
                    </button>
                </div>
            </div>
            <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item dropdown hidden-caret" v-if="userStore.user">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"
                                aria-expanded="false">
                                <div class="avatar-sm">
                                    <img src="/img/profile.jpg" class="avatar-img rounded-circle" />
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <div class="dropdown-user-scroll scrollbar-outer">
                                    <li>
                                        <div class="user-box">
                                            <div class="avatar-lg">
                                                <img src="/img/profile.jpg" alt="image profile"
                                                    class="avatar-img rounded" />
                                            </div>
                                            <div class="u-text">
                                                <h4>{{ userStore.user.name }}</h4>
                                                <p class="text-muted">{{ userStore.user.email }}</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" @click="logout()">Cerrar sesión</a>
                                    </li>
                                </div>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="sidebar">
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <div class="user" v-if="userStore.user">
                        <div class="avatar-sm float-left mr-2">
                            <img src="/img/profile.jpg" class="avatar-img rounded-circle" />
                        </div>
                        <div class="info">
                            <a data-toggle="collapse" aria-expanded="true">
                                <span>
                                    <span>{{ userStore.user.name }}</span>
                                    <span class="user-level">{{ userStore.user.email }}</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <ul class="nav nav-primary">
                        <router-link custom :to="{ name: 'dashboard' }" v-slot="{ href, navigate, isActive }">
                            <li :class="['nav-item', isActive && 'active']">
                                <a :href="href" @click="navigate">
                                    <i class="fa-solid fa-house"></i>
                                    <p>Inicio</p>
                                </a>
                            </li>
                        </router-link>
                        <Office />
                    </ul>
                </div>
            </div>
        </div>

        <div class="main-panel">
            <div class="content">
                <div class="panel-header bg-primary-gradient">
                    <div class="page-inner py-5">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                            <div>
                                <h2 class="text-white pt-5 pb-4 fw-bold">{{ displayName }}</h2>
                                <h5 class="text-white op-7 mb-7">{{ displayDescription }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <slot />
            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <div class="copyright ml-auto">
                        Sistema Estudio Enfermeria - Hecho con
                        <i class="fa fa-heart heart text-danger"></i> {{ year }}
                    </div>
                </div>
            </footer>
        </div>
    </div>
</template>

<script>
import { useUserStore } from "../stores/user";
import Office from "./routes/partials/office.vue";

export default {
    name: "admin-dashboard",
    setup() {
        const userStore = useUserStore();
        return { userStore };
    },
    components: { Office },
    props: {
        displayName: null,
        displayDescription: null,
        showModal: null,
    },
    data() {
        return {
            year: new Date().getFullYear(),
            siderbarId: document.getElementById("sidebar"),
            isMinimize: false,
        };
    },
    methods: {
        async logout() {
            await this.userStore.logout();
        },
        sidebar(bool) {
            if (bool) {
                if (
                    this.siderbarId?.className?.includes("topbar_open") ||
                    this.siderbarId?.className?.includes("nav_open")
                ) {
                    this.siderbarId.className = "nav_open";
                } else {
                    this.siderbarId.className = "wf-inactive";
                }
            } else {
                this.siderbarId.className = "wf-inactive";
            }
        },
        topbar() {
            if (
                this.siderbarId?.className?.includes("nav_open") ||
                this.siderbarId?.className?.includes("wf-inactive")
            ) {
                this.siderbarId.className = "topbar_open";
            } else {
                this.siderbarId.className = "wf-inactive";
            }
        },
        minimize() {
            this.isMinimize = !this.isMinimize;
        },
    },
    created() {
        if (window.innerWidth < 990) {
            setTimeout(() => this.sidebar(false), 80);
        }
    },
};
</script>
