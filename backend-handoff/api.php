<?php
// Give Back Festival App — simple JSON API for Eleven2 PHP/MySQL hosting.
// Place at e.g. /public_html/api/index.php and set $config below.
// Endpoints (GET unless noted):
//   ?resource=contacts
//   ?resource=schedule
//   ?resource=vendors
//   ?resource=map_zones
//   ?resource=settings
//   POST ?resource=vendors&action=checkin&id=5&checked_in=1
//   POST ?resource=settings&action=set&key=alert_banner&value=...

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // tighten to your domain in production
header('Access-Control-Allow-Methods: GET, POST');

$config = [
  'host' => 'localhost',
  'db'   => 'yourcpaneluser_givebackfest',
  'user' => 'yourcpaneluser_dbuser',
  'pass' => 'CHANGE_ME',
];

$mysqli = new mysqli($config['host'], $config['user'], $config['pass'], $config['db']);
if ($mysqli->connect_error) {
  http_response_code(500);
  echo json_encode(['error' => 'DB connection failed']);
  exit;
}

$resource = $_GET['resource'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

function out($mysqli, $sql) {
  $res = $mysqli->query($sql);
  $rows = [];
  while ($row = $res->fetch_assoc()) $rows[] = $row;
  echo json_encode($rows);
}

if ($method === 'GET') {
  switch ($resource) {
    case 'contacts':
      out($mysqli, 'SELECT * FROM contacts ORDER BY sort_order');
      break;
    case 'schedule':
      out($mysqli, 'SELECT * FROM schedule_items ORDER BY day, sort_order');
      break;
    case 'vendors':
      out($mysqli, 'SELECT * FROM vendors ORDER BY category, booth');
      break;
    case 'map_zones':
      out($mysqli, 'SELECT * FROM map_zones');
      break;
    case 'settings':
      out($mysqli, 'SELECT * FROM app_settings');
      break;
    default:
      http_response_code(404);
      echo json_encode(['error' => 'Unknown resource']);
  }
} elseif ($method === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($resource === 'vendors' && $action === 'checkin') {
    $id = (int)($_POST['id'] ?? 0);
    $checked = $_POST['checked_in'] === '1' ? 1 : 0;
    $stmt = $mysqli->prepare('UPDATE vendors SET checked_in=?, checked_in_at=IF(?=1, NOW(), NULL) WHERE id=?');
    $stmt->bind_param('iii', $checked, $checked, $id);
    $stmt->execute();
    echo json_encode(['ok' => true]);
  } elseif ($resource === 'settings' && $action === 'set') {
    $key = $mysqli->real_escape_string($_POST['key'] ?? '');
    $value = $mysqli->real_escape_string($_POST['value'] ?? '');
    $mysqli->query("INSERT INTO app_settings (setting_key, setting_value) VALUES ('$key','$value')
                    ON DUPLICATE KEY UPDATE setting_value='$value'");
    echo json_encode(['ok' => true]);
  } else {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown action']);
  }
}

$mysqli->close();
