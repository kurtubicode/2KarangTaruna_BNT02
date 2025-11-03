<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>KARANG TARUNA BNT02</title>
  <!-- Favicon-->
  <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
  <!-- Font Awesome icons (free version)-->
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
  <!-- Google fonts-->
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
  <!-- Core theme CSS (includes Bootstrap)-->
  <link href="css/styles.css" rel="stylesheet" />

  <!-- Tambahan CSS efek zoom foto -->
  <style>
    /* === START: KODE CSS PERBAIKAN RESPONSIVE === */

    /* 1. MEMBUAT UKURAN FOTO PENGURUS JADI RESPONSIVE */
    /* GANTI BLOK CSS LAMA DENGAN YANG INI */
    .foto-ketua,
    .foto-wakil,
    .foto-sekretaris-bendahara,
    .foto-bidang,
    .foto-anggota {
      width: 100%;
      height: auto;
      aspect-ratio: 1 / 1;
      border-radius: 50%;
      object-fit: cover;
      object-position: center top;
      /* <-- INI DIA PERBAIKANNYA */
      background-color: #fff;
      padding: 8px;
      margin-left: auto;
      margin-right: auto;
      display: block;
    }

    /* Gunakan max-width untuk membatasi ukuran maksimal di layar besar (desktop) */
    .foto-ketua {
      max-width: 250px;
    }

    .foto-wakil {
      max-width: 230px;
    }

    .foto-sekretaris-bendahara {
      max-width: 210px;
    }

    .foto-bidang {
      max-width: 200px;
    }

    .foto-anggota {
      max-width: 190px;
    }

    /* 2. MEMBUAT GRID ANGGOTA JADI RESPONSIVE */
    .anggota-grid {
      display: grid !important;
      grid-template-columns: repeat(2, 1fr) !important;
      /* Default 2 kolom untuk mobile */
      gap: 20px !important;
      margin-top: 30px;
      text-align: center;
    }

    /* Aturan untuk layar tablet (lebar > 576px): 3 kolom */
    @media (min-width: 576px) {
      .anggota-grid {
        grid-template-columns: repeat(3, 1fr) !important;
      }
    }

    /* Aturan untuk layar desktop kecil (lebar > 768px): 4 kolom */
    @media (min-width: 768px) {
      .anggota-grid {
        grid-template-columns: repeat(4, 1fr) !important;
      }
    }

    /* Aturan untuk layar desktop besar (lebar > 992px): 5 kolom */
    @media (min-width: 992px) {
      .anggota-grid {
        grid-template-columns: repeat(5, 1fr) !important;
      }
    }

    .anggota-item {
      flex: none !important;
    }

    .anggota-item img {
      width: 100%;
      /* Lebar mengikuti kolom grid */
      max-width: 170px;
      /* Batas ukuran maksimal */
      height: auto;
      aspect-ratio: 1/1;
      border-radius: 50%;
      object-fit: cover;
      background-color: #fff;
      padding: 5px;
      margin-bottom: 8px;
    }

    /* === AKHIR DARI KODE PERBAIKAN === */


    /* [Kode CSS Asli Anda yang Lainnya Tetap di Bawah Ini] */

    /* Biar judul & foto tidak terlalu jauh */
    #team .section-heading {
      margin-bottom: 10px;
    }

    #team .section-subheading {
      margin-bottom: 30px;
    }

    .team-member img {
      transition: transform 0.3s ease;
    }

    .team-member img:hover {
      transform: scale(1.05);
      /* Sedikit disesuaikan */
    }

    .portfolio-item img {
      transition: transform 0.3s ease;
    }

    .portfolio-item img:hover {
      transform: scale(1.05);
      /* Sedikit disesuaikan */
    }

    .portfolio-caption {
      text-align: center;
      margin-top: 10px;
    }

    .portfolio-caption-heading {
      font-weight: bold;
    }

    .portfolio-item img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 8px;
    }

    /* Override bawaan template di bagian team */
    #team img,
    #team .team-member img {
      border-radius: 0 !important;
      box-shadow: none !important;
      border: none !important;
      background: none !important;
      padding: 0 !important;
    }

    /* === Tema Global Merah & Hitam === */
    body {
      background-color: #000;
      color: #fff;
    }

    /* Navbar transparan default */
    .navbar {
      background: transparent !important;
      position: fixed;
      width: 100%;
      z-index: 1000;
      transition: background 0.3s ease, box-shadow 0.3s ease;
    }

    .navbar .nav-link {
      color: #fff !important;
    }

    .navbar .nav-link:hover {
      color: #ff0000 !important;
    }

    /* Navbar saat discroll */
    .navbar.scrolled {
      background: linear-gradient(90deg, #000, #8B0000) !important;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Card */
    .card {
      background-color: #111;
      border: 1px solid #8B0000;
      color: #fff;
    }

    .card-title {
      color: #fff !important;
    }

    .card-text {
      color: #ddd;
    }

    /* Footer */
    .footer {
      background: linear-gradient(180deg, #8B0000, #000);
      color: #fff;
    }

    /* Section umum */
    .page-section {
      background-color: #000;
      color: #fff;
      padding: 80px 0;
    }

    .page-section .section-heading {
      color: #fff;
      font-weight: bold;
    }

    .page-section .section-subheading {
      color: #bbb;
    }

    /* Badge prestasi */
    .badge-warning {
      background: #FFD700;
      color: #333;
    }

    .badge-secondary {
      background: #C0C0C0;
      color: #333;
    }

    .badge-dark {
      background: #CD7F32;
      color: #fff;
    }
  </style>
</head>

<body id="page-top">
  <!-- Navigation-->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#page-top">
        <img src="assets/img/bnt02.png" alt="Logo BNT02" style="height:40px; margin-right:10px;" />
        <span class="fw-bold text-white">Karang Taruna BNT 02</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        Menu
        <i class="fas fa-bars ms-1"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
          <li class="nav-item"><a class="nav-link" href="#page-top">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">Profil</a></li>
          <li class="nav-item"><a class="nav-link" href="#logo">Logo</a></li>
          <li class="nav-item"><a class="nav-link" href="#team">Kepengurusan</a></li>
          <li class="nav-item"><a class="nav-link" href="#prestasi">Prestasi</a></li>
          <li class="nav-item"><a class="nav-link" href="#kreativitas">Kreativitas</a></li>
          <li class="nav-item"><a class="nav-link" href="#portfolio">Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="#aspirasi">Aspirasi</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Masthead-->
  <header class="masthead" style="background-image: url('assets/img/foto2.jpg')">
    <div class="container">
      <div class="masthead-subheading">Hallo Wargi Sadayana!</div>
      <div class="masthead-heading text-uppercase">berpikir bergerak berdampak</div>
      <a class="btn btn-primary btn-xl text-uppercase" href="#about">Lihat Profil</a>
    </div>
  </header>

  <!-- About-->
  <section class="page-section bg-black text-white" id="about">
    <div class="container">
      <div class="text-center">
        <h2 class="section-heading text-uppercase">Profil</h2>
        <h3 class="section-subheading text-muted">Sejarah Karang Taruna BNT 02</h3>
      </div>
    </div>
    <ul class="timeline">
      <li>
        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/bnt02.png" alt="..." /></div>
        <div class="timeline-panel">
          <div class="timeline-heading">
            <h4>SEJARAH</h4>
          </div>
          <div class="timeline-body">
            <p class="text-muted">
              Karang Taruna Indonesia BNT 02 di dirikan pada tahun 1982 di wilayah RW 02 Desa Cirangkong Kecamatan Cijambe Kabupaten Subang.
              Dengan Ketua Karang Taruna Pertama Bapak Ujang Sukarna. Pada Musyarawah Anggota yang dilaksanakan pada tahun 2024 di sepakati bahwa
              tanggal di dirikannya Karang Taruna BNT 02 adalah pada tanggal 28 Oktober 1982.
              Di dirikannya Karang Taruna BNT 02 ini bertujuan untuk menjadi motor penggerak kegiatan Kepemudaan serta kegiatan sosial yang ada
              di wilayah RW 02 Desa Cirangkong.
              Dengan mengedepankan semangat Perjuangan dan Kesatuan serta dengan menerapkan azaz kekeluargaan menjadi landasan dan alasan tetap
              eksisnya Karang Taruna BNT 02 hingga Sekarang.
            </p>
          </div>
        </div>
      </li>
      <li class="timeline-inverted">
        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/bnt02.png" alt="..." /></div>
        <div class="timeline-panel">
          <div class="timeline-heading">
            <h4>KABINET KATALISATOR</h4>
          </div>
          <div class="timeline-body">
            <p class="text-muted">katalisator sendiri diambil dari senyawa kimia katalis adalah zat yang mempercepat laju reaksi dalam. Katalisator sendiri adalah seseorang atau sesuatu yang mempercepat terjadinya suatu perubahan.</p>
          </div>
        </div>
      </li>
      <li>
        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/bnt02.png" alt="..." /></div>
        <div class="timeline-panel">
          <div class="timeline-heading">
            <h4>VISI</h4>
          </div>
          <div class="timeline-body">
            <p class="text-muted">KTI BNT 02 sebagai katalisator yang progresif dan bergerak secara inovatif untuk memberikan kontribusi maksimal</p>
          </div>
        </div>
      </li>
      <li class="timeline-inverted">
        <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/bnt02.png" alt="..." /></div>
        <div class="timeline-panel">
          <div class="timeline-heading">
            <h4>MISI</h4>
          </div>
          <div class="timeline-body">
            <ol class="text-muted">
              <li>Membangun kondisi internal yang berlandaskan kekeluargaan dan bernafaskan profesionalisme.</li>
              <li>Menjadi fasilitator pengembangan minat bakat, keilmuan, dan karakter pemuda-pemudi BNT 02 secara apresiatif dan suportif.</li>
              <li>Menciptakan kerjasama harmonis dengan pihak internal dan eksternal organisasi.</li>
              <li>Menjadi garda terdepan dalam menyiapkan nilai-nilai kebudayaan lokal.</li>
            </ol>
          </div>
        </div>
      </li>

    </ul>
    </div>
  </section>
  <!-- Filosofi Logo-->
  <section class="page-section bg-black text-white" id="logo">
    <div class="container">
      <div class="text-center">
        <h2 class="section-heading text-uppercase">Filosofi Logo</h2>
        <h3 class="section-subheading text-muted">Makna dari logo Karang Taruna BNT 02</h3>
        <!-- Logo -->
        <img src="assets/img/bnt02.png" alt="Logo BNT 02"
          class="img-fluid mb-4" style="max-width: 180px;" />
        <ul class="text-muted text-start d-inline-block" style="line-height:1.8;">
          <li>Simbol <b>LEBAH</b> bermakna produktif, kreatif, kerja sama, harmonis, bertanggung jawab, sinergis, dan berkesinambungan.</li>
          <li>Tulisan <b>"BERPIKIR BERGERAK BERDAMPAK"</b> adalah slogan KTI BNT 02.</li>
          <li>Simbol <b>BUNGA ASTER</b> melambangkan rasa kebijaksanaan, keyakinan, dan pengharapan.</li>
          <li>Simbol <b>LEBAH DAN BUNGA ASTER</b> menyatu merupakan simbol hubungan yang saling menguntungkan dengan segala pihak dan menciptakan hasil positif.</li>
          <li>Tulisan <b>"BRINKSK@ COMMUNITY"</b>, <b>"02"</b>, dan <b>"KARANG TARUNA INDONESIA"</b> sebagai identitas organisasi KTI BNT 02.</li>
          <li>Warna <b>HITAM</b> sebagai bentuk kewibawaan, kehormatan, kekuatan, dan kesan elegan.</li>
          <li>Warna <b>MERAH</b> sebagai bentuk keberanian, semangat agresif, dan penuh gairah.</li>
          <li>Warna <b>KUNING</b> sebagai bentuk kesejahteraan, kebahagiaan, optimisme, dan pencerahan kreativitas.</li>
        </ul>
      </div>
    </div>
  </section>
  <!-- Kepengurusan -->
  <section class="page-section bg-black text-white" id="team" style="padding:60px 0 40px 0;">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="section-heading text-uppercase">Kepengurusan</h2>
        <h3 class="section-subheading text-muted" style="margin-bottom:20px;">
          Struktur Organisasi Karang Taruna BNT 02
        </h3>
      </div>

      <?php
      include "koneksi.php";

      function tampilAnggota($result, $jabatanKhusus = '')
      {
        if (mysqli_num_rows($result) > 0) {
          echo '<div class="row justify-content-center mb-4">';

          while ($row = mysqli_fetch_assoc($result)) {
            $nama = htmlspecialchars($row['nama']);
            $jabatan = htmlspecialchars($row['jabatan']);
            $foto = htmlspecialchars($row['foto']);

            // mapping class foto berdasarkan jabatan
            switch ($jabatan) {
              case 'Ketua':
                $classFoto = 'foto-ketua';
                break;
              case 'Wakil Ketua':
                $classFoto = 'foto-wakil';
                break;
              case (preg_match('/Sekretaris/', $jabatan) ? true : false):
              case (preg_match('/Bendahara/', $jabatan) ? true : false):
                $classFoto = 'foto-sekretaris-bendahara';
                break;
              case (preg_match('/Bidang/', $jabatan) ? true : false):
                $classFoto = 'foto-bidang';
                break;
              default:
                $classFoto = 'foto-anggota';
                break;
            }

            echo '<div class="col-lg-3 col-sm-6 text-center mb-4">';
            echo "<img src='assets/img/team/$foto' alt='$nama' class='$classFoto' />";
            echo "<p class='text-muted mb-1 mt-2'>$jabatan</p>";
            echo "<h6>$nama</h6>";
            echo '</div>';
          }

          echo '</div>';
        }
      }


      // Ketua
      $ketua = mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE jabatan='Ketua'");
      tampilAnggota($ketua, true);

      // Wakil Ketua
      $wakil = mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE jabatan='Wakil Ketua'");
      tampilAnggota($wakil, true);

      // Sekretaris 1 & 2
      $sekretaris = mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE jabatan LIKE 'Sekretaris%' ORDER BY id ASC");
      tampilAnggota($sekretaris);

      // Bendahara 1 & 2
      $bendahara = mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE jabatan LIKE 'Bendahara%' ORDER BY id ASC");
      tampilAnggota($bendahara);

      // Bidang Keorganisasian & Kaderisasi
      $bidang_kader = mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE jabatan='Bidang Keorganisasian & Kaderisasi' ORDER BY id ASC");
      tampilAnggota($bidang_kader);

      // Bidang Keagamaan & Sosial (satu baris)
      $bidang_gabungan1 = mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    WHERE jabatan IN ('Bidang Keagamaan','Bidang Sosial') ORDER BY id ASC");
      tampilAnggota($bidang_gabungan1);

      // Bidang Kominfo & Seni Budaya (satu baris)
      $bidang_gabungan2 = mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    WHERE jabatan IN ('Bidang Kominfo','Bidang Seni & Budaya') ORDER BY id ASC");
      tampilAnggota($bidang_gabungan2);

      // Bidang Olahraga & Ekonomi (1 baris)
      $bidang_gabungan3 = mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    WHERE jabatan IN ('Bidang Olahraga','Bidang Ekonomi') ORDER BY id ASC");
      tampilAnggota($bidang_gabungan3);

      // Bidang Pemberdayaan Perempuan (sendiri)
      $bidang_perempuan = mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE jabatan='Bidang Pemberdayaan Perempuan' ORDER BY id ASC");
      tampilAnggota($bidang_perempuan);

      // Anggota biasa (urut nama A-Z)
      $anggota = mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    WHERE jabatan='Anggota' ORDER BY nama ASC");

      if (mysqli_num_rows($anggota) > 0) {
        echo '<div class="anggota-grid">';
        while ($row = mysqli_fetch_assoc($anggota)) {
          $nama = htmlspecialchars($row['nama']);
          $jabatan = htmlspecialchars($row['jabatan']);
          $foto = htmlspecialchars($row['foto']);

          echo '<div class="anggota-item">';
          echo "<img src='assets/img/team/$foto' alt='$nama' class='foto-anggota' />";
          echo "<p class='text-muted mb-1 mt-2'>$jabatan</p>";
          echo "<h6>$nama</h6>";
          echo '</div>';
        }
        echo '</div>';
      }


      ?>
    </div>
  </section>



  <!-- Prestasi -->
  <section class="page-section bg-black text-white" id="prestasi">
    <div class="container">
      <div class="text-center">
        <h2 class="section-heading text-uppercase">Prestasi</h2>
        <h3 class="section-subheading text-muted">Pencapaian Karang Taruna BNT 02</h3>
      </div>
      <div class="row">
        <?php
        include "koneksi.php";

        $result = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id DESC");

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            // Tentukan medali & warna badge
            $medali = "🏅"; // default
            $class = "badge-secondary"; // default
            $badge = "Peserta";

            if ($row['juara'] == 1) {
              $medali = "🥇";
              $class = "badge-warning";
              $badge = "Juara 1";
            } elseif ($row['juara'] == 2) {
              $medali = "🥈";
              $class = "badge-secondary";
              $badge = "Juara 2";
            } elseif ($row['juara'] == 3) {
              $medali = "🥉";
              $class = "badge-dark";
              $badge = "Juara 3";
            }
        ?>
            <div class="col-lg-4 col-sm-6 mb-4">
              <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                  <div class="mb-2" style="font-size:50px;"><?= $medali ?></div>
                  <h5 class="card-title text-dark">
                    <?= htmlspecialchars($row['judul']) ?>
                  </h5>
                  <span class="badge <?= $class ?>"><?= $badge ?></span>
                  <?php if (!empty($row['keterangan'])): ?>
                    <p class="card-text text-muted mt-2"><?= nl2br(htmlspecialchars(substr($row['keterangan'], 0, 100))) ?>...</p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
        <?php
          }
        } else {
          echo '<div class="col-12 text-center text-muted"><p>Belum ada prestasi.</p></div>';
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Tambahkan CSS badge di atas di file styles.css atau di <style> -->
  <style>
    .badge-warning {
      background: #FFD700;
      color: #333;
    }

    /* emas */
    .badge-secondary {
      background: #C0C0C0;
      color: #333;
    }

    /* perak */
    .badge-dark {
      background: #CD7F32;
      color: #fff;
    }

    /* perunggu */
  </style>

  <!-- Kreativitas -->
  <section class="page-section bg-black text-white" id="kreativitas">
    <div class="container">
      <div class="text-center">
        <h2 class="section-heading text-uppercase">Kreativitas</h2>
        <h3 class="section-subheading text-muted">Artikel, Cerpen, Puisi, dan Karya Anggota Karang Taruna BNT 02</h3>
      </div>

      <!-- Filter Kategori -->
      <div class="text-center mb-4">
        <form method="get" action="#kreativitas">
          <select name="kategori" onchange="this.form.submit()" class="form-select w-auto mx-auto">
            <option value="">Semua Kategori</option>
            <option value="Puisi" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'Puisi') ? 'selected' : '' ?>>Puisi</option>
            <option value="Cerpen" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'Cerpen') ? 'selected' : '' ?>>Cerpen</option>
            <option value="Artikel" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'Artikel') ? 'selected' : '' ?>>Artikel</option>
            <option value="Lagu" <?= (isset($_GET['kategori']) && $_GET['kategori'] == 'lagu') ? 'selected' : '' ?>>Lagu</option>
          </select>
        </form>
      </div>

      <div class="row">
        <?php
        include "koneksi.php";

        // Ambil kategori dari dropdown
        $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

        if ($kategori != '') {
          $query = "SELECT * FROM kreativitas WHERE kategori='$kategori' ORDER BY tanggal DESC";
        } else {
          $query = "SELECT * FROM kreativitas ORDER BY tanggal DESC";
        }

        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-lg-4 col-sm-6 mb-4">
              <div class="card shadow-sm h-100">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($row['kategori']) ?>: <?= htmlspecialchars($row['judul']) ?></h5>
                  <h5 class="card-title">
                    karya : <?= htmlspecialchars($row['karya']) ?>
                  </h5>
                  <p class="card-text text-muted"><?= nl2br(htmlspecialchars(substr($row['deskripsi'], 0, 120))) ?>...</p>
                  <a href="kreativitas_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                </div>
              </div>
            </div>
        <?php
          }
        } else {
          echo '<div class="col-12 text-center text-muted"><p>Belum ada karya di kategori ini.</p></div>';
        }
        ?>
      </div>
    </div>
  </section>


  <!-- Kegiatan -->
  <section class="page-section bg-black text-white" id="portfolio">
    <div class="container">
      <div class="text-center">
        <h2 class="section-heading text-uppercase">Kegiatan</h2>
        <h3 class="section-subheading text-muted">Dokumentasi kegiatan terbaru</h3>
      </div>
      <div class="row">
        <?php
        include "koneksi.php";
        $result = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal DESC");

        if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-lg-4 col-sm-6 mb-4">
              <div class="portfolio-item card shadow-sm border-0 overflow-hidden">
                <img class="img-fluid"
                  src="assets/img/kegiatan/<?= htmlspecialchars($row['foto']); ?>"
                  alt="<?= htmlspecialchars($row['judul']); ?>"
                  style="height:250px; width:100%; object-fit:cover;" />
                <div class="portfolio-caption p-3 bg-dark text-white">
                  <div class="portfolio-caption-heading"><?= htmlspecialchars($row['judul']); ?></div>
                  <div class="portfolio-caption-subheading small">
                    <?= date("d M Y", strtotime($row['tanggal'])); ?>
                  </div>
                </div>
              </div>
            </div>
        <?php
          }
        } else {
          echo "<p class='text-center text-muted'>Belum ada kegiatan.</p>";
        }
        ?>
      </div>
    </div>
  </section>


  <!-- Ruang Aspirasi -->
  <section class="page-section bg-black text-white" id="aspirasi">
    <div class="container">
      <div class="text-center">
        <h2 class="section-heading text-uppercase">Ruang Aspirasi</h2>
        <h3 class="section-subheading text-muted">Sampaikan saran, kritik, atau aspirasi Anda untuk Karang Taruna BNT 02</h3>
      </div>

      <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
          <!-- Form Pengunjung -->
          <form action="simpan_aspirasi.php" method="post">
            <div class="form-group mb-3">
              <input class="form-control" type="text" name="nama" placeholder="Nama Anda" required />
            </div>
            <div class="form-group mb-3">
              <input class="form-control" type="email" name="email" placeholder="Email Anda" required />
            </div>
            <div class="form-group mb-3">
              <textarea class="form-control" name="pesan" rows="5" placeholder="Tulis aspirasi Anda..." required></textarea>
            </div>
            <div class="text-center">
              <button class="btn btn-primary btn-xl text-uppercase" type="submit">
                Kirim Aspirasi
              </button>
            </div>
          </form>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h4 class="text-center mb-4">Aspirasi Terbaru</h4>
          <?php
          include "koneksi.php";
          $result = mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE status='approved' ORDER BY tanggal DESC LIMIT 5");
          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
          ?>
              <div class="card mb-3 shadow-sm">
                <div class="card-body">
                  <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($row['nama']); ?>
                    <small><?= date("d M Y H:i", strtotime($row['tanggal'])); ?></small>
                  </h6>
                  <p class="card-text"><?= nl2br(htmlspecialchars($row['pesan'])); ?></p>
                </div>
              </div>
          <?php
            }
          } else {
            echo "<p class='text-center text-muted'>Belum ada aspirasi yang dikirim.</p>";
          }
          ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer-->
  <footer class="footer py-4 bg-dark text-white">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-4 text-lg-start">BRINKSK@COMMUNITY</div>
        <div class="col-lg-4 my-3 my-lg-0">
          <a class="btn btn-danger btn-social mx-2"
            href="https://www.tiktok.com/@brinkska02?is_from_webapp=1&sender_device=pc"
            target="_blank" aria-label="TikTok">
            <i class="fab fa-tiktok"></i>
          </a>
          <a class="btn btn-danger btn-social mx-2"
            href="https://www.instagram.com/kti_bnt_02?utm_source=ig_web_button_share_sheet&igsh=MTNkeWszOXU0NjFkbw=="
            target="_blank" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a class="btn btn-danger btn-social mx-2" href="https://www.youtube.com/channel/UCSQ6PIVSq-9VHiA1JFhs3Cw"
            target="_blank" aria-label="YouTube">
            <i class="fab fa-youtube"></i>
          </a>
        </div>
        <div class="col-lg-4 text-lg-end">BNT HAYU! BNT SALUYU!</div>
      </div>
    </div>
  </footer>
  <!-- Bootstrap core JS-->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Core theme JS-->
  <script src="js/scripts.js"></script>
  <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
  <!-- * *                               SB Forms JS                               * *-->
  <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
  <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
  <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const navbar = document.querySelector(".navbar");
      const masthead = document.querySelector(".masthead");

      function updateNavbar() {
        if (masthead && window.scrollY < masthead.offsetHeight - 50) {
          navbar.classList.remove("scrolled"); // transparan
        } else {
          navbar.classList.add("scrolled"); // gradien
        }
      }

      updateNavbar();
      window.addEventListener("scroll", updateNavbar);
    });
  </script>
</body>

</html>