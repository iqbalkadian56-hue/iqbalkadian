<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Management Persib</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
    body { background: #f4f8ff; color: #1f2937; }
    header {
      background: linear-gradient(135deg, #0033a0, #0057d9);
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
    }
    .hero {
      text-align: center;
      padding: 80px 20px;
      background: white;
    }
    .hero h1 { font-size: 42px; color: #0033a0; }
    .hero p { margin-top: 15px; font-size: 18px; color: #555; }
    .container { width: 90%; max-width: 1100px; margin: 40px auto; }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: white;
      padding: 25px;
      border-radius: 14px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      transition: transform 0.2s;
    }
    .card:hover { transform: translateY(-5px); }
    .card h3 { color: #0033a0; margin-bottom: 10px; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      margin-top: 20px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    th, td {
      padding: 14px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }
    th { background: #0033a0; color: white; }
    footer {
      margin-top: 50px;
      text-align: center;
      padding: 20px;
      background: #0033a0;
      color: white;
    }
  </style>
</head>
<body>
  <header>
    <h2>Management Persib</h2>
    <nav>
      <a href="#tim">Tim</a>
      <a href="#jadwal">Jadwal</a>
      <a href="#kontak">Kontak</a>
    </nav>
  </header>

  <section class="hero">
    <h1>Sistem Management Klub Persib</h1>
    <p>Mengelola pemain, jadwal pertandingan, dan informasi klub dalam satu dashboard sederhana.</p>
  </section>

  <div class="container" id="tim">
    <h2 style="margin-bottom:20px; color:#0033a0;">Data Tim</h2>
    <div class="cards">
      <div class="card">
        <h3>Pelatih</h3>
        <p>Bojan Hodak</p>
      </div>
      <div class="card">
        <h3>Kapten</h3>
        <p>Marc Klok</p>
      </div>
      <div class="card">
        <h3>Stadion</h3>
        <p>Gelora Bandung Lautan Api</p>
      </div>
    </div>
  </div>

  <div class="container" id="jadwal">
    <h2 style="margin-bottom:20px; color:#0033a0;">Jadwal Pertandingan</h2>
    <table>
      <tr>
        <th>Tanggal</th>
        <th>Lawan</th>
        <th>Lokasi</th>
      </tr>
      <tr>
        <td>10 April 2026</td>
        <td>Persija</td>
        <td>Bandung</td>
      </tr>
      <tr>
        <td>17 April 2026</td>
        <td>Arema FC</td>
        <td>Malang</td>
      </tr>
      <tr>
        <td>25 April 2026</td>
        <td>Persebaya</td>
        <td>Bandung</td>
      </tr>
    </table>
  </div>

  <footer id="kontak">
    <p>© 2026 Management Persib | Dibuat dengan HTML CSS 1 File</p>
  </footer>
</body>
</html>
