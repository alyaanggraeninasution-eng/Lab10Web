<?php
// Token CSRF untuk request tulis ke API (dipakai oleh Fetch)
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>
<h2>Daftar Artikel dari API</h2>

<?php if (Auth::check()): ?>
    <p>Login sebagai <strong><?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?></strong>.
       Anda dapat menambah, mengubah, dan menghapus artikel.</p>
<?php else: ?>
    <p>Anda belum login. Daftar artikel tetap bisa dilihat, tetapi menyimpan artikel akan ditolak (401).
       <a href="/lab10_php_oop/auth/login">Login</a></p>
<?php endif; ?>

<div id="daftar-artikel" aria-live="polite"
     data-api-url="/lab10_php_oop/api/artikel.php"
     data-csrf="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
    Data akan dimuat...
</div>

<h3>Tambah Artikel (tanpa reload)</h3>
<form id="form-artikel">
    <label>Judul</label>
    <input type="text" id="judul" required>
    <label>Isi</label>
    <textarea id="isi" required></textarea>
    <button type="submit">Simpan Artikel</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
