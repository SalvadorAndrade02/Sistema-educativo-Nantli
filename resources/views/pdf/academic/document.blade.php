<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 38px 40px 52px; }
    body { font-family: DejaVu Sans, sans-serif; color: #172b2a; font-size: 10px; }
    .top { background: #145c55; color: white; padding: 16px 20px; }
    .logo { width: 60px; height: 60px; object-fit: contain; background: #fff; padding: 4px; }
    .brand { font-size: 15px; font-weight: bold; }
    .soft { color: #d3e9e4; }
    .title { font-size: 17px; font-weight: bold; margin: 18px 0 5px; color: #145c55; }
    .small { font-size: 9px; }
    .meta { border: 1px solid #dbe5e2; padding: 12px; margin: 12px 0; }
    .section { border-top: 2px solid #145c55; margin-top: 20px; padding-top: 10px; page-break-inside: avoid; }
    .section-title { font-size: 12px; font-weight: bold; margin-bottom: 6px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #eaf2ef; color: #145c55; text-align: left; font-size: 9px; }
    td, th { border-bottom: 1px solid #dce6e2; padding: 7px 6px; }
    .center { text-align: center; }
    .muted { color: #667b77; }
    .footer { margin-top: 22px; border-top: 1px solid #dbe5e2; padding-top: 9px; font-size: 8px; color: #667b77; }
    tr { page-break-inside: avoid; }
</style>
</head>
<body>
    <div class="top">
        <table style="border:0">
            <tr>
                <td style="border:0;width:80px;vertical-align:middle">
                    @if ($logo)
                        <img class="logo" src="{{ $logo }}" alt="Logo institucional">
                    @else
                        <div style="background:#fff;color:#145c55;padding:18px;font-size:22px;font-weight:bold">N</div>
                    @endif
                </td>
                <td style="border:0;color:#fff;vertical-align:middle">
                    <div class="brand">{{ $snapshot['institution']['name'] }}</div>
                    <div class="soft small">CCT: {{ $snapshot['institution']['cct'] }}</div>
                    <div class="soft small">Nantli Education · Control Escolar</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="title">{{ $snapshot['type'] === 'report_card' ? 'BOLETA DE CALIFICACIONES' : 'KARDEX ACADÉMICO' }}</div>
    <div class="muted small">Documento institucional emitido · Folio {{ $folio }}</div>
    <div class="meta">
        <strong>Estudiante:</strong> {{ $snapshot['student']['name'] }}<br>
        <strong>Matrícula:</strong> {{ $snapshot['student']['student_number'] }}<br>
        <strong>Fecha de emisión:</strong> {{ $issuedAt }}
    </div>

    @foreach ($snapshot['entries'] as $entry)
        <div class="section">
            <div class="section-title">{{ $entry['cycle'] }} · Semestre {{ $entry['semester'] }} · Grupo {{ $entry['group'] }}</div>
            <div class="muted small">{{ $entry['program'] }} · Plan {{ $entry['plan'] }} · Ciclo {{ $entry['cycle_code'] }}</div>
            <table style="margin-top:10px">
                <thead><tr>
                    <th>Asignatura</th>
                    @if ($snapshot['type'] === 'report_card')
                        @foreach ($entry['periods'] as $period)
                            <th class="center">{{ $period['name'] }}</th>
                        @endforeach
                    @endif
                    <th class="center">Final</th>
                    <th class="center">Situación</th>
                </tr></thead>
                <tbody>
                @foreach ($entry['subjects'] as $subject)
                    <tr>
                        <td><strong>{{ $subject['name'] }}</strong><br><span class="muted small">{{ $subject['code'] }}</span></td>
                        @if ($snapshot['type'] === 'report_card')
                            @foreach ($subject['grades'] as $grade)
                                <td class="center">{{ $grade['grade'] ?? '—' }}</td>
                            @endforeach
                        @endif
                        <td class="center"><strong>{{ $subject['final'] }}</strong></td>
                        <td class="center">{{ $subject['status'] === 'passed' ? 'Aprobada' : 'No aprobada' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
    <div class="footer">
        Emitido por Control Escolar. Folio: {{ $folio }}. Conserve este archivo para comprobar su integridad.
        La validez y los efectos oficiales externos dependen de las disposiciones aplicables a la institución.
    </div>
</body>
</html>
