<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once 'layouts/config.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image, icon FROM services WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        @unlink('../assets/services/' . $row['image']);
        @unlink('../assets/services/' . $row['icon']);
    }
    $conn->query("DELETE FROM services WHERE id=$id");
    $_SESSION['flash_message'] = "Service deleted successfully!";
    header('Location: manage_services.php');
    exit;
}

// Handle add
if (isset($_POST['add'])) {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $link        = $_POST['link'];
    $slug        = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    $imageName = "";
    $iconName  = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $imageName = uniqid('srv_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/services/' . $imageName);
        }
    }

    if (isset($_FILES['icon']) && $_FILES['icon']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['icon']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp','svg'];
        if (in_array($ext, $allowed)) {
            $iconName = uniqid('srv_icon_', true) . '.' . $ext;
            move_uploaded_file($_FILES['icon']['tmp_name'], '../assets/services/' . $iconName);
        }
    }

    // Get highest order_position
    $result = $conn->query("SELECT MAX(order_position) as max_order FROM services");
    $row = $result->fetch_assoc();
    $new_order = ($row['max_order'] ?? 0) + 1;

    $stmt = $conn->prepare("INSERT INTO services (title, description, image, icon, slug, link, order_position) VALUES (?, ?, ?, ?,?, ?, ?)");
    $stmt->bind_param('ssssssi', $title, $description, $imageName, $iconName, $slug,$link, $new_order);
    $stmt->execute();

    $_SESSION['flash_message'] = "Service added successfully!";
    header('Location: manage_services.php');
    exit;
}

// Handle edit
if (isset($_POST['edit_id'])) {
    $id          = intval($_POST['edit_id']);
    $title       = $_POST['edit_title'];
    $description = $_POST['edit_description'];
    $link        = $_POST['edit_link'];
    $slug        = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    $res = $conn->query("SELECT image, icon FROM services WHERE id=$id");
    $old = $res->fetch_assoc();
    $imageName = $old['image'];
    $iconName  = $old['icon'];

    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] == 0) {
        @unlink('../assets/services/' . $old['image']);
        $ext = strtolower(pathinfo($_FILES['edit_image']['name'], PATHINFO_EXTENSION));
        $imageName = uniqid('srv_', true) . '.' . $ext;
        move_uploaded_file($_FILES['edit_image']['tmp_name'], '../assets/services/' . $imageName);
    }

    if (isset($_FILES['edit_icon']) && $_FILES['edit_icon']['error'] == 0) {
        @unlink('../assets/services/' . $old['icon']);
        $ext = strtolower(pathinfo($_FILES['edit_icon']['name'], PATHINFO_EXTENSION));
        $iconName = uniqid('srv_icon_', true) . '.' . $ext;
        move_uploaded_file($_FILES['edit_icon']['tmp_name'], '../assets/services/' . $iconName);
    }

    $stmt = $conn->prepare("UPDATE services SET title=?, description=?, image=?, icon=?, slug=?, link=? WHERE id=?");
    $stmt->bind_param('ssssssi', $title, $description, $imageName, $iconName, $slug, $link, $id);
    $stmt->execute();

    $_SESSION['flash_message'] = "Service updated successfully!";
    header('Location: manage_services.php');
    exit;
}

// Fetch all ordered by order_position
$services = $conn->query("SELECT * FROM services ORDER BY order_position ASC, created_at DESC");
require_once 'layouts/header.php';
?>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-success text-center"><?php echo htmlspecialchars($_SESSION['flash_message']); ?></div>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>

<div class="container mt-5">
    <h2>Services</h2>
    <p class="text-muted">Drag and drop to reorder services.</p>

    <!-- Add Service -->
    <form method="post" enctype="multipart/form-data" class="mb-4">
        <div class="form-group mb-2">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-group mt-2">
            <label>Link</label>
            <input type="url" name="link" class="form-control" placeholder="https://example.com">
        </div>

        <div class="form-group mb-2">
            <label>Service Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group mb-2">
            <label>Service Icon</label>
            <input type="file" name="icon" class="form-control" accept="image/*,.svg">
        </div>

        <button type="submit" name="add" class="btn btn-success mt-2">Add Service</button>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th width="50">Order</th>
                    <th>Image</th>
                    <th>Icon</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Link</th>
                    <th>Created At</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody id="sortable-services">
            <?php while($row = $services->fetch_assoc()): ?>
                <tr data-id="<?php echo $row['id']; ?>" class="sortable-row">
                    <td class="text-center">
                        <i class="fas fa-grip-vertical text-muted" style="cursor: move;"></i>
                    </td>
                    <td><img src="../assets/services/<?php echo htmlspecialchars($row['image']); ?>" width="80"></td>
                    <td><img src="../assets/services/<?php echo htmlspecialchars($row['icon']); ?>" width="40"></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank"><?php echo htmlspecialchars($row['link']); ?></a></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <form method="post" enctype="multipart/form-data" style="display:inline-block;">
                            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                            <input type="text" name="edit_title" value="<?php echo htmlspecialchars($row['title']); ?>" required class="form-control mb-1">
                            <textarea name="edit_description" class="form-control mb-1"><?php echo htmlspecialchars($row['description']); ?></textarea>
                            <input type="text" name="edit_link" value="<?php echo htmlspecialchars($row['link']); ?>" class="form-control mb-1">
                            <input type="file" name="edit_image" accept="image/*" class="mb-1">
                            <input type="file" name="edit_icon" accept="image/*,.svg" class="mb-1">
                            <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        </form>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this service?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'layouts/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sortable = Sortable.create(document.getElementById('sortable-services'), {
        handle: '.fa-grip-vertical',
        animation: 150,
        onEnd: function(evt) {
            var order = [];
            document.querySelectorAll('#sortable-services tr').forEach(function(row) {
                order.push(row.getAttribute('data-id'));
            });
            $.ajax({
                url: 'update_order.php',
                type: 'POST',
                data: { table: 'services', order: order },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        var msg = document.createElement('div');
                        msg.className = 'alert alert-info alert-dismissible fade show';
                        msg.role = 'alert';
                        msg.innerText = 'Order updated successfully!';
                        document.querySelector('h2').after(msg);
                        setTimeout(function(){ msg.style.display = 'none'; }, 3000);
                    }
                },
                error: function() {
                    alert('Error updating order.');
                }
            });
        }
    });
});
</script>

<style>
.sortable-ghost { opacity: 0.5; background: #f8f9fa !important; border: 2px dashed #dee2e6 !important; }
.sortable-chosen { background: #e3f2fd !important; }
.sortable-drag { background: #fff !important; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
.fa-grip-vertical:hover { color: #007bff !important; }
</style>


