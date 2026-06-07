<?php
// 2. Define your menu links: 'page_id' => ['Label', 'filename.php']
// Cambiar 'Label' directamente en la pagina a seleccionar.
$menu_items = [
    'inicio'    => ["Inicio",         'index.php', 'home'],
];

// 3. Define what W3.CSS color class you want for the active link (e.g., 'w3-blue', 'w3-teal', 'w3-light-grey')
$active_color_class = 'w3-blue'; 
?>

<div class="w3-sidebar w3-bar-block w3-card" style="display:none" id="mySidebar">
    <button class="w3-bar-item w3-button w3-large"
  onclick="w3_close()">
        <i class="material-icons">close</i>  
    </button>
    
    <?php foreach ($menu_items as $id => $info): ?>
        <?php
        // 4. Dynamic behavior logic
        if ($id === $current_page) {
            // Active Link: stays on same page (#) and gets the background color
            $href = '#';
            $classes = "w3-bar-item w3-button " . $active_color_class;
        } else {
            // Inactive Link: points to the file path and appends the page ID so the next page knows it's active
            $href = $info[1] . "?page=" . $id;
            $classes = "w3-bar-item w3-button";
        }
        ?>
        <a href="<?php echo $href; ?>" class="w3-container <?php echo $classes; ?>">
            <div class="w3-middle w3-center">
                <i title="<?php echo $info[0]; ?>" class="material-icons"><?php echo $info[2];?></i>
            </div>
        </a>
    <?php endforeach; ?>
</div>