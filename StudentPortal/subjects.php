
<?php
include "database.php";

if (isset($_POST['add'])) {
    $name = $_POST['subject_name'];
    $description = $_POST['description'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO Subjects (subject_name, description)
         VALUES (?, ?)");

    mysqli_stmt_bind_param($stmt, "ss", $name, $description);
    mysqli_stmt_execute($stmt);

    header("Location: subjects.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM Subjects WHERE subject_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: subjects.php");
    exit;
}

$editSubject = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM Subjects WHERE subject_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $editSubject = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['subject_id'];
    $name = $_POST['subject_name'];
    $description = $_POST['description'];

    $stmt = mysqli_prepare($conn,
        "UPDATE Subjects
         SET subject_name=?, description=?
         WHERE subject_id=?");

    mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $id);
    mysqli_stmt_execute($stmt);

    header("Location: subjects.php");
    exit;
}

$result = mysqli_query($conn,
    "SELECT * FROM Subjects ORDER BY subject_id DESC");
?>

<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subjects Management</title>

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

input, textarea {
    padding: 11px;
    margin: 5px;
    border: 1px solid lightgray;
    border-radius: 6px;
    width: 90%;
    max-width: 450px;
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

<h1>Subjects Management</h1>

<h2>
<?php echo $editSubject ? "საგნის რედაქტირება" : "ახალი საგნის დამატება"; ?>
</h2>

<div class="form-box">

<form method="POST">

<?php if ($editSubject) { ?>
<input type="hidden" name="subject_id"
value="<?php echo $editSubject['subject_id']; ?>">
<?php } ?>

<input type="text" name="subject_name"
placeholder="საგნის დასახელება"
value="<?php echo htmlspecialchars($editSubject['subject_name'] ?? ''); ?>"
required>

<br><br>

<textarea name="description"
placeholder="საგნის აღწერა"
rows="4"><?php echo htmlspecialchars($editSubject['description'] ?? ''); ?></textarea>

<br><br>

<?php if ($editSubject) { ?>

<button type="submit" name="update">განახლება</button>
<a href="subjects.php">გაუქმება</a>

<?php } else { ?>

<button type="submit" name="add">დამატება</button>

<?php } ?>

</form>

</div>

<h2>საგნების სია</h2>

<table>

<tr>
<th>ID</th>
<th>საგნის დასახელება</th>
<th>აღწერა</th>
<th>მოქმედებები</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['subject_id']; ?></td>

<td><?php echo htmlspecialchars($row['subject_name']); ?></td>

<td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>

<td>
<a class="edit"
href="subjects.php?edit=<?php echo $row['subject_id']; ?>">
რედაქტირება
</a>

|

<a class="delete"
href="subjects.php?delete=<?php echo $row['subject_id']; ?>"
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
