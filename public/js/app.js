/**
 * EduSmart AI — Global scripts
 */
document.addEventListener('DOMContentLoaded', function () {
    // Auto-dismiss alerts after 4 seconds
    document.querySelectorAll('.alert-auto-dismiss').forEach(function (el) {
        setTimeout(function () {
            if (window.bootstrap && bootstrap.Alert) {
                const alert = bootstrap.Alert.getOrCreateInstance(el);
                alert.close();
            }
        }, 4000);
    });
});