
<?php
include('dbconnection.php');

if (!isset($_GET['viewid']) || !is_numeric($_GET['viewid'])) {
    die("Invalid user ID.");
}

$vid = intval($_GET['viewid']);

$stmt = mysqli_prepare($con, "SELECT * FROM table_users WHERE ID = ?");
mysqli_stmt_bind_param($stmt, "i", $vid);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("User record not found.");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View User Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 30px;
        }

        .container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
        }

        p {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        strong {
            display: inline-block;
            width: 140px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>User Details</h2>

    <p>
        <strong>ID:</strong>
        <?php echo htmlspecialchars($row['ID']); ?>
    </p>

    <p>
        <strong>First Name:</strong>
        <?php echo htmlspecialchars($row['FirstName']); ?>
    </p>

    <p>
        <strong>Last Name:</strong>
        <?php echo htmlspecialchars($row['LastName']); ?>
    </p>

    <p>
        <strong>Mobile Number:</strong>
        <?php echo htmlspecialchars($row['MobileNumber']); ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($row['Email']); ?>
    </p>

    <p>
        <strong>Address:</strong>
        <?php echo htmlspecialchars($row['Address']); ?>
    </p>

    <p>
        <strong>Creation Date:</strong>
        <?php echo htmlspecialchars($row['CreationDate']); ?>
    </p>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
