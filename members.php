<?php
include 'db.php';
include 'nav.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_member'])) {
    $id      = intval($_POST['MemberID']);
    $name    = mysqli_real_escape_string($conn, $_POST['Name']);
    $email   = mysqli_real_escape_string($conn, $_POST['Email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['Phone']);
    $address = mysqli_real_escape_string($conn, $_POST['Address']);

    $sql = "INSERT INTO MEMBER (MemberID, Name, Email, Phone, Address)
            VALUES ($id, '$name', '$email', '$phone', '$address')";
    if (mysqli_query($conn, $sql)) {
        $msg = '<div class="alert alert-success">✅ Member added successfully!</div>';
    } else {
        $msg = '<div class="alert alert-error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM MEMBER WHERE MemberID = $id");
    header("Location: members.php");
    exit;
}

$members = mysqli_query($conn, "SELECT * FROM MEMBER ORDER BY MemberID");
?>

<div class="page-header">
    <h2>Members</h2>
    <p>Manage library members</p>
</div>

<?= $msg ?>

<div class="form-card">
    <h3>Add New Member</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Member ID</label>
                <input type="number" name="MemberID" required placeholder="e.g. 7">
            </div>
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="Name" required placeholder="Full name">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="Email" placeholder="email@example.com">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="Phone" placeholder="03XXXXXXXXX">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="Address" placeholder="City">
            </div>
        </div>
        <button type="submit" name="add_member" class="btn btn-primary">Add Member</button>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>All Members</h3>
        <span style="color:var(--text-muted); font-size:13px;">
            <?= mysqli_num_rows($members) ?> records
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($members)): ?>
            <tr>
                <td><?= $row['MemberID'] ?></td>
                <td><?= htmlspecialchars($row['Name']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['Phone']) ?></td>
                <td><?= htmlspecialchars($row['Address']) ?></td>
                <td>
                    <a href="members.php?delete=<?= $row['MemberID'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Delete this member?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>
