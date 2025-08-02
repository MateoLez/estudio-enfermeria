<template>
    <admin-dashboard :displayName="displayName" :displayDescription="displayDescription">
        <VeeForm v-slot="{ errors, handleSubmit, handleReset }" :validation-schema="schema" as="div" ref="form">
            <form @submit="handleSubmit($event, create)">
                <div class="page-inner mt--5">
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h1 class="fw-extrabold">Crear H. Clínica</h1>
                                </div>
                                <div class="card-header">
                                    <ul class="nav nav-pills nav-secondary  nav-pills-no-bd nav-pills-icons justify-content-center mb-3"
                                        id="pills-tab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="pill" href="#pills-one-icon"
                                                role="tab">
                                                <i class="fa-solid fa-user-pen" />Inf. General
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-two-icon" role="tab">
                                                <i class="fa-solid fa-house-chimney-user" /> P. Familiares
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-three-icon" role="tab">
                                                <i class="fa-solid fa-person" /> P. Personales
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-four-icon" role="tab">
                                                <i class="fa-solid fa-magnifying-glass" /> Interrogatorio
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-five-icon" role="tab">
                                                <i class="fa-solid fa-stethoscope" /> D. Biométricos
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-six-icon" role="tab">
                                                <i class="fa-solid fa-person-running" /> E. Físico
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-seven-icon" role="tab">
                                                <i class="fa-solid fa-microscope" /> I. Diagnostica
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-eight-icon" role="tab">
                                                <i class="fa-solid fa-pills" /> Tratamiento
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="pill" href="#pills-nine-icon" role="tab">
                                                <i class="fa-solid fa-user-nurse" /> Recomendaciones
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content mb-3" id="pills-tabContent">
                                        <Patient :form="form" :errors="errors" />
                                        <FamilyPathologicalHistory :form="form" :errors="errors" />
                                        <PersonalPathologicalHistory :form="form" :errors="errors" />
                                        <Interrogation :form="form" :errors="errors" />
                                        <Biometric :form="form" :errors="errors" />
                                        <PhysicalExamination :form="form" :errors="errors" />
                                        <DiagnosticPrinting :form="form" :errors="errors" />
                                        <Treatment :form="form" :errors="errors" />
                                        <Recommendation :form="form" :errors="errors" />
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-success w-100" type="submit">Crear</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </VeeForm>
    </admin-dashboard>
</template>

<script>
import axios from "axios"
import Patient from "./components/Patient.vue"
import FamilyPathologicalHistory from "./components/FamilyPathologicalHistory.vue"
import PersonalPathologicalHistory from "./components/PersonalPathologicalHistory.vue"
import Interrogation from "./components/Interrogation.vue"
import Biometric from "./components/Biometric.vue"
import PhysicalExamination from "./components/PhysicalExamination.vue"
import DiagnosticPrinting from "./components/DiagnosticPrinting.vue"
import Treatment from "./components/Treatment.vue"
import Recommendation from "./components/Recommendation.vue"

import { Form as VeeForm, Field, ErrorMessage } from 'vee-validate'
import * as Yup from 'yup'

