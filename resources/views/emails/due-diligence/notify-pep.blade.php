<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

@include('emails.partials.head')

<body class="clean-body u_body">
    <table id="u_body" cellpadding="0" cellspacing="0">
        @include('emails.partials.header-logo')
        @include('emails.partials.home-page')

        {{-- Start Modificable --}}
        <h2> Debida Diligencia <br> <span class="subtitle">DDGE</span></h2>
        <h4>{{ $dueDiligence->DdFormat }}</h4>
        <p class="mx-3">
            La siguiente contraparte <b>{{ $dueDiligence->dd_detail->counterparty->businessName }}</b> ,
            Documento: <b>{{ $dueDiligence->dd_detail->counterparty->typeDocument }} -
                {{ $dueDiligence->dd_detail->counterparty->document }} </b> ; es catalogada como PEP, por lo que
            agradezco su autorización para la vinculación o continuación de la relación, según lo indica la normatividad
            en materia de prevención de lavado de activos, financiación del terrorismo, corrupción y soborno.
        </p>
        <br>
        <table class="table">
            <tr>
                <th colspan="2">B. Final(es) PEP</th>
            </tr>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
            </tr>
            @foreach ($dueDiligence->FBPEP as $FB)
                <tr>
                    <td>{{ $FB->finalBeneficiary_name }}</td>
                    <td>{{ $FB->finalBeneficiary_document }}</td>
                </tr>
            @endforeach
        </table>
        <br>
        <table class="content-table">
            <tbody>
                <tr>
                    <td class="button-cell">
                        <div class="v-text-align">
                            <a href="https://services.grupoespumados.com/" target="_blank" class="v-button">
                                <img src="https://services.grupoespumados.com/logo_negativo.png" height="12px">
                                Ir a aprobación de solicitudes
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- End Modificable --}}

        @include('emails.partials.footer')
    </table>
</body>

</html>
