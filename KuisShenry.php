<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Biodata Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            color: #222;
        }
        h2 {
            color: #006699;
        }
        form {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 8px;
        }
        input, select, textarea, button {
            margin: 5px 0 10px 0;
            padding: 7px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="radio"], input[type="checkbox"] {
            width: auto;
        }
        button {
            background: #006699;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #004466;
        }
        table {
            border-collapse: collapse;
            margin-top: 15px;
            width: 100%;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #006699;
            color: #fff;
        }
    </style>
</head>
<body>

    <h2>Form Biodata Mahasiswa</h2>
    <form method="POST" action="">
        <label>Nama Lengkap:</label>
        <input type="text" name="nama" required>

        <label>NIM:</label>
        <input type="text" name="nim" required>

        <label>Program Studi:</label>
        <select name="program_studi" required>
            <option value="Informatika">Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Teknik Elektro">Teknik Elektro</option>
        </select>

        <label>Jenis Kelamin:</label>
        <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
        <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan

        <label>Hobi:</label>
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
        <input type="checkbox" name="hobi[]" value="Musik"> Musik

        <label>Alamat:</label>
        <textarea name="alamat" rows="3"></textarea>

        <button type="submit" name="kirim_biodata">Kirim</button>
    </form>

    <?php
    if (isset($_POST['kirim_biodata'])) {
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $program_studi = $_POST['program_studi'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "-";
        $alamat = $_POST['alamat'];

        echo "<h3>Data Biodata Mahasiswa</h3>";
        echo "<table>
                <tr><th>Nama Lengkap</th><td>$nama</td></tr>
                <tr><th>NIM</th><td>$nim</td></tr>
                <tr><th>Program Studi</th><td>$program_studi</td></tr>
                <tr><th>Jenis Kelamin</th><td>$jenis_kelamin</td></tr>
                <tr><th>Hobi</th><td>$hobi</td></tr>
                <tr><th>Alamat</th><td>$alamat</td></tr>
              </table>";
    }
    ?>

    <h2>Form Pencarian</h2>
    <form method="GET" action="">
        <label>Kata Kunci:</label>
        <input type="text" name="kata_kunci" required>
        <button type="submit">Cari</button>
    </form>

    <?php
    if (isset($_GET['kata_kunci'])) {
        $kata_kunci = htmlspecialchars($_GET['kata_kunci']);
        echo "<p>Anda mencari data dengan kata kunci: <b style='color:#006699;'>$kata_kunci</b></p>";
    }
    ?>

</body>
</html>
