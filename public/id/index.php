<?php include 'koneksi.php';

// Set locale Indonesia
setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian_indonesia.1252');

function formatTanggalIndonesia($tanggal) {
    // Ubah ke objek DateTime
    $date = new DateTime($tanggal);

    // Daftar nama bulan dalam bahasa Indonesia
    $bulanIndo = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    $hari = $date->format('j'); // tanpa leading zero
    $bulan = $bulanIndo[(int)$date->format('n')];
    $tahun = $date->format('Y');

    return $hari . ' ' . $bulan . ' ' . $tahun;
}



// Query untuk ambil jadwal yang peserta < quota, urut berdasarkan tanggal naik, limit 5
$sql = "SELECT
    schedules.*,
    rooms.name AS room_name
FROM schedules
JOIN rooms ON schedules.room_id = rooms.id
WHERE schedules.participants < schedules.quota
  AND schedules.deleted_at IS NULL
  AND schedules.date >= NOW() -- hanya ambil jadwal mulai dari sekarang ke depan
ORDER BY schedules.date ASC
LIMIT 5";
$result = $conn->query($sql);

// Cek dan ambil data
$schedules = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>UPA Bahasa | Universitas Trunojoyo Madura</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">
<!--

TemplateMo 562 Space Dynamic

https://templatemo.com/tm-562-space-dynamic

-->
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="" class="logo">
              <!-- <h4>Spac<span>Dyna</span></h4> -->
              <img src="assets/images/logo.png" class="img-responsive">
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li class="scroll-to-section"><a href="#top" class="active">Beranda</a></li>
              <li class="scroll-to-section"><a href="#about">Cara Kerja</a></li>
              <li class="scroll-to-section"><a href="#services">TEAP</a></li>
              <li class="scroll-to-section"><a href="#toeic">Jadwal</a></li>
              <li class="scroll-to-section"><a href="#portfolio">Sertifikat</a></li>
              <li class="scroll-to-section"><a href="#contact">Hubungi Kami</a></li>
              <li class="scroll-to-section"><div class="main-red-button"><a href="http://localhost:8000/login">Masuk</a></div></li>
            </ul>
            <a class='menu-trigger'>
                <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center">
              <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                <h6>Selamat datang di UPA Bahasa</h6>

                <h2>Certificate<em> of </em> <span>Registration </span>Management of Language Center</h2>
                <p>UPA Pusat Bahasa berdiri sejak 1989 sebagai Lab. Bahasa Unibang. Setelah Unibang menjadi Universitas Trunojoyo Madura pada 2001, Lab. Bahasa menjadi UPA Pusat Bahasa yang kini melayani civitas UTM dan masyarakat umum. Sudah punya akun? <a rel="nofollow" href="http://localhost:8000/login" target="_parent">Login Sekarang</a> untuk mulai ujian dan dapatkan sertifikat.</p>
                    <a href="http://localhost:8000/register"><button type="button" class="btn btn-primary btn-md">Daftar TEAP</button></a>
                </form>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="assets/images/banner-right-image.png" alt="team meeting">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="about" class="about-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <img src="assets/images/about-left-image.png" alt="person graphic">
          </div>
        </div>
        <div class="col-lg-8 align-self-center">
          <div class="services">
            <div class="row">
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                  <div class="icon">
                    <img src="assets/images/service-icon-01.png" alt="reporting">
                  </div>
                  <div class="right-text">
                    <h4>1. Buat Akun </h4>
                    <p>Daftar dengan menggunakan nomor whatsapp yang aktif</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                  <div class="icon">
                    <img src="assets/images/service-icon-02.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>2. Melakukan Pendaftaran</h4>
                    <p>Pilih jadwal ujian, dan melakukan pembayaran </p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">
                  <div class="icon">
                    <img src="assets/images/service-icon-03.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>3. Kerjakan Ujian</h4>
                    <p>Kerjakan ujian dengan token yang valid. Gapai nilai tertinggi di semua kategori</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="1.1s">
                  <div class="icon">
                    <img src="assets/images/service-icon-04.png" alt="">
                  </div>
                  <div class="right-text">
                    <h4>4. Dapatkan Sertifikat</h4>
                    <p>Lihat hasil ujian dan dapatkan sertifikat disetiap ujian yang kamu ikuti</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="services" class="our-services section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center  wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
          <div class="left-image">
            <img src="assets/images/teap.png" style="border-radius: 13%;" alt="">
          </div>
        </div>
        <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
          <div class="section-heading">
            <h2><em>TEAP Bahasa Inggris</em></h2>
            <p>TEAP <i>Test of English for Academic Purposes</i> adalah tes kemampuan bahasa Inggris yang dirancang khusus untuk mengukur keterampilan berbahasa Inggris dalam konteks akademik. Tes ini digunakan untuk mengetahui sejauh mana peserta mampu memahami, menggunakan, serta menganalisis bahasa Inggris dalam kegiatan perkuliahan, seperti membaca teks akademik, menulis esai, mendengarkan materi kuliah, dan berbicara dalam diskusi kelas.</p>
          </div>
          <!-- <div class="row">
            <div class="col-lg-12">
              <div class="first-bar progress-skill-bar">
                <h4>Listening Comprehension</h4>
                <span>68</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="second-bar progress-skill-bar">
                <h4>Structure and Written Expression</h4>
                <span>68</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="third-bar progress-skill-bar">
                <h4>Reading Comprehension</h4>
                <span>67</span>
                <div class="filled-bar"></div>
                <div class="full-bar"></div>
              </div>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </div>

