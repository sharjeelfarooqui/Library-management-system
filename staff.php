<?php
include 'db.php';
include 'nav.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_staff'])) {
    $id   = intval($_POST['StaffID']);
    $name = mysqli_real_escape_string($conn, $_POST['Name']);
    $role = mysqli_real_escape_string($conn, $_POST['Role']);

    $sql = "INSERT INTO STAFF (StaffID, Name, Role) VALUES ($id, '$name', '$role')";
    if (mysqli_query($conn, $sql)) {
        $msg = '<div class="alert alert-success">✅ Staff added successfully!</div>';
    } else {
        $msg = '<div class="alert alert-error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM STAFF WHERE StaffID = $id");
    header("Location: staff.php");
    exit;
}

$staff = mysqli_query($conn, "SELECT * FROM STAFF ORDER BY StaffID");
?>

<div class="page-header">
    <h2>Staff</h2>
    <p>Manage library staff members</p>
</div>

<?= $msg ?>

<div class="form-card">
    <h3>Add New Staff</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Staff ID</label>
                <input type="number" name="StaffID" required placeholder="e.g. 9">
            </div>
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="Name" required placeholder="Full name">
            </div>
            <div class="form-group">
                <label>Role</label>
                <input type="text" name="Role" placeholder="e.g. Librarian">
            </div>
        </div>
        <button type="submit" name="add_staff" class="btn btn-primary">Add Staff</button>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>All Staff</h3>
        <span style="color:var(--text-muted); font-size:13px;">
            <?= mysqli_num_rows($staff) ?> records
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($staff)): ?>
            <tr>
                <td><?= $row['StaffID'] ?></td>
                <td><?= htmlspecialchars($row['Name']) ?></td>
                <td><?= htmlspecialchars($row['Role']) ?></td>
                <td>
                    <a href="staff.php?delete=<?= $row['StaffID'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Delete this staff member?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>
