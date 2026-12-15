document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formAlat');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        let isValid = true;

        // Bersihkan semua pesan error sebelumnya
        form.querySelectorAll('.error-msg').forEach(el => el.textContent = '');

        const setError = (idInput, pesan) => {
            const errorEl = document.getElementById('error-' + idInput);
            if (errorEl) errorEl.textContent = pesan;
            isValid = false;
        };

        const kode = document.getElementById('kode_alat').value.trim();
        const nama = document.getElementById('nama_alat').value.trim();
        const merk = document.getElementById('merk').value.trim();
        const tahun = document.getElementById('tahun_beli').value.trim();
        const jumlah = document.getElementById('jumlah').value.trim();
        const kondisi = document.getElementById('kondisi').value;

        const tahunSekarang = new Date().getFullYear();

        // 1. Kode alat: diawali huruf A diikuti 3 angka (contoh: A001)
        if (kode === '') {
            setError('kode_alat', 'Kode alat wajib diisi.');
        } else if (!/^A\d{3}$/.test(kode)) {
            setError('kode_alat', 'Kode alat harus diawali huruf A diikuti 3 angka (contoh: A001).');
        }

        // 2. Nama alat: wajib diisi & minimal 4 karakter
        if (nama === '') {
            setError('nama_alat', 'Nama alat wajib diisi.');
        } else if (nama.length < 4) {
            setError('nama_alat', 'Nama alat minimal 4 karakter.');
        }

        // 3. Merk: wajib diisi
        if (merk === '') {
            setError('merk', 'Merk wajib diisi.');
        }

        // 4. Tahun beli: 4 digit antara 2000 sampai tahun sekarang
        const tahunNum = Number(tahun);
        if (tahun === '') {
            setError('tahun_beli', 'Tahun beli wajib diisi.');
        } else if (!/^\d{4}$/.test(tahun) || tahunNum < 2000 || tahunNum > tahunSekarang) {
            setError('tahun_beli', `Tahun beli harus 4 digit antara 2000 sampai ${tahunSekarang}.`);
        }

        // 5. Jumlah: harus lebih dari 0
        const jumlahNum = Number(jumlah);
        if (jumlah === '') {
            setError('jumlah', 'Jumlah wajib diisi.');
        } else if (!Number.isInteger(jumlahNum) || jumlahNum <= 0) {
            setError('jumlah', 'Jumlah harus berupa angka lebih dari 0.');
        }

        // 6. Kondisi: harus dipilih
        if (kondisi === '') {
            setError('kondisi', 'Kondisi alat wajib dipilih.');
        }

        if (!isValid) {
            e.preventDefault(); // Batalkan pengiriman form jika masih ada error
        }
    });
});