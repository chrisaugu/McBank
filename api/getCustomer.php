<?php

require "../include/db.php";

$results = $_DB->select(
  "SELECT * FROM `users` WHERE `name` LIKE ?",
  ["%{$_POST["search"]}%"]
);

echo json_encode(count($results)==0 ? null : $results);

?>