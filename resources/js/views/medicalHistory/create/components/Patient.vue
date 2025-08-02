<template>
    <div class="tab-pane fade show active" id="pills-one-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">Paciente</h1>
        <div class="row">
            <div class="form-group col-md-6 col-sm-12">
                <label>Nombre(s) <span class="text-danger">*</span></label>
                <Field name="name" v-model="form.patient.name" type="text" class="form-control"
                    placeholder="Ingrese nombres" :class="{ 'is-invalid': errors.name }" />
                <div class="invalid-feedback">{{ errors.name }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Apellido(s) <span class="text-danger">*</span></label>
                <Field name="lastname" v-model="form.patient.lastname" type="text" class="form-control"
                    placeholder="Ingrese apellidos" :class="{ 'is-invalid': errors.lastname }" />
                <div class="invalid-feedback">{{ errors.lastname }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Edad <span class="text-danger">*</span></label>
                <Field name="age" v-model="form.patient.age" type="text" class="form-control" placeholder="Ingrese edad"
                    :class="{ 'is-invalid': errors.age }" />
                <div class="invalid-feedback">{{ errors.age }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Sexo <span class="text-danger">*</span></label>
                <Field name="sex" v-model="form.patient.sex" as="select" class="form-control"
                    :class="{ 'is-invalid': errors.sex }">
                    <option value="" selected disabled>Seleccione sexo</option>
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                </Field>
                <div class="invalid-feedback">{{ errors.sex }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>T. documento <span class="text-danger">*</span></label>
                <Field name="typeDocument" v-model="form.patient.typeDocument" as="select" class="form-control"
                    :class="{ 'is-invalid': errors.typeDocument }">
                    <option value="" selected disabled>Seleccione tipo de documentoxo</option>
                    <option value="Cédula de Ciudadanía">Cédula de Ciudadanía</option>
                    <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                    <option value="Registro Civil">Registro Civil</option>
                    <option value="Cédula de Extranjería">Cédula de Extranjería</option>
                    <option value="Permiso Especial de Permanencia">Permiso Especial de Permanencia</option>
                </Field>
                <div class="invalid-feedback">{{ errors.typeDocument }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Documento <span class="text-danger">*</span></label>
                <Field name="document" v-model="form.patient.document" type="text" class="form-control"
                    placeholder="Ingrese documento" :class="{ 'is-invalid': errors.document }" />
                <div class="invalid-feedback">{{ errors.document }}</div>
            </div>
            <div class="form-group col-12">
                <label>Dirección</label>
                <Field name="address" v-model="form.patient.address" type="text" class="form-control"
                    placeholder="Ingrese dirección" />
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Estado civil</label>
                <Field name="maritalStatus" v-model="form.patient.maritalStatus" as="select" class="form-control">
                    <option value="" selected disabled>Seleccione estado civil</option>
                    <option value="Soltero/a">Soltero/a</option>
                    <option value="Casado/a">Casado/a</option>
                    <option value="Unión libre">Unión libre</option>
                    <option value="Separado/a">Separado/a</option>
                    <option value="Divorciado/a">Divorciado/a</option>
                    <option value="Separado/a">Viudo/a</option>
                </Field>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Celular</label>
                <Field name="phone" v-model="form.patient.phone" type="text" class="form-control"
                    placeholder="Ingrese celular" :class="{ 'is-invalid': errors.phone }" />
                <div class="invalid-feedback">{{ errors.phone }}</div>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Escolaridad</label>
                <Field name="schooling" v-model="form.patient.schooling" as="select" class="form-control">
                    <option value="" selected disabled>Seleccione escolaridad</option>
                    <option value="Educación básica primaria">Educación básica primaria</option>
                    <option value="Educación básica secundaria">Educación básica secundaria</option>
                    <option value="Educación media">Educación media</option>
                    <option value="Técnica profesional">Técnica profesional</option>
                    <option value="Educación tecnológica">Educación tecnológica</option>
                    <option value="Educación universitaria">Educación universitaria</option>
                </Field>
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Ocupación</label>
                <Field name="occupation" v-model="form.patient.occupation" type="text" class="form-control"
                    placeholder="Ingrese ocupación" />
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>F. Nacimiento <span class="text-danger">*</span></label>
                <Field name="dateBirth" v-slot="{ field }">
                    <Datepicker v-model="form.patient.dateBirth" locale="es" :enable-time-picker="false" auto-apply
                        class="form-control" model-type="yyyy-MM-dd" placeholder="Seleccione fecha de nacimiento"
                        v-bind="field" :day-names="['L', 'M', 'M', 'J', 'V', 'S', 'D']"
                        :class="{ 'is-invalid': errors.dateBirth }" />
                </Field>
                <ErrorMessage class="error mt-0" name="dateBirth" />
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Grupo sanguíneo <span class="text-danger">*</span></label>
                <Field name="bloodGroup" v-model="form.patient.bloodGroup" as="select" class="form-control"
                    :class="{ 'is-invalid': errors.bloodGroup }">
                    <option value="" selected disabled>Seleccione grupo sanguíneo</option>
                    <option value="O-">O-</option>
                    <option value="O+">O+</option>
                    <option value="A-">A-</option>
                    <option value="A+">A+</option>
                    <option value="B-">B-</option>
                    <option value="B+">B+</option>
                    <option value="B+">B+</option>
                    <option value="AB-">AB-</option>
                    <option value="AB+">AB+</option>
                </Field>
                <div class="invalid-feedback">{{ errors.bloodGroup }}</div>
            </div>
        </div>
        <h1 class="fw-extrabold text-center">Acompañante</h1>
        <div class="row">
            <div class="form-group col-12">
                <label>Nombre completo</label>
                <Field name="companionName" v-model="form.patient.companionName" type="text" class="form-control"
                    placeholder="Ingrese nombres" />
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Relación</label>
                <Field name="companionRelationship" v-model="form.patient.companionRelationship" type="text"
                    class="form-control" placeholder="Ingrese relación" />
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>T. documento</label>
                <Field name="companionTypeDocument" v-model="form.patient.companionTypeDocument" as="select"
                    class="form-control">
                    <option value="" selected disabled>Seleccione tipo de documentoxo</option>
                    <option value="Cédula de Ciudadanía">Cédula de Ciudadanía</option>
                    <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                    <option value="Registro Civil">Registro Civil</option>
                    <option value="Cédula de Extranjería">Cédula de Extranjería</option>
                    <option value="Permiso Especial de Permanencia">Permiso Especial de Permanencia</option>
                </Field>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Documento</label>
                <Field name="companionDocument" v-model="form.patient.companionDocument" type="text"
                    class="form-control" placeholder="Ingrese documento" />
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