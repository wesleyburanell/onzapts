<?php
if (!isset($_SESSION['cliente_id'])) {
    header("Location: index.php?page=login");
    exit;
}
?>
