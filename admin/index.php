<?php 
ob_start();
session_start();
require_once "layouts/config.php";
require_once "layouts/header.php";
if(!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<style>
.good {
    background-color: green;
    color: white;
}
.average {
    background-color: yellow;
    color: black;
}
.bad {
    background-color: red;
    color: white;
}
</style>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

   <?php
if (isset($_GET['deleted'])) {
    if ($_GET['deleted'] == 1) {
        echo '<div class="alert alert-success">Booking deleted successfully.</div>';
    } else {
        echo '<div class="alert alert-danger">Failed to delete the booking.</div>';
    }
}
if (isset($_GET['contact_deleted'])) {
    if ($_GET['contact_deleted'] == 1) {
        echo '<div class="alert alert-success">Contact query deleted successfully.</div>';
    } else {
        echo '<div class="alert alert-danger">Failed to delete the contact query.</div>';
    }
}
?>

   <!-- All Contact Queries Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Contact Queries</h6>
        </div>
        <div class="card-body">
       <div class="table-responsive">
   <table class="table table-bordered" id="contacttable" width="100%" cellspacing="0">
    <thead>
        <tr>
            <th>S.No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Appointment Type</th>
            <th>Message</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM contacts ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $name = htmlspecialchars($row["name"]);
                $email = htmlspecialchars($row["email"]);
                $phone = htmlspecialchars($row["phone"]);
                $appointment_type = htmlspecialchars($row["appointment_type"]);
                $message = nl2br(htmlspecialchars($row["message"]));
                $created_at = date('d-m-Y h:i A', strtotime($row["created_at"]));
        ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $name; ?></td>
            <td><a href="mailto:<?= $email; ?>"><?= $email; ?></a></td>
            <td><a href="tel:<?= $phone; ?>"><?= $phone; ?></a></td>
            <td><?= $appointment_type; ?></td>
            <td><?= $message; ?></td>
            <td><?= $created_at; ?></td>
            <td>
                <form method="POST" action="delete_contact.php" onsubmit="return confirm('Are you sure you want to delete this query?');" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No queries found</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </tbody>
</table>
</div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<?php
require_once "layouts/footer.php";
?>