<?php
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function redirect_with_message($url, $type, $message) {
    header("Location: " . $url . "?" . $type . "=" . urlencode($message));
    exit();
}

function page_title($title = "Police Station Management System") {
    return $title;
}
?>
