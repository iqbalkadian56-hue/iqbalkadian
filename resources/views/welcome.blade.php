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
    <h2 style="margin-bottom:20px; color:#0033a0;">Data Pemain</h2>

    <!-- Form Tambah Pemain -->
    <div class="card" style="margin-bottom: 30px;">
      <h3>Tambah Pemain Baru</h3>
      <form action="{{ route('players.store') }}" method="POST" style="margin-top: 15px;">
        @csrf
        <div style="display: flex; flex-wrap: wrap; gap: 15px;">
          <input type="text" name="name" placeholder="Nama" required style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
          <input type="text" name="position" placeholder="Posisi" required style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
          <input type="number" name="age" placeholder="Umur" required style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
          <input type="text" name="nationality" placeholder="Kebangsaan" required style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
          <button type="submit" style="padding: 10px 20px; background: #0033a0; color: white; border: none; border-radius: 5px; cursor: pointer;">Tambah</button>
        </div>
      </form>
    </div>

    <!-- Tabel Daftar Pemain -->
    <table>
      <tr>
        <th>Nama</th>
        <th>Posisi</th>
        <th>Umur</th>
        <th>Kebangsaan</th>
        <th>Aksi</th>
      </tr>
      @foreach($players as $player)
      <tr>
        <td>{{ $player->name }}</td>
        <td>{{ $player->position }}</td>
        <td>{{ $player->age }}</td>
        <td>{{ $player->nationality }}</td>
        <td>
          <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer;" onclick="return confirm('Yakin hapus?')">Hapus</button>
          </form>
          <button onclick="editPlayer({{ $player->id }}, '{{ $player->name }}', '{{ $player->position }}', {{ $player->age }}, '{{ $player->nationality }}')" style="padding: 5px 10px; background: #ffc107; color: black; border: none; border-radius: 3px; cursor: pointer; margin-left: 5px;">Edit</button>
        </td>
      </tr>
      @endforeach
    </table>

    <!-- Modal Edit (sederhana dengan JS) -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
      <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 10px; width: 400px;">
        <h3>Edit Pemain</h3>
        <form id="editForm" method="POST">
          @csrf
          @method('PUT')
          <input type="hidden" id="editId" name="id">
          <input type="text" id="editName" name="name" placeholder="Nama" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;"><br>
          <input type="text" id="editPosition" name="position" placeholder="Posisi" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;"><br>
          <input type="number" id="editAge" name="age" placeholder="Umur" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;"><br>
          <input type="text" id="editNationality" name="nationality" placeholder="Kebangsaan" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;"><br>
          <button type="submit" style="padding: 10px 20px; background: #0033a0; color: white; border: none; border-radius: 5px; cursor: pointer;">Simpan</button>
          <button type="button" onclick="closeModal()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">Batal</button>
        </form>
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
    <p>© 2026 Management Persib | Dibuat dengan Laravel</p>
  </footer>

  <script>
    function editPlayer(id, name, position, age, nationality) {
      document.getElementById('editId').value = id;
      document.getElementById('editName').value = name;
      document.getElementById('editPosition').value = position;
      document.getElementById('editAge').value = age;
      document.getElementById('editNationality').value = nationality;
      document.getElementById('editForm').action = '/players/' + id;
      document.getElementById('editModal').style.display = 'block';
    }

    function closeModal() {
      document.getElementById('editModal').style.display = 'none';
    }
  </script>
</body>
</html>
