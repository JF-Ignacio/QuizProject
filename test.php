<?php

session_start();
include "indexDB.php";

if (!isset($_SESSION['ID'])) {
    header("Location: index.php");
    exit();
}

$_SESSION['alert'] = "";
$score = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $getID = $_SESSION['ID'];

    // Store answers in array
    $answers = [];

    for ($i = 1; $i <= 10; $i++) {
        $answers[$i] = trim($_POST["ques$i"] ?? '');
    }

    // Prepared statement (SECURE)
    $stmt = mysqli_prepare($connDB,
        "SELECT questionID FROM questionDB WHERE correctAnswers = ?"
    );

    foreach ($answers as $answer) {

        mysqli_stmt_bind_param($stmt, "s", $answer);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $score++;
        }
    }

    mysqli_stmt_close($stmt);

    // Insert score
    $insertStmt = mysqli_prepare($connDB,
        "INSERT INTO resultdb (UserID, user_score, DateTaken)
         VALUES (?, ?, NOW())"
    );

    mysqli_stmt_bind_param($insertStmt, "ii", $getID, $score);

    if (!mysqli_stmt_execute($insertStmt)) {
        die("Insert Failed: " . mysqli_error($connDB));
    }

    mysqli_stmt_close($insertStmt);

    $_SESSION['score'] = $score;
    $_SESSION['alert'] = ($score >= 3) ? 'success' : 'danger';

    header("Location: result.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <form action="" method="POST">

        <?php

        $questions = [
            1 => "What part do you use to type?",
            2 => "What do you use to move the pointer on the screen?",
            3 => "Where do you see the pictures and words?",
            4 => "What is the brain of the computer?",
            5 => "What part gives the computer power?",
            6 => "Where does the computer keep your saved photos and files?",
            7 => "What part helps the computer play big video games?",
            8 => "What is the big board that all the parts plug into?",
            9 => "Where does sound come out of?",
            10 => "What part prints your work onto paper?"
        ];

        foreach ($questions as $number => $question) {
        ?>

            <div class="card p-3 mb-3 shadow-sm">

                <label>
                    <p><?= $question ?></p>
                </label>

                <input
                    type="text"
                    name="ques<?= $number ?>"
                    class="form-control"
                    placeholder="ANSWER HERE"
                    required
                >

            </div>

        <?php } ?>

        <input type="submit" value="Submit" class="btn btn-primary">

    </form>

</div>

</body>
</html>