<?php
include "indexDB.php";

$summarySelect = "SELECT SUM(user_score) AS total_score, COUNT(*) AS total_records, AVG(user_score) AS average_score FROM resultdb";
$summaryQuery = mysqli_query($connDB, $summarySelect);

$totalScore = 0;
$totalRecords = 0;
$averageScore = 0;

if ($summaryQuery && mysqli_num_rows($summaryQuery) === 1) {
    $summary = mysqli_fetch_assoc($summaryQuery);
    $totalScore = $summary['total_score'] ?? 0;
    $totalRecords = $summary['total_records'] ?? 0;
    $averageScore = $summary['average_score'] ?? 0;
}

$scoresSelect = "SELECT UserID, user_score, DateTaken FROM resultdb ORDER BY DateTaken DESC";
$scoresQuery = mysqli_query($connDB, $scoresSelect);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXAMS DATA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <h1 class="h3 mb-4">Exams Data</h1>

        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Score</p>
                        <h2 class="h4 mb-0"><?php echo $totalScore; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Records</p>
                        <h2 class="h4 mb-0"><?php echo $totalRecords; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Average Score</p>
                        <h2 class="h4 mb-0"><?php echo number_format((float) $averageScore, 2); ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">All Scores</h2>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-striped">
                            <tr>
                                <th>User ID</th>
                                <th>Score</th>
                                <th>Date Taken</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($scoresQuery && mysqli_num_rows($scoresQuery) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($scoresQuery)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['UserID']); ?></td>
                                        <td><?php echo htmlspecialchars($row['user_score']); ?></td>
                                        <td><?php echo htmlspecialchars($row['DateTaken']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No exam records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
