<?php
require __DIR__ . "/shared/validation.php";

$errors = [];
$reason = test_input($_POST["reason"] ?? "");

if ($reason === "") {
    $errors["reason"] = "This field is required.";
}

send_result($errors);
