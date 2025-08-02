<template>
    <div class="tab-pane fade" id="pills-seven-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">
            Impresión Diagnóstica
            <button type="button" @click="addItem()" class="ml-2 btn btn-sm btn-success">
                Agregar +
            </button>
        </h1>
        <div class="row" v-for="(value, index) in form.diagnosticPrinting" :key="index">
            <div class="form-group col-md-8 col-xs-12">
                <label>Descripción</label>
                <textarea class="form-control" v-model="value.item" placeholder="Ingrese diagnóstico" rows="2" />
            </div>
            <div class="form-group col-md-4 col-xs-12">
                <label>CIE10&nbsp;&nbsp;&nbsp;
                    <button type="button" class="btn btn-sm btn-danger" @click="removeItem(index)"
                        v-if="form.diagnosticPrinting.length > 1">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </label>
                <input v-model="value.CIE10" type="text" class="form-control" placeholder="Ingrese CIE10" >
            </div>
        </div>
    </div>
</template>

<script>
import { Form as VeeForm, Field, ErrorMessage } from 'vee-validate'
export default {
    props: ['form', 'errors'],
    components: { Field, ErrorMessage },
    methods: {
        addItem() {
            this.form.diagnosticPrinting.push({ item: null, CIE10: null })
        },
        removeItem(index) {
            this.form.diagnosticPrinting.splice(index, 1)
        },
    }
}
</script>