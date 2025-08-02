<template>
    <li class="nav-section">
        <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h" /></span>
        <h4 class="text-section">Sistema Estudio Enfermeria</h4>
    </li>
    <router-link custom :to="{ name: 'mh-create' }" v-slot="{ href, route, navigate, isActive }">
        <li :class="['nav-item', isActive && 'active']">
            <a :href="href" @click="navigate">
                <i class="fa-solid fa-hand-holding-medical" />
                <p>Crear H. Clínica</p>
            </a>
        </li>
    </router-link>
    <router-link custom :to="{ name: 'mh-history' }" v-slot="{ href, route, navigate, isActive }">
        <li :class="['nav-item', isActive && 'active']">
            <a :href="href" @click="navigate">
                <i class="fa-solid fa-file-medical" />
                <p>H. Clínicas</p>
            </a>
        </li>
    </router-link>
</template>

<script>
export default {}
</script>
