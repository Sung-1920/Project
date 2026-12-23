
<?php
include "database.php";

if (isset($_POST['add'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO Students (full_name, email, phone) VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $phone);
    mysqli_stmt_execute($stmt);

    header("Location: students.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM Students WHERE student_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: students.php");
    exit;
}

$editStudent = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM Students WHERE student_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $editStudent = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['student_id'];
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = mysqli_prepare($conn,
        "UPDATE Students SET full_name=?, email=?, phone=? WHERE student_id=?");

    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $phone, $id);
    mysqli_stmt_execute($stmt);

    header("Location: students.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM Students ORDER BY student_id DESC");
?>

<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management</title>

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

    <h1>Student Portal</h1>

    <h2>
        <?php echo $editStudent ? "სტუდენტის რედაქტირება" : "ახალი სტუდენტის დამატება"; ?>
    </h2>

    <div class="form-box">

        <form method="POST">

            <?php if ($editStudent) { ?>
                <input type="hidden" name="student_id"
                       value="<?php echo $editStudent['student_id']; ?>">
            <?php } ?>

            <input type="text" name="full_name"
                   placeholder="სახელი და გვარი"
                   value="<?php echo htmlspecialchars($editStudent['full_name'] ?? ''); ?>"
                   required>

            <input type="email" name="email"
                   placeholder="ელფოსტა"
                   value="<?php echo htmlspecialchars($editStudent['email'] ?? ''); ?>"
                   required>

            <input type="text" name="phone"
                   placeholder="ტელეფონი"
                   value="<?php echo htmlspecialchars($editStudent['phone'] ?? ''); ?>">

            <?php if ($editStudent) { ?>

                <button type="submit" name="update">განახლება</button>
                <a href="students.php">გაუქმება</a>

            <?php } else { ?>

                <button type="submit" name="add">დამატება</button>

            <?php } ?>

        </form>

    </div>

    <h2>სტუდენტების სია</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>სახელი და გვარი</th>
            <th>ელფოსტა</th>
            <th>ტელეფონი</th>
            <th>მოქმედებები</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['student_id']; ?></td>

            <td><?php echo htmlspecialchars($row['full_name']); ?></td>

            <td><?php echo htmlspecialchars($row['email']); ?></td>

            <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>

            <td>
                <a class="edit"
                   href="students.php?edit=<?php echo $row['student_id']; ?>">
                   რედაქტირება
                </a>

                |

                <a class="delete"
                   href="students.php?delete=<?php echo $row['student_id']; ?>"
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
