<?php

function find_role_id(PDO $pdo, string $roleName): ?int {
    $stmt = $pdo->prepare('SELECT id FROM roles WHERE name = ? LIMIT 1');
    $stmt->execute([$roleName]);
    $row = $stmt->fetch();
    return $row ? (int)$row['id'] : null;
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}
