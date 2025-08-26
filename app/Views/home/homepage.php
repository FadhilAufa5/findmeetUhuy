<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Meet</title>
    <link rel="stylesheet" a href=<?=base_url("css/homepage.css")?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <!--Navigation Bar-->
    <nav>
      <div class="navbar">
          <img src="/img/findmeet2.jpg" alt="logo">
      </div>
      
      <div class="menu-toggle" onclick="toggleMenu()">
      </div>
      <ul class="nav-links">
          <li><a href=<?=base_url('Homepage')?>>Halaman Utama</a></li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle">Acara &#9662;</a>
            <ul class="dropdown-menu">
              <li><a href=<?=base_url('Seminar')?>>Seminar</a></li>
              <li><a href=<?=base_url('Webinar')?>>Webinar</a></li>
            </ul>
          </li>
          <li><a href=<?=base_url('Tentang')?>>Tentang</a></li>
          <li><a href=<?=base_url('Kemitraan')?>>Kemitraan</a></li>
          <?php if (session()->get('logged_in')): ?>
          <a href="<?= base_url('profile') ?>" class="btn-primary">
            <b><?= session()->get('nama_lengkap') ?></b>
          </a>
        <?php else: ?>
          <a href="<?= base_url('Daftarakun') ?>" class="btn-primary">
            <b>Sign Up</b>
          </a>
        <?php endif; ?>
      </ul>
  </nav>

    <!-- floating button whatsapp -->
    <a href="https://wa.me/6289614247311" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp">
      <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp Icon">
    </a>

    <!--Landing Page -->
    <div class="header">
        <div class="badge">
         Top 1 Platform Seminar dan Webinar
        </div>
        <br><br>
        <h1>
         Temukan Seminar &amp; Webinar di Platform Pertemuan Terbaik
        </h1>

        <p>
         Pelajari Ribuan
         <span class="highlight">
          Skill
         </span>
         Dengan Mengikuti Seminar dan Webinar
        </p>
        <br><br>
        <a class="cta-button" href="#label"> MULAI
        </a>
       </div>
        <br><br>

        <!-- Card Tengah Polos-->
        <div class="card-container">
            <!-- Card 1 -->
            <div class="card">
                <div class="card-tags">
                    <span class="tag purple">Seminar</span>
                    <span class="tag green">Umum</span>
                </div>
                <h3 class="card-title"> UI/UX Design HimaSifo</h3>
                <div class="card-info">
                    <p><i class='bx bx-user'></i> Ir. Fadhil Aufa, S.T</p>
                    <p><i class='bx bx-time'></i> Mendatang</p>
                </div>
                <div class="card-footer">
                    <p>10.30 - 12.00 WIB</p>
                </div>
            </div>
    
            <div class="card">
                <div class="card-tags">
                    <span class="tag purple">Seminar</span>
                    <span class="tag green">Umum</span>
                </div>
                <h3 class="card-title">Seminar Lustrum Indonesia </h3>
                <div class="card-info">
                    <p><i class='bx bx-user'></i> Fitria Azzahra S.Kom</p>
                    <p><i class='bx bx-time'></i> Mendatang</p>
                </div>
                <div class="card-footer">
                    <p>10.30 - 12.00 WIB</p>
                </div>
            </div>
    
            <div class="card">
                <div class="card-tags">
                    <span class="tag blue">Webinar</span>
                    <span class="tag green">Umum</span>
                </div>
                <h3 class="card-title"> Data Science Program</h3>
                <div class="card-info">
                    <p><i class='bx bx-user'></i> Melya Husna S.Si</p>
                    <p><i class='bx bx-time'></i> Mendatang</p>
                </div>
                <div class="card-footer">
                    <p>10.30 - 12.00 WIB</p>
                </div>
            </div>
    
            <!-- Card 2 -->
            <div class="card">
                <div class="card-tags">
                    <span class="tag blue">Webinar</span>
                    <span class="tag green">Umum</span>
                </div>
                <h3 class="card-title"> Accounting Talk 2025</h3>
                <div class="card-info">
                    <p><i class='bx bx-user'></i> Flrezita Zalfa, S. Kom</p>
                    <p><i class='bx bx-time'></i> Mendatang</p>
                </div>
                <div class="card-footer">
                    <p>10.30 - 12.00 WIB</p>
                </div>
            </div>
        </div>

    <!-- ABOUT FINDMEET 
    <section class="about" id="about"></section>
    <br><br><br>     
        <br><br><br>
       <div class="container">
        <div class="about-webinar">
            <h2>About This FindMeet</h2>
            <p>
                <b>FindMeet</b> adalah platform terpercaya yang menghubungkan individu dengan acara webinar dan seminar berkualitas di seluruh dunia. Kami menyediakan informasi terkini dan terpercaya mengenai berbagai seminar, konferensi, workshop, dan webinar di berbagai bidang—mulai dari teknologi, pendidikan, bisnis, hingga pengembangan diri. <br><br>
                <b>Misi</b> kami adalah untuk memudahkan setiap orang menemukan acara yang relevan dengan minat dan kebutuhan mereka. Dengan FindMeet, pengguna dapat menemukan acara yang tepat, mendapatkan informasi yang dibutuhkan, serta mengikuti sesi-sesi bermanfaat yang dapat meningkatkan pengetahuan dan keterampilan mereka.
            </p>
            <a href="#" class="read-more">Benefit</a>
            <ul class="benefits">
                <li>Pembicara profesional berpengalaman</li>
                <li>Dapat Sertifikat Nasional</li>
                <li>Kesempatan bertemu dengan peserta lain yang memiliki minat serupa</li>
            </ul>
        </div>
        <div class="webinar-card">
            <img src="/img/logoo findmeet.png" alt="Webinar Image" class="webinar-image">
        </div>
    </div>
  </section> -->
  <br>

    <section class="hero-section" id="label">
    <div class="highlight-badge">
      🎯 <span>Acara Unggulan</span>
    </div>

    <h1 class="hero-title">
      Pengalaman <span class="gradient-text">Pembelajaran</span> Menarik
    </h1>

    <p class="hero-subtitle">
      Temukan seminar dan webinar terpilih dari para pembicara profesional, dirancang<br>
      untuk memberikan pengetahuan dan pengalaman baru.
    </p>

    <div class="tab-menu">
      <button class="tab-button active">Semua Acara</button>
      <button class="tab-button" onclick="window.location.href='<?= base_url('Seminar')?>'">Seminar</button>
      <button class="tab-button" onclick="window.location.href='<?= base_url('Webinar')?>'">Webinar</button>
    </div>
  </section>
   
      <!-- Card Image -->
      <section class="articles" id="seminarwebinar">
        <article>
          <div class="article-wrapper">
            <figure>
              <img src="/img/kec talk.jpg" alt="" />
            </figure>
            <div class="article-body">
              <h2>Kesatuan English Talk Show</h2>
              <p>
                Kesatuan English Club IBI Kesatuan Bogor invites all of you to join our event, 
                with the theme: Improve your language ability: Enhancing Your Techniques for Greater Self-Value. <br><br>
              </p>
              <a href=<?= base_url('Card/kec') ?> class="read-more">
                Read more <span class="sr-only">about this is some title</span>
              </a>
            </div>
          </div>
        </article>
        <article>
      
          <div class="article-wrapper">
            <figure>
              <img src="/img/nasional webinatr.jpg" alt="" />
            </figure>
            <div class="article-body">
              <h2> IAI Jawa Barat 2025</h2>
              <p>
                IAI Jawa Barat bersama IBI Kesatuan Bogor kembali untuk mengadakan webinar nasional dengan topik 
                “𝐏𝐞𝐫𝐬𝐢𝐚𝐩𝐚𝐧 𝐏𝐞𝐧𝐞𝐫𝐚𝐩𝐚𝐧 𝐏𝐞𝐥𝐚𝐩𝐨𝐫𝐚𝐧 𝐊𝐞𝐛𝐞𝐫𝐥𝐚𝐧𝐣𝐮𝐭𝐚𝐧 𝐁𝐞𝐫𝐛𝐚𝐬𝐢𝐬 𝐈𝐅𝐑𝐒 𝐒𝟏 𝐝𝐚𝐧 𝐒𝟐”. ✨ <br><br>

              </p>
              <a href=<?= base_url('Card/iai')?> class="read-more">
                Read more <span class="sr-only">𝐖𝐄𝐁𝐈𝐍𝐀𝐑 𝐈𝐀𝐈 𝐉𝐀𝐖𝐀 𝐁𝐀𝐑𝐀𝐓 𝟐𝟎𝟐𝟒</span>
                
              </a>
            </div>
          </div>
        </article>

        <article>
          <div class="article-wrapper">
            <figure>
              <img src="/img/datcamp web.jpg" alt="" />
            </figure>
            <div class="article-body">
              <h2>Data Science Vol 2 2025</h2>
              <p>
                Hello Data Enthusiasts👋🏻
                Jangan lewatkan rangkaian webinar HIMASIFO!!
                HIMA Sistem Informasi present you a 
                "Data Science: Trends, Careers, and Success" <br><br><br>
              </p>
              <a href=<?= base_url('Card/datcamp')?> class="read-more">
                Read more <span class="sr-only">about this is some title</span>
              </a>
            </div>
          </div>
        </article>

        <article>
          <div class="article-wrapper">
            <figure>
              <img src="/img/acc.jpg" alt="" />
            </figure>
            <div class="article-body">
              <h2>Accounting Celebration</h2>
              <p>
                HIMA-AKSI pada Acara Accounting  Celebration (ACCTION) 2024 akan menyelenggarakan Seminar Nasional dengan tema 
                "Penerapan IFRS 18 dalam Pelaporan Keuangan Segmen: Mengoptimalkan Transparansi dan Akuntabilitas "

              </p>
              <a href=<?= base_url('Card/ace')?> class="read-more">
                Read more <span class="sr-only"></span>
              </a>
            </div>
          </div>
        </article>
        
        <article>
          <div class="article-wrapper">
            <figure>
              <img src="/img/paragon.jpg" alt="" />
            </figure>
            <div class="article-body">
              <h2>Paragon Goes To Campus</h2>
              <p>
                "Siap Meningkatkan Karir? Jangan Lewatkan Paragon Goes To Campus!"
                Kesempatan emas untuk belajar, berinteraksi langsung dengan profesional, dan membuka peluang karir! <br><br>
              </p>
              <a href=<?= base_url('Card/paragon')?> class="read-more">
                Read more <span class="sr-only">about this is some title</span>
              </a>
            </div>
          </div>
        </article>

        <article>
          <div class="article-wrapper">
            <figure>
              <img src="/img/motivasi sem.jpg" alt="" />
            </figure>
            <div class="article-body">
              <h2>Motivasi & Sharing Session</h2>
              <p>
                Berani Bermimpi, Berani Bertindak! Seminar Motivasi & Sharing Session untuk Masa Depan Gemilang!"
                Dapatkan tips dan trik sukses langsung dari para pembicara inspiratif yang akan membangkitkan semangatmu!
              </p>
              <a href="<?= base_url('Card/motivasi')?>" class="read-more">
                Read more <span class="sr-only">about this is some title</span>
              </a>
            </div>
          </div>
        </article>

      <article>
        <div class="article-wrapper">
          <figure>
            <img src="/img/kesehatan mental seminar.jpeg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Seminar Kesehatan Mental Presented by Diskusi Senja</h2>
            <p>
              Diskusi Senja menghadirkan Seminar Kesehatan Mental yang berkolaborasi dengan Bimbingan Konseling 
              IBI Kesatuan dengan tema "Coping Your Stress For A Better Health" 
            </p> <br><br><br>
            <a href="<?= base_url('Card/kesehatan')?>" class="read-more">
              Read more <span class="sr-only">about this is some title</span>
            </a>
          </div>
        </div>
      </article>

      <article>
        <div class="article-wrapper">
          <figure>
            <img src="/img/pengolahan sampah seminar.jpeg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Seminar Pemilahan Sampah: Trasheroes</h2>
            <p>
              Salam lestari!! 🍃 <br>
                    MIRIS!! Gunung sampah di TPA semakin tinggi. Krisis sampah yang kian hari semakin menumpuk siap melahap bumi, 
                    seperti bom yang akan meledak kapan saja. Lantas dimana tempat tinggal generasi kita nanti? Sudah 
                    saatnya kita bertindak mencari solusi dari permasalahan ini.
            </p>
            <a href="<?= base_url('Card/pemilahan')?>" class="read-more">
              Read more <span class="sr-only">about this is some title</span>
            </a>
          </div>
        </div>
      </article>

      <article>
        <div class="article-wrapper">
          <figure>
            <img src="/img/pradima webinar.jpeg" alt="" />
          </figure>
          <div class="article-body">
            <h2>Webinar Pekan Raya Data 𝗦𝗶𝘀𝘁𝗲𝗺 𝗜𝗻𝗳𝗼𝗿𝗺𝗮𝘀𝗶 2023</h2>
            <p>
              Hima Sistem Informasi IBI Kesatuan Proudly Present 𝐖𝐞𝐛𝐢𝐧𝐚𝐫 𝐏𝐞𝐤𝐚𝐧 𝐑𝐚𝐲𝐚 𝐃𝐚𝐭𝐚 𝐒𝐢𝐬𝐭𝐞𝐦 𝐈𝐧𝐟𝐨𝐫𝐦𝐚𝐬𝐢 
              (𝐏𝐑𝐀𝐃𝐈𝐌𝐀) 𝟐𝟎𝟐𝟑 dengan mengusung tema : “𝘗𝘦𝘯𝘵𝘪𝘯𝘨𝘯𝘺𝘢 𝘗𝘦𝘯𝘨𝘰𝘭𝘢𝘩𝘢𝘯 𝘋𝘢𝘵𝘢 𝘈𝘬𝘶𝘳𝘢𝘵 𝘴𝘦𝘣𝘢𝘨𝘢𝘪 𝘗𝘦𝘮𝘢𝘯𝘧𝘢𝘢𝘵𝘢𝘯 
              𝘗𝘦𝘯𝘨𝘢𝘮𝘣𝘪𝘭𝘢𝘯 𝘒𝘦𝘱𝘶𝘵𝘶𝘴𝘢𝘯 𝘉𝘪𝘴𝘯𝘪𝘴 𝘥𝘪 𝘌𝘳𝘢 𝘋𝘪𝘨𝘪𝘵𝘢𝘭
            </p> <br><br>
            <a href="<?= base_url('Card/pradima')?>" class="read-more">
              Read more <span class="sr-only">about this is some title</span>
            </a>
          </div>
        </div>
      </article>
    </section>

      <footer>
        <div class="footer-line"></div>
        <div class="footer-container">
            <div class="footer-left">
                <img src="/img/findmeet2.jpg" alt="logo">
                <p>
                    Jl. Rangga Gading No.01,<br>
                    Gudang, Kecamatan Bogor Tengah,<br>
                    Kota Bogor, Jawa Barat 16123
                </p>
            </div>
            <div class="footer-middle">
                <h3>Temukan Seminar dan Webinar dalam Satu Platform</h3>
                <ul>
                    <li><a href="#about">Tentang Kami</a></li>
                    <li><a href="#contact">Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="footer-right">
                <h3>Sosial Media Kami</h3>
                <div class="social-icons">
                    <a href="https://wa.me/6289614247311"><img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp"></a>
                    <a href="https://www.instagram.com/findmeet.id/"><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram"></a>
                    <a href="https://t.me/FindMeet10"><img src="https://upload.wikimedia.org/wikipedia/commons/8/83/Telegram_2019_Logo.svg" alt="Telegram"></a>
                </div>                
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2024 FindMeet. All Rights Reserved</p>
        </div>
    </footer>
    
    <script>
      function toggleMenu() {
          const navLinks = document.querySelector('.nav-links');
          navLinks.classList.toggle('active');
      }
  </script>

</body>
</html>
