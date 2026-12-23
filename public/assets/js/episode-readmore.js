/**
 * Potong deskripsi episode 200 karakter dan beri tombol "Lihat Selengkapnya".
 *
 * Markup yang diharapkan (dipakai Listen dan halaman segmen):
 *   <article class="podcast-card">
 *     ... <p>deskripsi</p>
 *     <button type="button" class="read-more" hidden>Lihat Selengkapnya</button>
 *   </article>
 * Teks tombol dipertahankan dari halaman lama. Aman bila tidak ada .podcast-card.
 */
document.addEventListener('DOMContentLoaded', function () {
    var maxLength = 200;

    document.querySelectorAll('.podcast-card').forEach(function (card) {
        var description = card.querySelector('p');
        var button = card.querySelector('.read-more');

        if (!description || !button) {
            return;
        }

        var fullText = description.textContent.trim();

        if (fullText.length <= maxLength) {
            button.hidden = true;
            return;
        }

        var truncatedText = fullText.substring(0, maxLength) + '...';
        var expanded = false;

        description.textContent = truncatedText;
        button.hidden = false;
        button.setAttribute('aria-expanded', 'false');

        button.addEventListener('click', function () {
            expanded = !expanded;
            description.textContent = expanded ? fullText : truncatedText;
            button.textContent = expanded ? 'Tampilkan Lebih Sedikit' : 'Lihat Selengkapnya';
            button.setAttribute('aria-expanded', String(expanded));
        });
    });
});
