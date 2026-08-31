<?php
declare(strict_types=1);

$activeRoute = '/paslaugos';
$pageTitle = 'Dūzgės sodyba - Paslaugos';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>
    <main>
        <div class="services-introduction-wrapper relative">
            <div class="services-bg"></div>
            <div class="services-heading-wrapper absolute">
                <h2>Paslaugos</h2>
            </div>
            <div class="service-item-wrapper absolute">
                <div class="banquet-service service-item flex-center">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <div class="bed-service service-item flex-center">
                    <i class="fas fa-couch"></i>
                </div>
                <div class="bathtube-service service-item flex-center">
                    <i class="fas fa-hot-tub"></i>
                </div>
            </div>
        </div>
        <div class="tablink-wrapper">
            <div class="tablink active-tablink">Didžioji salė</div>
            <div class="tablink">Mažoji salė</div>
            <div class="tablink">Apgyvendinimas</div>
            <div class="tablink">Maisto ruošimas</div>
            <div class="tablink">Maisto išvežimas</div>
            <div class="tablink">Kubilo nuoma</div>
         </div>
        <article class="services-banquet-wrapper relative">
            <div class="main-banquet active" id="big-banquet-section">
                <div class="main-banquet-description">
                    <h2 class="heading-bottom-border">Didžioji pokylių salė</h2>
                    <p>Didžioji pokylių salė talpina iki 60 svečių, o furšetų metu galime priimti net 80 svečių. Jums tikrai užteks vietos ne tik prie vaišių stalo,
                        bet šokiams ir žaidimams taip pat. Pokylių salės interjerą puošia židiniai, klinkerio dekoras, autoriniai tautodailininkų darbai.
                        Iš pagrindinės pokylių salės išėjus į terasą atsiveria puikus vaizdas į upę. Salėje oras kondicionuojamas, įrengtas grindinis šildymas,
                        tad bet kokiu metų laiku patalpoje bus pageidaujama oro temperatūra. </p>
                </div>
                <div class="main-banquet-img flex-center">
                    <img src="/images/pokyliu-saliu-nuoma-duzges-sodyba.jpg" width="600px">
                </div>
            </div>
            <div class="main-banquet">
                <div class="main-banquet-description">
                    <h2 class="heading-bottom-border">Mažoji pokylių salė</h2>
                    <p>Mažoji pokylių salė talpina iki 30 svečių. Ji pritaikyta ne tik šventei, bet ir seminarų ar mokymų organizavimui. Iš mažosios pokylių salės yra išėjimas
                        į lauko terasą. Tai puiki vieta tiems, kurie atvyksta su mažais vaikučiais.</p>
                </div>
                <div class="main-banquet-img flex-center">
                    <img src="/images/mazoji-sale.jpg" width="600px">
                </div>
            </div>
            <div class="main-banquet">
                <div class="main-banquet-description">
                    <h2 class="heading-bottom-border">Apgyvendinimas</h2>
                    <p>Antrajame pastato aukšte įrengti dviviečiai, triviečiai ir keturviečiai kambariai, pro kurių langus atsiveria vaizdas į Varduvos upę.
                        Tualetai ir dušai yra bendro naudojimo patalpose, tačiau nudojami individualiai. Hole rasite poilsio zoną su bibliotekėle, ten taip pat galite žiūrėti televizorių.
                        Jei didesnė svečių grupė norėtų gyventi kartu, galime Jums pasiūlyti 6-vietį kambarį, su atskira mini virtuve, tuoletu ir dušu.
                       Sodyboje yra bendro naudojimo patalpos, kuriose galite ne tik pasišildyti, bet ir pasigaminti maistą. Jūsų patogumui yra viryklė, šaldytuvai, mikrobangų krosnelė, indaplovė, indai. </p>
                </div>
                <div class="main-banquet-img flex-center">
                    <img src="/images/apgyvendinimas.jpg" width="600px">
                </div>
            </div>
            <div class="main-banquet">
                <div class="main-banquet-description">
                    <h2 class="heading-bottom-border">Maisto ruošimas</h2>
                    <p>Mes turime sukaupę asmeninę patirtį ruošiant maistą ne tik pobūviams bet ir kitoms progoms.
                        Gaminame virš 100 receptūrų patiekalų. Mums svarbiausia – maisto kokybė, maisto sauga ir maisto estetika.
                        Visada atsižvelgiame į užsakovo pageidavimus ir visada galime patarti sudarant renginio meniu.
                    </p>
                </div>
                <div class="main-banquet-img flex-center">
                    <img src="/images/salti-patiekalai-duzges-sodyba.jpg" width="600px">
                </div>
            </div>
            <div class="main-banquet flex">
                <div class="main-banquet-description">
                    <h2 class="heading-bottom-border">Maisto išvežimas</h2>
                    <p>Teikiame pagaminto maisto išvežimo į užsakovo nurodytą vietą paslaugą.
                        Galime atvykti ne tik su pagamintu ir lėkštėse serviruotu maistu, karštais patiekalais tam skirtuose termosuose, bet ir su savo indais.
                    </p>
                </div>
                <div class="main-banquet-img flex-center">
                    <img src="/images/isvezimas.jpg" width="600px">
                </div>
            </div>
            <div class="main-banquet flex">
                <div class="main-banquet-description">
                    <h2 class="heading-bottom-border">Kubilo nuoma</h2>
                    <p>Sodyboje yra kubilas, kuriame vienu metu gali maudytis 10-12 žmonių. Mes naudojame upės vandenį, todėl vandens maudynės tampa dar malonesnėmis. </p>
                </div>
                <div class="main-banquet-img flex-center">
                    <img src="/images/kubilas-duzges-sodyba.jpg" width="600px">
                </div>
            </div>
        </article>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/paslaugos.js"></script>
    <script src="/js/nav.js"></script>
    <script src="/js/email.js"></script>
</body>
</html>
