<?php
function renderDirectoryCards($directory)
{
    $entries = scandir($directory);
    if ($entries === false) {
        http_response_code(500);
        echo '<div class="col"><p class="alert alert-danger" role="alert">Impossible de lire ce répertoire.</p></div>';
        return;
    }

    $typeLabels = array(
        'html' => 'HTML',
        'php' => 'PHP',
        'js' => 'JavaScript',
        'css' => 'CSS',
        'py' => 'Python',
        'md' => 'Markdown',
        'txt' => 'TXT',
    );
    $count = 0;

    foreach ($entries as $name) {
        if ($name === '.' || $name === '..' || $name === 'index.php'
            || $name === 'directory-cards.php' || substr($name, 0, 1) === '.') {
            continue;
        }

        $path = $directory . DIRECTORY_SEPARATOR . $name;
        $isDirectory = is_dir($path);
        $displayName = $isDirectory ? $name . '/' : $name;
        $encodedName = rawurlencode($name);

        if ($isDirectory) {
            $href = $encodedName . (is_file($path . DIRECTORY_SEPARATOR . 'index.php') ? '/index.php' : '/');
            $type = 'Dossier';
        } else {
            $href = $encodedName;
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $type = isset($typeLabels[$extension])
                ? 'Fichier ' . $typeLabels[$extension]
                : ($extension !== '' ? 'Fichier ' . strtoupper($extension) : 'Fichier');
        }

        echo '<div class="col">'
            . '<a class="card h-100 text-decoration-none" href="'
            . htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">'
            . '<div class="card-header">'
            . htmlspecialchars($type, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>'
            . '<div class="card-body"><h2 class="h5 card-title mb-0">'
            . ($isDirectory ? '<i class="bi bi-folder-fill me-2" aria-hidden="true"></i>' : '')
            . htmlspecialchars($displayName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '</h2></div></a></div>';

        $count++;
    }

    if ($count === 0) {
        echo '<div class="col"><p class="alert alert-light border" role="status">Aucun élément dans ce dossier pour le moment.</p></div>';
    }
}
