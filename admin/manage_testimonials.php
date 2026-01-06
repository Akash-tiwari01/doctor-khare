<?php
require_once 'layouts/config.php';
require_once 'layouts/session.php';

// Handle add, edit, delete actions
$success = $error = '';

// Add new image
if (isset($_POST['add'])) {
    $image = $_FILES['image'] ?? null;
    if ($image && $image['tmp_name']) {
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $newname = time() . '_' . basename($image['name']);
            $target = '../assets/testimonials/' . $newname;
            if (move_uploaded_file($image['tmp_name'], $target)) {
                // Get the highest order position and add 1
                $result = $conn->query("SELECT MAX(order_position) as max_order FROM testimonials");
                $row = $result->fetch_assoc();
                $new_order = ($row['max_order'] ?? 0) + 1;
                
                $stmt = $conn->prepare("INSERT INTO testimonials (image, order_position) VALUES (?, ?)");
                $stmt->bind_param('si', $newname, $new_order);
                if ($stmt->execute()) {
                    $success = 'testimonials added successfully!';
                } else {
                    $error = 'DB error: ' . $conn->error;
                }
                $stmt->close();
            } else {
                $error = 'Failed to upload image.';
            }
        } else {
            $error = 'Invalid file type.';
        }
    } else {
        $error = 'Please select an image.';
    }
}

// Delete image
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM testimonials WHERE id=$id");
    $img = $res && $res->num_rows ? $res->fetch_assoc()['image'] : '';
    if ($conn->query("DELETE FROM testimonials WHERE id=$id")) {
        if ($img && file_exists('../assets/testimonials/' . $img)) unlink('../assets/testimonials/' . $img);
        $success = 'Image deleted.';
    } else {
        $error = 'Delete failed.';
    }
}

// Edit image
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $image = $_FILES['image'] ?? null;
    $img_sql = '';
    if ($image && $image['tmp_name']) {
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $newname = time() . '_' . basename($image['name']);
            $target = '../assets/testimonials/' . $newname;
            if (move_uploaded_file($image['tmp_name'], $target)) {
                // Delete old image
                $res = $conn->query("SELECT image FROM testimonials WHERE id=$id");
                $oldimg = $res && $res->num_rows ? $res->fetch_assoc()['image'] : '';
                if ($oldimg && file_exists('../assets/testimonials/' . $oldimg)) unlink('../assets/testimonials/' . $oldimg);
                $img_sql = ", image='$newname'";
            } else {
                $error = 'Failed to upload new image.';
            }
        } else {
            $error = 'Invalid file type.';
        }
    }
    if (!$error && $img_sql) {
        $sql = "UPDATE testimonials SET image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $newname, $id);
        if ($stmt->execute()) {
            $success = 'Image updated.';
        } else {
            $error = 'Update failed.';
        }
        $stmt->close();
    }
}

// Fetch all gallery images ordered by order_position
$images = [];
$res = $conn->query("SELECT * FROM testimonials ORDER BY order_position ASC, created_at DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) $images[] = $row;
}

include 'layouts/header.php';
?>
<div class="container mt-4">
    <h2>Manage testimonials</h2>
    <p class="text-muted">Drag and drop to reorder the testimonials images. The order will be reflected on the testimonials page.</p>
    
    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    
    <form method="post" enctype="multipart/form-data" class="mb-4">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Image</label>
                <input type="file" name="image" class="form-control-file" required>
            </div>
        </div>
        <button type="submit" name="add" class="btn btn-primary">Add Image</button>
    </form>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="50">Order</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="sortable-gallery">
            <?php foreach ($images as $img): ?>
                <tr data-id="<?php echo $img['id']; ?>" class="sortable-row">
                    <td class="text-center">
                        <i class="fas fa-grip-vertical text-muted" style="cursor: move;"></i>
                    </td>
                    <td><img src="../assets/testimonials/<?php echo htmlspecialchars($img['image']); ?>" width="80"></td>
                    <td>
                        <form method="post" enctype="multipart/form-data" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?php echo $img['id']; ?>">
                            <input type="file" name="image" class="form-control-file mb-1" style="width:120px;display:inline-block;">
                            <button type="submit" name="edit" class="btn btn-sm btn-info">Update</button>
                        </form>
                        <a href="?delete=<?php echo $img['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($images)): ?><tr><td colspan="3" class="text-center">No images yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sortable = Sortable.create(document.getElementById('sortable-gallery'), {
        handle: '.fa-grip-vertical',
        animation: 150,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        dragClass: 'sortable-drag',
        onEnd: function(evt) {
            var order = [];
            document.querySelectorAll('#sortable-gallery tr').forEach(function(row) {
                order.push(row.getAttribute('data-id'));
            });
            if (window.jQuery) {
                $.ajax({
                    url: 'update_order.php',
                    type: 'POST',
                    data: {
                        table: 'gallery',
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