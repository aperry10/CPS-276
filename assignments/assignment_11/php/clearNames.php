
<?php

require_once("../classes/Pdo_methods.php");

$response = new stdClass();

$pdo = new PdoMethods();

$sql = "DELETE FROM names";

$result = $pdo->otherNotBinded($sql);

if ($result == "error") {
    $response->masterstatus = "error";
    $response->msg = "There was an error clearing the names.";
} else {
    $response->masterstatus = "success";
    $response->msg = "All names have been cleared!";
}

echo json_encode($response);

?>
