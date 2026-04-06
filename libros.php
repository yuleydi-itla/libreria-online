<?php
include 'conexion.php';
include 'header.php';

$query = $pdo->query("SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas, 
                             t.fecha_pub, a.nombre, a.apellido
                      FROM titulos t
                      LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
                      LEFT JOIN autores a ON ta.id_autor = a.id_autor
                      ORDER BY t.titulo");
$libros = $query->fetchAll(PDO::FETCH_ASSOC);
$total = count($libros);
?>

<h2> Listado de Libros <span class="badge bg-secondary"><?= $total ?> libros</span></h2>
<hr>
<div class="row">
<?php foreach ($libros as $libro): ?>
  <div class="col-md-4 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($libro['titulo']) ?></h5>
        <p class="card-text">
          <strong>Tipo:</strong> <?= htmlspecialchars($libro['tipo']) ?><br>
          <strong>Autor:</strong> <?= htmlspecialchars($libro['nombre'] . ' ' . $libro['apellido']) ?><br>
          <strong>Precio:</strong> $<?= number_format($libro['precio'], 2) ?><br>
          <strong>Ventas:</strong> <?= $libro['total_ventas'] ?? 'N/D' ?><br>
          <strong>Publicado:</strong> <?= date('d/m/Y', strtotime($libro['fecha_pub'])) ?>
        </p>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>