<?php
include 'conexion.php';
include 'header.php';

$query = $pdo->query("SELECT * FROM autores ORDER BY apellido");
$autores = $query->fetchAll(PDO::FETCH_ASSOC);
$total = count($autores);
?>

<h2> Listado de Autores <span class="badge bg-secondary"><?= $total ?> autores</span></h2>
<hr>
<table class="table table-striped table-hover">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Apellido</th>
      <th>Teléfono</th>
      <th>Ciudad</th>
      <th>País</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($autores as $autor): ?>
    <tr>
      <td><?= htmlspecialchars($autor['id_autor']) ?></td>
      <td><?= htmlspecialchars($autor['nombre']) ?></td>
      <td><?= htmlspecialchars($autor['apellido']) ?></td>
      <td><?= htmlspecialchars($autor['telefono']) ?></td>
      <td><?= htmlspecialchars($autor['ciudad']) ?></td>
      <td><?= htmlspecialchars($autor['pais']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php include 'footer.php'; ?>