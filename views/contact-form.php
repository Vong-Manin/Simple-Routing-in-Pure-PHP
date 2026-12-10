<?php
$messages = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>

<div class="grid-contact">
    <section class="panel" style="margin-bottom: 0;">
        <h1>Get in Touch</h1>
        <p class="lead">Have feedback, a story pitch, or a question for our team? Send us a note below.</p>

        <form action="/simple-routing/contact-form" method="POST">
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="e.g. Vong Manin" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="name@example.com" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message &rarr;</button>
        </form>
    </section>

    <section class="panel" style="margin-bottom: 0;">
        <div class="section-header" style="margin-bottom: 16px;">
            <h2 style="margin: 0;">Recent Notes</h2>
            <span class="badge badge-category"><?= count($messages) ?> <?= count($messages) === 1 ? 'note' : 'notes' ?></span>
        </div>

        <?php if (empty($messages)): ?>
            <div class="empty-state">No messages received yet.</div>
        <?php else: ?>
            <div class="message-feed">
                <?php foreach ($messages as $msg): ?>
                    <div class="message-card">
                        <div class="message-card-head">
                            <div class="user-cell">
                                <span class="avatar" aria-hidden="true"><?= htmlspecialchars(getInitials($msg['name'])) ?></span>
                                <div>
                                    <span class="user-cell-name"><?= htmlspecialchars($msg['name']) ?></span>
                                    <span class="user-cell-email"><?= htmlspecialchars($msg['email']) ?></span>
                                </div>
                            </div>
                            <span class="article-date"><?= htmlspecialchars($msg['submitted_at']) ?></span>
                        </div>
                        <p class="message-body"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
