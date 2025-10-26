<?php
// ...existing code...

// Get the role from the POST request, default to 'user'
$role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 'admin' : 'user';

// ...existing code...

// Prepare the SQL statement to insert the new user
$sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $hashed_password, $role);

// ...existing code...
?>