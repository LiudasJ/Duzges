<?php
/**
 * @var string $activeRoute
 */
?>
<footer id="footer" class="footer relative">
    <div class="footer-container flex">
        <div class="footer-nav footer-section">
            <h3>Siūlome paskaityti:</h3>
            <ul>
                <?php if ($activeRoute === '/'): ?>
                <li><span id="toIntro">Apie mus</span></li>
                <?php else: ?>
                <li><a href="/">Apie mus</a></li>
                <?php endif; ?>
                <?php if ($activeRoute !== '/paslaugos'): ?>
                <li><a href="/paslaugos">Paslaugos</a></li>
                <?php endif; ?>
                <?php if ($activeRoute !== '/kontaktai'): ?>
                <li><a href="/kontaktai">Kontaktai</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="footer-working-hours footer-section">
            <h3>Sodybą apžiūrėti galite:</h3>
            <ul>
                <li><span class="footer-info-text">I - VII: 8:00 - 21:00 val.</span></li>
                <li>Maloniai prašome prieš atvykstant<br>pranešti nurodytais kontaktais</li>
            </ul>
        </div>
        <div class="footer-contacts footer-section">
            <h3>Kontaktai:</h3>
            <ul>
                <li><span class="footer-info-text"><a class="email-link" href=""></a></span></li>
                <li><span class="footer-info-text"><a href="tel:+37068770662">+37068770662</a></span> Jolanta</li>
                <li><span class="footer-info-text"><a href="tel:+37067788325">+37067788325</a></span> Andrius</li>
            </ul>
            <h3>Soc.tinklai:</h3>
            <a class="footer-info-text" href="https://www.facebook.com/duzgessodyba/" target="_blank"><span><i class="fab fa-facebook"></i></span></a>
        </div>
    </div>
    <div class="to-top-arrow"><i class="far fa-arrow-alt-circle-up"></i><span class="tooltip">į viršų</span></div>
    <div class="copyrights">
        <span>Dūzgės sodyba, 2020</span>
    </div>
</footer>
