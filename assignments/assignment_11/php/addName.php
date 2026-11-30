
<?php

require_once("../classes/Pdo_methods.php");

$response = new stdClass();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->name) || trim($data->name) == "") {

    $response->masterstatus = "error";
    $response->msg = "Please enter a name.";

} else {

    $nameParts = explode(" ", trim($data->name), 2);

    if (count($nameParts) < 2 || trim($nameParts[1]) == "") {

        $response->masterstatus = "error";
        $response->msg = "Please enter a first and last name.";

    } else {

        $firstName = $nameParts[0];
        $lastName = $nameParts[1];

        $name = $lastName . ", " . $firstName;

        $pdo = new PdoMethods();

        $sql = "INSERT INTO names (name) VALUES (:name)";

        $bindings = [
            [":name", $name, "str"]
        ];

        $result = $pdo->otherBinded($sql, $bindings);

        if ($result == "error") {
            $response->masterstatus = "error";
            $response->msg = "There was an error adding the name.";
        } else {
            $response->masterstatus = "success";
            $response->msg = "Name successfully added!";
        }
    }
}

echo json_encode($response);

?>
