<?php
    if (!isset($_SESSION['registrasi'])) {
        $_SESSION['registrasi'] = [];
    }

    if (isset($_POST['submit'])) {
        $NamaDepan = $_POST['nama_depan'];
        $NamaBelakang = $_POST['nama_belakang'];
        $Umur = $_POST['umur'];
        $AsalKota = $_POST['asal_kota'];

        $_SESSION['registrasi'][] = [
            'nama_depan' => $NamaDepan,
            'nama_belakang' => $NamaBelakang,
            'umur' => $Umur,
            'asal_kota' => $AsalKota
        ];
    }

    if (isset($_GET['hapus'])) {
        session_destroy();
        header("Location: daftar.php");
        exit;
    }
?>

<html>
    <head>
        <title>::Data Registrasi::</title>
        <style type="text/css">
            body{
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background-size: cover;
                background-image: url("https://cdn.arstechnica.net/wp-content/uploads/2023/06/bliss-update-1440x960.jpg");
                font-family: Arial, Helvetica, sans-serif;
                margin: 0;
                padding: 20px;
            }
            .container{
                background-color: white;
                border: 3px solid grey;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                max-width: 600px;
                width: 100%;
            }
            h1{
                text-align: center;
                color: #333;
                margin-bottom: 30px;
                font-size: 28px;
            }
            .success-message{
                background-color: #d4edda;
                color: #155724;
                padding: 15px;
                margin-bottom: 20px;
                border: 1px solid #c3e6cb;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }
            table{
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            th, td{
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
            th{
                background-color: #f8f9fa;
                font-weight: bold;
                color: #333;
                width: 30%;
            }
            td{
                color: #666;
            }
            .back-button{
                text-align: center;
                margin-top: 20px;
            }
            .back-button a{
                background-color: #007bff;
                color: white;
                padding: 12px 24px;
                text-decoration: none;
                border-radius: 5px;
                display: inline-block;
                transition: background-color 0.3s;
            }
            .back-button a:hover{
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="container">

            <?php
                if(isset($_POST['submit']) && $Umur < 10){
            ?>
                    <div>
                        <h2 style="text-align: center; color: #dc3545;">Error: Umur tidak valid</h2>
                        <p style="text-align: center; color: #dc3545;">Umur harus 10 tahun atau lebih.</p>
                        <div class="back-button">
                            <a href="index.html">Kembali ke Form Registrasi</a>
                        </div>
                    </div>
            <?php
                    exit;
                }
            ?>

            <h1>Data Registrasi User</h1>
            
            <?php if (isset($_POST['submit'])): ?>
                <div class="success-message">
                    Registrasi Berhasil!
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Umur</th>
                            <th>Asal Kota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $Nomor = 1;
                            foreach ($_SESSION['registrasi'] as $data):
                                $Umur = (int)$data['umur'];

                                for ($i = 1; $i <= $Umur; $i++) {
                                    if ($i % 2 == 0 && $i != 4 && $i != 8) {
                        ?>
                            <tr>
                                <td><?php echo $i ?></td>
                                <td><?php echo htmlspecialchars($NamaDepan . ' ' . $NamaBelakang); ?></td>
                                <td><?php echo htmlspecialchars($Umur); ?></td>
                                <td><?php echo htmlspecialchars($AsalKota); ?></td>
                            </tr>
                        <?php
                                    }
                                }
                            endforeach;
                        ?>
                    </tbody>
                </table>
                
                <div class="back-button">
                    <a href="index.html">Kembali ke Form Registrasi</a>
                </div>
            <?php else: ?>
                <div style="text-align: center; color: #dc3545; padding: 20px;">
                    <h3>Error: Data tidak ditemukan</h3>
                    <p>Silakan isi form registrasi terlebih dahulu.</p>
                    <div class="back-button">
                        <a href="index.html">Kembali ke Form Registrasi</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </body>
</html>
