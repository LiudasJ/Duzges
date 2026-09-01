<?php
declare(strict_types=1);

$activeRoute = '/';
$pageTitle = 'Dūzgės sodyba';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>
    <main>
        <article class="us-introduction-wrapper">
            <div class="us-img"></div>
            <div class="us-text">
                <h3 id="intro" class="main-color">Apie mūsų sodybą</h3>
                <p>Mažeikių rajone, Sedos miestelyje ant Varduvos upės kranto įkurta sodyba, kurioje laukiami visi, norintys švęsti vestuves, vaikų krikštynas, jubiliejus, gimtadienius ar giminės sueigas.</p>
                <p>Sodybos patalpos taip pat pritaikytos renginiams, konferencijoms, mokymams, poilsiui bei trumpalaikiam apyvendinimui. Sodyba laukia svečių ištisus metus.
                    Nuo Mažeikių, Telšių ir Plungės iki sodybos 25 — 30 km. Į sodybą veda asfaltuoti keliai, tad atvykti nekils sunkumų bet kokiu metų laiku.</p>
                <p>Dūzgės sodyba įsikūrusi miestelio pakraštyje, 1 hektaro plote. Erdvus kiemas, upė, žalieji plotai, pergolės, terasos, pavėsinės, automobilių parkavimo aikštelės užtikrina svečiams patogumą ir privatumą.
                    Mes taip pat pasirūpinome svečiais, turinčiais judėjimo negalią.<br><br>
                    <span class="main-color">Dūzgės sodyba</span> — puiki vieta pabėgti nuo miesto šurmulio ir pabūti su savo artimaisiais gamtos prieglobstyje.
                </p>
            </div>
        </article>
        <article id="about-wrapper" class="about-wrapper flex-center">
            <div class="services-wrapper flex relative">
                <div class="banquet-wrapper relative">
                    <h2 class="main-color heading-bottom-border">Pokylių salės</h2>
                    <div class="banquet-img service-about-img default-info-shape"></div>
                    <div class="bubbles-container banquet-bubbles-container"></div>
                    <div class="service-desc">
                        <p>Mūsų sodyboje įrengtos 2 salės, puikiai tinkančios tiek kuklioms, tiek ir iškilmingoms šventėms.
                            Didžiojoje salėje telpa iki 60 žmonių, mažojoje - apie 30.</p>
                    </div>
                    <a class="read-more btn primary-btn" href="/paslaugos#main-banquet">Paslaugos</a>
                </div>
                <div class="food-wrapper relative">
                    <h2 class="main-color heading-bottom-border">Maisto ruošimas</h2>
                    <div class="food-img service-about-img default-info-shape"></div>
                    <div class="bubbles-container food-bubbles-container"></div>
                    <div class="service-desc">
                        <p>Sodybos virtuvėje naudojame pramonines virykles bei orkaites, todėl maistą ruošiame patys ir galime
                            užtikrinti jo šviežumą ir skonį. Sodyboje ruošiami karštieji patiekalai bei užkandžiai alaus stalui.</p>
                    </div>
                    <a class="read-more btn primary-btn" href="/paslaugos#food">Paslaugos</a>
                </div>
                <div class="accommodation-wrapper relative">
                    <h2 class="main-color heading-bottom-border">Apyvendinimas</h2>
                    <div class="accommodation-img service-about-img default-info-shape"></div>
                    <div class="bubbles-container acco-bubbles-container"></div>
                    <div class="service-desc">
                        <p>Sodyboje įrengti dviviečiai, triviečiai ir keturviečiai kambariai bei bendro naudojimo dušai.
                            Vasaros metu patogiai galime apgyvendinti apie 60 žmonių. Žiemos metu apie 50.</p>
                    </div>
                    <a class="read-more btn primary-btn" href="/paslaugos#accommodation">Paslaugos</a>
                </div>
                <div class="bathtube-wrapper relative">
                    <h2 class="main-color heading-bottom-border">Kubilas</h2>
                    <div class="bathtube-img service-about-img default-info-shape"></div>
                    <div class="bubbles-container bathtube-bubbles-container"></div>
                    <div class="service-desc">
                        <p>Sodyboje neseniai pakeistas kubilas, kuriame vienu metu gali maudytis iki 12 asmenų.</p>
                    </div>
                    <a class="read-more btn primary-btn" href="/paslaugos#accommodation">Paslaugos</a>
                </div>
                <div id="services-modal-wrapper" class="scale-0">
                    <span id="services-modal-closeBtn">&#9932;</span>
                    <div class="service-modal-img-container">
                        <img id="service-modal-img" src="/images/auripictures-230.jpg" width="700px">
                    </div>
                </div>
            </div>
        </article>
        <div id="gallery" class="gallery-wrapper">
            <h2 class="main-color heading-bottom-border">Nuotraukų galerija</h2>
            <div class="flex photo-gallery">
                <div class="sample-wrapper flex">
                    <?php
                    $galleryImages = [
                        ['duzges-sodyba-saliu-nuoma-mazeikiai.jpg', 'Dūzgės sodybos lauko terasėlės pusė'],
                        ['duzges-sodyba-bendras-vaizdas.jpg', 'Įvažiavimas į Dūzgės sodybą'],
                        ['duzges-sodyba-upes-puse.jpg', 'Dūzgės sodyba - vaizdas nuo upės pusės'],
                        ['duzges-sodyba-kiemas.jpg', 'Dūzgės sodybos vidinis kiemelis'],
                        ['duzges-sodyba-vidinis-kiemas.jpg', 'Vidinis kiemelis - automobilių aikštelė'],
                        ['duzges-sodyba-vidinis-kiemelis.jpg', 'Įėjimas į pokylių salę iš kiemelio pusės'],
                        ['duzges-sodyba-lauko-stalai.jpg', 'Poilsio vieta vidiniame kiemelyje'],
                        ['duzges-sodyba-lauko-terasa.jpg', 'Didžioji Dūzgės sodybos terasa'],
                        ['duzges-sodyba-sales-terasa.jpg', 'Lauko terasėlė išėjus iš didžiosios pokylių salės'],
                        ['duzges-sodyba-kubilas-uzdengtas.jpg', 'Kubilas Dūzgės sodyboje'],
                        ['kubilas-duzges-sodyba-nuoma.jpg', 'Kubilas Dūzgės sodyboje'],
                        ['duzges-sodyba-kubilo-terasa.jpg', 'Terasėlė prie kubilo'],
                        ['duzges-sodyba-pirties-namelis.jpg', 'Kubilo namelis ir terasėlė'],
                        ['duzges-sodyba-batutas.jpg', 'Vaikų pramoga - batutas'],
                        ['veliavos-duzges-sodyba.jpg', 'Vėliavos Dūzgės sodyboje'],
                        ['fasadas-duzges-sodyba.jpg', 'Išėjimas iš didžiosios salės į terasėlę'],
                        ['sales-nuoma-mazeikiu-rajone.jpg', 'Apvalus stalas Dūzgės sodyboje'],
                        ['pokyliu-saliu-nuoma-duzges-sodyba.jpg', 'Dūzgės sodyba. Didysis stalas didžiojoje salėje'],
                        ['pokyliu-sales-nuoma-mazeikiuose.jpg', 'Apvalus stalas Dūzgės sodyboje'],
                        ['pokyliu-sale.jpg', 'Didžioji salė Dūzgės sodyboje'],
                        ['uzkandziai-duzges-sodyba.jpg', 'Šaltieji patiekalai Dūzgės sodyboje'],
                        ['salti-patiekalai-duzges-sodyba.jpg', 'Šaltieji patiekalai Dūzgės sodyboje'],
                        ['maistas-duzges-sodyba-mazeikiu-rajonas.jpg', 'Šaltieji patiekalai Dūzgės sodyboje'],
                        ['alaus-stalas-duzges-sodyba.jpg', 'Šaltieji patiekalai Dūzgės sodyboje'],
                        ['patriotizmas-duzges-sodyba.jpg', 'Ypatingos šventės minėjimas Dūzgės sodyboje'],
                        ['salti-uzkandziai1.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['salti-uzkandziai2.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['uzkandziai-alaus-duzges-sodyba.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['salti-uzkandziai3.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['salti-uzkandziai4.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['salti-patiekalai-duzges-sodyboje.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['salti-uzkandziai5.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['salti-uzkandziai6.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['maisto-ruosimas.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['duzges-sodyba-salti-patiekalai.jpg', 'Vieno kąsnio užkandėliai Dūzgės sodyboje'],
                        ['duonos-tortas-duzges-sodyba.jpg', 'Sūrio tortas'],
                    ];
                    foreach ($galleryImages as [$file, $alt]): ?>
                    <div class="sample">
                        <img class="myImg" src="/images/<?= htmlspecialchars($file, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($alt, ENT_QUOTES) ?>" width="200px">
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="sample-showcase relative">
                    <div class="sample-showcase-img flex">
                        <img id="modal-img" width="700px" height="500px">
                        <p id="sample-showcase-alt" class="main-color"></p>
                    </div>
                    <a class="prev absolute">&#10094;</a>
                    <a class="next absolute">&#10095;</a>
                </div>
            </div>
        </div>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/main.js"></script>
    <script src="/js/nav.js"></script>
    <script src="/js/email.js"></script>
</body>
</html>
