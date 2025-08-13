<?php
declare(strict_types=1);


$userName = htmlspecialchars($_GET['user_name'] ?? '');
$color = isset($_GET['color']) ? $_GET['color'] : 'black';
$userArray = array_map('trim', explode(',', $userName));
$userCount = count($userArray);
 /* use GET :Access URL parameters
 http://localhost/backend/result.php?user_name=Lina&color=blue
  */
sort($userArray);

function greetUser(array $nameArray){
    echo "<ul>";
    foreach ($nameArray as $userName) {
        if (empty($userName)) {
            echo "<li>Hello, Guest!</li>";
        } else {
            echo "<li>Hello, " . htmlspecialchars($userName) . "!"."</li>";
        }
    }
    echo "</ul>";
}

$userAgent = $_SERVER['HTTP_USER_AGENT'];

// JSON output
if (isset($_GET['json']) && $_GET['json'] == '1') {
    header("Content-Type: application/json");
    echo json_encode([
        'greeting' => "Hello, " . $userName . "!",
        'server_time' => date('Y-m-d H:i:s'),
        'user_count' => $userCount,
        'user' => $userArray,
        'browser_info' => $userAgent
    ]);
    exit;
}
 
// Output HTML
greetUser($userArray);
echo "<p>Current server time: " . date('Y-m-d H:i:s') . "</p>";
echo '<p>The favorite color is: <span style="color:' . htmlspecialchars($color) . ';">' . htmlspecialchars($color) . '</span></p>';
echo "<p>Number of users entered: " . $userCount . "</p>";
echo "<p>Your browser info: " . htmlspecialchars($userAgent) . "</p>";
?>
