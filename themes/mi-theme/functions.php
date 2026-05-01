<?php

/* ================================
   CARGA DE CSS Y JS
================================ */
function mi_theme_scripts() {

  // CSS del theme
  wp_enqueue_style(
    'main-style',
    get_template_directory_uri() . '/assets/css/main.css',
    array(),
    '1.0'
  );

  // JS del formulario
  wp_enqueue_script(
    'main-js',
    get_template_directory_uri() . '/assets/js/main.js',
    array(),
    '1.0',
    true
  );

  // URL AJAX para el frontend
  wp_localize_script('main-js', 'mi_ajax', array(
    'url' => admin_url('admin-ajax.php')
  ));
}
add_action('wp_enqueue_scripts', 'mi_theme_scripts');


/* ======================================================
   TODO ESTO YA LO MANEJA EL PLUGIN "LEADS MANAGER"
   SE DEJA COMENTADO SOLO COMO RESPALDO
====================================================== */

/*
================================
CREAR TABLA
================================
Esto ya lo hace el plugin en el activation hook.
No debería estar en el theme, pero se deja por si toca levantar rápido
sin el plugin.

function create_leads_table() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';
  $charset_collate = $wpdb->get_charset_collate();

  $sql = "CREATE TABLE IF NOT EXISTS $table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    lastname VARCHAR(100),
    title VARCHAR(100),
    company VARCHAR(100),
    message TEXT,
    status VARCHAR(20) DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) $charset_collate;";

  require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
  dbDelta($sql);
}
add_action('init', 'create_leads_table');


================================
GUARDAR LEAD (AJAX)
================================
Esto ya lo hace el plugin:
- Recibe datos del form
- Guarda en DB

Se comenta para no duplicar registros ni chocar con el plugin.

add_action('wp_ajax_save_form', 'save_form');
add_action('wp_ajax_nopriv_save_form', 'save_form');

function save_form() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';

  $wpdb->insert($table, array(
    'name' => sanitize_text_field($_POST['name']),
    'lastname' => sanitize_text_field($_POST['lastname']),
    'title' => sanitize_text_field($_POST['title']),
    'company' => sanitize_text_field($_POST['company']),
    'message' => sanitize_textarea_field($_POST['message']),
    'status' => 'pendiente'
  ));

  wp_send_json_success();
}


================================
MENU ADMIN + VISTA + LISTADO
================================
Esto ya lo hace el plugin:
- Crear menú en admin
- Listar leads
- Mostrar tabla
- Formulario de edición

Se deja por si toca habilitar algo rápido sin plugin.

add_action('admin_menu', function() {
  add_menu_page(
    'Leads',
    'Leads',
    'manage_options',
    'leads',
    'render_leads_page',
    'dashicons-email',
    6
  );
});

function render_leads_page() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';

  // Edición
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $lead = $wpdb->get_row("SELECT * FROM $table WHERE id = $id");

    echo "<div class='wrap'><h1>Editar Lead</h1>";
    echo "<form method='POST'>
      <input type='hidden' name='edit_id' value='{$lead->id}'>";
      wp_nonce_field('edit_lead_' . $lead->id);

    echo "
      <table class='form-table'>
        <tr><th>Nombre</th><td><input type='text' name='name' value='{$lead->name}'></td></tr>
        <tr><th>Apellido</th><td><input type='text' name='lastname' value='{$lead->lastname}'></td></tr>
        <tr><th>Título</th><td><input type='text' name='title' value='{$lead->title}'></td></tr>
        <tr><th>Empresa</th><td><input type='text' name='company' value='{$lead->company}'></td></tr>
        <tr><th>Mensaje</th><td><textarea name='message'>{$lead->message}</textarea></td></tr>
      </table>

      <p><button class='button button-primary'>Guardar</button></p>
    </form>";
    echo "</div>";
    return;
  }

  // Listado
  $leads = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC");

  echo "<div class='wrap'><h1>Leads</h1>";

  echo "<table class='widefat striped'>";
  echo "<thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Empresa</th>
      <th>Estado</th>
      <th>Acciones</th>
    </tr>
  </thead><tbody>";

  foreach ($leads as $lead) {
    echo "<tr>
      <td>{$lead->id}</td>
      <td>{$lead->name} {$lead->lastname}</td>
      <td>{$lead->company}</td>
      <td>{$lead->status}</td>
      <td>
        <a href='?page=leads&edit={$lead->id}'>Editar</a> |
        <a href='?page=leads&delete={$lead->id}'>Eliminar</a>
      </td>
    </tr>";
  }

  echo "</tbody></table></div>";
}


================================
ELIMINAR / EDITAR / CAMBIAR ESTADO
================================
Esto ya lo controla el plugin completamente:
- Eliminar (con nonce)
- Cambiar estado (POST + nonce)
- Editar lead (POST + nonce + redirect)

Se comenta para evitar conflictos.

add_action('admin_init', function() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';

  // Eliminar
  if (isset($_GET['delete'])) {
    $wpdb->delete($table, ['id' => intval($_GET['delete'])]);
  }

  // Cambiar estado
  if (isset($_POST['status']) && isset($_POST['lead_id'])) {
    $wpdb->update(
      $table,
      ['status' => sanitize_text_field($_POST['status'])],
      ['id' => intval($_POST['lead_id'])]
    );
  }

  // Editar
  if (isset($_POST['edit_id'])) {
    $wpdb->update($table, [
      'name' => sanitize_text_field($_POST['name']),
      'lastname' => sanitize_text_field($_POST['lastname']),
      'title' => sanitize_text_field($_POST['title']),
      'company' => sanitize_text_field($_POST['company']),
      'message' => sanitize_textarea_field($_POST['message']),
    ], ['id' => intval($_POST['edit_id'])]);
  }
});
*/