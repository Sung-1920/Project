
<?php
include "database.php";

$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Students"));
$lecturers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Lecturers"));
$subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Subjects"));
$courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Courses"));
$grades = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM Grades"));
?>

<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Portal</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: aliceblue;
    margin: 0;
}

header {
    background: navy;
    color: white;
    padding: 25px;
    text-align: center;
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
}

h2 {
    color: darkblue;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 3px 12px lightgray;
}

.card h3 {
    color: darkslategray;
}

.number {
    font-size: 30px;
    color: royalblue;
    font-weight: bold;
}

.menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-top: 30px;
}

.menu a {
    display: block;
    background: royalblue;
    color: white;
    text-decoration: none;
    text-align: center;
    padding: 18px;
    border-radius: 8px;
}

.menu a:hover {
    background: mediumblue;
}

footer {
    text-align: center;
    color: darkslategray;
    padding: 25px;
}
</style>
</head>

<body>

<header>
    <h1>Student Portal</h1>
    <p>სტუდენტებისა და ლექტორების მართვის სისტემა</p>
</header>

<div class="container">

    <h2>მთავარი გვერდი</h2>
    <p>სტუდენტური პორტალის მართვის პანელი</p>

    <h2>სტატისტიკა</h2>

    <div class="cards">

        <div class="card">
            <h3>სტუდენტები</h3>
            <div class="number">
                <?php echo $students['total']; ?>
            </div>
        </div>

        <div class="card">
            <h3>ლექტორები</h3>
            <div class="number">
                <?php echo $lecturers['total']; ?>
            </div>
        </div>

        <div class="card">
            <h3>საგნები</h3>
            <div class="number">
                <?php echo $subjects['total']; ?>
            </div>
        </div>

        <div class="card">
            <h3>კურსები</h3>
            <div class="number">
                <?php echo $courses['total']; ?>
            </div>
        </div>

        <div class="card">
            <h3>შეფასებები</h3>
            <div class="number">
                <?php echo $grades['total']; ?>
            </div>
        </div>

    </div>

    <h2>მართვის მენიუ</h2>

    <div class="menu">
        <a href="students.php">სტუდენტები</a>
        <a href="lecturers.php">ლექტორები</a>
        <a href="subjects.php">საგნები</a>
        <a href="courses.php">კურსები</a>
        <a href="grades.php">შეფასებები</a>
    </div>

</div>

<footer>
    Student Portal | EUuni | 2026
</footer>

</body>
</html>
