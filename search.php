<?php
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo "Please use the search form.";
    exit;
}

$search = $_GET["q"] ?? "";
if (!is_string($search)) {
    http_response_code(400);
    echo "Invalid search input.";
    exit;
}

$search = trim($search);
header("Location: feed.html?q=" . urlencode($search));
exit;
