<template>
    <div class="tab-pane fade" id="pills-five-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">Datos Biométricos</h1>
        <div class="row">
            <div class="form-group col-md-6 col-sm-12">
                <label>Peso <span class="text-danger">*</span></label>
                <Field name="weight" v-model="form.biometric.weight" type="text" class="form-control"
                    placeholder="Ingrese peso" :class="{ 'is-invalid': errors.weight }" />
                <div class="invalid-feedback">{{ errors.weight }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Talla <span class="text-danger">*</span></label>
                <Field name="height" v-model="form.biometric.height" type="text" class="form-control"
                    placeholder="Ingrese talla" :class="{ 'is-invalid': errors.height }" />
                <div class="invalid-feedback">{{ errors.height }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Hipertensión arterial  <span class="text-danger">*</span></label>
                <Field name="arterialHypertension" v-model="form.biometric.arterialHypertension" type="text" class="form-control"
                    placeholder="Ingrese hipertensión arterial " :class="{ 'is-invalid': errors.arterialHypertension }" />
                <div class="invalid-feedback">{{ errors.arterialHypertension }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Temperatura <span class="text-danger">*</span></label>
                <Field name="temperature" v-model="form.biometric.temperature" type="text" class="form-control"
                    placeholder="Ingrese temperatura" :class="{ 'is-invalid': errors.temperature }" />
                <div class="invalid-feedback">{{ errors.temperature }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Ritmo cardíaco <span class="text-danger">*</span></label>
                <Field name="heartRate" v-model="form.biometric.heartRate" type="text" class="form-control"
                    placeholder="Ingrese ritmo cardíaco" :class="{ 'is-invalid': errors.heartRate }" />
                <div class="invalid-feedback">{{ errors.heartRate }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Factor reumatoide <span class="text-danger">*</span></label>
                <Field name="rheumatoidFactor" v-model="form.biometric.rheumatoidFactor" type="text" class="form-control"
                    placeholder="Ingrese factor reumatoide" :class="{ 'is-invalid': errors.rheumatoidFactor }" />
                <div class="invalid-feedback">{{ errors.rheumatoidFactor }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Saturación arterial de oxígeno <span class="text-danger">*</span></label>
                <Field name="arterialOxygenSaturation" v-model="form.biometric.arterialOxygenSaturation" type="text" class="form-control"
                    placeholder="Ingrese saturación arterial de oxígeno" :class="{ 'is-invalid': errors.arterialOxygenSaturation }" />
                <div class="invalid-feedback">{{ errors.arterialOxygenSaturation }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Glasgow <span class="text-danger">*</span></label>
                <Field name="glasgow" v-model="form.biometric.glasgow" type="text" class="form-control"
                    placeholder="Ingrese glasgow" :class="{ 'is-invalid': errors.glasgow }" />
                <div class="invalid-feedback">{{ errors.glasgow }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Agudeza visual <span class="text-danger">*</span></label>
                <Field name="visualAcuity" v-model="form.biometric.visualAcuity" type="text" class="form-control"
                    placeholder="Ingrese agudeza visual" :class="{ 'is-invalid': errors.visualAcuity }" />
                <div class="invalid-feedback">{{ errors.visualAcuity }}</div>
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