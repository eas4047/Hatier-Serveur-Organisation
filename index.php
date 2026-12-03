<?php
require_once __DIR__ . '/directory-cards.php';
?>
<!doctype html>
<html lang="fr" data-bs-theme="light">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Répertoire des projets de Hatier</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ"
      crossorigin="anonymous">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet">
  </head>
  <body class="bg-light">
    <main class="container py-5">
      <header class="mb-4">
        <h1 class="display-5">Répertoire des projets de Hatier</h1>
        <p class="lead text-body-secondary mb-0">
          Parcourez les dossiers disponibles sur le serveur.
        </p>
      </header>

      <section aria-label="Contenu du répertoire">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
          <?php renderDirectoryCards(__DIR__); ?>
        </div>
      </section>
    </main>
  </body>
</html>
