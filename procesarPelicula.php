<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // Carpeta donde se guardarán las imágenes
    $dir = "imagenes/";
    if(!is_dir($dir)){
        mkdir($dir, 0777, true); // Crear carpeta si no existe
    }

    // Validar campos obligatorios
    $campos = ['titulo','actores','director','guion','produccion','anio','nacionalidad1','nacionalidad2','duracion','restricciones','sinopsis'];
    $faltan = [];
    foreach($campos as $campo){
        if(empty($_POST[$campo])){
            $faltan[] = $campo;
        }
    }

    if(!empty($faltan)){
        echo "<p style='color:red;'>Faltan los siguientes campos: ".implode(", ", $faltan)."</p>";
        exit;
    }

    // Procesar imagen
    $imagenSubida = "";
    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){
        $nombreTmp = $_FILES['imagen']['tmp_name'];
        $nombreArchivo = basename($_FILES['imagen']['name']);
        $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','gif'];

        if(!in_array($ext, $permitidas)){
            echo "<p style='color:red;'>El tipo de imagen no es válido. Solo JPG, PNG, GIF.</p>";
            exit;
        }

        $destino = $dir . $nombreArchivo;
        if(move_uploaded_file($nombreTmp, $destino)){
            $imagenSubida = $destino;
        } else {
            echo "<p style='color:red;'>Error al subir la imagen.</p>";
            exit;
        }
    }

    // Mostrar datos
    echo "<div style='background:#e9ecef;padding:15px;border-radius:5px;'>";
    echo "<h4 style='color:blue;'>Datos ingresados:</h4>";
    echo "<p style='color:green;'>Título: ".$_POST['titulo']."</p>";
    echo "<p style='color:green;'>Actores: ".$_POST['actores']."</p>";
    echo "<p style='color:green;'>Director: ".$_POST['director']."</p>";
    echo "<p style='color:green;'>Guion: ".$_POST['guion']."</p>";
    echo "<p style='color:green;'>Producción: ".$_POST['produccion']."</p>";
    echo "<p style='color:green;'>Año: ".$_POST['anio']."</p>";
    echo "<p style='color:green;'>Nacionalidad: ".$_POST['nacionalidad1']."</p>";
    echo "<p style='color:green;'>Nacionalidad: ".$_POST['nacionalidad2']."</p>";
    echo "<p style='color:green;'>Duración: ".$_POST['duracion']." minutos</p>";
    echo "<p style='color:green;'>Restricciones: ".$_POST['restricciones']."</p>";
    echo "<p style='color:green;'>Sinopsis: ".$_POST['sinopsis']."</p>";
    if($imagenSubida){
        echo "<p style='color:green;'>Imagen:<br><img src='$imagenSubida' style='max-width:300px;'></p>";
    }
    echo "</div>";

} else {
    echo "Acceso inválido.";
}
?>