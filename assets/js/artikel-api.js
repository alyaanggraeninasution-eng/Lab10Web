// Praktikum 12 - Fetch API untuk artikel
const daftarEl = document.getElementById('daftar-artikel');
const API_URL = (daftarEl && daftarEl.dataset.apiUrl) || '/lab10_php_oop/api/artikel.php';
const CSRF_TOKEN = (daftarEl && daftarEl.dataset.csrf) || '';

function tampilkanPesan(teks) {
    const pesan = document.getElementById('pesan-api');
    if (pesan) pesan.textContent = teks;
}

// Request JSON ke API; melempar Error jika response bukan 2xx
async function kirimRequest(url, method, payload) {
    const options = {
        method,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN }
    };
    if (payload !== undefined) options.body = JSON.stringify(payload);

    const response = await fetch(url, options);
    const result = await response.json();
    if (!response.ok) {
        throw new Error(result.message || `HTTP ${response.status}`);
    }
    return result;
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;   // textContent: HTML tidak dieksekusi
            isi.textContent = artikel.isi;
            item.append(judul, isi);

            // Pengayaan: tombol ubah (PUT) dan hapus (DELETE)
            const btnUbah = document.createElement('button');
            btnUbah.type = 'button';
            btnUbah.textContent = 'Ubah';
            btnUbah.addEventListener('click', () => ubahArtikel(artikel));

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', () => hapusArtikel(artikel));

            item.append(btnUbah, ' ', btnHapus);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

async function ubahArtikel(artikel) {
    const judul = prompt('Judul baru:', artikel.judul);
    if (judul === null) return;
    const isi = prompt('Isi baru:', artikel.isi);
    if (isi === null) return;

    try {
        const result = await kirimRequest(`${API_URL}?id=${artikel.id}`, 'PUT',
            { judul: judul.trim(), isi: isi.trim() });
        tampilkanPesan(result.message);
        await loadArtikel();
    } catch (error) {
        tampilkanPesan('Gagal: ' + error.message);
    }
}

async function hapusArtikel(artikel) {
    if (!confirm('Hapus artikel "' + artikel.judul + '"?')) return;

    try {
        const result = await kirimRequest(`${API_URL}?id=${artikel.id}`, 'DELETE');
        tampilkanPesan(result.message);
        await loadArtikel();
    } catch (error) {
        tampilkanPesan('Gagal: ' + error.message);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };

        tampilkanPesan('Mengirim data...');

        try {
            const result = await kirimRequest(API_URL, 'POST', payload);
            tampilkanPesan(result.message);
            form.reset();
            await loadArtikel();
        } catch (error) {
            tampilkanPesan('Gagal: ' + error.message);
        }
    });
});
