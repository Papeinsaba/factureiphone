<?php
require_once 'php/config.php';
$hash = password_hash('Admin2026', PASSWORD_DEFAULT);
$pdo = getDB();
$stmt = $pdo->prepare("UPDATE utilisateurs SET password = ? WHERE id = 1");
$stmt->execute([$hash]);
echo "OK ! Nouveau hash : " . $hash;
?>
```

Sauvegardez puis ouvrez :
```
http://localhost/iphone-boutique/reset.php