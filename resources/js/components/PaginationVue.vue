<template>
    <div class="row">
        <div class="my-1 col-sm-12 col-lg-6 px-3 dtable-sm">
            Mostrando {{ dataTable.currentPageFirstIndex }} ~
            {{ dataTable.currentPageLastIndex }} de
            {{ dataTable.clientItemsLength }} entradas
        </div>
        <div class="my-1 col-sm-12 col-lg-6 px-3">
            <ul class="pagination justify-content-end">
                <li class="page-item">
                    <button class="page-link" @click="dataTable.prevPage"
                        :disabled="dataTable.isFirstPage">Anterior</button>
                </li>
                <li class="page-item" v-if="!dataTable.isFirstPage">
                    <button class="page-link">{{ dataTable.currentPaginationNumber - 1
                    }}</button>
                </li>
                <li class="page-item active">
                    <button class="page-link">{{ dataTable.currentPaginationNumber
                    }}</button>
                </li>
                <li class="page-item" v-if="!dataTable.isLastPage">
                    <button class="page-link">{{ dataTable.currentPaginationNumber + 1
                    }}</button>
                </li>
                <li class="page-item">
                    <button class="page-link" @click="dataTable.nextPage"
                        :disabled="dataTable.isLastPage">Siguiente</button>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
export default {
    props: ['dataTable']
}
</script>
