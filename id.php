<?php
function generateId($con, $prefix, $table, $column) {
    $query = "SELECT $column FROM $table WHERE $column LIKE ? ORDER BY $column DESC LIMIT 1";
    $like = $prefix . '%';
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $max_id = $row[$column] ?? null;

    if ($max_id && preg_match("/{$prefix}(\d+)/", $max_id, $matches)) {
        $num = intval($matches[1]) + 1;
    } else {
        $num = 1;
    }

    return $prefix . str_pad($num, 4, "0", STR_PAD_LEFT);
}
?>