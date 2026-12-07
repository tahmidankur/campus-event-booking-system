  </main>
  <footer>
    <div class="footer-inner">
      <div><strong><?= e(setting('site_name', 'Campus Events')) ?></strong><p>Your campus. Your community.</p></div>
      <nav aria-label="Footer navigation"><a href="about.php">About</a><a href="contact.php">Contact</a><?php if (($user ?? null) && $user['role'] === 'admin'): ?><a href="admin.php">Admin</a><?php endif; ?></nav>
    </div>
    <p class="demo-note">Student project · COMP3540 · Free events only. No payments or emails.</p>
  </footer>
</body>
</html>
