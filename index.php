
<?php
include('dbconnection.php');

// Code for deletion
if (isset($_GET['delid'])) {

    $rid = intval($_GET['delid']);

    $stmt = mysqli_prepare($con, "DELETE FROM table_users WHERE ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $rid);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data deleted successfully');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Something went wrong. Please try again.";
    }

    mysqli_stmt_close($stmt);
}

// Retrieve records
$query = mysqli_query($con, "SELECT * FROM table_users ORDER BY ID DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD Application</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .container {
            width: 95%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .add-button {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .action a {
            margin-right: 8px;
            text-decoration: none;
        }

        .view {
            color: blue;
        }

        .edit {
            color: green;
        }

        .delete {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>PHP CRUD Application - User Records</h2>

    <a href="insert.php" class="add-button">Add New User</a>

    <table>

        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Mobile Number</th>
            <th>Email</th>
            <th>Address</th>
            <th>Creation Date</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($query) > 0) {

            while ($row = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?php echo htmlspecialchars($row['ID']); ?></td>

            <td><?php echo htmlspecialchars($row['FirstName']); ?></td>

            <td><?php echo htmlspecialchars($row['LastName']); ?></td>

            <td><?php echo htmlspecialchars($row['MobileNumber']); ?></td>

            <td><?php echo htmlspecialchars($row['Email']); ?></td>

            <td><?php echo htmlspecialchars($row['Address']); ?></td>

            <td><?php echo htmlspecialchars($row['CreationDate']); ?></td>

            <td class="action">

                <a class="view"
                   href="read.php?viewid=<?php echo $row['ID']; ?>">
                   View
                </a>

                <a class="edit"
                   href="edit.php?editid=<?php echo $row['ID']; ?>">
                   Edit
                </a>

                <a class="delete"
                   href="index.php?delid=<?php echo $row['ID']; ?>"
                   onclick="return confirm('Are you sure you want to delete this record?');">
                   Delete
                </a>

            </td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="8" style="text-align:center;">
                No user records found.
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

</div>

</body>
</html>
