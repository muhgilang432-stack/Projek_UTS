<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Nilai Mahasiswa</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <h5>Nama:Muhamad Gilang Ramadan</h5>
    <h5>Mata Kuliah:WEB 2</h5>
    <h5>Prodi:TRPL</h5>

    <div class="container py-5">
        <h2 class="text-center mb-4 text-primary">Form Nilai Mahasiswa</h2>

        <?php
        // Array mahasiswa dan bobot nilai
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

            // Hitung total nilai akhir
            $total = ($kehadiran * $bobot["Kehadiran"] / 100) +
                ($tugas * $bobot["Tugas"] / 100) +
                ($uts * $bobot["UTS"] / 100) +
                ($uas * $bobot["UAS"] / 100);

            // Konversi nilai huruf
            if ($total >= 90) $huruf = "A";
            elseif ($total >= 80) $huruf = "AB";
            elseif ($total >= 70) $huruf = "B";
            elseif ($total >= 60) $huruf = "BC";
            elseif ($total >= 50) $huruf = "C";
            elseif ($total >= 40) $huruf = "D";
            else $huruf = "E";

            echo "
            <div class='alert alert-info mt-4 shadow-sm'>
                <h5>Hasil Perhitungan</h5>
                <p><strong>Nama Mahasiswa:</strong> $nama</p>
                <p><strong>Total Nilai Akhir:</strong> $total</p>
                <p><strong>Nilai Huruf:</strong> $huruf</p>
            </div>";
        }
        ?>



        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Pilih Mahasiswa:</label>
                        <select name="nama" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php
                            foreach ($mahasiswa as $m) {
                                echo "<option value='$m'>$m</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kehadiran:</label>
                        <input type="number" name="kehadiran" class="form-control" min="0" max="100" step="0.01"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tugas:</label>
                        <input type="number" name="tugas" class="form-control" min="0" max="100" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">UTS:</label>
                        <input type="number" name="uts" class="form-control" min="0" max="100" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">UAS:</label>
                        <input type="number" name="uas" class="form-control" min="0" max="100" step="0.01" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Hitung Nilai Akhir</button>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>