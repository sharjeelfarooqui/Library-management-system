<?php
include 'db.php';
include 'nav.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reservation'])) {
    $id       = intval($_POST['ReservationID']);
    $date     = mysqli_real_escape_string($conn, $_POST['ReservationDate']);
    $status   = mysqli_real_escape_string($conn, $_POST['Status']);
    $bookID   = intval($_POST['BookID']);
    $memberID = intval($_POST['MemberID']);
    $staffID  = intval($_POST['StaffID']);

    $sql = "INSERT INTO RESERVATION (ReservationID, ReservationDate, Status, BookID, MemberID, StaffID)
            VALUES ($id, '$date', '$status', $bookID, $memberID, $staffID)";
    if (mysqli_query($conn, $sql)) {
        $msg = '<div class="alert alert-success">✅ Reservation added successfully!</div>';
    } else {
        $msg = '<div class="alert alert-error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
}

// Update status
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id     = intval($_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    mysqli_query($conn, "UPDATE RESERVATION SET Status='$status' WHERE ReservationID=$id");
    header("Location: reservations.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM RESERVATION WHERE ReservationID = $id");
    header("Location: reservations.php");
    exit;
}

$reservations = mysqli_query($conn, "
    SELECT R.ReservationID, B.Title, M.Name AS Member, S.Name AS Staff,
           R.ReservationDate, R.Status
    FROM RESERVATION R
    JOIN BOOK B   ON R.BookID   = B.BookID
    JOIN MEMBER M ON R.MemberID = M.MemberID
    JOIN STAFF S  ON R.StaffID  = S.StaffID
    ORDER BY R.ReservationID DESC
");

$books   = mysqli_query($conn, "SELECT BookID, Title FROM BOOK");
$members = mysqli_query($conn, "SELECT MemberID, Name FROM MEMBER");
$staff   = mysqli_query($conn, "SELECT StaffID, Name FROM STAFF");

$books_arr = []; $members_arr = []; $staff_arr = [];
while($r = mysqli_fetch_assoc($books))   $books_arr[]   = $r;
while($r = mysqli_fetch_assoc($members)) $members_arr[] = $r;
while($r = mysqli_fetch_assoc($staff))   $staff_arr[]   = $r;
?>

<div class="page-header">
    <h2>Reservations</h2>
    <p>Manage book reservations</p>
</div>

<?= $msg ?>

<div class="form-card">
    <h3>New Reservation</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Reservation ID</label>
                <input type="number" name="ReservationID" required placeholder="e.g. 7">
            </div>
            <div class="form-group">
                <label>Book</label>
                <select name="BookID" required>
                    <option value="">Select Book</option>
                    <?php foreach($books_arr as $b): ?>
                        <option value="<?= $b['BookID'] ?>"><?= htmlspecialchars($b['Title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Member</label>
                <select name="MemberID" required>
                    <option value="">Select Member</option>
                    <?php foreach($members_arr as $m): ?>
                        <option value="<?= $m['MemberID'] ?>"><?= htmlspecialchars($m['Name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Staff</label>
                <select name="StaffID" required>
                    <option value="">Select Staff</option>
                    <?php foreach($staff_arr as $s): ?>
                        <option value="<?= $s['StaffID'] ?>"><?= htmlspecialchars($s['Name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="ReservationDate" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="Status">
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
        </div>
        <button type="submit" name="add_reservation" class="btn btn-primary">Add Reservation</button>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>All Reservations</h3>
        <span style="color:var(--text-muted); font-size:13px;">
            <?= mysqli_num_rows($reservations) ?> records
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Member</th>
                <th>Staff</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($reservations)): ?>
            <tr>
                <td>#<?= $row['ReservationID'] ?></td>
                <td><?= htmlspecialchars($row['Title']) ?></td>
                <td><?= htmlspecialchars($row['Member']) ?></td>
                <td><?= htmlspecialchars($row['Staff']) ?></td>
                <td><?= $row['ReservationDate'] ?></td>
                <td>
                    <span class="badge badge-<?= strtolower($row['Status']) ?>">
                        <?= $row['Status'] ?>
                    </span>
                </td>
                <td style="display:flex; gap:6px; flex-wrap:wrap;">
                    <?php if($row['Status'] === 'Pending'): ?>
                        <a href="reservations.php?status=Approved&id=<?= $row['ReservationID'] ?>"
                           class="btn btn-primary" style="padding:6px 12px; font-size:12px;">Approve</a>
                        <a href="reservations.php?status=Cancelled&id=<?= $row['ReservationID'] ?>"
                           class="btn btn-danger" style="padding:6px 12px; font-size:12px;">Cancel</a>
                    <?php endif; ?>
                    <a href="reservations.php?delete=<?= $row['ReservationID'] ?>"
                       class="btn btn-danger" style="padding:6px 12px; font-size:12px;"
                       onclick="return confirm('Delete this reservation?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>
