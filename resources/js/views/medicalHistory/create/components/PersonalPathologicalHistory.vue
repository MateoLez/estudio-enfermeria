<template>
    <div class="tab-pane fade" id="pills-three-icon" role="tabpanel">
        <h1 class="fw-extrabold text-center">Antecedentes patológicos personales</h1>
        <div class="row text-center">
            <div class="form-group col-md-4 col-sm-12">
                <label>Cardiopatías <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.cardiopathies" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.cardiopathies" type="radio" value=0 > No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Hipertensión <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.hypertension" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.hypertension" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Diabetes Mellitus <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.diabetesMellitus" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.diabetesMellitus" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Cáncer <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.cancer" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.cancer" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Pulmonares <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.pulmonary" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.pulmonary" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Cerebrovasculares <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.cerebrovascular" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.cerebrovascular" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Convulsiones <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.seizures" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.seizures" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Psiquiátricos <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.psychiatric" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.psychiatric" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Otros <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.other" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.other" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Quirúrgicos <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.surgical" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.surgical" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Traumas <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.trauma" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.trauma" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Accidentes <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.accidents" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.accidents" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Transfusiones <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.transfusions" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.transfusions" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Venéreas <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.venereal" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.venereal" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Infecciosas <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.infectious" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.infectious" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Hospitalizaciones <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.hospitalizations" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.hospitalizations" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Drogas <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.drugs" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.drugs" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Alergias <span class="text-danger">*</span></label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.allergies" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.allergies" type="radio" value="0"> No
                    </label>
                </div>
            </div>
        </div>
        <div class="row" v-if="form.patient.sex == 'F'">
            <div class="form-group col-md-4 col-sm-12">
                <label>Menarquia (edad)</label>
                <input v-model="form.PersonalPathologicalHistory.ageMenarche" type="number" class="form-control"
                    placeholder="Ingrese edad">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>1ª Relación sexual (edad)</label>
                <input v-model="form.PersonalPathologicalHistory.ageFirstSexualIntercourse" type="number"
                    class="form-control" placeholder="Ingrese edad">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Ultima Menstruación</label>
                <Datepicker v-model="form.PersonalPathologicalHistory.lastMenstruation" locale="es"
                    :enable-time-picker="false" auto-apply class="form-control" model-type="yyyy-MM-dd"
                    placeholder="Seleccione fecha" :day-names="['L', 'M', 'M', 'J', 'V', 'S', 'D']" />
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Ciclo Menstrual</label>
                <input v-model="form.PersonalPathologicalHistory.menstrualCycle" type="number" class="form-control"
                    placeholder="Ingrese dia">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Embarazos</label>
                <input v-model="form.PersonalPathologicalHistory.pregnancies" type="number" class="form-control"
                    placeholder="Ingrese Embarazos">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Partos</label>
                <input v-model="form.PersonalPathologicalHistory.births" type="number" class="form-control"
                    placeholder="Ingrese Partos">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Abortos</label>
                <input v-model="form.PersonalPathologicalHistory.abortions" type="number" class="form-control"
                    placeholder="Ingrese Abortos">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Cesáreas</label>
                <input v-model="form.PersonalPathologicalHistory.cesareanSections" type="number" class="form-control"
                    placeholder="Ingrese Cesáreas">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Vivos</label>
                <input v-model="form.PersonalPathologicalHistory.alive" type="number" class="form-control"
                    placeholder="Ingrese Vivos">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Fallecidos</label>
                <input v-model="form.PersonalPathologicalHistory.deceased" type="number" class="form-control"
                    placeholder="Ingrese Fallecidos">
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Fecha Citología</label>
                <Datepicker v-model="form.PersonalPathologicalHistory.cytologyDate" locale="es"
                    :enable-time-picker="false" auto-apply class="form-control" model-type="yyyy-MM-dd"
                    placeholder="Seleccione fecha" :day-names="['L', 'M', 'M', 'J', 'V', 'S', 'D']" />
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Resultado</label>
                <input v-model="form.PersonalPathologicalHistory.result" type="text" class="form-control"
                    placeholder="Ingrese Resultado">
            </div>
            <div class="form-group col-md-4 col-sm-12 text-center">
                <label>Planificación</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.planning" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.planning" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12 text-center">
                <label>Menopausia</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.menopause" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.menopause" type="radio" value="0"> No
                    </label>
                </div>
            </div>
        </div>
        <div class="row text-center">
            <div class="form-group col-md-4 col-sm-12 text-center">
                <label>Vacunación</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.vaccination" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.vaccination" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Malformaciones</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.malformations" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.malformations" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Prótesis</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.prosthesis" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.prosthesis" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Dominancia</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.dominance" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.dominance" type="radio" value="0"> No
                    </label>
                </div>
            </div>
            <div class="form-group col-md-4 col-sm-12">
                <label>Uso de Gafas</label>
                <div>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.useGlasses" type="radio" value="1"> Si
                    </label>
                    <label class="mx-4">
                        <input v-model="form.PersonalPathologicalHistory.useGlasses" type="radio" value="0"> No
                    </label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-6 col-sm-12">
                <label>Descripción</label>
                <textarea rows="10" class="form-control" placeholder="Ingrese Descripción"
                    v-model="form.PersonalPathologicalHistory.description" />
            </div>
            <div class="form-group col-md-6 col-sm-12">
                <label>Medicamentos Prescritos</label>
                <textarea rows="10" class="form-control" placeholder="Ingrese Medicamentos Prescritos"
                    v-model="form.PersonalPathologicalHistory.prescribedMedication" />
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