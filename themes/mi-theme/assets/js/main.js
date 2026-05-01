document.addEventListener('DOMContentLoaded', function () {

  const form = document.getElementById('contactForm');

  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    // Validación básica
    const name = formData.get('name');
    const lastname = formData.get('lastname');

    if (!name || !lastname) {
      alert('Por favor completa los campos obligatorios');
      return;
    }

    fetch(mi_ajax.url + '?action=save_form', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Formulario enviado correctamente 🚀');
        form.reset();
      } else {
        alert('Error al guardar');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error en la conexión');
    });

  });

});