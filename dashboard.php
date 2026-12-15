<?php
require_once __DIR__ . '/includes/session.php';
require_login();

$currentUser = get_active_user();
if (is_file(__DIR__ . '/config/midtrans.php')) {
    require_once __DIR__ . '/includes/midtrans.php';
    sync_pending_midtrans_transactions((int) $currentUser['id'], null);
    $currentUser = get_active_user(true);
}
$flashMessage = get_flash_message();
$userName = $currentUser['name'];
$userUsername = $currentUser['username'] ?? 'afriansyauqi';
$publicSupportPath = 'dukung.php?u=' . rawurlencode($userUsername);
$publicSupportUrl = get_app_base_url() . '/' . $publicSupportPath;
$userGmail = $currentUser['gmail'];
$userAvatarKey = $currentUser['avatar'];
$userPortraitSrc = get_avatar_src($userAvatarKey, true);
$currentTier = clamp_tier($currentUser['tier']);
$tierInfo = get_user_donation_tier_info((int) $currentUser['id']);
$avatarPresets = get_avatar_presets();
$openEditProfile = (($_GET['edit_profile'] ?? '') === '1');

$mabarSettings = get_mabar_settings();
$mabarQueue = get_mabar_queue();
$kirimItems = get_kirimkirim_items();
$wishlistItems = get_wishlist_items();
$dukunganMasuk = get_dukungan_masuk();
$dukunganKeluar = get_dukungan_keluar();
$cashout = get_cashout_settings();

$waitingMabarCount = count(array_filter($mabarQueue, function ($q) {
    return ($q['status'] ?? '') !== 'Selesai';
}));

$activeKirimCount = count(array_filter($kirimItems, function ($item) {
    return !empty($item['active']);
}));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Utama Kreator — SapaKreator</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body class="app-page">

<?php render_unified_navbar('dashboard.php'); ?>

<!-- Hero Backdrop Bertema Seragam dengan Halaman Login -->
<div class="app-hero-backdrop"></div>

