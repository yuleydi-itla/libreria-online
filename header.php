<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Librería Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
  <style>
    body { background-color: #f5f0eb; font-family: 'Lato', sans-serif; color: #2c2c2c; }
    h1, h2, h3, h5 { font-family: 'Playfair Display', serif; }
    .navbar { background-color: #1a1a2e !important; border-bottom: 2px solid #c9a84c; padding: 15px 0; }
    .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: #c9a84c !important; letter-spacing: 1px; }
    .nav-link { color: #e0d6c8 !important; letter-spacing: 1px; font-size: 0.9rem; text-transform: uppercase; margin: 0 5px; transition: color 0.3s; }
    .nav-link:hover { color: #c9a84c !important; }
    footer { background-color: #1a1a2e; color: #e0d6c8; padding: 25px 0; margin-top: 60px; border-top: 2px solid #c9a84c; font-size: 0.9rem; letter-spacing: 1px; }
    .card { border: none; background-color: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: transform 0.3s, box-shadow 0.3s; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    hr { border-color: #c9a84c; opacity: 0.4; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">📚 Librería Online</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="libros.php">Libros</a></li>
        <li class="nav-item"><a class="nav-link" href="autores.php">Autores</a></li>
        <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">