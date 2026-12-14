<?php
/**
 * REST API Artikel - Praktikum 12
 *
 * GET    /api/artikel.php          -> daftar artikel          (publik)
 * GET    /api/artikel.php?id=5     -> satu artikel            (publik)
 * POST   /api/artikel.php          -> tambah artikel          (login + CSRF)
 * PUT    /api/artikel.php?id=5     -> ganti artikel           (login + CSRF)
 * PATCH  /api/artikel.php?id=5     -> ubah sebagian artikel   (login + CSRF)
 * DELETE /api/artikel.php?id=5     -> hapus artikel           (login + CSRF)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/auth.php';

header('Content-Type: application/json; charset=utf-8');

function kirimJson(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

// Hanya method yang didukung
if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    kirimJson(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    $db = new Database();

    // ---------- GET ----------
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                kirimJson(400, ['success' => false, 'message' => 'ID tidak valid']);
            }
            $artikel = $db->getArticleById($id);
            if (!$artikel) {
                kirimJson(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
            }
            kirimJson(200, ['success' => true, 'data' => $artikel]);
        }

        kirimJson(200, ['success' => true, 'data' => $db->getAllArticles()]);
    }

    // ---------- Method tulis: wajib login ----------
    if (!Auth::check()) {
        kirimJson(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }

    // Perlindungan CSRF (API memakai cookie session)
    $csrfSession = $_SESSION['csrf_token'] ?? '';
    $csrfHeader  = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($csrfSession === '' || !hash_equals($csrfSession, $csrfHeader)) {
        kirimJson(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }

    // DELETE tidak membawa body; method lain wajib mengirim JSON valid
    $input = [];
    if ($method !== 'DELETE') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            kirimJson(400, ['success' => false, 'message' => 'Body request harus berupa JSON yang valid']);
        }
    }

    // ---------- POST ----------
    if ($method === 'POST') {
        $judul = trim((string)($input['judul'] ?? ''));
        $isi   = trim((string)($input['isi'] ?? ''));

        if ($judul === '' || $isi === '') {
            kirimJson(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }

        $newId = $db->insertArticle($judul, $isi);
        if ($newId !== false) {
            kirimJson(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $newId
            ]);
        }
        kirimJson(500, ['success' => false, 'message' => 'Gagal menyimpan artikel']);
    }

    // ---------- PUT / PATCH / DELETE: butuh ID ----------
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirimJson(400, ['success' => false, 'message' => 'ID tidak valid']);
    }

    $lama = $db->getArticleById($id);
    if (!$lama) {
        kirimJson(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
    }

    if ($method === 'DELETE') {
        $deleted = $db->deleteArticle($id);
        if ($deleted === false) {
            kirimJson(500, ['success' => false, 'message' => 'Gagal menghapus artikel']);
        }
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    // PUT = ganti seluruh resource (judul & isi wajib), PATCH = sebagian
    if ($method === 'PUT') {
        $judul = trim((string)($input['judul'] ?? ''));
        $isi   = trim((string)($input['isi'] ?? ''));
    } else {
        $judul = array_key_exists('judul', $input) ? trim((string)$input['judul']) : $lama['judul'];
        $isi   = array_key_exists('isi', $input) ? trim((string)$input['isi']) : $lama['isi'];
    }

    if ($judul === '' || $isi === '') {
        kirimJson(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
    }

    if ($db->updateArticle($id, $judul, $isi)) {
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
    }
    kirimJson(500, ['success' => false, 'message' => 'Gagal memperbarui artikel']);

} catch (Throwable $e) {
    error_log($e->getMessage());
    kirimJson(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
