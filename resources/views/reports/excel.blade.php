<table>
    <tr><td colspan="7"><strong>{{ mb_strtoupper(config('organization.name')) }}</strong></td></tr>
    @if (config('organization.parent'))
        <tr><td colspan="7"><strong>{{ mb_strtoupper(config('organization.parent')) }}</strong></td></tr>
    @endif
    <tr><td colspan="7">{{ collect([config('organization.address'), config('organization.phone') ? 'Telp '.config('organization.phone') : null, config('organization.fax') ? 'Fax. '.config('organization.fax') : null, config('organization.city')])->filter()->implode(' · ') }}</td></tr>
    <tr><td colspan="7"></td></tr>
    <tr><td colspan="7"><strong>{{ $title }}</strong></td></tr>
    <tr><td colspan="7">Periode {{ tanggal($report['from'], 'j F Y') }} s.d. {{ tanggal($report['to'], 'j F Y') }}</td></tr>
    <tr><td colspan="7"></td></tr>
    <tr>
        <th><strong>No</strong></th>
        <th><strong>Tanggal</strong></th>
        <th><strong>Keterangan</strong></th>
        <th><strong>Kategori</strong></th>
        <th><strong>Debit (Rp)</strong></th>
        <th><strong>Kredit (Rp)</strong></th>
        <th><strong>Saldo (Rp)</strong></th>
    </tr>
    <tr>
        <td></td>
        <td>{{ tanggal($report['from'], 'd/m/Y') }}</td>
        <td><strong>Saldo awal</strong></td>
        <td></td>
        <td></td>
        <td></td>
        <td>{{ $report['opening'] }}</td>
    </tr>
    @foreach ($report['rows'] as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ tanggal($row['date'], 'd/m/Y') }}</td>
            <td>{{ excel_safe($row['description'].($row['donor'] ? ' ('.$row['donor'].')' : '')) }}</td>
            <td>{{ excel_safe($row['category']) }}</td>
            <td>{{ $row['debit'] ?: '' }}</td>
            <td>{{ $row['credit'] ?: '' }}</td>
            <td>{{ $row['balance'] }}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="4"><strong>Jumlah</strong></td>
        <td><strong>{{ $report['debit'] }}</strong></td>
        <td><strong>{{ $report['credit'] }}</strong></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="6"><strong>Saldo akhir kas</strong></td>
        <td><strong>{{ $report['closing'] }}</strong></td>
    </tr>
    <tr><td colspan="7"></td></tr>
    <tr>
        <td colspan="3">Mengetahui, Ketua Takmir</td>
        <td colspan="4">Ngawi, {{ tanggal($reportDate, 'j F Y') }} — Bendahara</td>
    </tr>
    <tr><td colspan="7"></td></tr>
    <tr><td colspan="7"></td></tr>
    <tr>
        <td colspan="3"><strong>{{ excel_safe($ketua ?: '(.................................)') }}</strong></td>
        <td colspan="4"><strong>{{ excel_safe($bendahara ?: '(.................................)') }}</strong></td>
    </tr>
</table>
