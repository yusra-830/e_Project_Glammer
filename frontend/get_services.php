<?php
include "db.php";

if (isset($_GET['category_id'])) {
    $cat_id = intval($_GET['category_id']);
    $stmt = $conn->prepare("SELECT service_id, service_name FROM services WHERE category_id=?");
    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $res = $stmt->get_result();

    echo '<option value="">Select Service</option>';
    while ($row = $res->fetch_assoc()) {
        echo "<option value='{$row['service_id']}'>".htmlspecialchars($row['service_name'])."</option>";
    }
}
?>
