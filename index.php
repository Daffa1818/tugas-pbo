<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Sederhana</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0077cc;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type=text],
        input[type=number],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        textarea {
            resize: none;
        }
        .gender {
            margin: 5px 0;
        }
        .btn {
            margin-top: 15px;
            background: #0077cc;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn:hover {
            background: #005fa3;
        }
        .hasil {
            background: #eaf6ff;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Formulir Biodata Sederhana</h2>
        <form method="POST">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" required>

            <label>NIS:</label>
            <input type="number" name="nis" required>

            <label>Jenis Kelamin:</label>
            <div class="gender">
                <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
                <input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan
            </div>

            <label>Alamat:</label>
            <textarea name="alamat" rows="3" required></textarea>

            <label>Agama:</label>
            <select name="agama" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                <option value="Konghucu">Konghucu</option>
            </select>

            <input type="submit" name="btn_submit" class="btn" value="Kirim">
        </form>

        <?php
        if (isset($_POST['btn_submit'])) {
            $nama = $_POST['nama_lengkap'];
            $nis = $_POST['nis'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $alamat = $_POST['alamat'];
            $agama = $_POST['agama'];

            echo "<div class='hasil'>";
            echo "<h3>Hasil Biodata</h3>";
            echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
            echo "<p><strong>NIS:</strong> $nis</p>";
            echo "<p><strong>Jenis Kelamin:</strong> $jenis_kelamin</p>";
            echo "<p><strong>Alamat:</strong> $alamat</p>";
            echo "<p><strong>Agama:</strong> $agama</p>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>