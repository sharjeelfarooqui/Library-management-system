<?php
include 'db.php';
include 'nav.php';

$books       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM BOOK"))['c'];
$members     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM MEMBER"))['c'];
$staff       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM STAFF"))['c'];
$loans       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM LOAN"))['c'];
$reservations= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM RESERVATION"))['c'];
$pending     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM RESERVATION WHERE Status='Pending'"))['c'];

$recent_loans = mysqli_query($conn, "
    SELECT L.LoanID, B.Title, M.Name AS Member, S.Name AS Staff, L.IssueDate, L.DueDate
    FROM LOAN L
    JOIN BOOK B ON L.BookID = B.BookID
    JOIN MEMBER M ON L.MemberID = M.MemberID
    JOIN STAFF S ON L.StaffID = S.StaffID
    ORDER BY L.LoanID DESC LIMIT 5
");

$recent_res = mysqli_query($conn, "
    SELECT R.ReservationID, B.Title, M.Name AS Member, R.ReservationDate, R.Status
    FROM RESERVATION R
    JOIN BOOK B ON R.BookID = B.BookID
    JOIN MEMBER M ON R.MemberID = M.MemberID
    ORDER BY R.ReservationID DESC LIMIT 5
");
?>

<div class="page-header">
    <h2>Dashboard</h2>
    <p>Welcome to the Library Management System</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="label">Total Books</div>
        <div class="value"><?= $books ?></div>
        <div class="icon">📚</div>
    </div>
    <div class="stat-card">
        <div class="label">Members</div>
        <div class="value"><?= $members ?></div>
        <div class="icon">👤</div>
    </div>
    <div class="stat-card">
        <div class="label">Staff</div>
        <div class="value"><?= $staff ?></div>
        <div class="icon">🧑‍💼</div>
    </div>
    <div class="stat-card">
        <div class="label">Active Loans</div>
        <div class="value"><?= $loans ?></div>
        <div class="icon">📋</div>
    </div>
    <div class="stat-card">
        <div class="label">Reservations</div>
        <div class="value"><?= $reservations ?></div>
        <div class="icon">🔖</div>
    </div>
    <div class="stat-card">
        <div class="label">Pending</div>
        <div class="value"><?= $pending ?></div>
        <div class="icon">⏳</div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Recent Loans</h3>
        <a href="loans.php" class="btn btn-primary">View All</a>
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
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($recent_loans)): ?>
            <tr>
                <td>#<?= $row['LoanID'] ?></td>
                <td><?= htmlspecialchars($row['Title']) ?></td>
                <td><?= htmlspecialchars($row['Member']) ?></td>
                <td><?= htmlspecialchars($row['Staff']) ?></td>
                <td><?= $row['IssueDate'] ?></td>
                <td><?= $row['DueDate'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Recent Reservations</h3>
        <a href="reservations.php" class="btn btn-primary">View All</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Member</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($recent_res)): ?>
            <tr>
                <td>#<?= $row['ReservationID'] ?></td>
                <td><?= htmlspecialchars($row['Title']) ?></td>
                <td><?= htmlspecialchars($row['Member']) ?></td>
                <td><?= $row['ReservationDate'] ?></td>
                <td>
                    <span class="badge badge-<?= strtolower($row['Status']) ?>">
                        <?= $row['Status'] ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>
