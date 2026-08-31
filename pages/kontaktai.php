<?php
declare(strict_types=1);

$activeRoute = '/kontaktai';
$pageTitle = 'Dūzgės sodyba - Kontaktai';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>
    <main>
        <div class="services-introduction-wrapper relative">
            <div class="contacts-top-bg"></div>
            <div class="services-heading-wrapper absolute">
                <h2>Kontaktai</h2>
            </div>
        </div>
        <div class="contacts-container flex relative">
            <div class="contacts-bg flex-center">
                <img src="/images/bee-1096917.png" alt="paveiksliukas bitė" width="400px">
            </div>
            <form id="form" class="form-wrapper absolute" method="POST" action="/kontaktai/pranesti">
                <h2 class="main-color heading-bottom-border">Parašykite užpildę formą:</h2>
                <div class="form-item-wrapper flex">
                    <div class="form-item">
                        <div class="form-label">
                            <label><b>Vardas*</b></label><span id="error-name" class="error"></span>
                        </div>
                        <div class="form-input">
                            <input class="input-field" type="text" placeholder="Įveskite savo vardą" name="fname">
                        </div>
                    </div>
                    <div class="form-item">
                        <div class="form-label">
                            <label><b>El.paštas*</b></label><span id="error-email" class="error"></span>
                        </div>
                        <div class="form-input">
                            <input class="input-field" type="text" placeholder="Įveskite savo el.paštą" name="email">
                        </div>
                    </div>
                </div>
                <div class="form-item-wrapper flex">
                    <div class="form-item">
                        <div class="form-label">
                            <label><b>Tel. nr.*</b></label><span id="error-tel" class="error"></span>
                        </div>
                        <div class="form-input">
                            <input class="input-field" type="text" placeholder="Įveskite telefono numerį" name="tel">
                        </div>
                    </div>
                    <div class="form-item">
                        <div class="form-label">
                            <label><b>Tema</b></label><span class="error" id="error-title"></span>
                        </div>
                        <div class="form-input">
                            <input class="input-field" type="text" placeholder="Klausimo tema" name="title">
                        </div>
                    </div>
                </div>
                <div class="form-message-wrapper">
                    <label class="main-color"><b>Klauskite*&nbsp;<span id="message-length" class="message-length">Simbolių limitas: 0 / 300</span></b></label>
                    <span id="error-message" class="error"></span>
                    <textarea id="messageText" class="input-field" rows="10" placeholder="Jūsų žinutė" name="message"></textarea>
                </div>
                <div class="submit-wrapper">
                    <input id="formSendBtn" type="submit" value="Siųsti">
                </div>
                <div class="message-progress-bar-wrapper relative">
                    <div id="progress-bar" class="progress-bar text-align-center absolute">0%</div>
                </div>
            </form>
            <div class="contacts-wrapper flex absolute">
                <div class="contacts-item flex">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <p>Parašykite mums laišką:</p>
                        <span><a class="email-link" href=""></a></span>
                    </div>
                </div>
                <div class="contacts-item flex">
                    <div class="contact-icon">
                        <i class="fas fa-street-view"></i>
                    </div>
                    <div class="contact-text">
                        <p>Mūsų adresas:</p>
                        <span>V.Gadono g. 22, Seda.</span>
                    </div>
                </div>
                <div class="contacts-item flex">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-text">
                        <p>Paskambinkite mums:</p>
                        <span><a href="tel:+37068770662">+37068770662 Jolanta</a></span>
                        <span><a href="tel:+37067788325">+37067788325 Andrius</a></span>
                    </div>
                </div>
                <div class="contacts-item flex">
                    <div class="contact-text">
                        <p>Kiti būdai susisiekti su mumis:</p>
                        <div class="social">
                            <a href="https://www.facebook.com/duzgessodyba/" target="_blank"><span><i class="fab fa-facebook"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="map-container flex">
            <div class="map-link relative">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1320.7712549956118!2d22.091566755316784!3d56.16983553230985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.
                1!3m3!1m2!1s0x46e57058ad30e045%3A0xb37ae6cbb94b2188!2sV.%20Gadono%20g.%2022%2C%20Seda%2089379!5e0!3m2!1slt!2slt!4v1586721543842!5m2!1slt!2slt"
                width="100%" height="300" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                <p class="absolute"><b>*įvažiavimas iš V.Gadono gatvės!</b></p>
            </div>
        </div>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/kontaktai.js"></script>
    <script src="/js/nav.js"></script>
    <script src="/js/email.js"></script>
</body>
</html>
