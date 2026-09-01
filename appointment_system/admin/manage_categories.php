<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';
require_admin_login();
$pageTitle = 'Manage Categories';
$root = get_root_prefix();

// Ensure categories table exists
$conn->query("CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    status ENUM('Active','Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$errors = [];
$successMsg = '';

// Handle Category Addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $errors[] = "Category name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        if ($stmt->execute()) {
            set_flash('success', "Category '$name' added successfully.");
            redirect('manage_categories.php');
        } else {
            $errors[] = "Category already exists or an error occurred.";
        }
    }
}

// Handle Category Status Toggle / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if (!in_array($status, ['Active', 'Inactive'])) {
        $status = 'Active';
    }

    if (!empty($name) && $id > 0) {
        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, status = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $description, $status, $id);
        if ($stmt->execute()) {
            set_flash('success', "Category updated successfully.");
            redirect('manage_categories.php');
        } else {
            $errors[] = "Failed to update category. Duplicate name?";
        }
    }
}

// Handle Category Delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    if ($stmt->execute()) {
        set_flash('success', "Category deleted successfully.");
    } else {
        set_flash('danger', "Cannot delete category (it may be referenced by existing appointments).");
    }
    redirect('manage_categories.php');
}

$categoriesRes = $conn->query("SELECT * FROM categories ORDER BY name ASC");

require_once __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-wrapper">
  <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
  <div class="dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="fw-bold mb-1">Manage Categories</h3>
        <p class="text-muted mb-0">Add, edit, or disable appointment service categories.</p>
      </div>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fa-solid fa-plus me-1"></i> Add Category
      </button>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger mb-3">
        <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
      </div>
    <?php endif; ?>

    <div class="table-surface">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Category Name</th>
              <th>Description</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$categoriesRes || $categoriesRes->num_rows === 0): ?>
              <tr><td colspan="5" class="text-center text-muted py-4">No categories found.</td></tr>
            <?php else: while ($cat = $categoriesRes->fetch_assoc()): ?>
              <tr>
                <td><?php echo $cat['id']; ?></td>
                <td class="fw-semibold"><?php echo htmlspecialchars($cat['name']); ?></td>
                <td><?php echo htmlspecialchars($cat['description'] ?? '—'); ?></td>
                <td>
                  <span class="badge bg-<?php echo $cat['status'] === 'Active' ? 'success' : 'secondary'; ?>">
                    <?php echo $cat['status']; ?>
                  </span>
                </td>
                <td>
                  <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal-<?php echo $cat['id']; ?>">
                    <i class="fa-solid fa-pen"></i> Edit
                  </button>
                  <a href="manage_categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this category?');">
                    <i class="fa-solid fa-trash"></i>
                  </a>
                </td>
              </tr>

              <!-- Edit Modal -->
              <div class="modal fade" id="editModal-<?php echo $cat['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content" style="background:var(--surface); color:var(--text);">
                    <form method="POST">
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="category_id" value="<?php echo $cat['id']; ?>">
                      <div class="modal-header">
                        <h6 class="modal-title">Edit Category</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label class="form-label">Category Name</label>
                          <input type="text" class="form-control" name="name" required value="<?php echo htmlspecialchars($cat['name']); ?>">
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Description</label>
                          <input type="text" class="form-control" name="description" value="<?php echo htmlspecialchars($cat['description']); ?>">
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Status</label>
                          <select class="form-select" name="status">
                            <option value="Active" <?php echo $cat['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo $cat['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                          </select>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="background:var(--surface); color:var(--text);">
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="modal-header">
          <h6 class="modal-title">Add New Category</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" name="name" required placeholder="e.g. Health Checkup">
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description" placeholder="Short summary of this service">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>