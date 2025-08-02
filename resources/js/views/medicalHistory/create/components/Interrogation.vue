<template>
    <div class="tab-pane fade" id="pills-four-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">Interrogatorio</h1>
        <div class="row">
            <div class="form-group col-md-6 col-sm-12">
                <label>Motivo de consulta <span class="text-danger">*</span></label>
                <Field name="reasonConsultation" v-slot="{ field }">
                    <textarea name="reasonConsultation" rows="7" class="form-control" placeholder="Motivo de consulta"
                        v-bind="field" v-model="form.interrogation.reasonConsultation"
                        :class="{ 'is-invalid': errors.reasonConsultation }" />
                </Field>
                <ErrorMessage class="error mt-0" name="reasonConsultation" />
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Historia de la enfermadad actual <span class="text-danger">*</span></label>
                <Field name="historyCurrentDisease" v-slot="{ field }">
                    <textarea name="hereditary" rows="7" class="form-control"
                        placeholder="Ingrese historia de la enfermadad actual" v-bind="field"
                        v-model="form.interrogation.historyCurrentDisease"
                        :class="{ 'is-invalid': errors.historyCurrentDisease }" />
                </Field>
                <ErrorMessage class="error mt-0" name="historyCurrentDisease" />
            </div>
        </div>
        <h1 class="fw-extrabold text-center">Revisión</h1>
        <div class="row">
            <div class="form-group col-6" v-for="(detail, index) in form.interrogation.details">
                <label>{{ detail.reviewSystems }}</label>
                <div class="text-center">
                    <label>Sistema</label>
                    <label class="mx-4">
                        <input v-model="detail.normal" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="detail.normal" type="radio" value="0"> No
                    </label>
                </div>
                <textarea name="hereditary" rows="4" class="form-control" placeholder="Ingrese Patológico"
                    v-model="detail.pathological" />
            </div>
        </div>
    </div>
</template>

<script>
import { Form as VeeForm, Field, ErrorMessage } from 'vee-validate'
export default {
    props: ['form', 'errors'],
    components: { Field, ErrorMessage }
}
</script>