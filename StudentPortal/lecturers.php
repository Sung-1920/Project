
<?php
include "database.php";

if (isset($_POST['add'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO Lecturers (full_name, email, department)
         VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $department);
    mysqli_stmt_execute($stmt);

    header("Location: lecturers.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM Lecturers WHERE lecturer_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: lecturers.php");
    exit;
}

$editLecturer = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM Lecturers WHERE lecturer_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $editLecturer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['lecturer_id'];
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = mysqli_prepare($conn,
        "UPDATE Lecturers
         SET full_name=?, email=?, department=?
         WHERE lecturer_id=?");

    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $department, $id);
    mysqli_stmt_execute($stmt);

    header("Location: lecturers.php");
    exit;
}

$result = mysqli_query($conn,
    "SELECT * FROM Lecturers ORDER BY lecturer_id DESC");
?>

<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lecturers Management</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: aliceblue;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 1000px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px lightgray;
}

h1 {
    color: darkblue;
    text-align: center;
}

h2 {
    color: darkslategray;
}

input {
    padding: 11px;
    margin: 5px;
    border: 1px solid lightgray;
    border-radius: 6px;
}

button {
    padding: 11px 18px;
    background: royalblue;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: mediumblue;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid lightgray;
    text-align: left;
}

th {
    background: navy;
    color: white;
}

.edit {
    color: royalblue;
    text-decoration: none;
}

.delete {
    color: crimson;
    text-decoration: none;
}

.form-box {
    margin-bottom: 30px;
    padding: 15px;
    background: whitesmoke;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="container">

<h1>Lecturers Management</h1>

<h2>
<?php echo $editLecturer ? "ლექტორის რედაქტირება" : "ახალი ლექტორის დამატება"; ?>
</h2>

<div class="form-box">

<form method="POST">

<?php if ($editLecturer) { ?>
<input type="hidden" name="lecturer_id"
value="<?php echo $editLecturer['lecturer_id']; ?>">
<?php } ?>

<input type="text" name="full_name"
placeholder="სახელი და გვარი"
value="<?php echo htmlspecialchars($editLecturer['full_name'] ?? ''); ?>"
required>

<input type="email" name="email"
placeholder="ელფოსტა"
value="<?php echo htmlspecialchars($editLecturer['email'] ?? ''); ?>"
required>

<input type="text" name="department"
placeholder="დეპარტამენტი"
value="<?php echo htmlspecialchars($editLecturer['department'] ?? ''); ?>">

<?php if ($editLecturer) { ?>

<button type="submit" name="update">განახლება</button>
<a href="lecturers.php">გაუქმება</a>

<?php } else { ?>

<button type="submit" name="add">დამატება</button>

<?php } ?>

</form>

</div>

<h2>ლექტორების სია</h2>

<table>

<tr>
<th>ID</th>
<th>სახელი და გვარი</th>
<th>ელფოსტა</th>
<th>დეპარტამენტი</th>
<th>მოქმედებები</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['lecturer_id']; ?></td>

<td><?php echo htmlspecialchars($row['full_name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['department'] ?? ''); ?></td>

<td>
<a class="edit"
href="lecturers.php?edit=<?php echo $row['lecturer_id']; ?>">
რედაქტირება
</a>

|

<a class="delete"
href="lecturers.php?delete=<?php echo $row['lecturer_id']; ?>"
onclick="return confirm('ნამდვილად გსურთ წაშლა?')">
წაშლა
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
