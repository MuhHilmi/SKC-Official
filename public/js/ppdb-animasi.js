(function () {
    var root = document.querySelector(".ppdb-landing");

    // Lewati bila pengguna meminta gerakan dikurangi atau browser lama
    if (!root || !("IntersectionObserver" in window) ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        return;
    }

    root.classList.add("anim");

    var all = function (selector) {
        return Array.prototype.slice.call(root.querySelectorAll(selector));
    };

    // Elemen yang muncul saat di-scroll
    var muncul = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("is-in");
                muncul.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    // [selector, jeda antar elemen dalam detik]
    [
        [".ppdb-duo-text", 0],
        [".ppdb-duo-images img", 0.15],
        [".ppdb-section-head", 0],
        [".ppdb-program", 0.12],
        [".ppdb-advantages li", 0.1],
        [".ppdb-step", 0.5],
        [".ppdb-wave", 0.15],
        [".ppdb-person", 0.12],
        [".ppdb-final .ppdb-shell", 0]
    ].forEach(function (group) {
        all(group[0]).forEach(function (el, i) {
            el.style.setProperty("--jeda", (i * group[1]) + "s");
            el.classList.add("anim-item");
            muncul.observe(el);
        });
    });

    all(".ppdb-garis").forEach(function (el) { muncul.observe(el); });

    // Tandai menu sesuai bagian yang sedang berada di tengah layar
    var links = all(".ppdb-jump a");
    var aktif = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            var link = root.querySelector('.ppdb-jump a[href="#' + entry.target.id + '"]');
            if (link) link.classList.toggle("is-aktif", entry.isIntersecting);
        });
    }, { rootMargin: "-45% 0px -54% 0px" });

    links.forEach(function (link) {
        var section = document.getElementById(link.getAttribute("href").slice(1));
        if (section) aktif.observe(section);
    });

    // Efek "pop" saat nomor berhasil disalin
    all(".ppdb-copy").forEach(function (btn) {
        new MutationObserver(function () {
            btn.classList.toggle("is-tersalin", btn.textContent === "Tersalin");
        }).observe(btn, { childList: true });
    });
})();
