<template>
    <div class="tab-pane fade" id="pills-six-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">Examen Físico</h1>
        <div class="row text-center">
            <div class="form-group col-md-6 col-sm-12"> <label>Piel y mucosas <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.skinAndMucousMembranes" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.skinAndMucousMembranes" type="radio" value="Mas">
                        Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.skinAndMucousMembranes" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Tejido Subcutáneo <span
                        class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.subcutaneousTissue" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.subcutaneousTissue" type="radio" value="Mas">
                        Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.subcutaneousTissue" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Cabeza <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.head" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.head" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.head" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Ojos <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.eyes" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.eyes" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.eyes" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Cuello <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.neck" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.neck" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.neck" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>O.T.R.L. <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.OTRL" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.OTRL" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.OTRL" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Respiratorio <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.respiratory" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.respiratory" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.respiratory" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Cardiovascular <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.cardiovascular" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.cardiovascular" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.cardiovascular" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>

            <div class="form-group col-md-6 col-sm-12"> <label>Gastrointestinal <span
                        class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.gastrointestinal" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.gastrointestinal" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.gastrointestinal" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Abdomen <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.abdomen" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.abdomen" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.abdomen" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Genitourinario <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.genitourinary" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.genitourinary" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.genitourinary" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Senos <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.breasts" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.breasts" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.breasts" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Vascular Periférico <span
                        class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.vascularPeripheral" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.vascularPeripheral" type="radio" value="Mas">
                        Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.vascularPeripheral" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Endocrino <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.endocrine" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.endocrine" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.endocrine" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Inmunológico <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.immunological" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.immunological" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.immunological" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Osteomioarticular <span
                        class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.osteomyoarticular" type="radio" value="Menos">
                        Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.osteomyoarticular" type="radio" value="Mas">
                        Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.osteomyoarticular" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Neurológico <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.neurological" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.neurological" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.neurological" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
            <div class="form-group col-md-6 col-sm-12"> <label>Otros <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.others" type="radio" value="Menos"> Menos
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.others" type="radio" value="Mas"> Mas
                    </label>
                    <label class="mx-4">
                        <input v-model="form.physicalExamination.others" type="radio" value="NE"> NE
                    </label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-12">
                <label>Descripción <span class="text-danger">*</span></label>
                <Field name="description" v-slot="{ field }">
                    <textarea name="description" rows="4" class="form-control" placeholder="Ingrese description"
                        v-bind="field" v-model="form.physicalExamination.description"
                        :class="{ 'is-invalid': errors.description }" />
                </Field>
                <ErrorMessage class="error mt-0" name="description" />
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