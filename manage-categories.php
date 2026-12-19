<?php
include 'includes/db.php';
include 'includes/admin-only.php';   // administrators only

$message = '';

// 1. Handle the two forms. The hidden "action" input says which one was sent.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1a. Add a new category.
    if ($_POST['action'] == 'add') {
        $name = trim($_POST['name']);

        // The name must be unique, so look for it first.
        $stmt = mysqli_prepare($conn, "SELECT id FROM categories WHERE name = ?");
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($name == '') {
            $message = 'Please enter a category name.';
        } elseif ($existing) {
            $message = 'A category called "' . $name . '" already exists.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO categories (name, created_by) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'ss', $name, $_SESSION['user_email']);
            mysqli_stmt_execute($stmt);
            $message = 'Category added.';
        }
    }

    // 1b. Delete a category, but only if no event uses it.
    if ($_POST['action'] == 'delete') {
        $categoryId = (int) $_POST['category_id'];

        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM events WHERE category_id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $categoryId);
        mysqli_stmt_execute($stmt);
        $used = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

        if ($used > 0) {
            $message = "This category is used by $used events, so it can't be deleted.";
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $categoryId);
            mysqli_stmt_execute($stmt);
            $message = 'Category deleted.';
        }
    }
}

// 2. Load all categories with how many events use each one.
$sql = "SELECT categories.*,
          (SELECT COUNT(*) FROM events WHERE events.category_id = categories.id) AS event_count
        FROM categories
        ORDER BY categories.name";
$categories = mysqli_query($conn, $sql);

$pageTitle = 'Categories';
$bodyClass = 'admin';
include 'includes/header.php';
?>
    <main id="main">
      <?php include 'includes/admin-nav.php'; ?>
      <div class="page-head">
        <h1>Categories</h1>
        <p class="lede">Each category has its own wristband colour. A category used by an event cannot be deleted.</p>
      </div>
      <p class="form-message page-message" role="status"><?php echo e($message); ?></p>

      <div class="admin-split">
        <!-- All categories from the categories table -->
        <div class="table-wrap">
          <table>
            <thead><tr><th>Category</th><th>Events</th><th>Added by</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
              <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                <tr class="band-<?php echo categoryInk($category['name'], $category['id']); ?>">
                  <td><span class="tag"><?php echo e($category['name']); ?></span></td>
                  <td><?php echo $category['event_count']; ?></td>
                  <td class="muted"><?php echo e($category['created_by']); ?></td>
                  <td>
                    <div class="row-actions">
                      <a href="events.php?category=<?php echo $category['id']; ?>" title="View events" aria-label="View <?php echo e($category['name']); ?> events"><?php echo icon('eye'); ?></a>
                      <form method="post" action="manage-categories.php" data-confirm="The category “<?php echo e($category['name']); ?>” will be deleted." data-confirm-title="Delete this category?">
                        <input type="hidden" name="action" value="delete" />
                        <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>" />
                        <button type="submit" title="<?php echo $category['event_count'] > 0 ? 'In use by events, so it cannot be deleted' : 'Delete'; ?>" aria-label="Delete <?php echo e($category['name']); ?>" <?php if ($category['event_count'] > 0) echo 'disabled'; ?>><?php echo icon('trash'); ?></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- Form to add a category -->
        <section class="form-panel">
          <h2>Add a category</h2>
          <form method="post" action="manage-categories.php">
            <input type="hidden" name="action" value="add" />
            <label for="name">Category name</label>
            <input id="name" name="name" type="text" maxlength="50" placeholder="e.g. Arts" required />
            <button type="submit"><?php echo icon('plus'); ?>Add category</button>
          </form>
        </section>
      </div>
    </main>
<?php include 'includes/footer.php'; ?>
