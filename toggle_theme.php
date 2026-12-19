<?php
require_once __DIR__ . "/php/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit;
}

verifyCsrf();
$theme = ($_POST["theme"] ?? "light") === "dark" ? "dark" : "light";

setcookie("site_theme", $theme, [
    "expires" => time() + 365 * 86400,
    "path" => "/",
    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "httponly" => true,
    "samesite" => "Lax"
]);

if (isLoggedIn()) {
    $pdo->prepare("UPDATE users SET theme = ? WHERE id = ?")->execute([$theme, (int)$_SESSION["user_id"]]);
    $_SESSION["user_theme"] = $theme;
}

header("Content-Type: application/json");
echo json_encode(["ok" => true, "theme" => $theme]);