<?php
$stmt = $pdo->prepare("INSERT INTO supplies (name, quantity, supplier_id) VALUES (?, ?, ?)");
$stmt->execute([$name, $quantity, $supplierId]);
