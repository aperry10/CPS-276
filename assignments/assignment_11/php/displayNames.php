
<?php

require_once("../classes/Pdo_methods.php");

$response = new stdClass();

$pdo = new PdoMethods();

$sql = "SELECT * FROM names ORDER BY name ASC";

$records = $pdo->selectNotBinded($sql);

if ($records == "error") {

    $response->masterstatus = "error";
    $response->msg = "There was an error displaying the names.";

} else {

    $html = "<ul>";

    foreach ($records as $row) {
        $html .= "<li>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</li>";
    }

    $html .= "</ul>";

    $response->masterstatus = "success";
    $response->names = $html;
}

echo json_encode($response);

?>
