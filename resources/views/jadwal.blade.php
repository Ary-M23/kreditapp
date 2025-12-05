<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Simulasi Kredit Mobil</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f4f4f4;
    }
    .container {
      max-width: 700px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input, button {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      font-size: 16px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: center;
    }
    th {
      background: #eee;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Simulasi Kredit Mobil</h2>
    <form method="GET" action="/simulasi">
      <label>Harga Mobil (OTR):</label>
      <input type="number" name="otr" value="{{ request('otr') ?? 240000000 }}">

      <label>Down Payment (%):</label>
      <input type="number" name="dp" value="{{ request('dp') ?? 20 }}">

      <label>Jangka Waktu (bulan):</label>
      <input type="number" name="jangka" value="{{ request('jangka') ?? 12 }}">

      <button type="submit">Hitung Angsuran</button>
    </form>

    @if(isset($angsuran))
    <h3>Data Kontrak</h3>
    <table>
      <tr>
        <th>KONTRAK NO</th>
        <th>CLIENT NAME</th>
        <th>OTR</th>
      </tr>
      <tr>
        <td>AGR00001</td>
        <td>SUGUS</td>
        <td>Rp{{ number_format($otr, 0, ',', '.') }}</td>
      </tr>
    </table>

    <h3>Jadwal Angsuran</h3>
    <table>
      <tr>
        <th>ANGSURAN KE</th>
        <th>ANGSURAN PER BULAN</th>
        <th>TANGGAL JATUH TEMPO</th>
      </tr>
      @foreach($jadwal as $item)
      <tr>
        <td>{{ $item['ke'] }}</td>
        <td>Rp{{ number_format($item['nominal'], 0, ',', '.') }}</td>
        <td>{{ $item['tanggal'] }}</td>
      </tr>
      @endforeach
    </table>
    @endif
  </div>
</body>
</html>
