<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    {{-- <title>RESPUESTA SOLICITUD {{ $dueDiligence->DdFormat }}</title> --}}

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@200;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        html {
            min-height: 100%;
            position: relative;
        }

        .header {
            background: #F36C2D !important;
            padding-right: 0 !important;
            padding-left: 0 !important;
            font-size: 15px;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 600 !important;
        }

        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            max-width: 100% !important;
            background: #FFFFFF !important;
        }

        table {
            border-collapse: collapse !important;
        }

        .btn {
            color: #FFFFFF;
            display: inline-block;
            font-weight: 400;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            border: 1px solid transparent;
            border-top-color: transparent;
            border-right-color: transparent;
            border-bottom-color: transparent;
            border-left-color: transparent;
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: .25rem;
            background: #fd6c2d !important;
            border-color: #fd6c2d !important;
            font-size: 15px;
            padding: 8px 15px;
            text-decoration: underline;
        }

        .logo-cisge {
            padding-top: 35px !important;
            width: 200px !important;
            padding-bottom: 0 !important;
        }

        .img-colchones {
            width: 100% !important;
        }

        .cisge {
            color: #F36C2D !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            font-size: 50px;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 600 !important;
            text-align: center !important;
            text-align: -moz-center !important;
            text-align: -webkit-center !important;
        }

        .califica {
            color: #F36C2D !important;
            text-align: -moz-center !important;
            text-align: -webkit-center !important;
            text-align: center !important;
            justify-content: center !important;
            text-transform: uppercase;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            font-size: 16px;
            padding: 0 0 5px 0 !important;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 600 !important;
        }

        .system {
            color: #153643 !important;
            text-align: -moz-center !important;
            text-align: -webkit-center !important;
            text-align: center !important;
            justify-content: center !important;
            text-transform: uppercase;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            font-size: 16px;
            padding: 0 0 5px 0 !important;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 600 !important;
        }

        .solicitude {
            font-size: 16px !important;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            text-align: center !important;
            text-align: -moz-center !important;
            text-align: -webkit-center !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }

        .info {
            text-align: justify !important;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 200 !important;
            padding-bottom: 100px !important;
        }

        table {
            border-collapse: collapse !important;
            width: 100% !important;
            text-align: center !important;
            text-align: -webkit-center !important;
            text-align: -moz-center !important;
            justify-content: center !important;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .justify-content-center {
            justify-content: center !important;
        }

        .text-center {
            text-align: center !important;
            text-align: -moz-center !important;
            text-align: -webkit-center !important;
        }

        .col-1,
        .col-2,
        .col-3,
        .col-4,
        .col-5,
        .col-6,
        .col-7,
        .col-8,
        .col-9,
        .col-10,
        .col-11,
        .col-12,
        .col,
        .col-auto,
        .col-sm-1,
        .col-sm-2,
        .col-sm-3,
        .col-sm-4,
        .col-sm-5,
        .col-sm-6,
        .col-sm-7,
        .col-sm-8,
        .col-sm-9,
        .col-sm-10,
        .col-sm-11,
        .col-sm-12,
        .col-sm,
        .col-sm-auto,
        .col-md-1,
        .col-md-2,
        .col-md-3,
        .col-md-4,
        .col-md-5,
        .col-md-6,
        .col-md-7,
        .col-md-8,
        .col-md-9,
        .col-md-10,
        .col-md-11,
        .col-md-12,
        .col-md,
        .col-md-auto,
        .col-lg-1,
        .col-lg-2,
        .col-lg-3,
        .col-lg-4,
        .col-lg-5,
        .col-lg-6,
        .col-lg-7,
        .col-lg-8,
        .col-lg-9,
        .col-lg-10,
        .col-lg-11,
        .col-lg-12,
        .col-lg,
        .col-lg-auto,
        .col-xl-1,
        .col-xl-2,
        .col-xl-3,
        .col-xl-4,
        .col-xl-5,
        .col-xl-6,
        .col-xl-7,
        .col-xl-8,
        .col-xl-9,
        .col-xl-10,
        .col-xl-11,
        .col-xl-12,
        .col-xl,
        .col-xl-auto,
        .col-xxl-1,
        .col-xxl-2,
        .col-xxl-3,
        .col-xxl-4,
        .col-xxl-5,
        .col-xxl-6,
        .col-xxl-7,
        .col-xxl-8,
        .col-xxl-9,
        .col-xxl-10,
        .col-xxl-11,
        .col-xxl-12,
        .col-xxl,
        .col-xxl-auto {
            position: relative;
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
        }

        @media (max-width: 575.98px) {
            .header {
                background: #F36C2D !important;
                padding-right: 0 !important;
                padding-left: 0 !important;
                font-size: 10px !important;
                font-family: 'Lexend Deca', sans-serif;
                font-weight: 600 !important;
            }

            img {
                width: 50% !important;
                padding-top: 10px !important;
            }

            img#ES {
                padding-top: 10px !important;
            }

            img#GL {
                width: 30% !important;
                padding-top: 10px !important;
                margin-bottom: -10px !important;
            }

            img#IM {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }

            .div-im {
                padding-bottom: 0 !important;
            }

            .table-responsive-sm {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table-responsive-sm>.table-bordered {
                border: 0;
            }

            .footer {
                font-size: 13px !important;
                margin-bottom: 0 !important;
                background: #636f83 !important;
                font-family: 'Lexend Deca', sans-serif;
                font-weight: 200 !important;
            }
        }

        @media (max-width: 767.98px) {
            .table-responsive-md {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table-responsive-md>.table-bordered {
                border: 0;
            }
        }

        @media (max-width: 991.98px) {

            .table-responsive-sm>.table-bordered {
                border: 0;
            }


            .footer {
                font-size: 13px !important;
                margin-bottom: 0 !important;
                background: #636f83 !important;
                font-family: 'Lexend Deca', sans-serif;
                font-weight: 200 !important;
                position: absolute;
                bottom: 0;
                width: 100%;
                height: 60px;
                /* Height of the footer */
            }
        }

        @media (max-width: 1199.98px) {
            .table-responsive-xl {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table-responsive-xl>.table-bordered {
                border: 0;
            }
        }

        @media (max-width: 1399.98px) {
            .table-responsive-xxl {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table-responsive-xxl>.table-bordered {
                border: 0;
            }
        }

        .table-responsive {
            display: block;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive>.table-bordered {
            border: 0;
        }

        @media (min-width: 576px) {

            .col-sm-1 {
                flex: 0 0 8.33333333%;
                max-width: 8.33333333%;
            }

            .col-sm-2 {
                flex: 0 0 16.66666667%;
                max-width: 16.66666667%;
            }

            .col-sm-3 {
                flex: 0 0 25%;
                max-width: 25%;
            }

            .col-sm-4 {
                flex: 0 0 33.33333333%;
                max-width: 33.33333333%;
            }

            .col-sm-5 {
                flex: 0 0 41.66666667%;
                max-width: 41.66666667%;
            }

            .col-sm-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-sm-7 {
                flex: 0 0 58.33333333%;
                max-width: 58.33333333%;
            }

            .col-sm-8 {
                flex: 0 0 66.66666667%;
                max-width: 66.66666667%;
            }

            .col-sm-9 {
                flex: 0 0 75%;
                max-width: 75%;
            }

            .col-sm-10 {
                flex: 0 0 83.33333333%;
                max-width: 83.33333333%;
            }

            .col-sm-11 {
                flex: 0 0 91.66666667%;
                max-width: 91.66666667%;
            }

            .col-sm-12 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        @media (min-width: 768px) {

            .col-md-1 {
                flex: 0 0 8.33333333%;
                max-width: 8.33333333%;
            }

            .col-md-2 {
                flex: 0 0 16.66666667%;
                max-width: 16.66666667%;
            }

            .col-md-3 {
                flex: 0 0 25%;
                max-width: 25%;
            }

            .col-md-4 {
                flex: 0 0 33.33333333%;
                max-width: 33.33333333%;
            }

            .col-md-5 {
                flex: 0 0 41.66666667%;
                max-width: 41.66666667%;
            }

            .col-md-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-md-7 {
                flex: 0 0 58.33333333%;
                max-width: 58.33333333%;
            }

            .col-md-8 {
                flex: 0 0 66.66666667%;
                max-width: 66.66666667%;
            }

            .col-md-9 {
                flex: 0 0 75%;
                max-width: 75%;
            }

            .col-md-10 {
                flex: 0 0 83.33333333%;
                max-width: 83.33333333%;
            }

            .col-md-11 {
                flex: 0 0 91.66666667%;
                max-width: 91.66666667%;
            }

            .col-md-12 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        @media (min-width: 992px) {

            .col-lg-auto {
                flex: 0 0 auto;
                width: auto;
                max-width: 100%;
            }

            .col-lg-1 {
                flex: 0 0 8.33333333%;
                max-width: 8.33333333%;
            }

            .col-lg-2 {
                flex: 0 0 16.66666667%;
                max-width: 16.66666667%;
            }

            .col-lg-3 {
                flex: 0 0 25%;
                max-width: 25%;
            }

            .col-lg-4 {
                flex: 0 0 33.33333333%;
                max-width: 33.33333333%;
            }

            .col-lg-5 {
                flex: 0 0 41.66666667%;
                max-width: 41.66666667%;
            }

            .col-lg-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-lg-7 {
                flex: 0 0 58.33333333%;
                max-width: 58.33333333%;
            }

            .col-lg-8 {
                flex: 0 0 66.66666667%;
                max-width: 66.66666667%;
            }

            .col-lg-9 {
                flex: 0 0 75%;
                max-width: 75%;
            }

            .col-lg-10 {
                flex: 0 0 83.33333333%;
                max-width: 83.33333333%;
            }

            .col-lg-11 {
                flex: 0 0 91.66666667%;
                max-width: 91.66666667%;
            }

            .col-lg-12 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-1 {
                flex: 0 0 8.33333333%;
                max-width: 8.33333333%;
            }

            .col-xl-2 {
                flex: 0 0 16.66666667%;
                max-width: 16.66666667%;
            }

            .col-xl-3 {
                flex: 0 0 25%;
                max-width: 25%;
            }

            .col-xl-4 {
                flex: 0 0 33.33333333%;
                max-width: 33.33333333%;
            }

            .col-xl-5 {
                flex: 0 0 41.66666667%;
                max-width: 41.66666667%;
            }

            .col-xl-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }

            .col-xl-7 {
                flex: 0 0 58.33333333%;
                max-width: 58.33333333%;
            }

            .col-xl-8 {
                flex: 0 0 66.66666667%;
                max-width: 66.66666667%;
            }

            .col-xl-9 {
                flex: 0 0 75%;
                max-width: 75%;
            }

            .col-xl-10 {
                flex: 0 0 83.33333333%;
                max-width: 83.33333333%;
            }

            .col-xl-11 {
                flex: 0 0 91.66666667%;
                max-width: 91.66666667%;
            }

            .col-xl-12 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        .text-white {
            color: #FFFFFF !important;
        }

        .float-left {
            float: left;
        }

        .float-right {
            float: right;
        }

        html:not([dir="rtl"]) .float-left {
            float: left !important;
        }

        *[dir="rtl"] .float-left,
        html:not([dir="rtl"]) .float-right {
            float: right !important;
        }

        *[dir="rtl"] .float-left,
        html:not([dir="rtl"]) .float-right {
            float: right !important;
        }

        *[dir="rtl"] .float-right {
            float: left !important;
        }

        .footer {
            margin-bottom: 0 !important;
            background: #636f83 !important;
            font-family: 'Lexend Deca', sans-serif;
            font-weight: 200 !important;
            font-size: 13px !important;
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 60px;
            /* Height of the footer */
        }

        .footer-child {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 60px;
            color: white;
        }
    </style>
</head>

<body>

    <div class="row">
        <div
            class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center header text-center justify-content-center text-white">
            <h1>GRUPO ESPUMADOS</h1>
        </div>
    </div>

    <div class="row justify-content-center row-cisge">
        <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 text-center">
            <img class="logo-cisge"
                src="https://www.grupoespumados.com/wp-content/uploads/2023/11/cropped-grupo-espumados1-1536x523.png">
            <h1 class="cisge"><b>GRUPO ESPUMADOS</b></h1>
            <p class="system">Fabricante #1 de colchones y espumas de poliuretano en Colombia</p>
            <p class="solicitude">RESPUESTA SOLICITUD {{ $dueDiligence->DdFormat }}</p>
        </div>

        <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 info">
            <p style="font-size: 16px">Buen día.</p>
            <p style="font-size: 16px">Mediante el presente correo se
                notifica que su petición recibio un avance: <b>{{ $advance->advance_type }}</b>, con el de:
                <b>{{ $advance->state }}</b>
            </p>
            <br>
            <p style="font-size: 16px"> <b>
                    {{ $advance->state == 'Rechazada' ? 'Motivo de rechazo' : 'Descripción' }}</b></p>
            <p style="font-size: 16px">
                {{ $advance->state == 'Rechazada' ? $advance->rejection_reason : $advance->description }}</p>
            <br>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer>
        <div class="row footer justify-content-center">
            <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 footer-child">
                <small>
                    <a href="#" class="float-left" style="text-decoration: none !important;">
                        <b class="text-white">GRUPO ESPUMADOS &copy; {{ now()->format('Y') }}</b>
                    </a>
                </small>
            </div>
        </div>
    </footer>
    {{-- END --}}
</body>

</html>
