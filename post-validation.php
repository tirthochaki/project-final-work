<?php
require __DIR__ . "/shared/validation.php";

$errors = [];
$category = test_input($_POST["category"] ?? "");
$title = test_input($_POST["title"] ?? "");
$description = test_input($_POST["description"] ?? "");

if ($category === "") {
    $errors["category"] = "This field is required.";
} elseif (!in_array($category, ["Announcement", "General", "Help", "Borrow", "Giveaway"], true)) {
    $errors["category"] = "Please select a valid option.";
}
if ($title === "") {
    $errors["title"] = "This field is required.";
} elseif (!preg_match('/^.{3,}$/us', $title)) {
    $errors["title"] = "Enter at least 3 characters.";
}
if ($description === "") {
    $errors["description"] = "This field is required.";
} elseif (!preg_match('/^.{10,}$/us', $description)) {
    $errors["description"] = "Enter at least 10 characters.";
}

send_result($errors);
