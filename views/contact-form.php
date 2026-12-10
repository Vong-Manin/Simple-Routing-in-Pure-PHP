
<?php include __DIR__ . '/../includes/header.php'; ?>

<h1>Contact Us</h1>

<form action="/simple-routing/contact-form" method="POST">

    <label>Your Name</label>
    <input type="text" name="name" required>

    <label>Your Email</label>
    <input type="email" name="email" required>

    <label>Message</label>
    <textarea name="message" required></textarea>

    <button type="submit">Send Message</button>

</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
