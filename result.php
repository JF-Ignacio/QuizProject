<?php

session_start();
include "indexDB.php";

if (!isset($_SESSION['ID'])) {
    header("Location: index.php");
    exit();
}

$getID = $_SESSION['ID'];
$score = 0;
$dateTaken = "";

$resultSelect = "SELECT user_score, DateTaken FROM resultdb WHERE UserID='$getID' ORDER BY DateTaken DESC LIMIT 1";
$resultQuery = mysqli_query($connDB, $resultSelect);

if ($resultQuery && mysqli_num_rows($resultQuery) === 1) {
    $result = mysqli_fetch_assoc($resultQuery);
    $score = $result['user_score'];
    $dateTaken = $result['DateTaken'];
} else {
    header("Location: test.php");
    exit();
}

$alert = ($score >= 3) ? 'success' : 'danger';
$message = ($alert === 'success') ? 'You passed the test.' : 'Please review and try again.';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-sm text-center">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-3">Test Result</h1>

                        <div class="alert alert-<?php echo htmlspecialchars($alert); ?> mb-4" role="alert">
                            <p class="mb-1"><?php echo htmlspecialchars($message); ?></p>
                            <strong>Score: <?php echo $score; ?> / 10</strong>
                            <p class="mb-0 mt-2 small">Date Taken: <?php echo htmlspecialchars($dateTaken); ?></p>
                        </div>

                        <a href="index.php" class="btn btn-primary">EXIT FORM</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
