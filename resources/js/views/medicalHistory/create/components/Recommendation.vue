<template>
    <div class="tab-pane fade" id="pills-nine-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">
            Recomendaciones
            <button type="button" @click="addItem()" class="ml-2 btn btn-sm btn-success">
                Agregar +
            </button>
        </h1>
        <div class="row" v-for="(item, index) in form.recommendation" :key="index">
            <div class="form-group col-12">
                <label>Recomendación&nbsp;&nbsp;&nbsp;
                    <button type="button" class="btn btn-sm btn-danger" @click="removeItem(index)"
                        v-if="form.recommendation.length > 1">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </label>
                <input class="form-control" type="text" v-model="item.description" placeholder="Ingrese recomendación" >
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
            this.form.recommendation.push({ description: null})
        },
        removeItem(index) {
            this.form.recommendation.splice(index, 1)
        },
    }
}
</script>