
<?php
include "database.php";

if (isset($_POST['add'])) {
    $student = (int)$_POST['student_id'];
    $course = (int)$_POST['course_id'];
    $grade = (float)$_POST['grade_value'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO Grades (student_id, course_id, grade_value)
         VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "iid", $student, $course, $grade);
    mysqli_stmt_execute($stmt);

    header("Location: grades.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM Grades WHERE grade_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: grades.php");
    exit;
}

$editGrade = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM Grades WHERE grade_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $editGrade = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['grade_id'];
    $student = (int)$_POST['student_id'];
    $course = (int)$_POST['course_id'];
    $grade = (float)$_POST['grade_value'];

    $stmt = mysqli_prepare($conn,
        "UPDATE Grades
         SET student_id=?, course_id=?, grade_value=?
         WHERE grade_id=?");

    mysqli_stmt_bind_param($stmt, "iidi", $student, $course, $grade, $id);
    mysqli_stmt_execute($stmt);

    header("Location: grades.php");
    exit;
}

$students = mysqli_query($conn, "SELECT * FROM Students");
$courses = mysqli_query($conn, "SELECT * FROM Courses");

$result = mysqli_query($conn,
    "SELECT Grades.*, Students.full_name,
            Courses.course_name
     FROM Grades
     LEFT JOIN Students ON Grades.student_id = Students.student_id
     LEFT JOIN Courses ON Grades.course_id = Courses.course_id
     ORDER BY Grades.grade_id DESC");
?>

<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grades Management</title>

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

<h1>Grades Management</h1>

<h2>
<?php echo $editGrade ? "შეფასების რედაქტირება" : "ახალი შეფასების დამატება"; ?>
</h2>

<div class="form-box">

<form method="POST">

<?php if ($editGrade) { ?>
<input type="hidden" name="grade_id"
value="<?php echo $editGrade['grade_id']; ?>">
<?php } ?>

<label>სტუდენტი:</label>

<select name="student_id" required>
<option value="">აირჩიეთ სტუდენტი</option>

<?php while ($student = mysqli_fetch_assoc($students)) { ?>
<option value="<?php echo $student['student_id']; ?>"
<?php echo (($editGrade['student_id'] ?? '') == $student['student_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($student['full_name']); ?>
</option>
<?php } ?>

</select>

<br><br>

<label>კურსი:</label>

<select name="course_id" required>
<option value="">აირჩიეთ კურსი</option>

<?php while ($course = mysqli_fetch_assoc($courses)) { ?>
<option value="<?php echo $course['course_id']; ?>"
<?php echo (($editGrade['course_id'] ?? '') == $course['course_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($course['course_name']); ?>
</option>
<?php } ?>

</select>

<br><br>

<input type="number" name="grade_value"
placeholder="შეფასება (0-100)"
min="0" max="100" step="0.01"
value="<?php echo htmlspecialchars((string)($editGrade['grade_value'] ?? '')); ?>"
required>

<br><br>

<?php if ($editGrade) { ?>

<button type="submit" name="update">განახლება</button>
<a href="grades.php">გაუქმება</a>

<?php } else { ?>

<button type="submit" name="add">დამატება</button>

<?php } ?>

</form>

</div>

<h2>შეფასებების სია</h2>

<table>

<tr>
<th>ID</th>
<th>სტუდენტი</th>
<th>კურსი</th>
<th>შეფასება</th>
<th>მოქმედებები</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['grade_id']; ?></td>

<td><?php echo htmlspecialchars($row['full_name'] ?? ''); ?></td>

<td><?php echo htmlspecialchars($row['course_name'] ?? ''); ?></td>

<td><?php echo htmlspecialchars($row['grade_value'] ?? ''); ?></td>

<td>
<a class="edit"
href="grades.php?edit=<?php echo $row['grade_id']; ?>">
რედაქტირება
</a>

|

<a class="delete"
href="grades.php?delete=<?php echo $row['grade_id']; ?>"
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
