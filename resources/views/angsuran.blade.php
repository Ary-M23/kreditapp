<h2>Data Angsuran Jatuh Tempo</h2>
<table border="1" cellpadding="8">
  <tr>
    <th>KONTRAK NO</th>
    <th>CLIENT NAME</th>
    <th>TOTAL ANGSURAN JATUH TEMPO</th>
  </tr>
  <tr>
    <td>{{ $kontrak->kontrak_no }}</td>
    <td>{{ $kontrak->client_name }}</td>
    <td>Rp{{ number_format($total, 0, ',', '.') }}</td>
  </tr>
</table>
<p>Per tanggal: {{ $tanggal }}</p>
