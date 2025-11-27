<?php
require_once __DIR__ . '/includes/header.php';
global $pdo;

if (!$me || $me['role'] !== 'corredor') {
    echo "<p>Acesso negado.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Buscar inscrições do corredor
$stmt = $pdo->prepare("
    SELECT r.*, e.name AS event_name, e.date_event, e.city, e.image_url
    FROM registrations r
    JOIN events e ON e.id = r.event_id
    WHERE r.user_id = ?
    ORDER BY e.date_event DESC
");
$stmt->execute([$me['id']]);
$regs = $stmt->fetchAll();

// helper esc caso não exista
if (!function_exists('esc')) {
    function esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}
?>

<h2>Minhas inscrições</h2>

<div class="cards-grid">
<?php if (empty($regs)): ?>
    <div class="card-square center" style="padding:24px;">
        <div class="card-title">Você ainda não se inscreveu em nenhum evento.</div>
    </div>
<?php else: foreach($regs as $r): ?>
    <article class="card-square event-card">
        <?php if (!empty($r['image_url'])): ?>
            <div class="card-figure" style="background-image:url('<?php echo esc($r['image_url']); ?>');"></div>
        <?php else: ?>
            <div class="card-figure placeholder"><div class="card-placeholder-icon">🏃</div></div>
        <?php endif; ?>

        <div class="card-body">
            <div>
                <div class="card-title"><?php echo esc($r['event_name']); ?></div>
                <div class="card-meta">
                    Cidade: <?php echo esc($r['city']); ?> — 
                    Data: <?php echo date('d/m/Y', strtotime($r['date_event'])); ?>
                </div>

                <p class="small">
                    <strong>Código da inscrição:</strong><br>
                    <span style="font-size:1.4rem; font-weight:bold; letter-spacing:2px; color:#e31b23;">
                        <?php echo esc($r['registration_code']); ?>
                    </span>
                </p>
            </div>

            <div class="card-actions">
                <a class="btn-card" href="view_event.php?id=<?php echo $r['event_id']; ?>">
                    Ver evento
                </a>
            </div>
        </div>
    </article>
<?php endforeach; endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
