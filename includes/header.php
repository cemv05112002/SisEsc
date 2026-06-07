<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <title><?php echo $pageTitle ?? 'My Web App'; ?></title>
<body>
    <?php require_once __DIR__.'/side_bar.php'; ?>
    <div id="main">
        <div class="w3-blue w3-card">
            <button class="w3-button w3-blue w3-xlarge" id="openNav" onclick="w3_open()">
                <i class="material-icons">menu</i>
            </button>
            <div class="w3-container">
                <h1 title="<?php echo __DIR__; ?>"><?php echo $pageTitle; ?></h1>
            </div>
        </div>
        
