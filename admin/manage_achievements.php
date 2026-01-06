<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once 'layouts/config.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM achievements WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        @unlink('../assets/achievement/' . $row['image']);
    }
    $conn->query("DELETE FROM achievements WHERE id=$id");
    $_SESSION['flash_message'] = "Achievement deleted successfully!";
    header('Location: manage_achievements.php');
    exit;
}
// Handle add
if (isset($_POST['add'])) {
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $newname = uniqid('ach_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/achievement/' . $newname);
            
            // Get the highest order position and add 1
            $result = $conn->query("SELECT MAX(order_position) as max_order FROM achievements");
            $row = $result->fetch_assoc();
            $new_order = ($row['max_order'] ?? 0) + 1;
            
            $stmt = $conn->prepare("INSERT INTO achievements (image, order_position) VALUES (?, ?)");
            $stmt->bind_param('si', $newname, $new_order);
            $stmt->execute();
            $_SESSION['flash_message'] = "Achievement added successfully!";
        }
    }
    header('Location: manage_achievements.php');
    exit;
}
// Handle edit
if (isset($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);
    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['edit_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            $newname = uniqid('ach_', true) . '.' . $ext;
            move_uploaded_file($_FILES['edit_image']['tmp_name'], '../assets/achievement/' . $newname);
            // Delete old image
            $res = $conn->query("SELECT image FROM achievements WHERE id=$id");
            if ($row = $res->fetch_assoc()) {
                @unlink('../assets/achievement/' . $row['image']);
            }
            $stmt = $conn->prepare("UPDATE achievements SET image=? WHERE id=?");
            $stmt->bind_param('si', $newname, $id);
            $stmt->execute();
            $_SESSION['flash_message'] = "Achievement updated successfully!";
        }
    }
    header('Location: manage_achievements.php');
    exit;
}
// Fetch all ordered by order_position
$achievements = $conn->query("SELECT * FROM achievements ORDER BY order_position ASC, created_at DESC");
require_once 'layouts/header.php';
?>
<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-success text-center"><?php echo htmlspecialchars($_SESSION['flash_message']); ?></div>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>

<div class="container mt-5">
    <h2>Achievements</h2>
    <p class="text-muted">Drag and drop to reorder the achievements. The order will be reflected on the homepage.</p>
    
    <form method="post" enctype="multipart/form-data" class="mb-4">
        <div class="form-group">
            <label>Upload Achievement Image</label>
            <input type="file" name="image" class="form-control" required accept="image/*">
        </div>
        <button type="submit" name="add" class="btn btn-success mt-2">Add Achievement</button>
    </form>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="50">Order</th>
                    <th>Image</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="sortable-achievements">
            <?php while($row = $achievements->fetch_assoc()): ?>
                <tr data-id="<?php echo $row['id']; ?>" class="sortable-row">
                    <td class="text-center">
                        <i class="fas fa-grip-vertical text-muted" style="cursor: move;"></i>
                    </td>
                    <td><img src="../assets/achievement/<?php echo htmlspecialchars($row['image']); ?>" width="120"></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <form method="post" enctype="multipart/form-data" style="display:inline-block;">
                            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                            <input type="file" name="edit_image" accept="image/*" required style="display:inline-block;width:150px;">
                            <button type="submit" class="btn btn-primary btn-sm">Edit</button>
                        </form>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this achievement?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
require_once 'layouts/footer.php';
?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sortable = Sortable.create(document.getElementById('sortable-achievements'), {
        handle: '.fa-grip-vertical',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        dragClass: 'sortable-drag',
        onEnd: function(evt) {
            var order = [];
            document.querySelectorAll('#sortable-achievements tr').forEach(function(row) {
                order.push(row.getAttribute('data-id'));
            });
            if (window.jQuery) {
                $.ajax({
                    url: 'update_order.php',
                    type: 'POST',
                    data: {
                        table: 'achievements',
                        order: order
                    },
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
                        alert('Error updating order. Please try again.');
                    }
                });
            }
        }
    });
});
</script>
<style>
.sortable-ghost {
    opacity: 0.5;
    background: #f8f9fa !important;
    border: 2px dashed #dee2e6 !important;
}
.sortable-chosen {
    background: #e3f2fd !important;
}
.sortable-drag {
    background: #fff !important;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
    border: 1px solid #ddd !important;
}
.fa-grip-vertical:hover {
    color: #007bff !important;
}
</style>    