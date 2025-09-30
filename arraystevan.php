<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari input form
    $namaPanggilan = $_POST['nama_panggilan'];
    $namaAsli      = $_POST['nama_asli'];
    $umur          = $_POST['umur'];

    // Gabungkan & format dengan array_map
    $data = [];
    for ($i = 0; $i < count($namaPanggilan); $i++) {
        $data[] = [
            "nama_panggilan" => $namaPanggilan[$i],
            "nama_asli"      => $namaAsli[$i],
            "umur"           => $umur[$i] . " tahun"
        ];
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Hasil Input</title>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #74ebd5, #ACB6E5);
                padding: 30px;
                margin: 0;
            }
            h2 {
                text-align: center;
                color: #fff;
                margin-bottom: 25px;
            }
            .container {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                max-width: 1100px;
                margin: auto;
            }
            .card {
                background: #ffffffcc;
                border-radius: 12px;
                padding: 20px;
                box-shadow: 0 5px 18px rgba(0,0,0,0.1);
                transition: transform 0.3s, box-shadow 0.3s;
                backdrop-filter: blur(8px);
            }
            .card:hover {
                transform: translateY(-6px);
                box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            }
            .card h3 {
                margin: 0;
                color: #3a7bd5;
                font-weight: 600;
            }
            .card p {
                margin: 6px 0;
                color: #333;
            }
            .btn-back {
                display: block;
                margin: 25px auto;
                padding: 12px 30px;
                background: #3a7bd5;
                color: #fff;
                border-radius: 6px;
                text-decoration: none;
                transition: background 0.3s;
                text-align: center;
                width: 140px;
            }
            .btn-back:hover {
                background: #2a62a5;
            }
        </style>
    </head>
    <body>
        <h2>Hasil Input Data</h2>
        <div class="container">
            <?php foreach ($data as $row) { ?>
                <div class="card">
                    <h3><?= htmlspecialchars($row['nama_panggilan']) ?></h3>
                    <p><b>Nama Asli:</b> <?= htmlspecialchars($row['nama_asli']) ?></p>
                    <p><b>Umur:</b> <?= htmlspecialchars($row['umur']) ?></p>
                </div>
            <?php } ?>
        </div>
        <a href="" class="btn-back">Kembali</a>
    </body>
    </html>
    <?php
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Form Input</title>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #74ebd5, #ACB6E5);
                padding: 30px;
                margin: 0;
            }
            form {
                width: 90%;
                max-width: 950px;
                margin: auto;
                background: #ffffffcc;
                padding: 25px;
                border-radius: 12px;
                box-shadow: 0 6px 20px rgba(0,0,0,0.15);
                backdrop-filter: blur(10px);
            }
            h2 {
                text-align: center;
                margin-bottom: 15px;
                color: #333;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
                overflow: hidden;
                border-radius: 8px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 12px;
                text-align: center;
            }
            th {
                background: #3a7bd5;
                color: white;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            input[type="text"], input[type="number"] {
                width: 90%;
                padding: 8px;
                border: 1px solid #ccc;
                border-radius: 6px;
                outline: none;
                transition: all 0.3s;
            }
            input[type="text"]:focus, input[type="number"]:focus {
                border-color: #3a7bd5;
                box-shadow: 0 0 6px rgba(58,123,213,0.5);
            }
            button {
                display: block;
                margin: 20px auto;
                padding: 12px 30px;
                font-size: 16px;
                border: none;
                border-radius: 6px;
                background: #3a7bd5;
                color: white;
                cursor: pointer;
                transition: background 0.3s;
            }
            button:hover {
                background: #2a62a5;
            }
        </style>
    </head>
    <body>
        <form method="post">
            <h2>Input Data 10 Orang</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Panggilan</th>
                    <th>Nama Asli</th>
                    <th>Umur</th>
                </tr>
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><input type="text" name="nama_panggilan[]" required></td>
                        <td><input type="text" name="nama_asli[]" required></td>
                        <td><input type="number" name="umur[]" required></td>
                    </tr>
                <?php } ?>
            </table>
            <button type="submit">Simpan</button>
        </form>
    </body>
    </html>
    <?php
}
?>
