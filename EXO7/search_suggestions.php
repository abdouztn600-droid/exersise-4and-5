<?php
header("Content-Type: application/json; charset=utf-8");

$q = isset($_GET["q"]) ? strtolower(trim($_GET["q"])) : "";

$names = [
  "Smith John",
  "Smith Anna",
  "Smithson Paul",
  "Brown Paul",
  "Taylor Emma"
];

$results = [];
foreach ($names as $name) {
  if ($q !== "" && strpos(strtolower($name), $q) !== false) {
    $results[] = $name;
  }
}

echo json_encode($results);