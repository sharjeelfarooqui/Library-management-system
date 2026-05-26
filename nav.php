<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sidebar">
    <div class="sidebar-logo">
        <h1>Library<br>System</h1>
        <span>Management</span>
    </div>
    <nav>
        <a href="index.php" class="<?= $current=='index.php' ? 'active' : '' ?>">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="books.php" class="<?= $current=='books.php' ? 'active' : '' ?>">
            <span class="icon">📚</span> Books
        </a>
        <a href="members.php" class="<?= $current=='members.php' ? 'active' : '' ?>">
            <span class="icon">👤</span> Members
        </a>
        <a href="staff.php" class="<?= $current=='staff.php' ? 'active' : '' ?>">
            <span class="icon">🧑‍💼</span> Staff
        </a>
        <a href="loans.php" class="<?= $current=='loans.php' ? 'active' : '' ?>">
            <span class="icon">📋</span> Loans
        </a>
        <a href="reservations.php" class="<?= $current=='reservations.php' ? 'active' : '' ?>">
            <span class="icon">🔖</span> Reservations
        </a>
    </nav>
    <div class="sidebar-footer">
        DB_assignment · XAMPP
    </div>
</div>
<div class="main">