export default {
    components: { Patient, VeeForm, Field, ErrorMessage, FamilyPathologicalHistory, PersonalPathologicalHistory, Interrogation, Biometric, PhysicalExamination, DiagnosticPrinting, Treatment, Recommendation },
    setup() {
        const schema = Yup.object().shape({
            // General
            name: Yup.string().nullable().required('El nombre del paciente es requerido'),
            lastname: Yup.string().nullable().required('El apellido del paciente es requerido'),
            age: Yup.string().nullable().matches(/^[0-9-]+$/, 'El formato de la edad es inválido').required('La edad del paciente es requerida'),
            sex: Yup.string().nullable().required('El sexo del paciente es requerido'),
            typeDocument: Yup.string().nullable().required('El tipo de documento del paciente es requerido'),
            document: Yup.string().nullable().matches(/^[0-9-]+$/, 'El formato del campo documento es inválido').required('El documento del paciente es requerido'),
            phone: Yup.string().matches(/^[0-9-]*$/, 'El formato del celular es inválido').nullable(),
            dateBirth: Yup.string().nullable().required('La fecha de nacimiento es requerida'),
            bloodGroup: Yup.string().nullable().required('El grupo sanguíneo es requerido'),
            // Patologia Familiares
            hereditary: Yup.string().nullable().required('El campo hereditario es requerido'),
            nonHereditary: Yup.string().nullable().required('El campo no hereditario es requerido'),
            // Interrogatorio
            reasonConsultation: Yup.string().nullable().required('El campo motivo de consulta es requerido'),
            historyCurrentDisease: Yup.string().nullable().required('El campo historia de la enfermadad actual es requerido'),
            // Biometricos
            weight: Yup.string().nullable().matches(/^[0-9-.]+$/, 'El formato del campo peso es inválido').required('El peso es requerido'),
            height: Yup.string().nullable().matches(/^[0-9-.]+$/, 'El formato del campo talla es inválido').required('La talla es requerido'),
            arterialHypertension: Yup.string().nullable().required('La hipertensión arterial es requerida'),
            temperature: Yup.string().nullable().matches(/^[0-9-.]+$/, 'El formato del campo temperatura es inválido').required('La temperatura arterial es requerida'),
            heartRate: Yup.string().nullable().required('El ritmo cardíaco es requerido'),
            rheumatoidFactor: Yup.string().nullable().required('El factor reumatoide es requerido'),
            arterialOxygenSaturation: Yup.string().nullable().matches(/^[0-9-]+$/, 'El formato del campo de saturación arterial de oxígeno es inválido').required('La saturación arterial de oxígeno es requerida'),
            glasgow: Yup.string().nullable().matches(/^[0-9-.]+$/, 'El formato del campo de glasgow es inválido').required('El glasgow es requerido'),
            visualAcuity: Yup.string().nullable().required('La agudeza visual es requerida'),
            // E. Fisico
            description: Yup.string().nullable().required('La descripción es requerida'),
        })
        return { schema }
    },
    data() {
        return {
            displayName: 'Historias clínicas',
            displayDescription: '',
            form: {
                patient: {
                    name: null,
                    lastname: null,
                    age: null,
                    sex: '',
                    typeDocument: '',
                    document: null,
                    address: null,
                    maritalStatus: '',
                    phone: null,
                    schooling: '',
                    occupation: null,
                    dateBirth: null,
                    bloodGroup: '',
                    companionName: null,
                    companionRelationship: null,
                    companionTypeDocument: '',
                    companionDocument: null,
                },
                familyPathologicalHistory: {
                    hereditary: null,
                    nonHereditary: null,
                },
                PersonalPathologicalHistory: {
                    cardiopathies: 0,
                    hypertension: 0,
                    diabetesMellitus: 0,
                    cancer: 0,
                    pulmonary: 0,
                    cerebrovascular: 0,
                    seizures: 0,
                    psychiatric: 0,
                    other: 0,
                    surgical: 0,
                    trauma: 0,
                    accidents: 0,
                    transfusions: 0,
                    venereal: 0,
                    infectious: 0,
                    hospitalizations: 0,
                    drugs: 0,
                    allergies: 0,
                    //otros
                    ageMenarche: null,
                    ageFirstSexualIntercourse: null,
                    lastMenstruation: null,
                    menstrualCycle: null,
                    pregnancies: null,
                    births: null,
                    abortions: null,
                    cesareanSections: null,
                    alive: null,
                    deceased: null,
                    cytologyDate: null,
                    result: null,
                    planning: 0,
                    menopause: 0,
                    vaccination: 0,
                    malformations: 0,
                    prosthesis: 0,
                    dominance: 0,
                    useGlasses: 0,
                    description: 0,
                    prescribedMedication: 0,
                },
                interrogation: {
                    reasonConsultation: null,
                    historyCurrentDisease: null,
                    details: [{ reviewSystems: 'General', normal: 0, pathological: null, },
                    { reviewSystems: 'OTRL', normal: 0, pathological: null, },
                    { reviewSystems: 'Respiratorio', normal: 0, pathological: null, },
                    { reviewSystems: 'Cardiovascular', normal: 0, pathological: null, },
                    { reviewSystems: 'Digestivo', normal: 0, pathological: null, },
                    { reviewSystems: 'Genitourinario', normal: 0, pathological: null, },
                    { reviewSystems: 'Endocrino', normal: 0, pathological: null, },
                    { reviewSystems: 'Osteomioarticular', normal: 0, pathological: null, },
                    { reviewSystems: 'Vascular periférico', normal: 0, pathological: null, },
                    { reviewSystems: 'Inmunológico', normal: 0, pathological: null, },
                    { reviewSystems: 'Neurológico', normal: 0, pathological: null, }]
                },
                biometric: {
                    weight: null,
                    height: null,
                    bodyMassIndex: null,
                    arterialHypertension: null,
                    temperature: null,
                    heartRate: null,
                    rheumatoidFactor: null,
                    arterialOxygenSaturation: null,
                    glasgow: null,
                    visualAcuity: null,
                },
                physicalExamination: {
                    skinAndMucousMembranes: 'Menos',
                    subcutaneousTissue: 'Menos',
                    head: 'Menos',
                    eyes: 'Menos',
                    neck: 'Menos',
                    OTRL: 'Menos',
                    respiratory: 'Menos',
                    cardiovascular: 'Menos',
                    gastrointestinal: 'Menos',
                    abdomen: 'Menos',
                    genitourinary: 'Menos',
                    breasts: 'Menos',
                    vascularPeripheral: 'Menos',
                    endocrine: 'Menos',
                    immunological: 'Menos',
                    osteomyoarticular: 'Menos',
                    neurological: 'Menos',
                    others: 'Menos',
                    description: null,
                },
                diagnosticPrinting: [],
                treatment: [],
                recommendation: [],
            }
        }
    },
    methods: {
        create() {
            axios.post("medicalHistory/create", this.form).then(response => {
                this.alertsToast(response)
                Swal.fire({
                    icon: response.data.icon,
                    title: response.data.msg,
                    showConfirmButton: false,
                    timer: 6000,
                    timerProgressBar: true
                })
                setTimeout(() => { this.$router.push({ name: 'dashboard' }) }, 6000)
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
}
</script>