<div id="toeic" class="our-services section">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
        <div class="section-heading">
          <h2><span>Jadwal Test of English for Academic Purposes</span></h2>
          <p>Jadwal TEAP <i>(Test of English for Academic Purposes)</i> disusun secara berkala oleh UPA Pusat Bahasa Universitas Trunojoyo Madura. Tes ini dirancang untuk mengukur kemampuan bahasa Inggris mahasiswa sebagai salah satu syarat akademik, seperti kelulusan atau persyaratan administratif lainnya.</p>
        </div>

          <div class="table-responsive">
              <table class="table table-bordered table-striped mt-4">
                  <thead class="thead-dark">
                  <tr>
                      <th>#</th>
                      <th>Hari</th>
                      <th>Tanggal</th>
                      <th>Jam Tes</th>
                      <th>Ruang</th>
                      <th>Kuota</th>
                      <th>Peserta</th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php if(count($schedules) > 0): ?>
                      <?php foreach($schedules as $index => $schedule): ?>
                          <tr>
                              <td><?= $index + 1 ?></td>
                              <td><?= htmlspecialchars($schedule['day']) ?></td>
                              <td><?= formatTanggalIndonesia($schedule['date']) ?></td>
                              <td><?= htmlspecialchars($schedule['test_time']) ?></td>
                              <td><?= htmlspecialchars($schedule['room_name']) ?></td>
                              <td><?= (int)$schedule['quota'] ?></td>
                              <td>
                                  <?php if ($schedule['participants'] < $schedule['quota']): ?>
                                      <span class="badge bg-success">
                  <?= (int)$schedule['participants'] ?>
                </span>
                                  <?php else: ?>
                                      <span class="badge bg-danger">Penuh</span>
                                  <?php endif; ?>
                              </td>
                          </tr>
                      <?php endforeach; ?>
                  <?php else: ?>
                      <tr>
                          <td colspan="7" class="text-center">Belum ada jadwal tersedia.</td>
                      </tr>
                  <?php endif; ?>
                  </tbody>
              </table>
          </div>


      </div>
    </div>
  </div>
</div>



  <div id="portfolio" class="our-portfolio section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading  wow bounceIn" data-wow-duration="1s" data-wow-delay="0.2s">
            <h2>Dapatkan <em>Sertifikat</em> <span>Digital</span></h2>
          </div>
        </div>
      </div>
        <div class="col-lg-6 col-sm-6">
          <a href="#">
            <div class="item wow bounceInUp" data-wow-duration="1s" data-wow-delay="0.4s">
              <div class="hidden-content">
                <h4>Sertifikat TOEFL</h4>
                <p>Contoh sertifikat TOEFL Prediction Test.</p>
              </div>
              <div class="showed-content">
                <img src="assets/images/sertifikat-toefl.jpg" alt="">
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div id="contact" class="contact-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay="0.25s">
          <div class="section-heading">
            <h2>Hubungi Kami</h2>
            <p>Gedung Cakra Lt. 5, Jl. Raya Telang PO BOX 2  Kamal - Bangkalan Madura 69162 <br>
            Tlp. (031)3011146 <br>
            Fax : (031)3011506 <br>
            Email : pusatbahasa@trunojoyo.ac.id<br>
            Web : pusatbahasa.trunojoyo.ac.id<br>
            Jam Kerja 08.00 WIB - 14.00 WIB</p>
            <div class="phone-info">
              <h4>Narahubug : <span><i class="fa fa-phone"></i> <a href="#">0852 3220 9798</a></span></h4>
            </div>
          </div>
        </div>
        <div class="col-lg-6 wow fadeInRight" data-wow-duration="0.5s" data-wow-delay="0.25s">
          <form id="contact" action="" method="post">
            <div class="row">
              <div class="col-lg-6">
                <fieldset>
                  <input type="name" name="name" id="name" placeholder="Nama Depan" autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-6">
                <fieldset>
                  <input type="surname" name="surname" id="surname" placeholder="Nama Belakang" autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Email" required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <textarea name="message" type="text" class="form-control" id="message" placeholder="Pesan" required=""></textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="main-button ">Kirim Whatsapp</button>
                </fieldset>
              </div>
            </div>
            <div class="contact-dec">
              <img src="assets/images/contact-decoration.png" alt="">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12 wow fadeIn" data-wow-duration="1s" data-wow-delay="0.25s">
          <p>© Copyright 2025 TEAP. All Rights Reserved.

          <br>Design: <a rel="nofollow" href="https://templatemo.com">TemplateMo</a></p>
        </div>
      </div>
    </div>
  </footer>
  <!-- Scripts -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/animation.js"></script>
  <script src="assets/js/imagesloaded.js"></script>
  <script src="assets/js/templatemo-custom.js"></script>

  <script type="text/javascript">
    document.getElementById("contact").addEventListener("submit", function (event) {
            event.preventDefault();

            var name = document.getElementById("name").value;
            var surname = document.getElementById("surname").value;
            var email = document.getElementById("email").value;
            var message = document.getElementById("message").value;
            let contact = '+6283814305092'; // add your number ex(+9100000000)

            var encodedMessage = encodeURIComponent(
                "Nama Depan: " + name + "\n" +
                "Nama Belakang: " + surname + "\n" +
                "Email: " + email + "\n" +
                "Pesan: " + message
            );

            var link;

            // Check if user is on a mobile device
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                link = `whatsapp://send?phone=${contact}&text=${encodedMessage}`;
            } else { // Desktop device
                link = `https://api.whatsapp.com/send?phone=${contact}&text=${encodedMessage}`;
            }

            window.open(link, '_blank');
});

  </script>

</body>
</html>
