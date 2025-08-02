<template>
    <div class="row">
        <div class="form-group dtable-sm col-sm-12 col-lg-6 px-3">
            <label>
                Mostrar
                <select v-model="dataTable.rowsPerPageActiveOption" :rows-per-page="10" class="form-control"
                    style="display: inline-block; width: auto;">
                    <option v-for="row in rows">{{ row }}</option>
                </select>
                Entradas
            </label>
        </div>
        <div class="form-group col-sm-12 col-lg-6 px-3">
            <div class="input-group mb-3">
                <input v-model="search"  type="text" class="form-control" placeholder="Buscar..." @input="handleSearch(search)" />
                <div class="input-group-append">
                    <button class="btn input-group-text px-3" @click="getData()">
                        <i class="fa-solid fa-arrows-rotate" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: ['dataTable', 'rows', 'getData', 'handleSearch'],
    data() {
        return {
            search: ''
        }
    },
}
</script>
