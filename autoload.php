<?php
spl_autoload_register(function ($armeria) {
    //carga el archivo con el nombre de la clase
    $archivo = $armeria . 'armeria.php';
    if (file_exists($archivo)) {
        require_once $archivo;
    }
});

?>