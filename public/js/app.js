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