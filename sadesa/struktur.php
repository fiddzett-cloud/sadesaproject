 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <style>
        
.org-section {
    padding: 40px 20px;
    text-align: center;
}

.org-title {
    font-size: 28px;
    margin-bottom: 30px;
    font-weight: 700;
    color: #003366;
    /* biru desa */
}

.org-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    max-width: 1100px;
    margin: auto;
}

.org-box {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
    transition: 0.3s ease;
}

.org-box:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 16px rgba(0, 0, 0, 0.15);
}

.org-photo {
    width: 100%;
    height: 220px;
    border-radius: 12px;
    object-fit: cover;
    margin-bottom: 15px;
}

.org-role {
    font-size: 18px;
    font-weight: 600;
    color: #0055aa;
    margin-bottom: 5px;
}

.org-name {
    font-size: 16px;
    font-weight: 400;
    color: #333;
}

        </style>
    <section class="org-section">
        <h2 class="org-title">Struktur Organisasi Desa</h2>

        <div class="org-grid">

            <!-- Kepala Desa -->
            <div class="org-box">
                <img src="img/pakades.jpg" class="org-photo">
                <h3 class="org-role">Kepala Desa</h3>
                <p class="org-name">Andri yanto</p>
            </div>

            <!-- Sekretaris Desa -->
            <div class="org-box">
                <img src="img/pasekretaris.jpg" class="org-photo">
                <h3 class="org-role">Sekretaris Desa</h3>
                <p class="org-name">Dudi Suryadi</p>
            </div>

            <!-- Kaur Umum -->
            <div class="org-box">
                <img src="img/kaurumum.jpg" class="org-photo">
                <h3 class="org-role">Kaur Umum</h3>
                <p class="org-name">Lisyanti</p>
            </div>

            <!-- Kaur Keuangan -->
            <div class="org-box">
                <img src="img/kaurkeuangan.jpg" class="org-photo">
                <h3 class="org-role">Kaur Keuangan</h3>
                <p class="org-name">Elin Herliani</p>
            </div>

        </div>
    </section>
 </body>
 </html> 