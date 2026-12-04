
<?php
include('dbconnection.php');

if (isset($_POST['submit'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contno = $_POST['contactno'];
    $email = $_POST['email'];
    $add = $_POST['address'];

    $query = mysqli_prepare($con, "INSERT INTO table_users
        (FirstName, LastName, MobileNumber, Email, Address)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $query,
        "sssss",
        $fname,
        $lname,
        $contno,
        $email,
        $add
    );

    if (mysqli_stmt_execute($query)) {
        echo "<script>alert('You have successfully inserted the data');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Something Went Wrong. Please try again.";
    }

    mysqli_stmt_close($query);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New User</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            width: 450px;
            margin: auto;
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
            background-color: #007bff;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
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

    <h2>Add New User</h2>

    <form method="POST">

        <label>First Name</label>
        <input type="text" name="fname" required>

        <label>Last Name</label>
        <input type="text" name="lname" required>

        <label>Mobile Number</label>
        <input type="tel" name="contactno" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Address</label>
        <textarea name="address" rows="4" required></textarea>

        <button type="submit" name="submit">
            Submit
        </button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
