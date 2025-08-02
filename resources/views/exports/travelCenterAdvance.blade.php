<table class="table">
    <thead>
        <tr>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b># SOLICITUD</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>FECHA SOLICITO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>FECHA GESTIONO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>NOMBRE SOLICITANTE</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>NOMBRE PRIMER APROBADOR</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>RAZON</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>SOCIEDAD</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>AREA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>$ - HOSPEDAJE</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>$ - ALIMENTACION</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>$ - TRANSPORTE</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>$ - OTRO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>$ - TOTAL</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>MONEDA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>BANCO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b># CUENTA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>TIPO CUENTA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>COMPROBANTE</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>LEGALIZADO</b>
            </th>
        </tr>
    <tbody>
        @foreach ($travelCenters as $travelCenter)
            <tr>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->id }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->CreatedFormat }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->UpdatedFormat }}
                </td>
                <td style="border: 1px solid #000000">
                    <b>Solicitante: </b> {{ $travelCenter->user->name }} {{ $travelCenter->user->lastname }}
                    @if ($travelCenter->guest)
                    <b>Invitado: </b>{{ $travelCenter->personal_information->name }} {{ $travelCenter->personal_information->lastname }}
                    @endif
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->approver->name }} {{ $travelCenter->approver->lastname }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->reason }}
                </td>
                <td style="border: 1px solid #000000">
                    @foreach ($travelCenter->user->societies as $society)
                        {{ $society->name }}
                    @endforeach
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->area }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ number_format($travelCenter->advance->accommodation, 2, ',', '') }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ number_format($travelCenter->advance->food, 2, ',', '') }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ number_format($travelCenter->advance->transport, 2, ',', '') }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ number_format($travelCenter->advance->others, 2, ',', '') }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ number_format($travelCenter->advance->total, 2, ',', '') }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->advance->currency }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->advance->bank }}
                </td>
                <td style="border: 1px solid #000000">
                    C. {{ $travelCenter->advance->account_number }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->advance->account_type }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ 'services.grupoespumados.com/' . $travelCenter->advance->path }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $travelCenter->advance->acceptLegalization ? 'SI' : 'NO' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
