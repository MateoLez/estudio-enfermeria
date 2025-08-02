<template>
    <div class="tab-pane fade" id="pills-eight-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">
            Tratamiento
            <button type="button" @click="addItem()" class="ml-2 btn btn-sm btn-success">
                Agregar +
            </button>
        </h1>
        <div class="row" v-for="(item, index) in form.treatment" :key="index">
            <div class="form-group col-md-8 col-xs-12">
                <label>Medicamento&nbsp;&nbsp;&nbsp;
                    <button type="button" class="btn btn-sm btn-danger" @click="removeItem(index)"
                        v-if="form.treatment.length > 1">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </label>
                <input type="text" v-model="item.medication" placeholder="Ingrese medicamento" class="form-control">
            </div>
            <div class="form-group col-md-4 col-xs-12">
                <label>mg</label>
                <input v-model="item.mg" type="text" class="form-control" placeholder="Ingrese mg">
            </div>
            <div class="form-group col-md-4 col-xs-12">
                <label>Via</label>
                <input v-model="item.via" type="text" class="form-control" placeholder="Ingrese via">
            </div>
            <div class="form-group col-md-4 col-xs-12">
                <label>Horas</label>
                <input v-model="item.hours" type="text" class="form-control" placeholder="Ingrese horas">
            </div>
            <div class="form-group col-md-4 col-xs-12">
                <label>Dias</label>
                <input v-model="item.days" type="text" class="form-control" placeholder="Ingrese dias">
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
            this.form.treatment.push({
                medication: null,
                mg: null,
                via: null,
                hours: null,
                days: null,
            })
        },
        removeItem(index) {
            this.form.treatment.splice(index, 1)
        },
    }
}
</script>