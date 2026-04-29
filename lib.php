<?php
defined('MOODLE_INTERNAL') || die();

function local_acceso_restringido_before_http_headers() {
    global $USER, $PAGE, $DB;

    // Obtén la IP del usuario.
    $userip = $_SERVER['REMOTE_ADDR'];

    // Define el rango o lista de IPs permitidas para la red interna.
    $internal_ips = ['192.168.0.0/24']; // Sustituye con el rango específico de la red.

    // Cursos restringidos para accesos externos.
    $restricted_courses = [2, 3]; // Coloca los IDs de los cursos que deseas restringir fuera de la red interna.

    // Verifica si la IP del usuario está dentro del rango interno.
    $is_internal = false;
    foreach ($internal_ips as $range) {
        if (ip_in_range($userip, $range)) {
            $is_internal = true;
            break;
        }
    }

    // Verificar si el usuario está intentando acceder a un curso restringido.
    if (!$is_internal && isset($PAGE->cm->course)) {
        $current_course_id = $PAGE->cm->course;

        // Si el curso actual está en la lista de cursos restringidos y el usuario está fuera de la red, restringe el acceso.
        if (in_array($current_course_id, $restricted_courses)) {
            print_error('restrictedcourse', 'local_acceso_restringido', '', 'No tienes permiso para acceder a este curso desde tu red actual.');
        }
    }
}

// Función auxiliar para verificar rangos de IPs.
function ip_in_range($ip, $range) {
    list($subnet, $mask) = explode('/', $range);
    return (ip2long($ip) & ~((1 << (32 - $mask)) - 1)) === ip2long($subnet);
}
