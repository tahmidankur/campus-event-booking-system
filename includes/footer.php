    <!-- Shared footer for every page -->
    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-brand">
          <p class="footer-title"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>Campus Events</p>
          <p>Your campus. Your community.</p>
        </div>
        <nav class="footer-nav" aria-label="Footer navigation">
          <a href="events.php" <?php echo navCurrent('events.php', $currentPage); ?>>Events</a>
          <a href="about.php" <?php echo navCurrent('about.php', $currentPage); ?>>About</a>
          <a href="contact.php" <?php echo navCurrent('contact.php', $currentPage); ?>>Contact</a>
          <a href="admin.php" <?php echo navCurrent('admin.php', $currentPage); ?>>Admin</a>
        </nav>
      </div>
      <p class="demo-note">Student project · Campus Event Booking System · Free places, no payment. No real emails are sent.</p>
    </footer>

    <!-- Confirmation dialog used by forms with data-confirm (filled in by assets/app.js) -->
    <dialog class="confirm-dialog" id="confirm-dialog" aria-labelledby="confirm-title">
      <form method="dialog">
        <p class="confirm-title" id="confirm-title">Are you sure?</p>
        <p class="confirm-text" id="confirm-text"></p>
        <div class="actions">
          <button class="button danger" value="yes"><?php echo icon('check'); ?>Yes, continue</button>
          <button class="button ghost" value="no" autofocus>Keep it</button>
        </div>
      </form>
    </dialog>
  </body>
</html>
