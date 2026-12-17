    <!-- Shared footer for every page -->
    <footer>
      <!-- Site name and tagline on the left, extra links on the right -->
      <div class="footer-inner">
        <div><strong>Campus Events</strong><p>Your campus. Your community.</p></div>
        <!-- $currentPage comes from header.php and highlights the current page -->
        <nav aria-label="Footer navigation">
          <a href="about.php" <?php if ($currentPage == 'about.php') echo 'aria-current="page"'; ?>>About</a>
          <a href="contact.php" <?php if ($currentPage == 'contact.php') echo 'aria-current="page"'; ?>>Contact</a>
          <a href="admin.php" <?php if ($currentPage == 'admin.php') echo 'aria-current="page"'; ?>>Admin</a>
        </nav>
      </div>
      <!-- Small note at the very bottom of every page -->
      <p class="demo-note">Student project · Campus Event Booking System. No real emails are sent.</p>
    </footer>
  <!-- Close the page that was opened in header.php -->
  </body>
</html>
