<?php
require __DIR__ . "/shared/validation.php";

$errors = [];
$comment = test_input($_POST["comment"] ?? "");

if ($comment === "") {
    $errors["comment"] = "This field is required.";
} elseif (!preg_match('/^.{2,}$/us', $comment)) {
    $errors["comment"] = "Enter at least 2 characters.";
}

send_result($errors);
