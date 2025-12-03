<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Sadesa</title>

    <style>
        /* === GLOBAL === */
        body {
            margin: 0;
            padding: 0;
            font-family: "Inter", sans-serif;
            background: #f4f7fc;
        }

        img {
            display: block;
            margin: 30px auto 10px;
        }

        /* === ABOUT === */
        .about {
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .feature-box {
            background: white;
            max-width: 900px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            text-align: center;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .feature-box h2 {
            font-size: 32px;
            color: #0d47a1;
            margin-bottom: 20px;
        }

        .feature-box p {
            font-size: 18px;
            line-height: 1.6;
            color: #263238;
            text-align: justify;
        }
    </style>
</head>

<body>

    <img src="img/logo.png" alt="Gambar Desa" width="80">

    <!-- About Section -->
    <section id="tentang" class="about">
        <div class="feature-box">
            <h2>Tentang Sadesa</h2>
            <p>
                Sadesa (Sistem Administrasi Desa) adalah platform digital yang dirancang untuk membantu pemerintah desa 
                dalam mengelola pelayanan administrasi secara cepat, mudah, dan transparan. Website ini dibangun untuk 
                mendukung modernisasi layanan desa sehingga masyarakat dapat mengakses informasi dan melakukan pengajuan 
                dokumen tanpa perlu datang langsung ke kantor desa.
                <br><br>
                Sadesa hadir untuk menciptakan pemerintahan yang efisien, terstruktur, dan terbuka, serta mempermudah 
                warga dalam memperoleh layanan administrasi kapan saja dan di mana saja.
            </p>
        </div>
    </section>

</body>
</html>
