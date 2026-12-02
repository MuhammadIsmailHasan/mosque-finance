<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 28px 36px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5px; color: #10241a; }
        .kop { width: 100%; border-collapse: collapse; border-bottom: 3px double #10241a; }
        .kop td { vertical-align: middle; padding-bottom: 8px; }
        .kop .logo { width: 84px; }
        .kop .text { text-align: center; line-height: 1.35; }
        .kop .name { font-size: 16px; font-weight: bold; }
        .kop .sub { font-size: 13px; font-weight: bold; }
        h1 { text-align: center; font-size: 12px; margin: 14px 0 2px; }
        .meta { text-align: center; margin-bottom: 10px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #9aa59f; padding: 4px 5px; }
        table.data th { background: #e6f5eb; text-align: center; }
        .r { text-align: right; white-space: nowrap; }
        .c { text-align: center; }
        .b { font-weight: bold; }
        .shade { background: #f3f5f3; }
        .sign { width: 100%; margin-top: 28px; }
        .sign td { width: 50%; text-align: center; vertical-align: top; }
        .sign .space { height: 60px; }
        .sign .person { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td class="logo"><img src="{{ public_path('images/logo-256.png') }}" width="76" alt=""></td>
            <td class="text">
                <div class="name">{{ mb_strtoupper(config('organization.name')) }}</div>
                @if (config('organization.parent'))
                    <div class="sub">{{ mb_strtoupper(config('organization.parent')) }}</div>
                @endif
                @if (config('organization.address'))
                    <div>{{ config('organization.address') }}</div>
                @endif
                @if (config('organization.phone') || config('organization.fax'))
                    <div>{{ trim((config('organization.phone') ? 'Telp '.config('organization.phone') : '').' '.(config('organization.fax') ? 'Fax. '.config('organization.fax') : '')) }}</div>
                @endif
                @if (config('organization.city'))
                    <div>{{ config('organization.city') }}</div>
                @endif
            </td>
            <td class="logo"></td>
        </tr>
    </table>

    <h1>{{ $title }}</h1>
    <div class="meta">Periode {{ tanggal($report['from'], 'j F Y') }} s.d. {{ tanggal($report['to'], 'j F Y') }}</div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 22px">No</th>
                <th style="width: 62px">Tanggal</th>
                <th>Keterangan</th>
                <th style="width: 80px">Kategori</th>
                <th style="width: 78px">Debit (Rp)</th>
                <th style="width: 78px">Kredit (Rp)</th>
                <th style="width: 84px">Saldo (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="shade">
                <td></td>
                <td class="c">{{ tanggal($report['from'], 'd/m/Y') }}</td>
                <td class="b" colspan="4">Saldo awal</td>
                <td class="r b">{{ number_format($report['opening'], 0, ',', '.') }}</td>
            </tr>
            @forelse ($report['rows'] as $row)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">{{ tanggal($row['date'], 'd/m/Y') }}</td>
                    <td>{{ $row['description'] }}@if ($row['donor']) ({{ $row['donor'] }})@endif</td>
                    <td>{{ $row['category'] }}</td>
                    <td class="r">{{ $row['debit'] ? number_format($row['debit'], 0, ',', '.') : '' }}</td>
                    <td class="r">{{ $row['credit'] ? number_format($row['credit'], 0, ',', '.') : '' }}</td>
                    <td class="r">{{ number_format($row['balance'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="c">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="shade b">
                <td colspan="4" class="r">Jumlah</td>
                <td class="r">{{ number_format($report['debit'], 0, ',', '.') }}</td>
                <td class="r">{{ number_format($report['credit'], 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr class="shade b">
                <td colspan="6" class="r">Saldo akhir kas</td>
                <td class="r">{{ number_format($report['closing'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="sign">
        <tr>
            <td>Mengetahui,<br>Ketua Takmir</td>
            <td>Ngawi, {{ tanggal($reportDate, 'j F Y') }}<br>Bendahara</td>
        </tr>
        <tr><td class="space"></td><td class="space"></td></tr>
        <tr>
            <td class="person">{{ $ketua ?: '(.................................)' }}</td>
            <td class="person">{{ $bendahara ?: '(.................................)' }}</td>
        </tr>
    </table>
</body>
</html>
