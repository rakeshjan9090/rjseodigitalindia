<?php
//require_once __DIR__ . '/config/database.php';
require_once 'config/database.php';
// Fetching data from the database
$websiteQuery = $pdo->query("SELECT COUNT(*) FROM websites");
$keywordQuery = $pdo->query("SELECT COUNT(*) FROM keywords");
$backlinkQuery = $pdo->query("SELECT COUNT(*) FROM backlinks");
$taskQuery = $pdo->query("SELECT COUNT(*) FROM seo_tasks");
$Website = $websiteQuery->fetchColumn();
$Keywords = $keywordQuery->fetchColumn();
$Backlinks = $backlinkQuery->fetchColumn();
$Tasks = $taskQuery->fetchColumn();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Manager Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="./assests/css/style.css">
</head>

<body>

    <div class="sidebar">
        <h3>SEO Manager</h3>
        <p>Welcome to the SEO Manager Dashboard. Here you can manage your SEO settings and monitor your website's performance.</p>
        <a href="index.php" class="btn">Go to Dashboard</a>
        <a href="#" class="btn">Website</a>
        <a href="#" class="btn">Keywords</a>
        <a href="#" class="btn">Backlinks</a>
        <a href="#" class="btn">SEO Tasks</a>
        <a href="#" class="btn">Reports</a>
        <a href="#" class="btn">Settings</a>
    </div>

    <div class="main-content">
        <h1>Dashboard</h1>
        <p>Welcome to the SEO Manager Dashboard. Here you can manage your SEO settings and monitor your website's performance.</p>

        <div class="row g-4 mt-3">

            <div class="col-md-3">
                <div class="stat-card blue">
                    <h5>Total Websites</h5>
                    <h2><?php echo htmlspecialchars((string) $Website); ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card green">
                    <h5>Total Keywords</h5>
                    <h2><?php echo htmlspecialchars((string) $Keywords); ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card yellow">
                    <h5>Total Backlinks</h5>
                    <h1><?php echo htmlspecialchars((string) $Backlinks); ?></h1>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card red">
                    <h5>Total SEO Tasks</h5>
                    <h1><?php echo htmlspecialchars((string) $Tasks); ?></h1>
                </div>
            </div>
        </div>
    </div>
</body>

</html>