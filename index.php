<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Data Mahasiswa</title>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #0c0f1a;
      --surface: #141828;
      --card: #1a2035;
      --border: #252d45;
      --accent: #7fbbedff;
      --accent2: #e4a5ccff;
      --text: #e8ecf8;
      --muted: #6b7599;
      --error: #ff5757;
      --si: #8e9bc3ff;
      --ti: #88c089ff;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Sora', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      position: relative;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      top: -30%;
      left: -20%;
      width: 60%;
      height: 60%;
      background: radial-gradient(circle, rgba(79,124,255,0.12) 0%, transparent 70%);
      pointer-events: none;
    }

    body::after {
      content: '';
      position: fixed;
      bottom: -20%;
      right: -10%;
      width: 50%;
      height: 50%;
      background: radial-gradient(circle, rgba(0,229,176,0.08) 0%, transparent 70%);
      pointer-events: none;
    }

    .wrapper {
      width: 100%;
      max-width: 540px;
      animation: rise 0.7s cubic-bezier(0.22,1,0.36,1) both;
    }

    @keyframes rise {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 2.5rem;
      box-shadow: 0 30px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
    }

    .header {
      text-align: center;
      margin-bottom: 2.2rem;
    }

    .badge {
      display: inline-block;
      font-family: 'Times New Roman', monospace;
      font-size: 0.7rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--accent);
      border: 1px solid rgba(79,124,255,0.3);
      background: rgba(79,124,255,0.08);
      padding: 4px 14px;
      border-radius: 999px;
      margin-bottom: 1rem;
    }

    h1 {
      font-size: 1.65rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: var(--text);
      line-height: 1.2;
    }

    h1 span { color: var(--accent); }

    .subtitle {
      font-size: 0.83rem;
      color: var(--muted);
      margin-top: 0.4rem;
    }

    .divider {
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--border), transparent);
      margin-bottom: 2rem;
    }

    .field {
      margin-bottom: 1.4rem;
      animation: rise 0.5s cubic-bezier(0.22,1,0.36,1) both;
    }
    .field:nth-child(1) { animation-delay: 0.05s; }
    .field:nth-child(2) { animation-delay: 0.1s; }
    .field:nth-child(3) { animation-delay: 0.15s; }
    .field:nth-child(4) { animation-delay: 0.2s; }

    label {
      display: block;
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.55rem;
    }

    input[type="text"] {
      width: 100%;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 0.75rem 1rem;
      color: var(--text);
      font-family: 'Times New Roman', monospace;
      font-size: 0.95rem;
      transition: border-color 0.2s, box-shadow 0.2s;
      outline: none;
    }

    input[type="text"]:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(79,124,255,0.15);
    }

    input[type="text"]::placeholder { color: var(--muted); opacity: 0.6; }

    .jurusan-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
    }

    .jurusan-option { position: relative; }

    .jurusan-option input[type="radio"] {
      position: absolute;
      opacity: 0;
      width: 0; height: 0;
    }

    .jurusan-option label {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
      text-transform: none;
      letter-spacing: 0;
      font-family: 'Sora', sans-serif;
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--muted);
      background: var(--surface);
      border: 2px solid var(--border);
      border-radius: 12px;
      padding: 0.85rem 1rem;
      cursor: pointer;
      transition: all 0.22s ease;
      user-select: none;
    }

    .jurusan-option label .icon {
      font-size: 1.2rem;
      line-height: 1;
    }

    .jurusan-option input[type="radio"]:checked + label {
      color: var(--text);
      border-color: currentColor;
      background: rgba(79,124,255,0.08);
    }

    .jurusan-option.si input[type="radio"]:checked + label {
      color: var(--si);
      border-color: var(--si);
      background: rgba(79,124,255,0.1);
      box-shadow: 0 0 0 3px rgba(79,124,255,0.12);
    }

    .jurusan-option.ti input[type="radio"]:checked + label {
      color: var(--ti);
      border-color: var(--ti);
      background: rgba(0,229,176,0.08);
      box-shadow: 0 0 0 3px rgba(0,229,176,0.12);
    }

    .jurusan-option label:hover {
      border-color: var(--accent);
      color: var(--text);
    }

    .checkmark {
      width: 18px; height: 18px;
      border-radius: 50%;
      border: 2px solid currentColor;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      transition: background 0.2s;
    }

    .jurusan-option input[type="radio"]:checked + label .checkmark::after {
      content: '';
      width: 8px; height: 8px;
      border-radius: 50%;
      background: currentColor;
      display: block;
    }

    .btn {
      width: 100%;
      margin-top: 1.8rem;
      padding: 0.9rem;
      background: linear-gradient(135deg, var(--accent), #6c95ff);
      color: #fff;
      font-family: 'Sora', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 0.03em;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: transform 0.15s, box-shadow 0.2s, filter 0.2s;
      box-shadow: 0 6px 24px rgba(79,124,255,0.35);
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 32px rgba(79,124,255,0.45);
      filter: brightness(1.1);
    }

    .btn:active { transform: translateY(0); }

    /* Result card */
    .result {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem 1.8rem;
      margin-top: 1.8rem;
    }

    .result h3 {
      font-size: 0.78rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 1rem;
    }

    .result-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.5rem 0;
      border-bottom: 1px solid var(--border);
      font-size: 0.88rem;
    }

    .result-row:last-child { border-bottom: none; }

    .result-row .rkey {
      color: var(--muted);
      font-size: 0.8rem;
    }

    .result-row .rval {
      font-family: 'Times New Roman', monospace;
      font-weight: 500;
      color: var(--text);
    }

    .rval.si { color: var(--si); }
    .rval.ti { color: var(--ti); }

    .error-box {
      background: rgba(255,87,87,0.08);
      border: 1px solid rgba(255,87,87,0.3);
      border-radius: 10px;
      padding: 0.8rem 1.1rem;
      color: var(--error);
      font-size: 0.82rem;
      margin-top: 1rem;
    }

    .error-box ul { padding-left: 1.2rem; }
    .error-box li { margin-bottom: 0.2rem; }
  </style>
