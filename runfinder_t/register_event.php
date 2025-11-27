<?php
require_once __DIR__ . '/includes/header.php';
global $pdo;

if (!$me || $me['role'] !== 'corredor') {
    echo "<p>Acesso negado.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if (!isset($_GET['event_id'])) {
    echo "<p>ID do evento não informado.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$event_id = intval($_GET['event_id']);

/* 1. Verificar se o evento existe */
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    echo "<p>Evento não encontrado.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

/* 2. Verificar se o corredor já está inscrito */
$stmt = $pdo->prepare("SELECT id FROM registrations WHERE event_id = ? AND user_id = ?");
$stmt->execute([$event_id, $me['id']]);
$already = $stmt->fetch();

if ($already) {
    echo "<p>Você já está inscrito neste evento.</p>";
    echo '<a class="btn" href="my_registrations.php">Minhas inscrições</a>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

/* 3. Gerar código de inscrição */
function generateCode() {
    return strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
}

$registration_code = generateCode();

/* 4. Inserir a inscrição */
$stmt = $pdo->prepare("
    INSERT INTO registrations (event_id, user_id, registration_code)
    VALUES (?, ?, ?)
");
$stmt->execute([$event_id, $me['id'], $registration_code]);

/* 5. Redirecionar para minhas inscrições */
header("Location: my_registrations.php");
exit;
?>
