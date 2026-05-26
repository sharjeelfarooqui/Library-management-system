<?php
include 'db.php';
include 'nav.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_loan'])) {
    $id        = intval($_POST['LoanID']);
    $issueDate = mysqli_real_escape_string($conn, $_POST['IssueDate']);
    $dueDate   = mysqli_real_escape_string($conn, $_POST['DueDate']);
    $bookID    = intval($_POST['BookID']);
    $memberID  = intval($_POST['MemberID']);
    $staffID   = intval($_POST['StaffID']);

    $sql = "INSERT INTO LOAN (LoanID, IssueDate, DueDate, BookID, MemberID, StaffID)
            VALUES ($id, '$issueDate', '$dueDate', $bookID, $memberID, $staffID)";
    if (mysqli_query($conn, $sql)) {
        $msg = '<div class="alert alert-success">✅ Loan added successfully!</div>';
    } else {
        $msg = '<div class="alert alert-error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM LOAN WHERE LoanID = $id");
    header("Location: loans.php");
    exit;
}

$loans = mysqli_query($conn, "
    SELECT L.LoanID, B.Title, M.Name AS Member, S.Name AS Staff,
           L.IssueDate, L.DueDate
    FROM LOAN L
    JOIN BOOK B   ON L.BookID   = B.BookID
    JOIN MEMBER M ON L.MemberID = M.MemberID
    JOIN STAFF S  ON L.StaffID  = S.StaffID
    ORDER BY L.LoanID DESC
");

$books   = mysqli_query($conn, "SELECT BookID, Title FROM BOOK");
$members = mysqli_query($conn, "SELECT MemberID, Name FROM MEMBER");
$staff   = mysqli_query($conn, "SELECT StaffID, Name FROM STAFF");

// store for dropdowns
$books_arr = []; $members_arr = []; $staff_arr = [];
while($r = mysqli_fetch_assoc($books))   $books_arr[]   = $r;
while($r = mysqli_fetch_assoc($members)) $members_arr[] = $r;
while($r = mysqli_fetch_assoc($staff))   $staff_arr[]   = $r;
?>

<div class="page-header">
    <h2>Loans</h2>
    <p>Track book borrowing transactions</p>
</div>

<?= $msg ?>

<div class="form-card">
    <h3>Issue New Loan</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Loan ID</label>
                <input type="number" name="LoanID" required placeholder="e.g. 9">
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
                <label>Issue Date</label>
                <input type="date" name="IssueDate" required>
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" name="DueDate" required>
            </div>
        </div>
        <button type="submit" name="add_loan" class="btn btn-primary">Issue Loan</button>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>All Loans</h3>
        <span style="color:var(--text-muted); font-size:13px;">
            <?= mysqli_num_rows($loans) ?> records
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Loan ID</th>
                <th>Book</th>
                <th>Member</th>
                <th>Staff</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($loans)): ?>
            <tr>
                <td>#<?= $row['LoanID'] ?></td>
                <td><?= htmlspecialchars($row['Title']) ?></td>
                <td><?= htmlspecialchars($row['Member']) ?></td>
                <td><?= htmlspecialchars($row['Staff']) ?></td>
                <td><?= $row['IssueDate'] ?></td>
                <td><?= $row['DueDate'] ?></td>
                <td>
                    <a href="loans.php?delete=<?= $row['LoanID'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Delete this loan?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>
