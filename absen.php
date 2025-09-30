<?php
// Jika form dikirim
if (isset($_POST['submit'])) {
    echo "<h2>Hasil Absensi</h2>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr><th>No</th><th>Nama</th><th>Panggilan</th><th>Umur</th><th>Alamat</th><th>Keterangan</th></tr>";

    foreach ($_POST['absen'] as $no => $ket) {
        $nama = $_POST['nama'][$no];
        $panggilan = $_POST['panggilan'][$no];
        $umur = $_POST['umur'][$no];
        $alamat = $_POST['alamat'][$no];
        echo "<tr>
                <td>".($no+1)."</td>
                <td>$nama</td>
                <td>$panggilan</td>
                <td>$umur Tahun</td>
                <td>$alamat</td>
                <td>$ket</td>
              </tr>";
    }
    echo "</table>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Kelas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #89f7fe, #66a6ff);
            text-align: center;
            padding: 20px;
        }
        table {
            margin: auto;
            background: #fff;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }
        th, td {
            padding: 10px 15px;
        }
        th {
            background: #66a6ff;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        input[type=submit] {
            margin-top: 15px;
            padding: 10px 20px;
            border: none;
            background: #66a6ff;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background: #4a8fe2;
        }
    </style>
</head>
<body>
    <h1>Absensi Kelas</h1>
    <form method="post">
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Panggilan</th>
                <th>Umur</th>
                <th>Alamat</th>
                <th>Keterangan</th>
            </tr>
            <?php
            // Data siswa: Nama, Panggilan, Umur, Alamat
            $siswa = [
                ["Andi Setiawan", "Andi", 15, "Jl. Merpati No. 1"],
                ["Budi Santoso", "Budi", 16, "Jl. Kenari No. 2"],
                ["Citra Dewi", "Citra", 15, "Jl. Anggrek No. 3"],
                ["Dewi Lestari", "Dewi", 17, "Jl. Melati No. 4"],
                ["Eka Pratama", "Eka", 16, "Jl. Mawar No. 5"],
                ["Fajar Nugraha", "Fajar", 15, "Jl. Cendrawasih No. 6"],
                ["Gita Laras", "Gita", 16, "Jl. Flamboyan No. 7"],
                ["Hadi Prasetyo", "Hadi", 17, "Jl. Cemara No. 8"],
                ["Indah Permata", "Indah", 15, "Jl. Kamboja No. 9"],
                ["Joko Susilo", "Joko", 16, "Jl. Dahlia No. 10"]
            ];

            foreach ($siswa as $no => $data) {
                $nama = $data[0];
                $panggilan = $data[1];
                $umur = $data[2];
                $alamat = $data[3];
                echo "<tr>
                        <td>".($no+1)."</td>
                        <td>
                            $nama
                            <input type='hidden' name='nama[$no]' value='$nama'>
                        </td>
                        <td>
                            $panggilan
                            <input type='hidden' name='panggilan[$no]' value='$panggilan'>
                        </td>
                        <td>
                            $umur
                            <input type='hidden' name='umur[$no]' value='$umur'>
                        </td>
                        <td>
                            $alamat
                            <input type='hidden' name='alamat[$no]' value='$alamat'>
                        </td>
                        <td>
                            <select name='absen[$no]'>
                                <option value='Hadir'>Hadir</option>
                                <option value='Izin'>Izin</option>
                                <option value='Sakit'>Sakit</option>
                                <option value='Alpa'>Alpa</option>
                            </select>
                        </td>
                      </tr>";
            }
            ?>
        </table>
        <input type="submit" name="submit" value="Simpan Absensi">
    </form>
</body>
</html>
