<?php include 'header.php'; ?>

<?php if (isset($_GET['exito'])): ?>
  <div class="alert alert-success"> ¡Mensaje enviado correctamente!</div>
<?php endif; ?>

<h2>📬 Formulario de Contacto</h2>
<hr>
<div class="row justify-content-center">
  <div class="col-md-7">
    <form action="guardar_contacto.php" method="POST" id="formContacto">
      <div class="mb-3">
        <label class="form-label">Nombre completo</label>
        <input type="text" name="nombre" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="correo" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Asunto</label>
        <input type="text" name="asunto" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Comentario</label>
        <textarea name="comentario" class="form-control" rows="5" required></textarea>
      </div>
      <button type="submit" class="btn btn-dark w-100">Enviar Mensaje</button>
    </form>
  </div>
</div>

<script>
document.getElementById('formContacto').addEventListener('submit', function(e) {
  const nombre = document.querySelector('[name="nombre"]').value.trim();
  const correo = document.querySelector('[name="correo"]').value.trim();
  if (nombre === '' || correo === '') {
    e.preventDefault();
    alert('Por favor completa todos los campos obligatorios.');
  }
});
</script>

<?php include 'footer.php'; ?>