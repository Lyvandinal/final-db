<?php
include 'db.php';

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $grade = $_POST['grade'];
    $age = $_POST['age'];
    $status = $_POST['status'];

    $conn->query("INSERT INTO category(name,email,grade,age,status)
    VALUES('$name','$email','$grade','$age','$status')");

    header("Location: index.php?success=added");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Add Student</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label>Grade</label>
            <input type="text" name="grade" class="form-control">
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Active</option>
                <option>Inactive</option>
            </select>
        </div>

        <button type="submit" name="save" class="btn btn-primary">
            Save
        </button>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

</body>
</html>