<main class="app-container">
    <?php if ($flashMessage !== ''): ?>
        <div class="app-flash" role="status">
            <?= h($flashMessage) ?>
        </div>
    <?php endif; ?>

    <?php render_announcement_banner(); ?>

    <!-- STRIP PROFIL ATAS: Ringkasan Akun, Tier & Edit Cepat -->
    <section class="theme-card profile-strip-card" aria-label="Profil Kreator">
        <div class="profile-strip-main">
            <div class="profile-strip-identity">
                <div class="profile-portrait profile-portrait-compact" title="Foto Profil Kreator">
                    <img src="<?= h($userPortraitSrc) ?>" alt="<?= h($userName) ?>" width="84" height="84">
                </div>
                <div class="profile-strip-text profile-strip-text-stacked">
                    <h1 class="card-title"><?= h($userName) ?></h1>
                    <p class="card-subtitle"><?= h($userGmail) ?></p>
                    <div class="profile-tier-row">
                        <span class="tier-badge tier-badge-<?= $currentTier ?>">Tier <?= $currentTier ?> / 10</span>
                    </div>
                    <div class="profile-support-row">
                        <a href="<?= h($publicSupportPath) ?>" class="profile-support-box" title="Buka halaman dukungan publik">
                            <span>Link Dukungan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="profile-strip-stats">
                <div class="field-card">
                    <span class="field-label">Saldo Dukungan Tersedia</span>
                    <div class="field-value accent"><?= h(format_rupiah($currentUser['balance'] ?? 0)) ?></div>
                </div>

                <div class="field-card tier-status-card" title="Tier otomatis naik berdasarkan gabungan dukungan masuk (berhasil) dan donasi keluar">
                    <span class="field-label">Akumulasi Masuk &amp; Keluar (Tier <?= $currentTier ?>)</span>
                    <div class="field-value"><?= h(format_rupiah($tierInfo['total_donated'])) ?></div>
                    <div class="tier-progress-mini">
                        <div class="tier-progress-mini-bar" style="width: <?= $tierInfo['progress_pct'] ?>%;"></div>
                    </div>
                    <span class="tier-progress-note">
                        <?php if (!empty($tierInfo['is_manual'])): ?>
                            Ditetapkan manual oleh Administrator
                        <?php elseif ($tierInfo['next_tier'] !== null): ?>
                          Kurang <?= h(format_rupiah($tierInfo['remaining'])) ?> ke Tier <?= $tierInfo['next_tier'] ?>
                        <?php else: ?>
                            Tier Maksimal (Tier 10) Tercapai
                        <?php endif; ?>
                    </span>
                </div>

                <button type="button" class="edit-toggle-btn edit-toggle-inline" onclick="document.getElementById('editProfileForm').classList.toggle('open')">
                    Ubah Profil, Foto &amp; Sandi
                </button>
            </div>
        </div>

        <form id="editProfileForm" method="post" action="dashboard.php" enctype="multipart/form-data" class="edit-profile-form edit-profile-grid<?= $openEditProfile ? ' open' : '' ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_profile">

            <div class="theme-form-group">
                <label for="editName">Nama Kreator</label>
                <input id="editName" type="text" name="name" class="theme-input" value="<?= h($userName) ?>" required>
            </div>

            <div class="theme-form-group">
                <label for="editUsername">Username Halaman</label>
                <input id="editUsername" type="text" name="username" class="theme-input" value="<?= h($userUsername) ?>" required>
            </div>

            <div class="theme-form-group">
                <label for="editAvatar">Preset Avatar</label>
                <?php $hasCustomAvatar = !array_key_exists($userAvatarKey, $avatarPresets); ?>
                <select id="editAvatar" name="avatar" class="theme-select">
                    <?php if ($hasCustomAvatar): ?>
                        <option value="__keep_custom__" selected>Foto Kustom Saat Ini</option>
                    <?php endif; ?>
                    <?php foreach ($avatarPresets as $presetKey => $presetLabel): ?>
                        <option value="<?= h($presetKey) ?>" <?= $userAvatarKey === $presetKey ? 'selected' : '' ?>>
                            <?= h($presetLabel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="theme-form-group edit-avatar-upload-group">
                <label for="editAvatarFile">Upload Foto Profil Sendiri (JPG, PNG, WEBP, GIF • Maks 2 MB)</label>
                <div class="avatar-upload-row">
                    <img id="editAvatarPreview" src="<?= h($userPortraitSrc) ?>" alt="Preview Foto Profil" class="avatar-preview-mini" width="44" height="44">
                    <input id="editAvatarFile" type="file" name="avatar_file" accept="image/jpeg,image/png,image/webp,image/gif" class="theme-input avatar-file-input">
                </div>
            </div>

            <div class="edit-password-divider">
                <strong>Ubah / Reset Kata Sandi (Opsional)</strong>
                <span>Kosongkan ketiga kolom di bawah ini jika hanya ingin mengubah nama, username, atau foto profil.</span>
            </div>

            <div class="theme-form-group">
                <label for="editCurrentPass">Kata Sandi Saat Ini</label>
                <div class="theme-pass-wrap">
                    <input id="editCurrentPass" type="password" name="current_password" class="theme-input has-pass-toggle" placeholder="Sandi saat ini" autocomplete="current-password">
                    <button type="button" class="theme-pass-toggle" aria-label="Tampilkan kata sandi saat ini" onclick="toggleDashPass('editCurrentPass', this)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="theme-form-group">
                <label for="editNewPass">Kata Sandi Baru</label>
                <div class="theme-pass-wrap">
                    <input id="editNewPass" type="password" name="new_password" class="theme-input has-pass-toggle" placeholder="Min. 8 karakter" minlength="8" autocomplete="new-password">
                    <button type="button" class="theme-pass-toggle" aria-label="Tampilkan kata sandi baru" onclick="toggleDashPass('editNewPass', this)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="theme-form-group">
                <label for="editNewPassConfirm">Konfirmasi Sandi Baru</label>
                <div class="theme-pass-wrap">
                    <input id="editNewPassConfirm" type="password" name="new_password_confirm" class="theme-input has-pass-toggle" placeholder="Ulangi sandi baru" minlength="8" autocomplete="new-password">
                    <button type="button" class="theme-pass-toggle" aria-label="Tampilkan konfirmasi kata sandi baru" onclick="toggleDashPass('editNewPassConfirm', this)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="profilePassError" class="inline-error edit-pass-error" role="alert"></div>

            <div class="edit-profile-submit">
                <button type="button" class="theme-btn theme-btn-cancel" onclick="batalEditProfil(this)">Batal Perubahan</button>
                <button type="submit" class="theme-btn theme-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>

    <!-- BENTO GRID MENU UTAMA & RINGKASAN -->
    <section class="theme-card" aria-label="Menu Utama Fitur Kreator">
        <div class="card-header-row">
            <div class="card-title-group">
                <span class="card-icon-pill" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 11h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm0 10h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm10 0h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm0-10h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="card-title">Menu Utama Kreator</h2>
                </div>
            </div>
        </div>

        <!-- 6 KOTAK MENU BENTO ASIMETRIS -->
        <div class="menu-bento-grid">
            <!-- 1. Mabar (Lebar 3 kolom) -->
            <a href="mabar.php" class="menu-box-tile bento-wide tile-mabar">
                <span class="menu-box-icon" aria-hidden="true">
                    <img src="assets/maskot-mabar-hd.png" alt="Logo Mabar" class="menu-mascot-img" width="64" height="64">
                </span>
                <div class="bento-tile-body">
                    <span class="menu-box-title">Mabar</span>
                    <span class="menu-box-desc">Atur room &amp; antrean main bareng penonton</span>
                    <span class="menu-box-badge"><?= $waitingMabarCount ?> Antrean • <?= $mabarSettings['open'] ? 'Buka' : 'Tutup' ?></span>
                </div>
            </a>

            <!-- 2. Dukungan Masuk (Lebar 3 kolom) -->
            <a href="dukungan_masuk.php" class="menu-box-tile bento-wide tile-masuk">
                <span class="menu-box-icon" aria-hidden="true">
                    <img src="assets/maskot-dukungan-masuk-cashout-hd.png" alt="Logo Dukungan Masuk" class="menu-mascot-img" width="64" height="64">
                </span>
                <div class="bento-tile-body">
                    <span class="menu-box-title">Dukungan Masuk</span>
                    <span class="menu-box-desc">Histori dukungan diterima &amp; cairkan dana</span>
                    <span class="menu-box-badge"><?= count($dukunganMasuk) ?> Transaksi</span>
                </div>
            </a>

            <!-- 3. Overlay (2 kolom) -->
            <a href="overlays.php" class="menu-box-tile bento-third tile-overlay">
                <span class="menu-box-icon" aria-hidden="true">
                    <img src="assets/maskot-overlay-hd.png" alt="Logo Overlay" class="menu-mascot-img" width="58" height="58">
                </span>
                <span class="menu-box-title">Overlay</span>
                <span class="menu-box-desc">Desain alert live OBS &amp; teks dukungan</span>
                <span class="menu-box-badge">Live Alert OBS</span>
            </a>

            <!-- 4. KirimKirim (2 kolom) -->
            <a href="kirimkirim.php" class="menu-box-tile bento-third tile-kirim">
                <span class="menu-box-icon" aria-hidden="true">
                    <img src="assets/maskot-kirimkirim-hd.png" alt="Logo KirimKirim" class="menu-mascot-img" width="58" height="58">
                </span>
                <span class="menu-box-title">KirimKirim</span>
                <span class="menu-box-desc">Bagikan link, file, kode, &amp; hadiah digital</span>
                <span class="menu-box-badge"><?= $activeKirimCount ?> Paket Aktif</span>
            </a>

            <!-- 5. Wishlist (2 kolom) -->
            <a href="wishlist.php" class="menu-box-tile bento-third tile-wishlist">
                <span class="menu-box-icon" aria-hidden="true">
                    <img src="assets/maskot-wishlist-hd.png" alt="Logo Wishlist" class="menu-mascot-img" width="58" height="58">
                </span>
                <span class="menu-box-title">Wishlist</span>
                <span class="menu-box-desc">Target gear &amp; impian dukungan penonton</span>
                <span class="menu-box-badge"><?= count($wishlistItems) ?> Target</span>
            </a>

            <!-- 6. Dukungan Keluar (2 kolom) -->
            <a href="dukungan_keluar.php" class="menu-box-tile bento-third tile-keluar">
                <span class="menu-box-icon" aria-hidden="true">
                    <img src="assets/maskot-dukungan-keluar-hd.png" alt="Logo Dukungan Keluar" class="menu-mascot-img" width="58" height="58">
                </span>
                <span class="menu-box-title">Dukungan Keluar</span>
                <span class="menu-box-desc">Kirim apresiasi &amp; pantau riwayat keluar</span>
                <span class="menu-box-badge"><?= count($dukunganKeluar) ?> Terkirim</span>
            </a>

            <!-- Ringkasan Cepat Terhubung (4 kolom di sebelah Dukungan Keluar) -->
           
        </div>
    </section>
</main>

<script>
(function () {
    var fileInput = document.getElementById('editAvatarFile');
    var preview = document.getElementById('editAvatarPreview');
    if (fileInput && preview) {
        fileInput.addEventListener('change', function () {
            var file = fileInput.files && fileInput.files[0];
            if (!file) {
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                if (e.target && e.target.result) {
                    preview.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    var copyLinkBtn = document.getElementById('copyPublicLinkBtn');
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', function () {
            var url = copyLinkBtn.getAttribute('data-url') || '';
            if (navigator.clipboard && url) {
                navigator.clipboard.writeText(url);
            }
            var prev = copyLinkBtn.textContent;
            copyLinkBtn.textContent = 'Link Tersalin!';
            setTimeout(function () {
                copyLinkBtn.textContent = prev;
            }, 1800);
        });
    }
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const preview = document.querySelector('.avatar-preview-mini');
  if (preview && !preview.dataset.initialSrc) {
    preview.dataset.initialSrc = preview.getAttribute('src') || '';
  }

  const profileForm = document.getElementById('editProfileForm');
  const curPass = document.getElementById('editCurrentPass');
  const newPass = document.getElementById('editNewPass');
  const confPass = document.getElementById('editNewPassConfirm');
  const errBox = document.getElementById('profilePassError');

  if (profileForm && curPass && newPass && confPass && errBox) {
    const clearPassErr = function () {
      errBox.textContent = '';
      errBox.classList.remove('visible');
    };

    profileForm.addEventListener('submit', function (e) {
      const hasAny = (curPass.value !== '' || newPass.value !== '' || confPass.value !== '');
      if (!hasAny) {
        clearPassErr();
        return;
      }
      if (curPass.value === '') {
        e.preventDefault();
        errBox.textContent = 'Masukkan kata sandi saat ini terlebih dahulu.';
        errBox.classList.add('visible');
        curPass.focus();
        return;
      }
      if (newPass.value.length < 8) {
        e.preventDefault();
        errBox.textContent = 'Kata sandi baru minimal harus 8 karakter.';
        errBox.classList.add('visible');
        newPass.focus();
        return;
      }
      if (newPass.value !== confPass.value) {
        e.preventDefault();
        errBox.textContent = 'Konfirmasi kata sandi baru tidak cocok.';
        errBox.classList.add('visible');
        confPass.focus();
        return;
      }
      clearPassErr();
    });

    curPass.addEventListener('input', clearPassErr);
    newPass.addEventListener('input', clearPassErr);
    confPass.addEventListener('input', clearPassErr);
  }
});

function toggleDashPass(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const show = (input.type === 'password');
  input.type = show ? 'text' : 'password';
  if (btn) {
    btn.classList.toggle('active', show);
  }
}

function batalEditProfil(btn) {
  const form = btn.closest('form');
  if (!form) return;
  form.reset();
  const preview = form.querySelector('.avatar-preview-mini');
  if (preview && preview.dataset.initialSrc) {
    preview.src = preview.dataset.initialSrc;
  }
  form.querySelectorAll('.has-pass-toggle').forEach(function (inp) {
    inp.type = 'password';
  });
  form.querySelectorAll('.theme-pass-toggle').forEach(function (b) {
    b.classList.remove('active');
  });
  const errBox = document.getElementById('profilePassError');
  if (errBox) {
    errBox.textContent = '';
    errBox.classList.remove('visible');
  }
  form.classList.remove('open');
}
</script>

</body>
</html>
