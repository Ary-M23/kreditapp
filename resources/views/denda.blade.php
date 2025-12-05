<h2>Denda Keterlambatan Pak Sugus</h2>
<p>Per tanggal: {{ $tanggal }}</p>

@if(count($data))
<table border="1" cellpadding="8">
  <tr>
    <th>KONTRAK NO</th>
    <th>CLIENT NAME</th>
    <th>INSTALLMENT NO</th>
    <th>HARI KETERLAMBATAN</th>
    <th>TOTAL DENDA</th>
  </tr>
  @foreach($data as $row)
  <tr>
    <td>{{ $row['kontrak_no'] }}</td>
    <td>{{ $row['client_name'] }}</td>
    <td>{{ $row['angsuran_ke'] }}</td>
    <td>{{ $row['hari_telat'] }}</td>
    <td>Rp{{ number_format($row['denda'], 0, ',', '.') }}</td>
  </tr>
  @endforeach
</table>
@else
<p>Tidak ada angsuran yang telat sampai tanggal ini.</p>
@endif
