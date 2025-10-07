<?php

$estudiantes = [
    [
        "nombre" => "Ana Lopez",
        "notas" => [15, 12, 18, 16]
    ],
    [
        "nombre" => "Luis Martinez",
        "notas" => [8, 10, 9, 7]
    ],
    [
        "nombre" => "Carlos Sanchez",
        "notas" => [20, 19, 20, 18]
    ],
    [
        "nombre" => "Marta Gomez",
        "notas" => [5, 7, 6, 8]
    ],
    [
        "nombre" => "Pedro Castillo",
        "notas" => []
    ]
];

foreach ($estudiantes as $estudiante) {
    $nombre_estudiante = $estudiante["nombre"];
    $notas_estudiante = $estudiante["notas"];
    
    $suma_total = 0;
    $cantidad_notas = count($notas_estudiante);
    $promedio_final = 0;

    if ($cantidad_notas > 0) {
        foreach ($notas_estudiante as $nota) {
            $suma_total = $suma_total + $nota;
        }
        $promedio_final = $suma_total / $cantidad_notas;
    }

    if ($promedio_final >= 10) {
        $estado_final = "Aprobado";
    } else {
        $estado_final = "Reprobado";
    }

    echo "Estudiante: " . $nombre_estudiante . " | Promedio: " . $promedio_final . " | Estado: " . $estado_final . "\n";
}

?>