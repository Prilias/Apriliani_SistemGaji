<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Gaji Karyawan</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #a8edea, #fed6e3);
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-top: 30px;
        }

        form {
            background: white;
            width: 350px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        label {
            font-weight: bold;
            color: #555;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        input[type="submit"] {
            background-color: #6a5acd;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #483d8b;
        }

        .hasil {
            background: #ffffffaa;
            width: 400px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            font-size: 15px;
        }

        .hasil b {
            color: #222;
        }

        hr {
            border: none;
            height: 1px;
            background-color: #ddd;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <h2>💼 Hitung Gaji Karyawan</h2>

    <form method="post">
        <label>Nama Karyawan:</label><br>
        <input type="text" name="nama" required><br>

        <label>Jumlah Tidak Hadir (hari):</label><br>
        <input type="number" name="tidak_hadir" min="0" required><br>

        <input type="submit" name="hitung" value="Hitung Gaji">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $nama = $_POST['nama'];
        $tidak_hadir = $_POST['tidak_hadir'];
        $gaji_pokok = 3000000;

        function hitungGaji($nama, $gaji_pokok, $tidak_hadir) {
            $pot_kehadiran = $tidak_hadir * 85000;
            $gaji_bersih = $gaji_pokok - $pot_kehadiran;

            if ($tidak_hadir == 0) {
                $bonus = 50000;
                $gaji_bersih += $bonus;
                $keterangan = "🌟 Keren! Pertahankan kehadirannya!";
            } elseif ($tidak_hadir > 5) {
                $bonus = 0;
                $keterangan = "💪 Semangat! Tingkatkan kedisiplinanmu.";
            } elseif ($tidak_hadir > 0) {
                $bonus = 0;
                $keterangan = "⚡ Ayo rajin lagi ya ke kantor!";
            } else {
                $bonus = 0;
                $keterangan = "-";
            }

            echo "<div class='hasil'>";
            echo "<b>Nama:</b> $nama <br>";
            echo "Tidak Hadir: $tidak_hadir hari<br>";
            echo "Total Potongan: Rp " . number_format($pot_kehadiran, 0, ',', '.') . "<br>";
            echo "Bonus: Rp " . number_format($bonus, 0, ',', '.') . "<br>";
            echo "<b>Gaji Bersih:</b> Rp " . number_format($gaji_bersih, 0, ',', '.') . "<br>";
            echo "Keterangan: $keterangan <br>";
            echo "</div>";
        }

        hitungGaji($nama, $gaji_pokok, $tidak_hadir);
    }
    ?>
</body>
</html>