<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego de Condicionales Mixtos</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            line-height: 1.6; 
            max-width: 850px; 
            margin: auto; 
            padding: 40px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff; 
        }
        h1 { text-align: center; color: #fff; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        h3 { color: #ffeb3b; border-bottom: 2px solid #ffeb3b; padding-bottom: 10px; }
        
        .question { 
            margin-bottom: 25px; 
            background: rgba(255, 255, 255, 0.15); 
            backdrop-filter: blur(10px);
            padding: 25px; 
            border-radius: 20px; 
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        
        input[type="text"] {
            padding: 12px;
            border: none;
            border-radius: 10px;
            margin: 5px;
            width: 220px;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            font-weight: bold;
        }

        /* Estilo específico para el campo del nombre */
        .input-nombre {
            width: 100% !important;
            box-sizing: border-box;
            font-size: 16px;
            padding: 15px !important;
        }
        
        button { 
            display: block; width: 100%; background: #ff7e5f; 
            color: white; padding: 18px; border: none; 
            border-radius: 15px; font-size: 20px; font-weight: bold;
            cursor: pointer; transition: 0.3s;
        }
        button:hover { background: #feb47b; transform: translateY(-3px); }
    </style>
</head>
<body>
    <h1>¡Practica tus Condicionales Mixtos!</h1>
    
    <form action="" method="POST">
        <div class="question" style="background: rgba(255, 255, 255, 0.25);">
            <p style="font-size: 18px; font-weight: bold; margin-top: 0; color: #ffeb3b;">Antes de empezar, ingresa tus datos:</p>
            <input type="text" name="nombre_alumno" class="input-nombre" placeholder="Nombre y Apellido del alumno" required>
        </div>

        <h3>Tipo 1: Condición en Pasado -> Resultado en Presente</h3>
        <?php
        $preguntas_t1 = [
            1 => ["If I (study) _________ harder, I (have) _________ a better job now.", "q1_a", "q1_b"],
            2 => ["If they (book) _________ the tickets, they (be) _________ at the concert now.", "q2_a", "q2_b"],
            3 => ["If she (not / eat) _________ that pizza, she (not / feel) _________ sick now.", "q3_a", "q3_b"],
            4 => ["If we (take) _________ the map, we (not / be) _________ lost right now.", "q4_a", "q4_b"]
        ];
        foreach($preguntas_t1 as $i => $q) {
            echo "<div class='question'><p>$q[0]</p><input type='text' name='$q[1]' placeholder=''><input type='text' name='$q[2]' placeholder=''></div>";
        }
        ?>

        <h3>Tipo 2: Condición en Presente -> Resultado en Pasado</h3>
        <?php
        $preguntas_t2 = [
            5 => ["If he (be) _________ more careful, he (not / lose) _________ his keys yesterday.", "q5_a", "q5_b"],
            6 => ["If I (speak) _________ French, I (translate) _________ the letter last week.", "q6_a", "q6_b"],
            7 => ["If you (have) _________ better English skills, you (get) _________ that promotion last month.", "q7_a", "q7_b"],
            8 => ["If she (not / be) _________ so shy, she (accept) _________ the invitation yesterday.", "q8_a", "q8_b"]
        ];
        foreach($preguntas_t2 as $i => $q) {
            echo "<div class='question'><p>$q[0]</p><input type='text' name='$q[1]' placeholder=''><input type='text' name='$q[2]' placeholder=''></div>";
        }
        ?>
        <button type="submit" name="enviar">¡Enviar mis respuestas!</button>
    </form>

    <?php
    if (isset($_POST['enviar'])) {
        $respuestas_correctas = [
            'q1_a'=>'had studied', 'q1_b'=>'would have',
            'q2_a'=>'had booked', 'q2_b'=>'would be',
            'q3_a'=>'had not eaten', 'q3_b'=>'would not feel',
            'q4_a'=>'had taken', 'q4_b'=>'would not be',
            'q5_a'=>'were', 'q5_b'=>'would not have lost',
            'q6_a'=>'spoke', 'q6_b'=>'would have translated',
            'q7_a'=>'had', 'q7_b'=>'would have gotten',
            'q8_a'=>'were not', 'q8_b'=>'would have accepted'
        ];
        
        $puntos = 0;
        $nombre = isset($_POST['nombre_alumno']) ? trim($_POST['nombre_alumno']) : 'Anónimo';
        
        echo "<h1>Resultados</h1><div class='question'>";
        
        foreach ($respuestas_correctas as $key => $valor) {
            if (isset($_POST[$key])) {
                $usr = strtolower(trim($_POST[$key]));
                
                if ($usr === $valor) {
                    echo "<p style='color:#F1C40F; font-weight:bold;'>✔ Correcto</p>";
                    $puntos++;
                } else {
                    echo "<p style='color:#ECF0F1; font-weight:bold;'>✘ Incorrecto</p>";
                }
            }
        }
        
        echo "<h2>Alumno/a: " . htmlspecialchars($nombre) . "</h2>";
        echo "<h2>Puntaje final: $puntos / 16</h2>";
        echo "<a href='' style='color:#ff7e5f; font-weight:bold; text-decoration:none;'>¡Volver a intentar!</a>";
        echo "</div>";

        // ==========================================
        // CÓDIGO DEL SERVIDOR PARA EL ARCHIVO EXCEL
        // ==========================================
        
        $archivo_excel = "resultados_alumnos.csv";
        $fecha_hora = date("Y-m-d H:i:s");
        
        // Verificamos si el archivo ya existe para saber si ponemos los encabezados
        $existe_archivo = file_exists($archivo_excel);
        
        // Abrimos el archivo en modo "append" (añadir al final)
        $fp = fopen($archivo_excel, "a");
        
        if ($fp) {
            // Si el archivo es nuevo, insertamos el BOM UTF-8 y la cabecera de la tabla
            if (!$existe_archivo) {
                // BOM UTF-8 para que Excel detecte los caracteres bien (acentos, Ñ, etc.)
                fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF));
                // Cabecera separada por punto y coma (;) que Excel lee nativamente
                fputs($fp, "Fecha y Hora;Nombre del Alumno;Puntaje Final;Total Preguntas\n");
            }
            
            // Creamos la línea con los datos del alumno actual
            $prom=($puntos*10)/16;
            $linea = "$fecha_hora;$nombre;$puntos;$prom\n";
            
            // Escribimos la línea en el archivo
            fputs($fp, $linea);
            
            // Cerramos el archivo
            fclose($fp);
        }
        
        echo "<script>window.scrollTo(0, document.body.scrollHeight);</script>";
    }
    ?>
</body>
</html>