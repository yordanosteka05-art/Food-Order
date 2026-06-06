<?php
require_once 'db.php';

header('Content-Type: text/html');

try {
    $stmt = db()->prepare("SELECT * FROM tables WHERE is_occupied = FALSE ORDER BY table_number");
    $stmt->execute();
    $tables = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $options = '';
    foreach ($tables as $table) {
        $options .= '<option value="' . $table['id'] . '">' .
                   htmlspecialchars($table['table_number']) . ' (Capacity: ' . $table['capacity'] . ')' .
                   '</option>';
    }

    echo $options;

} catch (Exception $e) {
    error_log("Get tables error: " . $e->getMessage());
    echo '<option value="">Error loading tables</option>';
}
?>