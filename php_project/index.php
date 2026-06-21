<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Category Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h3>Student Manager</h3>

    <a href="add.php" class="btn btn-primary mb-3">+ Add Student</a>

    <?php
    if (isset($_GET['success'])) {
        if ($_GET['success'] == 'added') {
            echo "<div class='alert alert-success'>Added successfully</div>";
        } elseif ($_GET['success'] == 'updated') {
            echo "<div class='alert alert-success'>Updated successfully</div>";
        } elseif ($_GET['success'] == 'deleted') {
            echo "<div class='alert alert-success'>Deleted successfully</div>";
        }
    }
    ?>

    <table class="table table-bordered table-striped bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Grade</th>
                <th>Age</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM category ORDER BY id DESC");

        if ($res->num_rows > 0) {
            while ($r = $res->fetch_assoc()) {
        ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo $r['name']; ?></td>
                <td><?php echo $r['email']; ?></td>
                <td><?php echo $r['grade']; ?></td>
                <td><?php echo $r['age']; ?></td>
                <td><?php echo $r['status']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $r['id']; ?>" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="delete.php?id=<?php echo $r['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this record?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No data found</td></tr>";
        }
        ?>
        </tbody>

    </table>

</div>

</body>
</html>