<?php
include 'db.php';
include 'nav.php';

$msg = '';

// Add Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $id        = intval($_POST['BookID']);
    $title     = mysqli_real_escape_string($conn, $_POST['Title']);
    $genre     = mysqli_real_escape_string($conn, $_POST['Genre']);
    $publisher = mysqli_real_escape_string($conn, $_POST['Publisher']);

    $sql = "INSERT INTO BOOK (BookID, Title, Genre, Publisher) VALUES ($id, '$title', '$genre', '$publisher')";
    if (mysqli_query($conn, $sql)) {
        $msg = '<div class="alert alert-success">✅ Book added successfully!</div>';
    } else {
        $msg = '<div class="alert alert-error">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
}

// Delete Book
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM BOOK WHERE BookID = $id");
    header("Location: books.php");
    exit;
}

$books = mysqli_query($conn, "SELECT * FROM BOOK ORDER BY BookID");
?>

<div class="page-header">
    <h2>Books</h2>
    <p>Manage library book collection</p>
</div>

<?= $msg ?>

<div class="form-card">
    <h3>Add New Book</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Book ID</label>
                <input type="number" name="BookID" required placeholder="e.g. 8">
            </div>
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="Title" required placeholder="Book title">
            </div>
            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="Genre" placeholder="e.g. Fiction">
            </div>
            <div class="form-group">
                <label>Publisher</label>
                <input type="text" name="Publisher" placeholder="Publisher name">
            </div>
        </div>
        <button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>All Books</h3>
        <span style="color:var(--text-muted); font-size:13px;">
            <?= mysqli_num_rows($books) ?> records
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Genre</th>
                <th>Publisher</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($books)): ?>
            <tr>
                <td><?= $row['BookID'] ?></td>
                <td><?= htmlspecialchars($row['Title']) ?></td>
                <td><?= htmlspecialchars($row['Genre']) ?></td>
                <td><?= htmlspecialchars($row['Publisher']) ?></td>
                <td>
                    <a href="books.php?delete=<?= $row['BookID'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Delete this book?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div></body></html>
