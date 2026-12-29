<?php
$conn = new mysqli("localhost", "root", "", "bca_lab");
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

$message = "";

// Add Course
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_course'])) {
    $course_title = trim($_POST['course_title'] ?? "");
    if ($course_title !== "") {
        $stmt = $conn->prepare("INSERT INTO courses (title) VALUES (?)");
        $stmt->bind_param("s", $course_title);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Course added successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to add course.</p>";
        }
        $stmt->close();
    }
}

// Add Student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_student'])) {
    $student_name = trim($_POST['student_name'] ?? "");
    $student_email = trim($_POST['student_email'] ?? "");
    $course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

    if ($student_name !== "" && filter_var($student_email, FILTER_VALIDATE_EMAIL) && $course_id) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, course_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $student_name, $student_email, $course_id);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Student added successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to add student.</p>";
        }
        $stmt->close();
    } else {
        $message = "<p style='color:red;'>Please enter valid student details and select a course.</p>";
    }
}

// Delete Student
if (isset($_GET['delete_student'])) {
    $id = filter_input(INPUT_GET, 'delete_student', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Student deleted successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to delete student.</p>";
        }
        $stmt->close();
    }
}

// Fetch Courses
$courses = $conn->query("SELECT id, title FROM courses ORDER BY title ASC");

// Fetch Students with Course Names
$students = $conn->query("
    SELECT students.id, students.name, students.email, courses.title AS course_name
    FROM students
    LEFT JOIN courses ON students.course_id = courses.id
    ORDER BY students.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Relational CRUD</title>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 6px;
        }

        table {
            width: 100%;
            margin-top: 10px;
        }

        form input,
        form select,
        form button {
            padding: 6px;
            margin-right: 6px;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <?php echo $message; ?>

    <h2>Add Course</h2>
    <form method="POST">
        <input type="text" name="course_title" placeholder="Course Title" required>
        <button type="submit" name="add_course">Add Course</button>
    </form>

    <h2>Add Student</h2>
    <form method="POST">
        <input type="text" name="student_name" placeholder="Student Name" required>
        <input type="email" name="student_email" placeholder="Student Email" required>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php if ($courses && $courses->num_rows > 0): ?>
                <?php while ($c = $courses->fetch_assoc()): ?>
                    <option value="<?php echo (int) $c['id']; ?>">
                        <?php echo htmlspecialchars($c['title']); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>
        <button type="submit" name="add_student">Add Student</button>
    </form>

    <h2>Student Records</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($students && $students->num_rows > 0): ?>
                <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int) $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['course_name'] ?? ''); ?></td>
                        <td>
                            <a href="?delete_student=<?php echo (int) $row['id']; ?>"
                                onclick="return confirm('Delete this student?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>
<?php
$conn->close();
?>

