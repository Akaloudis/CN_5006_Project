<?php
session_start();

function is_logged_in(): bool {
    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
}

function is_role(string $roleName): bool {
    if (!is_logged_in() || !isset($_SESSION['role_name'])) {
        return false;
    }
    return $_SESSION['role_name'] === $roleName;
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(string $roleName): void {
    require_login();
    if (!is_role($roleName)) {
        header('HTTP/1.1 403 Forbidden');
        echo "Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.";
        exit;
    }
}
