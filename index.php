<?php
    $pageTitle = "Inicio";  // Change
    $current_page = isset($_GET['page']) ? $_GET['page'] : 'inicio';  // Change

    require_once __DIR__ . '/includes/header.php';
    require_once __DIR__ . '/includes/side_bar.php';
?>
<div class="w3-container">
    <!--***********-->
    <!-- MAIN CODE -->
    <br>
    
    <div class="w3-row-padding">
        <a class="w3-panel w3-hover-blue w3-quarter w3-button" href='agregar.php'>
            <i class="material-icons w3-jumbo">add</i>
            <h5>Registrar</h5>
        </a>
        <a class="w3-panel w3-hover-blue w3-quarter w3-button">
            <i class="material-icons w3-jumbo">table_chart</i>
            <h5>Listas</h5>
        </a>
        <a class="w3-panel w3-hover-blue w3-quarter w3-button">
            <i class="material-icons w3-jumbo">payments</i>
            <h5>Pagos</h5>
        </a>
        <a class="w3-panel w3-hover-blue w3-quarter w3-button">
            <i class="material-icons w3-jumbo">local_hospital</i>
            <h5>Practicas</h5>
        </a>
    </div>
    
    <div class="w3-row-padding">
        <div class="w3-panel w3-hover-blue w3-quarter w3-button">
            <i class="material-icons w3-jumbo">science</i>
            <h5>Labs</h5>
        </div>
    </div>

    <!-- MAIN CODE -->
    <!--***********-->
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?> 
