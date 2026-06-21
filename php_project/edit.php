<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM category WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $grade = $_POST['grade'];
    $age = $_POST['age'];
    $status = $_POST['status'];

    $conn->query("UPDATE category SET
        name='$name',
        email='$email',
        grade='$grade',
        age='$age',
        status='$status'
        WHERE id=$id");

    header("Location: index.php?success=updated");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Student</h3>

    <form method="POST">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo $row['name']; ?>">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo $row['email']; ?>">
        </div>

        <div class="mb-3">
            <label>Grade</label>
            <input type="text" name="grade" class="form-control"
                   value="<?php echo $row['grade']; ?>">
        </div>

        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control"
                   value="<?php echo $row['age']; ?>">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option <?php if($row['status']=="Active") echo "selected"; ?>>
                    Active
                </option>
                <option <?php if($row['status']=="Inactive") echo "selected"; ?>>
                    Inactive
                </option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-success">
            Update
        </button>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>

    </form>
</div>

</body>
</html>