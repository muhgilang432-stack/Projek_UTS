<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Perhitungan Nilai Akhir Kuliah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d7e3fc, #f7f9fc);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            background: white;
            margin: 40px auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #444;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            margin-top: 15px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hasil {
            background: #e8f5e9;
            border: 1px solid #4caf50;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
        }

        .hasil h3 {
            margin-top: 0;
            color: #2e7d32;
        }
    </style>
</head>

<body>

    <?php

    //kita membuat array mahasiswa dan bobot nilai
    $mahasiswa = ["Andi", "Budi", "Citra", "Dewi"];
    $bobot = ["Kehadiran" => 10, "Tugas" => 20, "UTS" => 30, "UAS" => 40];
    $hasil = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $kehadiran = $_POST['kehadiran'];
        $tugas = $_POST['tugas'];
        $uts = $_POST['uts'];
        $uas = $_POST['uas'];
        //kemudian kita mengkonversikan nilai huruf dengan menggunakan if,elseif,else
        $total = ($kehadiran * $bobot["Kehadiran"] / 100) +
            ($tugas * $bobot["Tugas"] / 100) +
            ($uts * $bobot["UTS"] / 100) +
            ($uas * $bobot["UAS"] / 100);
        //kemudian kita mengkonversikan nilai huruf dengan menggunakan if,elseif,else
        if ($total >= 90) $huruf = "A";
        elseif ($total >= 80) $huruf = "AB";
        elseif ($total >= 70) $huruf = "B";
        elseif ($total >= 60) $huruf = "BC";
        elseif ($total >= 50) $huruf = "C";
        elseif ($total >= 40) $huruf = "D";
        else $huruf = "E";

        $hasil = "
        
    <div class='hasil'>
        <h3>Hasil Perhitungan</h3>
        <p><strong>Nama Mahasiswa:</strong> $nama</p>
        <p><strong>Nilai Akhir:</strong> " . number_format($total, 2) . "</p>
        <p><strong>Nilai Huruf:</strong> $huruf</p>
    </div>";
    }
    ?>

    <div class="container">
        <h2>Perhitungan Nilai Akhir Kuliah</h2>
        <form method="POST">
            <label>Pilih Mahasiswa:</label>
            <select name="nama" required>
                <option value="">-- Pilih Mahasiswa --</option>
                <?php
                foreach ($mahasiswa as $mhs) {
                    echo "<option value='$mhs'>$mhs</option>";
                }
                ?>
            </select>

            <label>Nilai Kehadiran :</label>
            <input type="number" name="kehadiran" min="0" max="100" step="0.01" required>

            <label>Nilai Tugas :</label>
            <input type="number" name="tugas" min="0" max="100" step="0.01" required>

            <label>Nilai UTS :</label>
            <input type="number" name="uts" min="0" max="100" step="0.01" required>

            <label>Nilai UAS :</label>
            <input type="number" name="uas" min="0" max="100" step="0.01" required>

            <button type="submit">Hitung Nilai Akhir</button>
        </form>

        <?php echo $hasil; ?>
    </div>

</body>

</html>