<?php
require '../config/db.php';

function clean($v)
{
  return htmlspecialchars(trim($v));
}

$business_id = $_POST['business_id'];
$name   = clean($_POST['name']);
$email  = clean($_POST['email']);
$phone  = clean($_POST['phone']);
$rating = $_POST['rating'];

$check = $conn->prepare("
  SELECT id FROM ratings 
  WHERE business_id=? AND (email=? OR phone=?)
");
$check->bind_param("iss", $business_id, $email, $phone);
$check->execute();
$res = $check->get_result();

if ($res->num_rows) {

  $stmt = $conn->prepare("
    UPDATE ratings SET name=?, rating=?
    WHERE business_id=? AND (email=? OR phone=?)
  ");
  $stmt->bind_param("siiss", $name, $rating, $business_id, $email, $phone);
} else {

  $stmt = $conn->prepare("
    INSERT INTO ratings (business_id,name,email,phone,rating)
    VALUES (?,?,?,?,?)
  ");
  $stmt->bind_param("isssi", $business_id, $name, $email, $phone, $rating);
}

$stmt->execute();
exit;
