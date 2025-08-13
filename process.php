<?php
declare(strict_types=1);

//Security and Privacy
$userName = $_POST['user_name'] ?? '';
$color = $_POST['color'] ?? '';

//  send info to result.php by url
header('Location: result.php?user_name=' . urlencode($userName) . '&color=' . urlencode($color), true, 303);
exit;
?>