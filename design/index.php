
<?php
session_start();

// Database connection
$db_server = "localhost";
$db_user   = "root";
$db_pass   = "";
$db_name   = "todo-php";
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Add Task
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = trim($_POST['title']);
    if ($title !== '') {
        $sql = "INSERT INTO tasks (title) VALUES ('$title')";
        mysqli_query($conn, $sql);
        $_SESSION['success'] = "Task added successfully!";
    } else {
        $_SESSION['errors'] = "Title cannot be empty!";
    }
    header("Location: index.php");
    exit;
}

// Handle Update Task
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id    = intval($_POST['id']);
    $title = trim($_POST['title']);
    if ($title !== '') {
        $sql = "UPDATE tasks SET title='$title' WHERE id=$id";
        mysqli_query($conn, $sql);
        $_SESSION['success'] = "Task updated successfully!";
    } else {
        $_SESSION['errors'] = "Title cannot be empty!";
    }
    header("Location: index.php");
    exit;
}

// Handle Delete Task
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");
    $_SESSION['success'] = "Task deleted successfully!";
    header("Location: index.php");
    exit;
}

// If editing, get task data
$editTask = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $resultEdit = mysqli_query($conn, "SELECT * FROM tasks WHERE id=$id LIMIT 1");
    $editTask = mysqli_fetch_assoc($resultEdit);
}

// Get all tasks
$result = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">

    <!-- Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['errors'])): ?>
        <div class="alert alert-danger text-center"><?php echo $_SESSION['errors']; unset($_SESSION['errors']); ?></div>
    <?php endif; ?>

    <!-- Add / Update Form -->
    <form method="POST" class="border p-3">
        <input type="hidden" name="action" value="<?php echo $editTask ? 'update' : 'add'; ?>">
        <?php if ($editTask): ?>
            <input type="hidden" name="id" value="<?php echo $editTask['id']; ?>">
        <?php endif; ?>
        <input type="text" name="title" class="form-control my-3 border border-success"
               placeholder="Add new todo" value="<?php echo $editTask['title'] ?? ''; ?>">
        <input type="submit" value="<?php echo $editTask ? 'Update' : 'Add'; ?>" class="btn btn-primary">
        <?php if ($editTask): ?>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>

    <!-- Task List -->
    <table class="table table-bordered mt-4">
        <thead>
        <tr>
            <th>#</th>
            <th>Task</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td>
                    <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Edit</a>
                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>
