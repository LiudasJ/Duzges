<?php
/**
 * @var string $activeRoute
 */
$isHome = $activeRoute === '/';
$headingTag = $isHome ? 'h2' : 'h1';
?>
<header class="header-wrapper<?= $isHome ? ' relative' : '' ?>">
    <div class="top-wrapper flex">
        <div class="logo-div flex-center">
            <a href="/"><img src="/images/logo.png" alt="Duzges sodyba - pokylių salės nuoma Mažeikių rajone"></a>
        </div>
        <div class="top-wrapper-heading">
            <<?= $headingTag ?> class="main-color">Dūzgės sodyba</<?= $headingTag ?>>
        </div>
        <nav class="nav relative">
            <ul class="list-items flex">
                <li><a href="/"><b>Apie mus</b></a></li>
                <li><a href="/paslaugos"><b>Paslaugos</b></a></li>
                <li><a href="/kontaktai"><b>Kontaktai</b></a></li>
            </ul>
        </nav>
    </div>
    <?php if ($isHome): ?>
    <div class="title-wrapper relative flex-center">
        <div class="heading-wrapper flex-center">
            <div class="title">
                <h1>Dūzgės sodyba</h1>
                <p>Pokylių salės nuoma vestuvėms, krikštynoms, jubiliejams ir šeimos susitikimams</p>
            </div>
        </div>
        <div class="flex-center">
            <div class="header-btns-wrapper flex absolute">
                <div class="btn primary-btn">
                    <a href="/paslaugos">Paslaugos</a>
                </div>
                <div class="btn alternative-btn">
                    <a href="/kontaktai">Kontaktai</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="burger-wrapper absolute">
        <div class="burger-item"></div>
        <div class="burger-item"></div>
        <div class="burger-item"></div>
    </div>
    <div class="mobile-nav-wrapper absolute">
        <ul class="mobile-nav-ul">
            <li><i class="fas fa-home"></i><a href="/">Pagrindinis</a></li>
            <li><i class="fas fa-info-circle"></i><a href="/paslaugos">Paslaugos</a></li>
            <li><i class="fas fa-street-view"></i><a href="/kontaktai">Kontaktai</a></li>
        </ul>
        <h3 class="mobile-nav-heading text-align-center main-color">Dūzgės sodyba</h3>
    </div>
</header>
