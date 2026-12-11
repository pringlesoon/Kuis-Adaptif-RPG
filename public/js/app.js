/* Kuis Adaptif RPG — skrip kecil untuk hitung mundur ujian. */
(function () {
    var el = document.getElementById('timer-ujian');
    if (!el) return;

    var deadline = parseInt(el.getAttribute('data-deadline'), 10);
    var form = document.getElementById('form-ujian');

    function fmt(detik) {
        detik = Math.max(0, detik);
        var m = Math.floor(detik / 60);
        var s = detik % 60;
        return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
    }

    function tick() {
        var sisa = Math.max(0, deadline - Math.floor(Date.now() / 1000));
        el.textContent = '⏱️ ' + fmt(sisa);

        if (sisa <= 60) {
            el.classList.add('habis');
        }

        if (sisa <= 0) {
            clearInterval(timer);
            if (form) {
                form.submit();
            } else {
                window.location.reload();
            }
        }
    }

    tick();
    var timer = setInterval(tick, 1000);
})();
