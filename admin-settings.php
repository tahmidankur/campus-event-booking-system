<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Handle the two forms. The hidden "action" input says which one was sent.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1a. Change the value of one setting.
    if ($_POST['action'] == 'update') {
        $settingId = (int) $_POST['setting_id'];
        $value = trim($_POST['setting_value']);

        // Find the setting, to know its name.
        $stmt = mysqli_prepare($conn, "SELECT setting_name FROM admin_settings WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $settingId);
        mysqli_stmt_execute($stmt);
        $setting = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$setting) {
            $message = 'That setting could not be found.';
        } elseif ($value == '') {
            $message = 'Please enter a value.';
        } elseif ($setting['setting_name'] == 'max_tickets_per_booking' && (!ctype_digit($value) || $value < 1 || $value > 10)) {
            // book-event.php uses this number, so it must be a whole number from 1 to 10.
            $message = 'max_tickets_per_booking must be a whole number from 1 to 10.';
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE admin_settings SET setting_value = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'si', $value, $settingId);
            mysqli_stmt_execute($stmt);
            $message = 'Setting "' . $setting['setting_name'] . '" saved.';
        }
    }

    // 1b. Add a new setting.
    if ($_POST['action'] == 'add') {
        $name = trim($_POST['setting_name']);
        $value = trim($_POST['setting_value']);

        // The name must be unique, so look for it first.
        $stmt = mysqli_prepare($conn, "SELECT id FROM admin_settings WHERE setting_name = ?");
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($name == '' || $value == '') {
            $message = 'Please enter a name and a value.';
        } elseif ($existing) {
            $message = 'A setting called "' . $name . '" already exists.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO admin_settings (setting_name, setting_value, created_by) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sss', $name, $value, $_SESSION['user_email']);
            mysqli_stmt_execute($stmt);
            $message = 'Setting added.';
        }
    }
}

// 2. Load all settings.
$settings = mysqli_query($conn, "SELECT * FROM admin_settings ORDER BY setting_name");

$pageTitle = 'Settings';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Settings</h1>
        <p class="lede">Site settings. <strong>max_tickets_per_booking</strong> is the most places one booking may have (1 to 10).</p>
      </div>
      <p class="form-message page-message" role="status"><?php echo e($message); ?></p>

      <div class="admin-split">
        <!-- All settings from the admin_settings table, each with its own small form -->
        <div class="table-wrap">
          <table>
            <thead><tr><th>Setting</th><th>Value</th><th>Added by</th></tr></thead>
            <tbody>
              <?php while ($setting = mysqli_fetch_assoc($settings)): ?>
                <tr>
                  <td><code><?php echo e($setting['setting_name']); ?></code></td>
                  <td>
                    <form class="inline-form" method="post" action="admin-settings.php">
                      <input type="hidden" name="action" value="update" />
                      <input type="hidden" name="setting_id" value="<?php echo $setting['id']; ?>" />
                      <input aria-label="Value of <?php echo e($setting['setting_name']); ?>" name="setting_value" type="text" maxlength="255" value="<?php echo e($setting['setting_value']); ?>" required />
                      <button class="small" type="submit">Save</button>
                    </form>
                  </td>
                  <td class="muted"><?php echo e($setting['created_by']); ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- Form to add a new setting -->
        <section class="form-panel">
          <h2>Add a setting</h2>
          <form method="post" action="admin-settings.php">
            <input type="hidden" name="action" value="add" />
            <label for="setting_name">Setting name</label>
            <input id="setting_name" name="setting_name" type="text" maxlength="100" placeholder="e.g. office_hours" required />
            <label for="new_value">Value</label>
            <input id="new_value" name="setting_value" type="text" maxlength="255" required />
            <button type="submit"><?php echo icon('plus'); ?>Add setting</button>
          </form>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
