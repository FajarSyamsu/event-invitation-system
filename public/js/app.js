document.addEventListener('DOMContentLoaded', function () {

    // Menghilangkan notifikasi setelah beberapa detik.
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {
        if (alert.classList.contains('alert-dismissible')) {
            setTimeout(function () {
                const instance = bootstrap.Alert.getOrCreateInstance(alert);
                instance.close();
            }, 5000);
        }
    });

    // Konfirmasi sebelum logout.
    const logoutForms = document.querySelectorAll(
        'form[action="index.php?page=logout"]'
    );

    logoutForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmLogout = confirm(
                'Apakah kamu yakin ingin logout?'
            );

            if (!confirmLogout) {
                event.preventDefault();
            }
        });
    });

});

const invitationForm = document.querySelector("#invitationForm");

if (invitationForm) {
    invitationForm.addEventListener("submit", function (event) {
        const judul = invitationForm.querySelector('[name="judul"]').value.trim();
        const namaAcara = invitationForm.querySelector('[name="nama_acara"]').value.trim();
        const lokasi = invitationForm.querySelector('[name="lokasi"]').value.trim();

        if (judul.length < 3 || namaAcara.length < 3 || lokasi.length === 0) {
            event.preventDefault();
            alert("Periksa kembali data undangan. Pastikan semua kolom wajib sudah benar.");
        }
    });
}

// Loading state ketika form dikirim
document.querySelectorAll("form").forEach(function (form) {
    form.addEventListener("submit", function () {
        if (!form.checkValidity()) {
            return;
        }

        const button = form.querySelector('button[type="submit"]');

        if (button && !button.disabled) {
            button.dataset.originalText = button.innerHTML;
            button.innerHTML = "Memproses...";
            button.disabled = true;
        }
    });
});

// Loading state ketika membuka halaman lain
document.querySelectorAll("a[href]").forEach(function (link) {
    link.addEventListener("click", function () {
        const href = link.getAttribute("href");

        if (
            !href ||
            href.startsWith("#") ||
            href.startsWith("javascript:") ||
            link.target === "_blank"
        ) {
            return;
        }

        document.body.classList.add("page-loading");
    });
});