<?php
declare(strict_types=1);

ini_set('display_errors', '0');

function requiredEnv(string $name): string
{
    $value = getenv($name);
    if ($value === false || $value === '') {
        throw new RuntimeException('Variable d’environnement manquante : ' . $name);
    }
    return $value;
}

function escapeHtml(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(requiredEnv('DB_HOST'), requiredEnv('DB_USER'), requiredEnv('DB_PASSWORD'), requiredEnv('DB_NAME'));
    $conn->set_charset('utf8mb4');
    $result = $conn->query('SELECT client_id, client_fname, client_lname, client_email FROM clients');
    $clients = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
} catch (Throwable $error) {
    error_log('Impossible de charger les clients (' . get_class($error) . ').');
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Service temporairement indisponible.');
}
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Liste des clients</title></head>
<body>
  <h1>Liste des clients</h1>
  <?php if (!$clients): ?>
    <p>Aucun résultat.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>ID client</th><th>Nom</th><th>Courriel</th></tr></thead>
      <tbody>
        <?php foreach ($clients as $row): ?>
          <tr>
            <td><?= escapeHtml($row['client_id']) ?></td>
            <td><?= escapeHtml($row['client_fname']) ?> <?= escapeHtml($row['client_lname']) ?></td>
            <td><?= escapeHtml($row['client_email']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
