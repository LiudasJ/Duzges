<?php
declare(strict_types=1);

$activeRoute = '';
$pageTitle = 'Dūzgės sodyba - Puslapis nerastas';
require __DIR__ . '/../partials/head.php';
?>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>
    <main>
        <div class="services-introduction-wrapper relative">
            <div class="services-heading-wrapper absolute">
                <h2>404 - Puslapis nerastas</h2>
            </div>
        </div>
        <article class="us-introduction-wrapper">
            <p>Deja, tokio puslapio nėra. Grįžkite į <a href="/">pradžios puslapį</a>.</p>
        </article>
    </main>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="/js/nav.js"></script>
    <script src="/js/email.js"></script>
</body>
</html>
