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
            Su solicitud ha sido ejecutada por: {{ $dueDiligence->responsible->FullName }}
            {{ $dueDiligence->responsible->position }}
            @if (($dueDiligence->risk == 'Alto' || $dueDiligence->risk == 'Extremo') && $dueDiligence->approver)
                y aprobada por {{ $dueDiligence->approver->FullName }} {{ $dueDiligence->approver->position }}
            @else
                .
            @endif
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
