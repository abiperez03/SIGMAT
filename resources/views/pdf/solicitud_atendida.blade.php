<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Solicitud {{ $solicitud->folio }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .header-text {
            font-size: 10pt;
            line-height: 1.4;
        }
        .titulo {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin: 20px 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table td {
            border: 1px solid #000;
            padding: 8px;
        }
        .info-table .label {
            background-color: #e5edf9;
            font-weight: bold;
            width: 35%;
        }
        .descripcion-box {
            border: 1px solid #000;
            padding: 10px;
            min-height: 150px;
            margin: 15px 0;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 9pt;
            line-height: 1.3;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        @if($encabezado)
            {!! $encabezado !!}
        @else
            <img src="{{ public_path('img/LOGO_SIGMAT.png') }}" alt="Logo">
            <div class="header-text">
                <strong>S.G.C</strong><br>
                Formato para Solicitud de Mantenimiento Correctivo<br>
                Código: TecNM-AD-PO-001-02<br>
                Referencia a la Norma ISO 9001:2015 6.1, 7.1, 7.4<br>
                Referencia a la Norma ISO 14001:2015 6.1 | Revisión: 0<br>
                Página 1 de 2
            </div>
        @endif
    </div>

    <!-- Título -->
    <div class="titulo">
        SOLICITUD DE MANTENIMIENTO CORRECTIVO
    </div>

    <!-- Información del área -->
    <table class="info-table">
        <tr>
            <td class="label">Recursos Materiales y Servicios</td>
            <td>
                @if($solicitud->areaDestino->nombre == 'Mantenimiento')
                    ☑ Mantenimiento de Equipo
                @else
                    ☐ Mantenimiento de Equipo
                @endif
            </td>
        </tr>
        <tr>
            <td class="label"></td>
            <td>
                @if($solicitud->areaDestino->nombre == 'Cómputo')
                    ☑ Centro de Cómputo
                @else
                    ☐ Centro de Cómputo
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Folio:</td>
            <td>{{ $solicitud->folio }}</td>
        </tr>
    </table>

    <!-- Área solicitante -->
    <table class="info-table">
        <tr>
            <td class="label">Área Solicitante:</td>
            <td>{{ $solicitud->usuario->area ?? 'N/A' }}</td>
        </tr>
    </table>

    <!-- Nombre y firma del solicitante -->
    <table class="info-table">
        <tr>
            <td class="label">Nombre y Firma del Solicitante:</td>
            <td>
                {{ $solicitud->usuario->nombre }} {{ $solicitud->usuario->apellido_paterno }}
                @if($solicitud->firma_solicitante)
                    <br><img src="{{ public_path('storage/' . $solicitud->firma_solicitante) }}" style="max-width: 150px;">
                @endif
            </td>
        </tr>
    </table>

    <!-- Fecha de elaboración -->
    <table class="info-table">
        <tr>
            <td class="label">Fecha de Elaboración:</td>
            <td>{{ $solicitud->fecha_elaboracion ? $solicitud->fecha_elaboracion->format('d/m/Y') : 'N/A' }}</td>
        </tr>
    </table>

    <!-- Descripción -->
    <div style="margin: 15px 0;">
        <strong>Descripción del servicio solicitado o falla a reparar:</strong>
        <div class="descripcion-box">
            {{ $solicitud->descripcion }}
        </div>
    </div>

    <!-- Pie de página -->
    <div class="footer">
        @if($piePagina)
            {!! $piePagina !!}
        @else
            C.c.p. Departamento de Planeación Programación y Presupuestación<br>
            C.c.p. Área Solicitante
        @endif
    </div>
</body>
</html>