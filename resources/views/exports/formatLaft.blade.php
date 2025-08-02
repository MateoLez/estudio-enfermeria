<table class="table">
    <thead>
        <tr>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CÓDIGO CONTRAPARTE COMERCIAL</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>DEFAÓ</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>NOMBRE</b>
            </th>
        </tr>
    <tbody>
        <tr>
            <td style="border: 1px solid #000000">
                {{ $finalBeneficiaries->DdFormat }}
            </td>
            <td style="border: 1px solid #000000">
                {{ $finalBeneficiaries->document }}
            </td>
            <td style="border: 1px solid #000000">
                {{ $finalBeneficiaries->businessName }}
            </td>
        </tr>
        @if ($finalBeneficiaries->legalRepresentative != null)
        <tr>
            <td style="border: 1px solid #000000">
                {{ $finalBeneficiaries->DdFormat }}
            </td>
            <td style="border: 1px solid #000000">
                {{ $finalBeneficiaries->LPdocument }}
            </td>
            <td style="border: 1px solid #000000">
                {{ $finalBeneficiaries->legalRepresentative }}
            </td>
        </tr>
        @endif

        @foreach ($finalBeneficiaries as $finalBeneficiary)
            <tr>
                <td style="border: 1px solid #000000">
                    {{ $finalBeneficiaries->DdFormat }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $finalBeneficiary->finalBeneficiary_document }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $finalBeneficiary->finalBeneficiary_name }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
