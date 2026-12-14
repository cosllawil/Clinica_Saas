<?php
require 'app/Core/Database.php';
$db = Database::connection();
$roles = [
    ['codigo' => 'SUPERADMIN', 'nombre' => 'Super Administrador', 'descripcion' => 'Acceso total al sistema SaaS', 'es_sistema' => 1, 'estado' => 1],
    ['codigo' => 'ADMIN_CLINICA', 'nombre' => 'Administrador de Clínica', 'descripcion' => 'Gestión completa de su clínica', 'es_sistema' => 1, 'estado' => 1],
    ['codigo' => 'MEDICO', 'nombre' => 'Médico / Especialista', 'descripcion' => 'Atención médica y agenda', 'es_sistema' => 1, 'estado' => 1],
    ['codigo' => 'ENFERMERA', 'nombre' => 'Enfermera(o)', 'descripcion' => 'Apoyo clínico y triaje', 'es_sistema' => 1, 'estado' => 1],
    ['codigo' => 'RECEPCIONISTA', 'nombre' => 'Recepcionista', 'descripcion' => 'Admisión y citas', 'es_sistema' => 1, 'estado' => 1],
    ['codigo' => 'PACIENTE', 'nombre' => 'Paciente', 'descripcion' => 'Acceso a portal de paciente', 'es_sistema' => 1, 'estado' => 1]
];

foreach ($roles as $r) {
    $st = $db->prepare('SELECT COUNT(*) FROM roles WHERE codigo = :c');
    $st->execute([':c' => $r['codigo']]);
    if ($st->fetchColumn() == 0) {
        $st = $db->prepare('INSERT INTO roles (codigo, nombre, descripcion, es_sistema, estado) VALUES (:c, :n, :d, :es, :e)');
        $st->execute([':c' => $r['codigo'], ':n' => $r['nombre'], ':d' => $r['descripcion'], ':es' => $r['es_sistema'], ':e' => $r['estado']]);
    }
}
echo 'Roles insertados exitosamente.';
