<?php
if(isset($_FILES['archivo'])) {

    $archivo = $_FILES['archivo'];
    $nombreArchivo = basename($archivo['name']);
    $tipoArchivo = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

    if($tipoArchivo !== 'txt') {
        echo "<p style='color:red;'>Error: Solo se permiten archivos de texto (.txt)</p>";
        exit;
    }

    // Abrir y leer contenido
    $rutaTemp = $archivo['tmp_name'];
    $contenido = file_get_contents($rutaTemp);

    if($contenido !== false) {
        echo "<h4>Contenido del archivo $nombreArchivo:</h4>";
        echo "<textarea class='form-control' rows='15' readonly>";
        echo htmlspecialchars($contenido);
        echo "</textarea>";
    } else {
        echo "<p style='color:red;'>Error al leer el archivo.</p>";
    }

} else {
    echo "<p style='color:red;'>No se envió ningún archivo.</p>";
}
?>