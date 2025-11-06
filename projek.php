<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    h2 {
        color: #333;
    }

    form {
        background-color: #c0c0c0b0;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);

    }

    label {
        display: block;
        margin-bottom: 10px;
    }

    input,
    select,
    button {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .hasil {
        background-color: #f9f9f9;
        padding: 15px;
        border-radius: 10px;
        width: 400px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }
</style>

<body>
    <h2>Form Nilai Mahasiswa</h2>

    <?php
    //kita membuat array mahasiswa dan bobot nilai
    $mahasiswa = ["Gilang", "Satrio", "Jeri", "Reza"];
    $bobot = [
        "Kehadiran" => 10,
        "Tugas" => 20,
        "UTS" => 35,
        "UAS" => 35
    ];


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $kehadiran = $_POST['kehadiran'];
        $tugas = $_POST['tugas'];
        $uts = $_POST['uts'];
        $uas = $_POST['uas'];

        //untuk menghitung dari nilai total akhir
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

        echo "<div>
        <strong> Nama Mahasiswa: </strong> $nama <br>
        <strong> Total Nilai Akhir: </strong> $total <br>
        <strong> Nilai Huruf: </strong>  $huruf
        </div>";
    }
    ?>
    <form method="POST">
        <label for="nama">Pilih Mahasiswa:</label>
        <select name="nama" required>
            <option value="">-- Pilih --</option>
            <?php
            foreach ($mahasiswa as $m) {
                echo "<option value='$m'>$m</option>";
            }
            ?>
        </select>

        <label>Kehadiran :</label>
        <input type="number" name="kehadiran" min="0" max="100" step="0.01" required>

        <label>Tugas:</label>
        <input type="number" name="tugas" min="0" max="100" step="0.01" required>

        <label>UTS:</label>
        <input type="number" name="uts" min="0" max="100" step="0.01" required>

        <label>UAS:</label>
        <input type="number" name="uas" min="0" max="100" step="0.01" required>

        <button type="submit">Hitung Nilai Akhir</button>
    </form>
</body>

</html>