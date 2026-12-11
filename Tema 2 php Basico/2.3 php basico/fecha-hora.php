<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha-Hora</title>
</head>
<body>
    <?php
        echo date_default_timezone_get();
        echo "<br>";

        date_default_timezone_set("Europe/Madrid");
        echo "La fecha y hora actual es ".date("d-m-Y H:i:s"); 
        echo "<br>";

        date_default_timezone_set("Atlantic/Canary");
        echo "La fecha y hora actual es ".date("d-m-Y H:i:s"); 

        // Tiempo Unix (desde el 1 de enero de 1970 a las 0:00 horas GMT)
        // GMT: Greenwich Mean Time (Hora del Meridiano de GReenwich)

        // mktime (hour, minute, second, moth, day, year)
        
    ?>
</body>
</html>