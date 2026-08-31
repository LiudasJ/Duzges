<?php
declare(strict_types=1);

/**
 * Handles the AJAX contact form submission from /kontaktai (js/kontaktai.js).
 * Expected to be required by router.php, which already loaded config.php.
 */

header('Content-Type: application/json; charset=utf-8');

$errors = [];

$name = trim((string)($_POST['fname'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$tel = trim((string)($_POST['tel'] ?? ''));
$title = trim((string)($_POST['title'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '') {
    $errors['emptyName'] = 'reikalingas vardas';
} elseif (!preg_match('/^[a-zA-Ząčęėįšųūž ]*$/u', $name)) {
    $errors['wrongName'] = 'galimos tik raidės ir tarpeliai';
} elseif (mb_strlen($name) > 50) {
    $errors['longName'] = 'vardui skirta iki 50 simbolių';
}

if ($email === '') {
    $errors['emptyEmail'] = 'reikalingas el.p.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['wrongEmail'] = 'neteisingas el.p formatas';
} elseif (strlen($email) > 50) {
    $errors['longEmail'] = 'el.p skirta iki 50 simbolių';
}

if ($tel === '') {
    $errors['emptyTel'] = 'reikalingas tel.nr.';
} elseif (!preg_match('/^[0-9+]*$/', $tel)) {
    $errors['wrongTel'] = 'neteisingas tel. nr.';
}

if ($title === '') {
    $errors['emptyTitle'] = 'reikalinga tema';
} elseif (!preg_match('/^[a-zA-Ząčęėįšųūž ]*$/u', $title)) {
    $errors['wrongTitle'] = 'galimos tik raidės ir tarpeliai';
} elseif (mb_strlen($title) > 50) {
    $errors['longTitle'] = 'temai skirta 50 simbolių';
}

if ($message === '') {
    $errors['emptyMessage'] = 'reikalingas žinutės tekstas';
} elseif (mb_strlen($message) > 300) {
    $errors['longMessage'] = 'Įvedėte per ilgą žinutę';
} elseif (!preg_match('/^[\p{L}\p{N}\p{P}\p{Zs}\r\n]*$/u', $message)) {
    $errors['wrongMessage'] = 'galimos tik raidės, skaičiai ir skiriamieji ženklai';
}

if (!empty($errors)) {
    echo json_encode($errors);
    return;
}

$name = htmlspecialchars($name, ENT_QUOTES);
$email = htmlspecialchars($email, ENT_QUOTES);
$tel = htmlspecialchars($tel, ENT_QUOTES);
$title = htmlspecialchars($title, ENT_QUOTES);
$message = htmlspecialchars($message, ENT_QUOTES);

try {
    $conn = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare(
        'INSERT INTO forma (FirstName, Email, Tel, Title, Question) VALUES (:name, :email, :tel, :title, :message)'
    );
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':tel' => $tel,
        ':title' => $title,
        ':message' => $message,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Nepavyko prisijungti prie duomenų bazės']);
    return;
}

$emailSubject = 'Nauja užklausa sodybos puslapyje';
$emailBody = "Gavote naują žinutę nuo $name.\nŽinutės tekstas:\n$message";
$headers = "$name el.pašto adresas: $email \r\n";
$headers .= "$name telefono numeris: $tel \r\n";
mail(CONTACT_EMAIL, $emailSubject, $emailBody, $headers);

echo json_encode(['saved' => 'Žinutė sėkmingai išsiųsta! Susisieksime su Jumis kaip įmanoma greičiau.']);
