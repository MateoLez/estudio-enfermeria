<table class="table">
    <thead>
        <tr>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>ID</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>TIPO SOLICITUD</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>SOLICITANTE</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>DOCUMENTO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CIUDAD</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CELULAR</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CORREO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>DIRECCION</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>FECHA DE LO SUCEDIDO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>DESCRIPCION</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>REF. PRODUCTO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CANTIDAD</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CATEGORIA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>TIENDA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>ESTADO</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>REGIONAL</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CANAL DE VENTA</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>RESPONSABLE</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>AVISO SAP</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>CREACION</b>
            </th>
            <th
                style="background-color: #fd6c2d; color: #FFFFFF; border: 1px solid #000000; text-align: -moz-center; text-align: -webkit-center; text-align: center">
                <b>FINALIZACIÓN</b>
            </th>
        </tr>
    <tbody>
        @foreach ($reports as $report)
            <tr>
                <td style="border: 1px solid #000000">
                    {{ $report->id }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->typeRequest }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->name }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->typeDocument }} - {{ $report->document }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->city }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->cellphone }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->email }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->address }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->dateHappened }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->description ? $report->description : 'N/A' }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->productReference ? $report->productReference : 'N/A' }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->productAmount ? $report->productAmount : 'N/A' }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->productCategory ? $report->productCategory : 'N/A' }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->store ? $report->store : 'N/A' }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->state }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->regional }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->salesChannel }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->responsible }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->sapNotice }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->CreatedFormat }}
                </td>
                <td style="border: 1px solid #000000">
                    {{ $report->FinishedFormat }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
