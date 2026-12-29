<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "bca_lab";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

$message = "";
$editRecord = null;

// Handle Create
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? "");
    $rank = filter_input(INPUT_POST, 'rank', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? "inactive";
    $allowedStatus = ['active', 'inactive'];

    if ($name === "" || $rank === false || $rank === null || !in_array($status, $allowedStatus, true)) {
        $message = "<p style='color:red;'>Please provide valid name, rank, and status.</p>";
    } else {
        $created_by = "Admin";
        $stmt = $conn->prepare("INSERT INTO ranks (name, rank, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("siss", $name, $rank, $status, $created_by);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Record created successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to create record.</p>";
        }
        $stmt->close();
    }
}

// Handle Update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $name = trim($_POST['name'] ?? "");
    $rank = filter_input(INPUT_POST, 'rank', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? "inactive";
    $allowedStatus = ['active', 'inactive'];

    if (!$id || $name === "" || $rank === false || $rank === null || !in_array($status, $allowedStatus, true)) {
        $message = "<p style='color:red;'>Invalid update data.</p>";
    } else {
        $stmt = $conn->prepare("UPDATE ranks SET name = ?, rank = ?, status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sisi", $name, $rank, $status, $id);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Record updated successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to update record.</p>";
        }
        $stmt->close();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM ranks WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Record deleted successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to delete record.</p>";
        }
        $stmt->close();
    }
}

// Fetch record for Edit
if (isset($_GET['edit'])) {
    $id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("SELECT id, name, rank, status FROM ranks WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $editRecord = $res->fetch_assoc();
        $stmt->close();
    }
}

// Fetch all records
$result = $conn->query("SELECT id, name, rank, status, created_by, created_at, updated_at FROM ranks ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Rank CRUD Operation</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        form input,
        form select,
        form button {
            padding: 6px;
            margin-right: 6px;
        }
    </style>
</head>

<body>
    <h2>
        <?php echo $editRecord ? "Edit Record" : "Add New Record"; ?>
    </h2>
    <?php echo $message; ?>

    <form method="post" action="">
        <?php if ($editRecord): ?>
            <input type="hidden" name="id" value="<?php echo (int) $editRecord['id']; ?>">
        <?php endif; ?>

        <input type="text" name="name" placeholder="Name"
            value="<?php echo htmlspecialchars($editRecord['name'] ?? ''); ?>" required>
        <input type="number" name="rank" placeholder="Rank"
            value="<?php echo htmlspecialchars((string) ($editRecord['rank'] ?? '')); ?>" required>

        <select name="status">
            <?php $currentStatus = $editRecord['status'] ?? 'active'; ?>
            <option value="active" <?php echo $currentStatus === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $currentStatus === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
        </select>

        <?php if ($editRecord): ?>
            <button type="submit" name="update">Update</button>
            <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Cancel</a>
        <?php else: ?>
            <button type="submit" name="add">Create</button>
        <?php endif; ?>
    </form>

    <h2>Database Records</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Rank</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars((string) $row['id']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars((string) $row['rank']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['status']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['created_by']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars((string) $row['created_at']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars((string) $row['updated_at']); ?>
                        </td>
                        <td>
                            <a href="?edit=<?php echo (int) $row['id']; ?>">Edit</a> |
                            <a href="?delete=<?php echo (int) $row['id']; ?>"
                                onclick="return confirm('Delete this record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">No records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>
<?php
$conn->close();
?>

