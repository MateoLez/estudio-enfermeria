<template>
    <div class="row">
        <div class="my-1 col-sm-12 col-lg-6 px-3 dtable-sm">
            Mostrando {{ serverOptions.rowsPerPage * (serverOptions.page - 1) + 1 }} ~
            {{ Math.min(serverOptions.rowsPerPage * serverOptions.page, serverItemsLength) }}
            de
            {{ serverItemsLength }} entradas
        </div>
        <div class="my-1 col-sm-12 col-lg-6 px-3">
            <ul class="pagination justify-content-end">
                <!-- Anterior -->
                <li class="page-item">
                    <button class="page-link" @click="prevPage" :disabled="serverOptions.page === 1">
                        Anterior
                    </button>
                </li>
                <!-- Inicial -->
                <li class="page-item" v-if="serverOptions.lastPage >= 2 && serverOptions.page != 1">
                    <button class="page-link" @click="goToPage(1)">1</button>
                </li>
                <li class="page-item" v-if="serverOptions.page > 3">
                    <span class="page-link">...</span>
                </li>

                <li class="page-item" @click="goToPage(serverOptions.page - 1)" v-if="serverOptions.page > 2">
                    <button class="page-link">{{ serverOptions.page - 1 }}</button>
                </li>

                <li class="page-item active">
                    <button class="page-link">{{ serverOptions.page }}</button>
                </li>

                <li class="page-item" @click="goToPage(serverOptions.page + 1)"
                    v-if="serverOptions.page < serverOptions.lastPage - 1">
                    <button class="page-link">{{ serverOptions.page + 1 }}</button>
                </li>

                <li class="page-item" v-if="serverOptions.page < serverOptions.lastPage - 2">
                    <span class="page-link">...</span>
                </li>
                <li class="page-item" v-if="serverOptions.page < serverOptions.lastPage">
                    <button class="page-link" @click="goToPage(serverOptions.lastPage)">
                        {{ serverOptions.lastPage }}
                    </button>
                </li>
                <!-- Siguiente -->
                <li class="page-item">
                    <button class="page-link" @click="nextPage"
                        :disabled="serverOptions.page === serverOptions.lastPage">Siguiente
                    </button>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
export default {
    props: ['serverOptions', 'serverItemsLength', 'getData'],
    methods: {
        prevPage() {
            if (this.serverOptions.page > 1) {
                this.serverOptions.page -= 1;
                this.getData()
            }
        },
        nextPage() {
            if (this.serverOptions.page < this.serverOptions.lastPage) {
                this.serverOptions.page += 1;
                this.getData()
            }
        },
        goToPage(page) {
            this.serverOptions.page = page;
            this.getData()
        },
    }
}
</script>
