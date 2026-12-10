</main>

<footer>
    <span>&copy; 2026 Wayfare &middot; Stories on Food, Travel &amp; Living</span>
    <div class="footer-links">
        <a href="/simple-routing/">Home</a>
        <a href="/simple-routing/posts">Journal</a>
        <a href="/simple-routing/views/users">Community</a>
        <a href="/simple-routing/contact-form">Contact</a>
        <form action="/simple-routing/reset-demo" method="POST" style="margin: 0;">
            <button type="submit" class="btn btn-secondary btn-sm">Reset Sample Data</button>
        </form>
    </div>
</footer>

<script>
    (function() {
        var btn = document.getElementById('themeToggle');
        if (btn) {
            btn.addEventListener('click', function() {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                if (isDark) {
                    document.documentElement.removeAttribute('data-theme');
                    try { localStorage.setItem('wayfare-theme', 'light'); } catch (e) {}
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    try { localStorage.setItem('wayfare-theme', 'dark'); } catch (e) {}
                }
            });
        }
    })();
</script>

</body>
</html>
