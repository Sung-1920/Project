
<?php
include "database.php";

if (isset($_POST['add'])) {
    $name = $_POST['course_name'];
    $lecturer = (int)$_POST['lecturer_id'];
    $subject = (int)$_POST['subject_id'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO Courses (course_name, lecturer_id, subject_id)
         VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sii", $name, $lecturer, $subject);
    mysqli_stmt_execute($stmt);

    header("Location: courses.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM Courses WHERE course_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: courses.php");
    exit;
}

$editCourse = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM Courses WHERE course_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $editCourse = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['course_id'];
    $name = $_POST['course_name'];
    $lecturer = (int)$_POST['lecturer_id'];
    $subject = (int)$_POST['subject_id'];

    $stmt = mysqli_prepare($conn,
        "UPDATE Courses
         SET course_name=?, lecturer_id=?, subject_id=?
         WHERE course_id=?");

    mysqli_stmt_bind_param($stmt, "siii", $name, $lecturer, $subject, $id);
    mysqli_stmt_execute($stmt);

    header("Location: courses.php");
    exit;
}

$lecturers = mysqli_query($conn, "SELECT * FROM Lecturers");
$subjects = mysqli_query($conn, "SELECT * FROM Subjects");

$result = mysqli_query($conn,
    "SELECT Courses.*, Lecturers.full_name,
            Subjects.subject_name
     FROM Courses
     LEFT JOIN Lecturers ON Courses.lecturer_id = Lecturers.lecturer_id
     LEFT JOIN Subjects ON Courses.subject_id = Subjects.subject_id
     ORDER BY Courses.course_id DESC");
?>

<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Courses Management</title>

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

input, select {
    padding: 11px;
    margin: 5px;
    border: 1px solid lightgray;
    border-radius: 6px;
    min-width: 200px;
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

<h1>Courses Management</h1>

<h2>
<?php echo $editCourse ? "კურსის რედაქტირება" : "ახალი კურსის დამატება"; ?>
</h2>

<div class="form-box">

<form method="POST">

<?php if ($editCourse) { ?>
<input type="hidden" name="course_id"
value="<?php echo $editCourse['course_id']; ?>">
<?php } ?>

<input type="text" name="course_name"
placeholder="კურსის დასახელება"
value="<?php echo htmlspecialchars($editCourse['course_name'] ?? ''); ?>"
required>

<br><br>

<label>ლექტორი:</label>

<select name="lecturer_id" required>
<option value="">აირჩიეთ ლექტორი</option>

<?php while ($lecturer = mysqli_fetch_assoc($lecturers)) { ?>
<option value="<?php echo $lecturer['lecturer_id']; ?>"
<?php echo (($editCourse['lecturer_id'] ?? '') == $lecturer['lecturer_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($lecturer['full_name']); ?>
</option>
<?php } ?>

</select>

<br><br>

<label>საგანი:</label>

<select name="subject_id" required>
<option value="">აირჩიეთ საგანი</option>

<?php while ($subject = mysqli_fetch_assoc($subjects)) { ?>
<option value="<?php echo $subject['subject_id']; ?>"
<?php echo (($editCourse['subject_id'] ?? '') == $subject['subject_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($subject['subject_name']); ?>
</option>
<?php } ?>

</select>

<br><br>

<?php if ($editCourse) { ?>

<button type="submit" name="update">განახლება</button>
<a href="courses.php">გაუქმება</a>

<?php } else { ?>

<button type="submit" name="add">დამატება</button>

<?php } ?>

</form>

</div>

<h2>კურსების სია</h2>

<table>

<tr>
<th>ID</th>
<th>კურსი</th>
<th>ლექტორი</th>
<th>საგანი</th>
<th>მოქმედებები</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['course_id']; ?></td>

<td><?php echo htmlspecialchars($row['course_name']); ?></td>

<td><?php echo htmlspecialchars($row['full_name'] ?? ''); ?></td>

<td><?php echo htmlspecialchars($row['subject_name'] ?? ''); ?></td>

<td>
<a class="edit"
href="courses.php?edit=<?php echo $row['course_id']; ?>">
რედაქტირება
</a>

|

<a class="delete"
href="courses.php?delete=<?php echo $row['course_id']; ?>"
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
