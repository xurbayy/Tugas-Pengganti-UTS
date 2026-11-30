// Minta konfirmasi sebelum menghapus data.
document.querySelectorAll('.form-hapus').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const yakin = window.confirm('Yakin ingin menghapus data ini?');

        if (!yakin) {
            event.preventDefault();
        }
    });
});

// Tutup pesan sukses atau gagal otomatis setelah beberapa detik.
window.setTimeout(() => {
    document.querySelectorAll('.alert-dismissible').forEach((el) => {
        const alert = bootstrap.Alert.getOrCreateInstance(el);
        alert.close();
    });
}, 4000);