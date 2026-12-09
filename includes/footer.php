    <!-- Shared footer for every page -->
    <footer>
      <div class="footer-inner">
        <div><strong>Campus Events</strong><p>Your campus. Your community.</p></div>
        <nav aria-label="Footer navigation">
          <a href="about.php" <?php if ($currentPage == 'about.php') echo 'aria-current="page"'; ?>>About</a>
          <a href="contact.php" <?php if ($currentPage == 'contact.php') echo 'aria-current="page"'; ?>>Contact</a>
          <a href="admin.php" <?php if ($currentPage == 'admin.php') echo 'aria-current="page"'; ?>>Admin</a>
        </nav>
      </div>
      <p class="demo-note">Student project · Campus Event Booking System. No real emails are sent.</p>
    </footer>
  </body>
</html>
