<?php
require '../config/db.php';

function clean($v)
{
  return htmlspecialchars(trim($v));
}

/* FETCH */
if (isset($_GET['action']) && $_GET['action'] === 'fetch') {

  $q = $conn->query("
    SELECT b.*, IFNULL(AVG(r.rating),0) avg_rating
    FROM businesses b
    LEFT JOIN ratings r ON b.id = r.business_id
    GROUP BY b.id
  ");

  while ($b = $q->fetch_assoc()) {
    echo "<tr>
      <td>{$b['id']}</td>
      <td>{$b['name']}</td>
      <td>{$b['address']}</td>
      <td>{$b['phone']}</td>
      <td>{$b['email']}</td>
      <td><div class='avg-rating' data-score='{$b['avg_rating']}'></div></td>
      <td>
        <button class='btn btn-info btn-sm rateBtn' data-id='{$b['id']}'>Rate</button>
        <button class='btn btn-warning btn-sm editBtn' data-json='" . json_encode($b) . "'>Edit</button>
        <button class='btn btn-danger btn-sm deleteBtn' data-id='{$b['id']}'>Delete</button>
      </td>
    </tr>";
  }
  exit;
}

/* CREATE / UPDATE */
if ($_POST['action'] === 'save') {

  $id      = $_POST['id'] ?? null;
  $name    = clean($_POST['name']);
  $address = clean($_POST['address']);
  $phone   = clean($_POST['phone']);
  $email   = clean($_POST['email']);

  if ($id) {
    $stmt = $conn->prepare(
      "UPDATE businesses SET name=?,address=?,phone=?,email=? WHERE id=?"
    );
    $stmt->bind_param("ssssi", $name, $address, $phone, $email, $id);
  } else {
    $stmt = $conn->prepare(
      "INSERT INTO businesses (name,address,phone,email) VALUES (?,?,?,?)"
    );
    $stmt->bind_param("ssss", $name, $address, $phone, $email);
  }

  $stmt->execute();
  exit;
}

/* DELETE */
if ($_POST['action'] === 'delete') {

  $stmt = $conn->prepare("DELETE FROM businesses WHERE id=?");
  $stmt->bind_param("i", $_POST['id']);
  $stmt->execute();
  exit;
}
