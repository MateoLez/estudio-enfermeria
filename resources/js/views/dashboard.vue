<template>
    <admin-dashboard :displayName="displayName" :displayDescription="displayDescription">
        <div class="page-inner mt--5">
            <div class="row pt-0">
                <div class="col-lg-6 col-sm-12">
                    <div class="card text-center">
                        <img class="card-img-top" src="/img/medical1.jpg" height="280">
                        <div class="card-body">
                            <h3 class="card-title mb-2 fw-bold text-primary">Crear H. Clínica</h3>
                            <router-link :to="{ name: 'mh-create' }" class='btn btn-primary'>
                                <i class="fa-solid fa-hand-holding-medical" /> H. Clínica
                            </router-link>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <div class="card text-center">
                        <img class="card-img-top" src="/img/medical2.jpg" height="280">
                        <div class="card-body">
                            <h3 class="card-title mb-2 fw-bold text-primary">H. Clínica</h3>
                            <router-link :to="{ name: 'mh-create' }" class='btn btn-primary'>
                                <i class="fa-solid fa-hand-holding-medical" /> H. Clínica
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </admin-dashboard>
</template>

<script>
import { useUserStore } from "@stores/user"

export default {
    setup() {
        const userStore = useUserStore()
        return { userStore }
    },
    data() {
        return {
            displayName: '¡Bienvenido a Sistema Estudio Enfermeria!',
            displayDescription: ''
        }
    },
}
</script>

<style scoped>
.card-body {
    /* border: #fd6c2d; */
    border-top: 3px solid #00d87b;
}

.page-inner {
    padding-top: 0px !important;
    padding-bottom: 0px !important;
}
</style>

<style>
h6 {
    font-family: inherit;
    font-weight: 600;
    line-height: 1.5;
    margin-bottom: .5rem;
    font-size: 13px !important;
}

.vue3-easy-data-table__header th.sortable .sortType-icon {
    margin-left: 15px !important;
}

.vue3-easy-data-table__main {
    min-height: 0 !important;
}

.table {
    --easy-table-body-row-font-color: #575962;
    --easy-table-body-even-row-font-color: #575962;
    --easy-table-header-font-color: #575962;
    --easy-table-body-row-background-color: #f7f7f7;
    --easy-table-body-even-row-background-color: #fff;
}

.table-center {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
}

.pagination>li>button {
    border-radius: 100px !important;
    margin: 0 2px;
    margin-left: 2px;
    color: #777;
    border-color: #ddd;
}

.pagination>li:first-child>button,
.pagination>li:last-child>button {
    border-radius: 100px !important;
    margin: 0 2px;
    margin-left: 2px;
    color: #777;
    border-color: #ddd;
}

@media screen and (max-width: 992px) {
    .dtable-sm {
        text-align: center !important;
        margin-top: 11px !important;
        margin-bottom: 10px !important;
    }
}

.green>td:first-child {
    background-color: #3ecf76 !important;
    color: #ffffff !important;
    text-align: center !important;
}

.yellow>td:first-child {
    background-color: #FFAD46 !important;
    color: #ffffff !important;
    text-align: center !important;
}

.red>td:first-child {
    background-color: #dc3545 !important;
    color: #ffffff !important;
    text-align: center !important;
}

.card-img-top {
    width: auto;
    object-fit: cover;
}
</style>
