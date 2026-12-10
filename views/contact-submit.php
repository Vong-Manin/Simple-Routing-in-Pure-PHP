
<?php

// Get data submitted from the form
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate the submitted data
if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $message === ''
) {
    http_response_code(422);
    exit('Please provide valid information.');
}

// Display success message
include __DIR__ . '/../includes/header.php';

?>

<h1>Message Submitted Successfully!</h1>

<p>Thank you, <?= htmlspecialchars($name) ?>.</p>

<p>Your email: <?= htmlspecialchars($email) ?></p>

<p>Your message: <?= htmlspecialchars($message) ?></p>

<a href="/simple-routing/contact-form">Back to Contact Form</a>

<?php include __DIR__ . '/../includes/footer.php'; ?>
