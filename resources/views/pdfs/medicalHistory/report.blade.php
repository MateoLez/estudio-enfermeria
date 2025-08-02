<!DOCTYPE html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Historia Clinica {{ $medicalHistory->id }}</title>
    <style>
        @font-face {
            font-family: 'Poppins';
            src: url({{ public_path('fonts/Poppins-Regular.ttf') }}) format("truetype");
            font-weight: 400;
            font-style: normal;
        }

        @font-face {
            font-family: 'Poppins';
            src: url({{ public_path('fonts/Poppins-Bold.ttf') }}) format("truetype");
            font-weight: 700;
            font-style: normal;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 11px;
        }

        b {
            font-weight: 700;
        }

        h1,
        .h1,
        h2,
        .h2,
        h3,
        .h3,
        h4,
        .h4,
        h5,
        .h5,
        h6,
        .h6 {
            margin-top: 0;
            margin-bottom: 0.5rem;
            font-weight: 400;
        }

        h1,
        .h1 {
            line-height: 0.7;
            font-size: 11px;
        }

        h2,
        .h2 {
            font-size: 11px;
            line-height: 0.7;
        }

        h3,
        .h3 {
            font-size: calc(1.3125rem + 0.75vw);
        }

        h4,
        .h4 {
            font-size: calc(1.275rem + 0.3vw);
        }

        h5,
        .h5 {
            font-size: 1.25rem;
        }

        h6,
        .h6 {
            font-size: 1rem;
        }

        p {
            margin-top: 0;
            margin-bottom: 1rem;
        }

        table {
            caption-side: bottom;
            border-collapse: collapse;
            height: min-content;
            line-height: 1;
        }

        img,
        svg {
            vertical-align: center !important;
        }

        .container,
        .container-fluid,
        .container-sm,
        .container-md,
        .container-lg,
        .container-xl,
        .container-xxl {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 0;
            width: 100%;
            padding-right: calc(var(--bs-gutter-x) * 1);
            padding-left: calc(var(--bs-gutter-x) * 1);
            margin-right: 3em;
            margin-left: 3em;
        }

        .row {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 0;
            display: flex;
            flex-wrap: wrap;
            margin-top: calc(-1 * var(--bs-gutter-y));
            margin-right: calc(-.5 * var(--bs-gutter-x));
            margin-left: calc(-.5 * var(--bs-gutter-x));
        }

        .row>* {
            flex-shrink: 0;
            width: 100%;
            max-width: 100%;
            padding-right: calc(var(--bs-gutter-x) * .5);
            padding-left: calc(var(--bs-gutter-x) * .5);
            margin-top: var(--bs-gutter-y);
        }

        .col {
            flex: 1 0 0%;
        }

        .row-cols-auto>* {
            flex: 0 0 auto;
            width: auto;
        }

        .row-cols-1>* {
            flex: 0 0 auto;
            width: 100%;
        }

        .row-cols-2>* {
            flex: 0 0 auto;
            width: 50%;
        }

        .row-cols-3>* {
            flex: 0 0 auto;
            width: 33.333333%;
        }

        .row-cols-4>* {
            flex: 0 0 auto;
            width: 25%;
        }

        .row-cols-5>* {
            flex: 0 0 auto;
            width: 20%;
        }

        .row-cols-6>* {
            flex: 0 0 auto;
            width: 16.666667%;
        }

        .col-auto {
            flex: 0 0 auto;
            width: auto;
        }

        .col-1 {
            flex: 0 0 auto;
            width: 8.333333%;
        }

        .col-2 {
            flex: 0 0 auto;
            width: 16.666667%;
        }

        .col-3 {
            flex: 0 0 auto;
            width: 25%;
        }

        .col-4 {
            flex: 0 0 auto;
            width: 33.333333%;
        }

        .col-5 {
            flex: 0 0 auto;
            width: 41.666667%;
        }

        .col-6 {
            flex: 0 0 auto;
            width: 50%;
        }

        .col-7 {
            flex: 0 0 auto;
            width: 58.333333%;
        }

        .col-8 {
            flex: 0 0 auto;
            width: 66.666667%;
        }

        .col-9 {
            flex: 0 0 auto;
            width: 75%;
        }

        .col-10 {
            flex: 0 0 auto;
            width: 83.333333%;
        }

        .col-11 {
            flex: 0 0 auto;
            width: 91.666667%;
        }

        .col-12 {
            flex: 0 0 auto;
            width: 100%;
        }

        .text-start {
            text-align: left !important;
        }

        .text-end {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
            vertical-align: center !important;
        }

        .table-bordered> :not(caption)>* {
            border-width: 1px 0;
        }

        .table-bordered> :not(caption)>*>* {
            border-width: 0 1px;
        }

        .table {
            border-collapse: collapse;
            vertical-align: center !important;
            height: 10px;
        }

        .table td,
        .table th {
            padding: 0 !important;
            border: 1px solid;
            height: 10px;
            border-color: #bdbdbd !important;
        }

        .none-border {
            border: none !important;
        }

        .p-0 {
            padding: 0 !important;
        }

        .p-1 {
            padding: 0.25rem !important;
        }

        .p-2 {
            padding: 0.5rem !important;
        }

        .p-3 {
            padding: 1rem !important;
        }

        .p-4 {
            padding: 1.5rem !important;
        }

        .p-5 {
            padding: 3rem !important;
        }

        .p-6 {
            padding: 4rem !important;
        }

        .p-7 {
            padding: 6rem !important;
        }

        .p-8 {
            padding: 8rem !important;
        }

        .p-9 {
            padding: 10rem !important;
        }

        .p-10 {
            padding: 12rem !important;
        }

        .p-11 {
            padding: 14rem !important;
        }

        .p-12 {
            padding: 16rem !important;
        }

        .px-0 {
            padding-right: 0 !important;
            padding-left: 0 !important;
        }

        .px-1 {
            padding-right: 0.25rem !important;
            padding-left: 0.25rem !important;
        }

        .px-2 {
            padding-right: 0.5rem !important;
            padding-left: 0.5rem !important;
        }

        .px-3 {
            padding-right: 1rem !important;
            padding-left: 1rem !important;
        }

        .px-4 {
            padding-right: 1.5rem !important;
            padding-left: 1.5rem !important;
        }

        .px-5 {
            padding-right: 3rem !important;
            padding-left: 3rem !important;
        }

        .px-6 {
            padding-right: 4rem !important;
            padding-left: 4rem !important;
        }

        .px-7 {
            padding-right: 6rem !important;
            padding-left: 6rem !important;
        }

        .px-8 {
            padding-right: 8rem !important;
            padding-left: 8rem !important;
        }

        .px-9 {
            padding-right: 10rem !important;
            padding-left: 10rem !important;
        }

        .px-10 {
            padding-right: 12rem !important;
            padding-left: 12rem !important;
        }

        .px-11 {
            padding-right: 14rem !important;
            padding-left: 14rem !important;
        }

        .px-12 {
            padding-right: 16rem !important;
            padding-left: 16rem !important;
        }

        .py-0 {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        .py-1 {
            padding-top: 0.25rem !important;
            padding-bottom: 0.25rem !important;
        }

        .py-2 {
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }

        .py-3 {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }

        .py-4 {
            padding-top: 1.5rem !important;
            padding-bottom: 1.5rem !important;
        }

        .py-5 {
            padding-top: 3rem !important;
            padding-bottom: 3rem !important;
        }

        .py-6 {
            padding-top: 4rem !important;
            padding-bottom: 4rem !important;
        }

        .py-7 {
            padding-top: 6rem !important;
            padding-bottom: 6rem !important;
        }

        .py-8 {
            padding-top: 8rem !important;
            padding-bottom: 8rem !important;
        }

        .py-9 {
            padding-top: 10rem !important;
            padding-bottom: 10rem !important;
        }

        .py-10 {
            padding-top: 12rem !important;
            padding-bottom: 12rem !important;
        }

        .py-11 {
            padding-top: 14rem !important;
            padding-bottom: 14rem !important;
        }

        .py-12 {
            padding-top: 16rem !important;
            padding-bottom: 16rem !important;
        }

        .pt-0 {
            padding-top: 0 !important;
        }

        .pt-1 {
            padding-top: 0.25rem !important;
        }

        .pt-2 {
            padding-top: 0.5rem !important;
        }

        .pt-3 {
            padding-top: 1rem !important;
        }

        .pt-4 {
            padding-top: 1.5rem !important;
        }

        .pt-5 {
            padding-top: 3rem !important;
        }

        .pt-6 {
            padding-top: 4rem !important;
        }

        .pt-7 {
            padding-top: 6rem !important;
        }

        .pt-8 {
            padding-top: 8rem !important;
        }

        .pt-9 {
            padding-top: 10rem !important;
        }

        .pt-10 {
            padding-top: 12rem !important;
        }

        .pt-11 {
            padding-top: 14rem !important;
        }

        .pt-12 {
            padding-top: 16rem !important;
        }

        .pe-0 {
            padding-right: 0 !important;
        }

        .pe-1 {
            padding-right: 0.25rem !important;
        }

        .pe-2 {
            padding-right: 0.5rem !important;
        }

        .pe-3 {
            padding-right: 1rem !important;
        }

        .pe-4 {
            padding-right: 1.5rem !important;
        }

        .pe-5 {
            padding-right: 3rem !important;
        }

        .pe-6 {
            padding-right: 4rem !important;
        }

        .pe-7 {
            padding-right: 6rem !important;
        }

        .pe-8 {
            padding-right: 8rem !important;
        }

        .pe-9 {
            padding-right: 10rem !important;
        }

        .pe-10 {
            padding-right: 12rem !important;
        }

        .pe-11 {
            padding-right: 14rem !important;
        }

        .pe-12 {
            padding-right: 16rem !important;
        }

        .pb-0 {
            padding-bottom: 0 !important;
        }

        .pb-1 {
            padding-bottom: 0.25rem !important;
        }

        .pb-2 {
            padding-bottom: 0.5rem !important;
        }

        .pb-3 {
            padding-bottom: 1rem !important;
        }

        .pb-4 {
            padding-bottom: 1.5rem !important;
        }

        .pb-5 {
            padding-bottom: 3rem !important;
        }

        .pb-6 {
            padding-bottom: 4rem !important;
        }

        .pb-7 {
            padding-bottom: 6rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        .pb-9 {
            padding-bottom: 10rem !important;
        }

        .pb-10 {
            padding-bottom: 12rem !important;
        }

        .pb-11 {
            padding-bottom: 14rem !important;
        }

        .pb-12 {
            padding-bottom: 16rem !important;
        }

        .ps-0 {
            padding-left: 0 !important;
        }

        .ps-1 {
            padding-left: 0.25rem !important;
        }

        .ps-2 {
            padding-left: 0.5rem !important;
        }

        .ps-3 {
            padding-left: 1rem !important;
        }

        .ps-4 {
            padding-left: 1.5rem !important;
        }

        .ps-5 {
            padding-left: 3rem !important;
        }

        .ps-6 {
            padding-left: 4rem !important;
        }

        .ps-7 {
            padding-left: 6rem !important;
        }

        .ps-8 {
            padding-left: 8rem !important;
        }

        .ps-9 {
            padding-left: 10rem !important;
        }

        .ps-10 {
            padding-left: 12rem !important;
        }

        .ps-11 {
            padding-left: 14rem !important;
        }

        .ps-12 {
            padding-left: 16rem !important;
        }

        .fw-light {
            font-weight: 300 !important;
        }

        .fw-normal {
            font-weight: 400 !important;
        }

        .fw-mediumbold {
            font-weight: 400 !important;
        }

        .fw-bold {
            font-weight: 600 !important;
        }

        .fw-extrabold {
            font-weight: 700 !important;
        }

        .bg-primary {
            background-color: #fd6c2d !important;
        }

        .bg-success {
            background-color: #3ecf76 !important;
        }

        .bg-warning {
            background-color: #FFAD46 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        .bg-gray {
            background-color: #ebedf2 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a {
            color: #fd6c2d;
        }

        .table th {
            background-color: #74ddb0;
        }
    </style>
</head>

<body>
    <table class="col-12 pb-2">
        <tr>
            <td class="col-3">
                <img src="{{ public_path('img/logo_text.png') }}" width="120">
            </td>
            <td class="col-6 text-center">
                <h1 class="pt-3"> <b>CORTEORINOQUIA</b> <br>
                    Cl. 37a #24A-27 Villavicencio, Meta <br>
                    Tels.: 320 8804480
                </h1>
                <br>
                <h1><b>RESUMEN DE HISTORIA CLÍNICA #{{ $medicalHistory->id }}</b> <br>
                    {{ $medicalHistory->CreatedFormat }}</h1>
            </td>
            <td class="col-3"></td>
        </tr>
    </table>
    <div class="px-2">
        <table class="table text-center col-12">
            <tr>
                <th colspan="4">1. Información General</th>
            </tr>
            <tr class="col-12">
                <td class="col-5"><b>Nombres:</b> <br>
                    {{ $medicalHistory->patient->name . ' ' . $medicalHistory->patient->lastname }}</td>
                <td class="col-3"><b>Edad:</b> <br>{{ $medicalHistory->patient->age }}</td>
                <td class="col-2"><b>Sexo:</b> <br>{{ $medicalHistory->patient->sex }}</td>
                <td class="col-2"><b>Documento:</b> <br>{{ $medicalHistory->patient->document }}</td>
            </tr>
            <tr class="col-12">
                <td colspan="2"><b>Dirección:</b><br>{{ $medicalHistory->patient->address }}</td>
                <td><b>Estado Civil:</b> <br>{{ $medicalHistory->patient->maritalStatus }}</td>
                <td><b>Celular:</b> <br>{{ $medicalHistory->patient->phone }}</td>
            </tr>
            <tr class="col-12">
                <td><b>Ocupación:</b> <br>{{ $medicalHistory->patient->occupation }}</td>
                <td><b>Escolaridad:</b> <br>{{ $medicalHistory->patient->schooling }}</td>
                <td><b>F. Nac:</b> <br>{{ $medicalHistory->patient->dateBirth }}</td>
                <td><b>G. Sanguíneo:</b> <br>{{ $medicalHistory->patient->bloodGroup }}</td>
            </tr>
            <tr class="col-12">
                <td colspan="2"><b>Acompañante:</b> <br>{{ $medicalHistory->patient->companionName }}</td>
                <td><b>Parentesco:</b> <br>{{ $medicalHistory->patient->companionRelationship }}</td>
                <td><b>Documento:</b> <br>{{ $medicalHistory->patient->companionDocument }}</td>
            </tr>
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th colspan="2">2. Antecedentes Patológicos Familiares</th>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Hereditarios</b></td>
                <td class="col-10">{{ $medicalHistory->fph->hereditary }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>No hereditarios</b></td>
                <td class="col-10">{{ $medicalHistory->fph->nonHereditary }}</td>
            </tr>
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th colspan="8">3. Antecedentes Patológicos Personales</th>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Cardiopatías</b></td>
                <td class="col-1">{{ $medicalHistory->pph->cardiopathies ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Quirúrgicos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->surgical ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Menarquia </b></td>
                <td class="col-1">{{ $medicalHistory->pph->ageMenarche }}</td>
                <td class="col-2"><b>F. Citología</b></td>
                <td class="col-1">{{ $medicalHistory->pph->cytologyDate }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Hipertensión</b></td>
                <td class="col-1">{{ $medicalHistory->pph->hypertension ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Traumas</b></td>
                <td class="col-1">{{ $medicalHistory->pph->trauma ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>1ª Relación sexual(edad)</b></td>
                <td class="col-1">{{ $medicalHistory->pph->ageFirstSexualIntercourse }}</td>
                <td class="col-2"><b>Resultado</b></td>
                <td class="col-1">{{ $medicalHistory->pph->result }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Diabetes Mellitus</b></td>
                <td class="col-1">{{ $medicalHistory->pph->diabetesMellitus ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Accidentes</b></td>
                <td class="col-1">{{ $medicalHistory->pph->accidents ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Ultima Menstruación</b></td>
                <td class="col-1">{{ $medicalHistory->pph->lastMenstruation }}</td>
                <td class="col-2"><b>Planificación</b></td>
                <td class="col-1">
                    {{ $medicalHistory->pph->planning ? ($medicalHistory->pph->planning == 1 ? 'Si' : 'No') : '' }}
                </td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Cáncer</b></td>
                <td class="col-1">{{ $medicalHistory->pph->cancer ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Transfusiones</b></td>
                <td class="col-1">{{ $medicalHistory->pph->transfusions ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Ciclo Menstrual</b></td>
                <td class="col-1">{{ $medicalHistory->pph->menstrualCycle }}</td>
                <td class="col-2"><b>Menopausia</b></td>
                <td class="col-1">
                    {{ $medicalHistory->pph->menopause ? ($medicalHistory->pph->menopause == 1 ? 'Si' : 'No') : '' }}
                </td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Pulmonares</b></td>
                <td class="col-1">{{ $medicalHistory->pph->pulmonary ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Venéreas</b></td>
                <td class="col-1">{{ $medicalHistory->pph->venereal ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Embarazos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->pregnancies }}</td>
                <td class="col-2"><b>Vacunación</b></td>
                <td class="col-1">{{ $medicalHistory->pph->vaccination ? 'Si' : 'No' }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Cerebrovasculares</b></td>
                <td class="col-1">{{ $medicalHistory->pph->cerebrovascular ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Infecciosas</b></td>
                <td class="col-1">{{ $medicalHistory->pph->infectious ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Partos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->births }}</td>
                <td class="col-2"><b>Malformaciones</b></td>
                <td class="col-1">{{ $medicalHistory->pph->malformations ? 'Si' : 'No' }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Convulsiones</b></td>
                <td class="col-1">{{ $medicalHistory->pph->seizures ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Hospitalizaciones</b></td>
                <td class="col-1">{{ $medicalHistory->pph->hospitalizations ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Abortos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->abortions }}</td>
                <td class="col-2"><b>Prótesis</b></td>
                <td class="col-1">{{ $medicalHistory->pph->prosthesis ? 'Si' : 'No' }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Psiquiátricos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->psychiatric ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Drogas</b></td>
                <td class="col-1">{{ $medicalHistory->pph->drugs ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Cesáreas</b></td>
                <td class="col-1">{{ $medicalHistory->pph->cesareanSections }}</td>
                <td class="col-2"><b>Dominancia</b></td>
                <td class="col-1">{{ $medicalHistory->pph->dominance ? 'Si' : 'No' }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Otros</b></td>
                <td class="col-1">{{ $medicalHistory->pph->other ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Alergias</b></td>
                <td class="col-1">{{ $medicalHistory->pph->allergies ? 'Si' : 'No' }}</td>
                <td class="col-2"><b>Vivos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->alive }}</td>
                <td class="col-2"><b>Fallecidos</b></td>
                <td class="col-1">{{ $medicalHistory->pph->deceased }}</td>
            </tr>
            <tr class="col-12">
                <td colspan="4"><b>Uso de Gafas</b></td>
                <td colspan="4">{{ $medicalHistory->pph->useGlasses ? 'Si' : 'No' }}</td>
            </tr>
            <tr class="col-12">
                <td colspan="8"><b>Descripción: </b>{{ $medicalHistory->pph->description }}</td>
            </tr>
            <tr class="col-12">
                <td colspan="8"><b>Medicamentos Prescritos: </b>{{ $medicalHistory->pph->prescribedMedication }}
                </td>
            </tr>
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th colspan="3">4. Interrogatorio</th>
            </tr>
            <tr>
                <td colspan="3"><b>Motivo de consulta: </b>{{ $medicalHistory->interrogation->reasonConsultation }}
                </td>
            </tr>
            <tr>
                <td colspan="3"><b>Historia De La Enfermedad Actual:
                    </b>{{ $medicalHistory->interrogation->historyCurrentDisease }}</td>
            </tr>
            <tr class="col-12">
                <th class="col-3"><b>Revisión por Sistemas</b></th>
                <th class="col-2"><b>Normal</b></th>
                <th class="col-7"><b>Patológico</b></th>
            </tr>
            @foreach ($medicalHistory->interrogation->details as $detail)
                <tr class="col-12">
                    <td>{{ $detail->reviewSystems }}</td>
                    <td>{{ $detail->normal ? 'Si' : 'No' }}</td>
                    <td>{{ $detail->pathological }}</td>
                </tr>
            @endforeach
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th colspan="6">5. Datos Biométricos</th>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Peso</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->weight }} kg</td>
                <td class="col-2"><b>Talla</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->height }} m</td>
                <td class="col-2"><b>IMC</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->bodyMassIndex }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>TA</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->arterialHypertension }} kg</td>
                <td class="col-2"><b>Temperatura</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->temperature }} m</td>
                <td class="col-2"><b>FC</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->heartRate }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>FR</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->rheumatoidFactor }} kg</td>
                <td class="col-2"><b>Sat O²</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->arterialOxygenSaturation }} m</td>
                <td class="col-2"><b>Glasgow</b></td>
                <td class="col-2">{{ $medicalHistory->biometric->glasgow }}</td>
            </tr>
            <tr class="col-12">
                <td colspan="3"><b>Ag Visual:</b></td>
                <td colspan="3">{{ $medicalHistory->biometric->visualAcuity }}</td>
            </tr>
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th colspan="6">6. Examen Físico</th>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Piel y mucosas</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->skinAndMucousMembranes }}</td>
                <td class="col-2"><b>Respiratorio</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->respiratory }}</td>
                <td class="col-2"><b>Vascular Periférico</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->vascularPeripheral }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Tejido Subcutáneo</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->subcutaneousTissue }}</td>
                <td class="col-2"><b>Cardiovascular</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->cardiovascular }}</td>
                <td class="col-2"><b>Endocrino</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->endocrine }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Cabeza</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->head }}</td>
                <td class="col-2"><b>Gastrointestinal</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->gastrointestinal }}</td>
                <td class="col-2"><b>Inmunológico</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->immunological }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Ojos</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->eyes }}</td>
                <td class="col-2"><b>Abdomen</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->abdomen }}</td>
                <td class="col-2"><b>Osteomioarticular</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->osteomyoarticular }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>Cuello</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->neck }}</td>
                <td class="col-2"><b>Genitourinario</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->genitourinary }}</td>
                <td class="col-2"><b>Neurológico</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->neurological }}</td>
            </tr>
            <tr class="col-12">
                <td class="col-2"><b>O.T.R.L.</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->OTRL }}</td>
                <td class="col-2"><b>Senos</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->breasts }}</td>
                <td class="col-2"><b>Otros</b></td>
                <td class="col-2">{{ $medicalHistory->physical_examination->others }}</td>
            </tr>
            <tr>
                <td colspan="6"><b>Descripción: </b> {{ $medicalHistory->physical_examination->description }}</td>
            </tr>
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th class="col-9">7. Impresión Diagnóstica</th>
                <th class="col-3">CIE-10</th>
            </tr>
            @foreach ($medicalHistory->diagnostic_printing as $diagnostic)
                <tr class="col-12">
                    <td>{{ $diagnostic->item }}</td>
                    <td>{{ $diagnostic->CIE10 }}</td>
                </tr>
            @endforeach
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th colspan="5">8. Tratamiento</th>
            </tr>
            <tr class="col-12">
                <td><b>Medicamentos</b></td>
                <td><b>mg</b></td>
                <td><b>Vía</b></td>
                <td><b>C/ horas </b></td>
                <td><b>Por Días</b></td>
            </tr>
            @foreach ($medicalHistory->treatment as $item)
                <tr class="col-12">
                    <td>{{ $item->medication }}</td>
                    <td>{{ $item->mg }}</td>
                    <td>{{ $item->via }}</td>
                    <td>{{ $item->hours }}</td>
                    <td>{{ $item->days }}</td>
                </tr>
            @endforeach
        </table>
        <br>
        <table class="table text-center col-12">
            <tr>
                <th>9. Recomendaciones</th>
            </tr>
            @foreach ($medicalHistory->recommendation as $item)
                <tr class="col-12">
                    <td>{{ $item->description }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</body>
