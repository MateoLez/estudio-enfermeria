<template>
    <admin-dashboard :displayName="displayName" :displayDescription="displayDescription">
        <div class="page-inner mt--5">
            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h1>Lista de Historias clínicas</h1>
                        </div>
                        <div class="card-body">
                            <Filter :dataTable="dataTable" :rows="rows" :handleSearch="handleSearch"
                                :getData="getMedicalHistories" />
                            <div class="vl-parent">
                                <loading v-model:active="isLoading" :is-full-page="false" color="#fd6c2d"
                                    :opacity="0.9" />
                                <easy-data-table buttons-pagination :headers="headers" :items="medicalHistories"
                                    alternating header-text-direction="center" border-cell
                                    class="table table-striped table-hover" :search-value="searchValue"
                                    :rows-items="rows" ref="dtable" :rows-per-page="10" hide-footer>
                                    <template #item-patient="mh">
                                        <h6 class="mb-0 text-xs ">{{ mh.patient.name + ' ' + mh.patient.lastname }}
                                        </h6> {{ mh.patient.document }}
                                    </template>
                                    <template #item-actions="mh">
                                        <div class="btn-group table-center">
                                            <a class="btn btn-danger btn-sm px-3"
                                                :href="'medicalHistory/' + mh.id + '/generatePDF'" target="_blank">
                                                <i class="fa-solid fa-file-pdf" /> PDF
                                            </a>
                                        </div>
                                    </template>

                                    <template #empty-message>
                                        <div style="padding: 7em;">
                                            <span style="font-size: 14px;font-weight: 600;color: #575962;">
                                                No se encontraron registros coincidentes
                                            </span>
                                        </div>
                                    </template>
                                </easy-data-table>
                                <Pagination :dataTable="dataTable" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </admin-dashboard>
</template>

<script>
import Filter from '../../../components/FilterVue.vue'
import Pagination from '../../../components/PaginationVue.vue'

export default {
    components: { Filter, Pagination },
    mounted() {
        const dtableRef = this.$refs.dtable;
        this.dataTable = dtableRef
    },
    data() {
        return {
            dataTable: { rowsPerPageActiveOption: 10 },
            rows: [10, 25, 50, 100],
            searchValue: '',
            displayName: 'Historias clínicas',
            displayDescription: '',
            medicalHistories: [],
            isLoading: true,
            headers: [
                { text: "ID", value: "id", width: 5, sortable: true },
                { text: "Paciente", value: "patient", sortable: true },
                { text: "Acciones", value: "actions" },
                { text: "Creación", value: "CreatedFormat", sortable: true },
            ],
        }
    },
    methods: {
        handleSearch(search) {
            this.searchValue = search
        },
        getMedicalHistories() {
            this.isLoading = true
            this.medicalHistories = []
            axios.get("medicalHistory/getMedicalHistories").then(response => {
                this.medicalHistories.push(...response.data.medicalHistories)
                this.isLoading = false
            }).catch(error => (this.errorAlert(error)))
        },
        alertsToast(response) {
            Toast.fire({
                icon: response.data.icon,
                title: response.data.msg
            })
        },
        errorAlert(error) {
            Swal.fire({
                icon: "error",
                title: "Oops!",
                text: error
            })
        },
    },
    created() {
        this.getMedicalHistories()
    }
}
</script>
