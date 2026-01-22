<?php
include('DatabaseConct.php');

if (isset($_GET['q'])) {
    $q = $_GET['q'];

    $stmt = $connection->prepare("
        SELECT DISTINCT JobTitle 
        FROM jobpostings 
        WHERE JobTitle LIKE CONCAT('%', ?, '%')
        OR CompanyName LIKE CONCAT('%', ?, '%')
        OR JobLocation LIKE CONCAT('%', ?, '%')
        LIMIT 10
    ");

    $stmt->bind_param("sss", $q, $q, $q);
    $stmt->execute();

    $res = $stmt->get_result();
    $suggestions = [];

    while($row = $res->fetch_assoc()){
        $suggestions[] = $row['JobTitle'];
    }

    echo json_encode($suggestions);
}
?>