</head>
<body>

<?php
$nim = $kelas = $matakuliah = $jurusan = '';
$errors = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim        = trim($_POST['nim'] ?? '');
    $kelas      = trim($_POST['kelas'] ?? '');
    $matakuliah = trim($_POST['matakuliah'] ?? '');
    $jurusan    = $_POST['jurusan'] ?? '';

    // Validasi
    if (empty($nim)) {
        $errors[] = 'NIM tidak boleh kosong.';
    } elseif (!preg_match('/^\d{8,12}$/', $nim)) {
        $errors[] = 'NIM harus berupa angka (8-12 digit).';
    }

    if (empty($kelas)) {
        $errors[] = 'Kelas tidak boleh kosong.';
    }

    if (empty($matakuliah)) {
        $errors[] = 'Mata Kuliah tidak boleh kosong.';
    }

    if (!in_array($jurusan, ['SI', 'TI'])) {
        $errors[] = 'Jurusan harus dipilih (SI atau TI).';
    }

    if (empty($errors)) {
        $submitted = true;
    }
}
?>

<div class="wrapper">
  <div class="card">
    <div class="header">
      <div class="badge">Data Mahasiswa</div>
      <h1>Form <span>Pendaftaran</span></h1>
      <p class="subtitle">Isi data akademik Anda dengan benar</p>
    </div>
    <div class="divider"></div>

    <?php if (!empty($errors)): ?>
      <div class="error-box">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="">

      <div class="field">
        <label for="nim">NIM</label>
        <input
          type="text"
          id="nim"
          name="nim"
          placeholder="Contoh: 19251094"
          value="<?= htmlspecialchars($nim) ?>"
          maxlength="12"
        >
      </div>

      <div class="field">
        <label for="kelas">Kelas</label>
        <input
          type="text"
          id="kelas"
          name="kelas"
          placeholder="Contoh: 19.2A.12"
          value="<?= htmlspecialchars($kelas) ?>"
        >
      </div>

      <div class="field">
        <label for="matakuliah">Mata Kuliah</label>
        <input
          type="text"
          id="matakuliah"
          name="matakuliah"
          placeholder="Contoh: Web Programming 1"
          value="<?= htmlspecialchars($matakuliah) ?>"
        >
      </div>

      <div class="field">
        <label>Jurusan</label>
        <div class="jurusan-group">

          <div class="jurusan-option si">
            <input
              type="radio"
              id="jurusan_si"
              name="jurusan"
              value="SI"
              <?= ($jurusan === 'SI') ? 'checked' : '' ?>
            >
            <label for="jurusan_si">
              <div class="checkmark"></div>
              Sistem Informasi
            </label>
          </div>

          <div class="jurusan-option ti">
            <input
              type="radio"
              id="jurusan_ti"
              name="jurusan"
              value="TI"
              <?= ($jurusan === 'TI') ? 'checked' : '' ?>
            >
            <label for="jurusan_ti">
              <div class="checkmark"></div>
              Teknologi Informasi
            </label>
          </div>

        </div>
      </div>

      <button type="submit" class="btn">Simpan Data →</button>

    </form>

    <?php if ($submitted): ?>
      <div class="result">
        <h3>Data Tersimpan</h3>
        <div class="result-row">
          <span class="rkey">NIM</span>
          <span class="rval"><?= htmlspecialchars($nim) ?></span>
        </div>
        <div class="result-row">
          <span class="rkey">Kelas</span>
          <span class="rval"><?= htmlspecialchars($kelas) ?></span>
        </div>
        <div class="result-row">
          <span class="rkey">Mata Kuliah</span>
          <span class="rval"><?= htmlspecialchars($matakuliah) ?></span>
        </div>
        <div class="result-row">
          <span class="rkey">Jurusan</span>
          <span class="rval <?= strtolower($jurusan) ?>">
            <?= $jurusan === 'SI' ? 'Sistem Informasi (SI)' : 'Teknologi Informasi (TI)' ?>
          </span>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>

</body>
</html>