<?php
/*
Plugin Name: Leads Manager
Description: Gestión básica de leads desde formulario
Version: 1.0
Author: Daniel
*/

/* Crear tabla al activar */
register_activation_hook(__FILE__, 'lm_create_table');

function lm_create_table() {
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


/* Guardar formulario (AJAX) */
add_action('wp_ajax_save_form', 'lm_save_form');
add_action('wp_ajax_nopriv_save_form', 'lm_save_form');

function lm_save_form() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';

  $wpdb->insert($table, [
    'name'     => sanitize_text_field($_POST['name']),
    'lastname' => sanitize_text_field($_POST['lastname']),
    'title'    => sanitize_text_field($_POST['title']),
    'company'  => sanitize_text_field($_POST['company']),
    'message'  => sanitize_textarea_field($_POST['message']),
    'status'   => 'pendiente'
  ]);

  wp_send_json_success();
}


/* Menú admin */
add_action('admin_menu', function() {
  add_menu_page('Leads', 'Leads', 'manage_options', 'leads', 'lm_render_page', 'dashicons-email', 6);
});


/* Render principal */
function lm_render_page() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';

  // Si viene editar → mostrar formulario
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $lead = $wpdb->get_row("SELECT * FROM $table WHERE id = $id");

    echo "<div class='wrap'><h1>Editar Lead</h1>";

    echo "<form method='POST'>
      <input type='hidden' name='edit_id' value='{$lead->id}'>";
      wp_nonce_field('edit_lead_' . $lead->id);

    echo "
      <table class='form-table'>
        <tr><th>Nombre</th><td><input type='text' name='name' value='{$lead->name}' required></td></tr>
        <tr><th>Apellido</th><td><input type='text' name='lastname' value='{$lead->lastname}' required></td></tr>
        <tr><th>Título</th><td><input type='text' name='title' value='{$lead->title}'></td></tr>
        <tr><th>Empresa</th><td><input type='text' name='company' value='{$lead->company}'></td></tr>
        <tr><th>Mensaje</th><td><textarea name='message'>{$lead->message}</textarea></td></tr>
      </table>

      <p><button class='button button-primary'>Guardar cambios</button></p>
    </form>";

    echo "</div>";
    return;
  }

  // Listado
  $leads = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC");

  echo "<div class='wrap'><h1>Leads</h1>";

  if (isset($_GET['updated'])) {
    echo "<div class='notice notice-success is-dismissible'><p>Cambios guardados</p></div>";
  }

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

    $delete_url = wp_nonce_url("?page=leads&delete={$lead->id}&updated=1", 'delete_lead_' . $lead->id);

    echo "<tr>
      <td>{$lead->id}</td>
      <td>{$lead->name} {$lead->lastname}</td>
      <td>{$lead->company}</td>

      <td>
        <form method='POST'>
          <input type='hidden' name='lead_id' value='{$lead->id}'>";
          wp_nonce_field('update_status_' . $lead->id);

          echo "<select name='status' onchange='this.form.submit()'>
            <option value='pendiente' " . selected($lead->status, 'pendiente', false) . ">Pendiente</option>
            <option value='contactado' " . selected($lead->status, 'contactado', false) . ">Contactado</option>
            <option value='descartado' " . selected($lead->status, 'descartado', false) . ">Descartado</option>
          </select>
        </form>
      </td>

      <td>
        <a href='?page=leads&edit={$lead->id}'>Editar</a> |
        <a href='{$delete_url}' onclick='return confirm(\"¿Eliminar?\")'>Eliminar</a>
      </td>
    </tr>";
  }

  echo "</tbody></table></div>";
}


/* Acciones admin */
add_action('admin_init', function() {
  global $wpdb;

  $table = $wpdb->prefix . 'leads';

  // Eliminar
  if (isset($_GET['delete']) && isset($_GET['_wpnonce'])) {
    $id = intval($_GET['delete']);
    if (wp_verify_nonce($_GET['_wpnonce'], 'delete_lead_' . $id)) {
      $wpdb->delete($table, ['id' => $id]);
    }
  }

  // Cambiar estado
  if (isset($_POST['status']) && isset($_POST['lead_id'])) {
    $id = intval($_POST['lead_id']);
    $status = sanitize_text_field($_POST['status']);

    if (
      isset($_POST['_wpnonce']) &&
      wp_verify_nonce($_POST['_wpnonce'], 'update_status_' . $id)
    ) {
      $wpdb->update($table, ['status' => $status], ['id' => $id]);
    }
  }

  // Editar lead
  if (isset($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);

    if (
      isset($_POST['_wpnonce']) &&
      wp_verify_nonce($_POST['_wpnonce'], 'edit_lead_' . $id)
    ) {
      $wpdb->update($table, [
        'name'     => sanitize_text_field($_POST['name']),
        'lastname' => sanitize_text_field($_POST['lastname']),
        'title'    => sanitize_text_field($_POST['title']),
        'company'  => sanitize_text_field($_POST['company']),
        'message'  => sanitize_textarea_field($_POST['message']),
      ], ['id' => $id]);

      wp_redirect(admin_url('admin.php?page=leads&updated=1'));
      exit;
    }
  }
});