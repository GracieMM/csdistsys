
<?php
include('dbconnection.php');

if (!isset($_GET['editid']) || !is_numeric($_GET['editid'])) {
    die("Invalid user ID.");
}

$eid = intval($_GET['editid']);

// Retrieve existing user details
$stmt = mysqli_prepare($con, "SELECT * FROM table_users WHERE ID = ?");
mysqli_stmt_bind_param($stmt, "i", $eid);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("User record not found.");
}

$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Update user details
if (isset($_POST['submit'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contno = $_POST['contactno'];
    $email = $_POST['email'];
    $add = $_POST['address'];

    $update = mysqli_prepare($con, "UPDATE table_users SET
        FirstName = ?,
        LastName = ?,
        MobileNumber = ?,
        Email = ?,
        Address = ?
        WHERE ID = ?");

    mysqli_stmt_bind_param(
        $update,
        "sssssi",
        $fname,
        $lname,
        $contno,
        $email,
        $add,
        $eid
    );

    if (mysqli_stmt_execute($update)) {
        echo "<script>alert('Record updated successfully');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Something went wrong. Please try again.";
    }

    mysqli_stmt_close($update);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 30px;
        }

        .container {
            width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: #28a745;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit User Details</h2>

    <form method="POST">

        <label>First Name</label>
        <input type="text" name="fname"
        value="<?php echo htmlspecialchars($row['FirstName']); ?>" required>

        <label>Last Name</label>
        <input type="text" name="lname"
        value="<?php echo htmlspecialchars($row['LastName']); ?>" required>

        <label>Mobile Number</label>
        <input type="tel" name="contactno"
        value="<?php echo htmlspecialchars($row['MobileNumber']); ?>" required>

        <label>Email</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($row['Email']); ?>" required>

        <label>Address</label>
        <textarea name="address" rows="4" required><?php
        echo htmlspecialchars($row['Address']);
        ?></textarea>

        <button type="submit" name="submit">
            Update Record
        </button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
