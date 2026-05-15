<?php

session_start();
include "indexDB.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $getID = $_POST['userID'];

    if(empty($getID)) {
        echo "<script>
        alert('Fields are required to answer');
        </script>";
    }
    else {

        $validateUser = "SELECT * FROM users WHERE UserID='$getID'";
        $validateQuery = mysqli_query($connDB, $validateUser);

        if (mysqli_num_rows($validateQuery) == 1) {
            $fetchQuery = mysqli_fetch_assoc($validateQuery);

            $_SESSION['ID'] = $fetchQuery['UserID'];
            
            header("Location: test.php");
            exit();
        }
        else {
            echo "<script> alert('NO ID FOUND'); </script>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body class="d-flex justify-content-center align-items-center vh-100" style="background: linear-gradient(45deg, #d284e9, #d0d0d0, #d284e9);">
    <div class="f container-fluid d-flex justify-content-center align-items-center">
        <form action="index.php" method="POST" class="card shadow-sm p-4" style="width: 350px;">
            <div class="log container-fluid mt-2 ">
                <label for="userID" class="form-label mt-2">Enter Student ID</label>
                <input type="text" name="userID" placeholder="Student ID" class="form-control" required>
            </div>
            <div class="logbtn container-fluid mt-2 d-flex justify-content-center align-items-center">
                <input type="submit" value="login" class="btn btn-primary">
            </div>

        </form>
    </div>
</body>
</html>