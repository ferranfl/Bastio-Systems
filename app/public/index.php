<?php
// Página provisional (T1.9). Se sustituirá por el login en la T1.10.
declare(strict_types=1);
$hora = date('d/m/Y H:i:s');
?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BastióSystems</title>
  <style>
    :root { --piedra: #3A3632; --terracota: #C4553A; --crema: #F6EFE6; }
    body {
      margin: 0; min-height: 100vh; display: grid; place-items: center;
      background: var(--crema); color: var(--piedra);
      font-family: "Poppins", "Helvetica Neue", Arial, sans-serif;
    }
    main { text-align: center; padding: 2rem; }
    img { width: min(420px, 80vw); height: auto; }
    p { margin: 1.5rem 0 0; font-size: 1.1rem; }
    small { display: block; margin-top: .5rem; color: var(--terracota); }
  </style>
</head>
<body>
  <main>
    <img src="/img/logo.svg" alt="BastióSystems">
    <p>La teva infraestructura, a prova de caigudes.</p>
    <small>Nginx i PHP en funcionament · <?= htmlspecialchars($hora) ?></small>
  </main>
</body>
</html>
