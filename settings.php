<?php
defined('MOODLE_INTERNAL') || die();

// Helper function to get list of courses in a format suitable for admin_setting_configmultiselect.
if (!function_exists('get_courses_array')) {
    function get_courses_array() {
        global $DB;
        $courses = $DB->get_records_menu('course', null, 'fullname', 'id, fullname');
        return $courses;
    }
}

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_acceso_restringido', get_string('pluginname', 'local_acceso_restringido'));

    // Campo para IPs permitidas.
    $settings->add(new admin_setting_configtextarea(
        'local_acceso_restringido/allowedips',
        get_string('allowedips', 'local_acceso_restringido'),
        get_string('allowedips_desc', 'local_acceso_restringido'),
        '192.168.0.0/24'
    ));

    // Campo para seleccionar cursos visibles con IP pública.
    $settings->add(new admin_setting_configmultiselect(
        'local_acceso_restringido/publiccourses',
        get_string('publiccourses', 'local_acceso_restringido'),
        get_string('publiccourses_desc', 'local_acceso_restringido'),
        [],
        get_courses_array() // Función para obtener lista de cursos.
    ));

    // Campo para seleccionar cursos visibles con IP privada.
    $settings->add(new admin_setting_configmultiselect(
        'local_acceso_restringido/privatecourses',
        get_string('privatecourses', 'local_acceso_restringido'),
        get_string('privatecourses_desc', 'local_acceso_restringido'),
        [],
        get_courses_array() // Función para obtener lista de cursos.
    ));

    $ADMIN->add('localplugins', $settings);
}
