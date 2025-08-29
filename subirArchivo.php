<?php
$carpetaDestino = "uploads/";

if (!file_exists($carpetaDestino)) {
    mkdir($carpetaDestino, 0777, true);
}

if(isset($_FILES['archivo'])) {

    $archivo = $_FILES['archivo'];
    $nombreArchivo = basename($archivo['name']);
    $tipoArchivo = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
    $tamanoArchivo = $archivo['size'];

    $extensionesValidas = ['doc', 'pdf'];
    if(!in_array($tipoArchivo, $extensionesValidas)) {
        echo "<p style='color:red;'>Error: Solo se permiten archivos .doc o .pdf</p>";
        exit;
    }

    if($tamanoArchivo > 2 * 1024 * 1024) {
        echo "<p style='color:red;'>Error: El archivo excede el tamaño máximo permitido (2MB)</p>";
        exit;
    }

    $rutaDestino = $carpetaDestino . $nombreArchivo;
    if(move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
        echo "<p style='color:green;'>Archivo subido correctamente.</p>";
        echo "<p>Link al archivo: <a href='$rutaDestino' target='_blank'>$nombreArchivo</a></p>";
    } else {
        echo "<p style='color:red;'>Error al guardar el archivo.</p>";
    }

} else {
    echo "<p style='color:red;'>No se envió ningún archivo.</p>";
}
?>
