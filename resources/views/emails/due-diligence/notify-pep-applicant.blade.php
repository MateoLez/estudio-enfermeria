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
            La solicitud está <b>en aprobación PEP.</b>
            <br>
            La contraparte <b>Razón social:</b> {{ $dueDiligence->dd_detail->counterparty->businessName }},
            <b>Documento:</b> {{ $dueDiligence->dd_detail->counterparty->typeDocument }} -
            {{ $dueDiligence->dd_detail->counterparty->document }}; es catalogada como PEP, por lo que es necesaria la
            aprobación del gerente general de la fabril donde sea la solicitud.
        </p>
        <br>
        <table class="content-table">
            <tbody>
                <tr>
                    <td class="button-cell">
                        <div class="v-text-align">
                            <a href="https://services.grupoespumados.com/" target="_blank" class="v-button">
                                <img src="https://services.grupoespumados.com/logo_negativo.png" height="12px"> 
                                Ir a mis solicitudes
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
