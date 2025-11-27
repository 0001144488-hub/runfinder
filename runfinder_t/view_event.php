<?php if ($me && $me['role'] === 'corredor'): ?>
    <?php 
        $s = $pdo->prepare("SELECT id FROM registrations WHERE user_id = ? AND event_id = ?");
        $s->execute([$me['id'], $id]);
        $already = $s->fetch(); 
    ?>

    <?php if ($ev['status'] === 'finalizado'): ?>
        <p class="small">Evento finalizado.</p>

    <?php else: ?>
        <?php if ($already): ?>
            <p class="small">Você já está inscrito.</p>

        <?php else: ?>
            <a class="btn" href="register_event.php?event_id=<?php echo $ev['id']; ?>">
                Inscrever-se
            </a>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
