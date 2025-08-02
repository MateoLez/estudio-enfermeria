<template>
    <div class="tab-pane fade" id="pills-two-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">Antecedentes patológicos familiares</h1>
        <div class="row">
            <div class="form-group col-md-6 col-sm-12">
                <label>Hereditarios <span class="text-danger">*</span></label>
                <Field name="hereditary" v-slot="{ field }">
                    <textarea name="hereditary" rows="10" class="form-control" placeholder="Ingrese ... Hereditarios"
                        v-bind="field" v-model="form.familyPathologicalHistory.hereditary"
                        :class="{ 'is-invalid': errors.hereditary }" />
                </Field>
                <ErrorMessage class="error mt-0" name="hereditary" />
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>No hereditarios <span class="text-danger">*</span></label>
                <Field name="nonHereditary" v-slot="{ field }">
                    <textarea name="hereditary" rows="10" class="form-control" placeholder="Ingrese ... No hereditarios"
                        v-bind="field" v-model="form.familyPathologicalHistory.nonHereditary"
                        :class="{ 'is-invalid': errors.nonHereditary }" />
                </Field>
                <ErrorMessage class="error mt-0" name="nonHereditary" />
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