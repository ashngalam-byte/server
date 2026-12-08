<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed = ['home', 'about', 'contact'];
if (!in_array($page, $allowed)) $page = 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MyBrand <?php echo ucfirst($page); ?></title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f8f9fa;
      color: #333;
    }

    /* ── NAV ── */
    nav {
      background: #fff;
      border-bottom: 1px solid #e0e0e0;
      padding: 0 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 64px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }
    .logo {
      font-size: 1.4rem;
      font-weight: 700;
      color: #4f46e5;
      text-decoration: none;
    }
    .nav-links a {
      text-decoration: none;
      color: #555;
      margin-left: 32px;
      font-size: .95rem;
      font-weight: 500;
      transition: color .2s;
    }
    .nav-links a:hover,
    .nav-links a.active { color: #4f46e5; }

    /* ── PAGES ── */
    .page { display: none; }
    .page.active { display: block; }

    /* ── HERO (HOME) ── */
    .hero {
      min-height: calc(100vh - 64px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 60px 24px;
      background: linear-gradient(135deg, #eef2ff 0%, #f0fdf4 100%);
    }
    .hero h1 {
      font-size: clamp(2rem, 5vw, 3.5rem);
      font-weight: 800;
      color: #1e1b4b;
      line-height: 1.2;
      margin-bottom: 20px;
    }
    .hero h1 span { color: #4f46e5; }
    .hero p {
      max-width: 560px;
      font-size: 1.1rem;
      color: #555;
      line-height: 1.7;
      margin-bottom: 36px;
    }
    .btn {
      display: inline-block;
      background: #4f46e5;
      color: #fff;
      padding: 14px 36px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1rem;
      transition: background .2s, transform .15s;
    }
    .btn:hover { background: #4338ca; transform: translateY(-2px); }
    .btn-outline {
      background: transparent;
      border: 2px solid #4f46e5;
      color: #4f46e5;
      margin-left: 12px;
    }
    .btn-outline:hover { background: #4f46e5; color: #fff; }

    /* Features section */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 24px;
      max-width: 900px;
      margin: 60px auto;
      padding: 0 24px;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 32px 24px;
      text-align: center;
      box-shadow: 0 2px 12px rgba(0,0,0,.07);
    }
    .card .icon { font-size: 2.4rem; margin-bottom: 14px; }
    .card h3 { font-size: 1.1rem; margin-bottom: 8px; color: #1e1b4b; }
    .card p { font-size: .9rem; color: #666; line-height: 1.6; }

    /* ── ABOUT ── */
    .about-wrap {
      max-width: 820px;
      margin: 60px auto;
      padding: 0 24px;
    }
    .about-wrap h2 {
      font-size: 2rem;
      font-weight: 800;
      color: #1e1b4b;
      margin-bottom: 16px;
    }
    .about-wrap p {
      color: #555;
      line-height: 1.8;
      margin-bottom: 20px;
      font-size: 1rem;
    }
    .team {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }
    .member {
      background: #fff;
      border-radius: 12px;
      padding: 28px 20px;
      text-align: center;
      box-shadow: 0 2px 12px rgba(0,0,0,.07);
    }
    .avatar {
      width: 72px; height: 72px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem;
      margin: 0 auto 14px;
    }
    .member h4 { font-size: 1rem; color: #1e1b4b; margin-bottom: 4px; }
    .member span { font-size: .82rem; color: #888; }

    /* ── CONTACT ── */
    .contact-wrap {
      max-width: 560px;
      margin: 60px auto;
      padding: 0 24px;
    }
    .contact-wrap h2 {
      font-size: 2rem;
      font-weight: 800;
      color: #1e1b4b;
      margin-bottom: 8px;
    }
    .contact-wrap > p { color: #666; margin-bottom: 32px; }
    .form-group { margin-bottom: 20px; }
    .form-group label {
      display: block;
      font-size: .9rem;
      font-weight: 600;
      color: #444;
      margin-bottom: 6px;
    }
    .form-group input,
    .form-group textarea {
      width: 100%;
      border: 1.5px solid #d1d5db;
      border-radius: 8px;
      padding: 12px 14px;
      font-size: .95rem;
      outline: none;
      transition: border-color .2s;
      font-family: inherit;
    }
    .form-group input:focus,
    .form-group textarea:focus { border-color: #4f46e5; }
    .form-group textarea { height: 130px; resize: vertical; }
    .btn-submit {
      background: #4f46e5;
      color: #fff;
      border: none;
      padding: 13px 36px;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s;
    }
    .btn-submit:hover { background: #4338ca; }

    /* Success alert */
    .alert {
      background: #d1fae5;
      border: 1px solid #6ee7b7;
      color: #065f46;
      padding: 14px 18px;
      border-radius: 8px;
      margin-bottom: 24px;
      font-size: .95rem;
    }

    /* ── FOOTER ── */
    footer {
      text-align: center;
      padding: 28px;
      font-size: .85rem;
      color: #aaa;
      border-top: 1px solid #e5e7eb;
      margin-top: 60px;
    }
  </style>
</head>
<body>

<nav>
  <a class="logo" href="?page=home">✦ MyBrand</a>
  <div class="nav-links">
    <a href="?page=home"  class="<?php echo $page==='home'  ? 'active':'' ?>">Home</a>
    <a href="?page=about" class="<?php echo $page==='about' ? 'active':'' ?>">About</a>
    <a href="?page=contact" class="<?php echo $page==='contact' ? 'active':'' ?>">Contact</a>
  </div>
</nav>

<!-- ══════════════ HOME ══════════════ -->
<div class="page <?php echo $page==='home' ? 'active':'' ?>">
  <section class="hero">
    <h1>Solusi Digital <span>Terbaik</span><br>untuk Bisnis Anda</h1>
    <p>Kami membantu bisnis Anda tumbuh lebih cepat dengan layanan desain, pengembangan, dan pemasaran digital yang terintegrasi.</p>
    <div>
      <a href="?page=contact" class="btn">Mulai Sekarang</a>
      <a href="?page=about" class="btn btn-outline">Pelajari Lebih</a>
    </div>
  </section>

  <div class="features">
    <div class="card">
      <div class="icon">🎨</div>
      <h3>Desain Modern</h3>
      <p>Tampilan yang bersih, responsif, dan menarik di semua perangkat.</p>
    </div>
    <div class="card">
      <div class="icon">⚡</div>
      <h3>Performa Tinggi</h3>
      <p>Website cepat dan dioptimasi untuk pengalaman pengguna terbaik.</p>
    </div>
    <div class="card">
      <div class="icon">🔒</div>
      <h3>Keamanan Terjamin</h3>
      <p>Proteksi data dan keamanan penuh untuk bisnis Anda.</p>
    </div>
    <div class="card">
      <div class="icon">📈</div>
      <h3>Strategi SEO</h3>
      <p>Tingkatkan visibilitas dan traffic organik dari mesin pencari.</p>
    </div>
  </div>
</div>

<!-- ══════════════ ABOUT ══════════════ -->
<div class="page <?php echo $page==='about' ? 'active':'' ?>">
  <div class="about-wrap">
    <h2>Tentang Kami</h2>
    <p>MyBrand adalah studio digital yang berfokus pada pembuatan produk web berkualitas tinggi. Kami percaya bahwa teknologi yang baik harus dapat diakses oleh semua orang, dari startup hingga perusahaan besar.</p>
    <p>Didirikan pada 2020, tim kami telah menangani lebih dari 100 proyek sukses di berbagai industri — mulai dari e-commerce, portal berita, hingga platform SaaS.</p>

    <div class="team">
      <div class="member">
        <div class="avatar" style="background:#ede9fe;">👩‍💻</div>
        <h4>Rina Sari</h4>
        <span>UI / UX Designer</span>
      </div>
      <div class="member">
        <div class="avatar" style="background:#dbeafe;">👨‍💼</div>
        <h4>Budi Santoso</h4>
        <span>Project Manager</span>
      </div>
      <div class="member">
        <div class="avatar" style="background:#d1fae5;">👨‍💻</div>
        <h4>Dian Pratama</h4>
        <span>Full-stack Developer</span>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════ CONTACT ══════════════ -->
<div class="page <?php echo $page==='contact' ? 'active':'' ?>">
  <div class="contact-wrap">
    <h2>Hubungi Kami</h2>
    <p>Punya pertanyaan atau ingin berdiskusi tentang proyek Anda? Kirim pesan di bawah ini.</p>

    <?php
    $sent = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'contact') {
      $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
      $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
      $message = htmlspecialchars(trim($_POST['message'] ?? ''));
      if ($name && $email && $message) $sent = true;
    }
    if ($sent): ?>
      <div class="alert">✅ Pesan berhasil dikirim! Kami akan membalas dalam 1–2 hari kerja.</div>
    <?php endif; ?>

    <form method="POST" action="?page=contact">
      <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required />
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="nama@email.com" required />
      </div>
      <div class="form-group">
        <label for="message">Pesan</label>
        <textarea id="message" name="message" placeholder="Tulis pesan Anda di sini..." required></textarea>
      </div>
      <button type="submit" class="btn-submit">Kirim Pesan →</button>
    </form>
  </div>
</div>

<footer>
  &copy; <?php echo date('Y'); ?> MyBrand. Dibuat dengan ❤️ menggunakan PHP.
</footer>

</body>
</html>
