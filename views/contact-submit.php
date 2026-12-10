<?php

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

$isValid = (
    $name !== '' &&
    filter_var($email, FILTER_VALIDATE_EMAIL) &&
    $message !== ''
);

if (!$isValid) {
    http_response_code(422);
} else {
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, message, submitted_at) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $message, date('h:i A')]);
}

include __DIR__ . '/../includes/header.php';
?>

<section class="panel">
    <?php if (!$isValid): ?>
        <h1>Unable to Send Message</h1>
        <div class="notice notice-error">
            <span>Please provide a valid name, email address, and message before submitting.</span>
        </div>
        <a href="/simple-routing/contact-form" class="btn btn-primary">&larr; Return to Contact Page</a>
    <?php else: ?>
        <h1>Thank You, <?= htmlspecialchars($name) ?></h1>
        <div class="notice notice-success">
            <span>Your message has been received and saved. Our team will review it shortly.</span>
        </div>

        <div class="detail-list">
            <div class="detail-row">
                <span class="detail-label">Name</span>
                <span class="detail-value"><?= htmlspecialchars($name) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email</span>
                <span class="detail-value"><?= htmlspecialchars($email) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Message</span>
                <span class="detail-value"><?= nl2br(htmlspecialchars($message)) ?></span>
            </div>
        </div>

        <div class="actions">
            <a href="/simple-routing/contact-form" class="btn btn-primary">Back to Contact &rarr;</a>
            <a href="/simple-routing/" class="btn btn-secondary">Return Home</a>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
