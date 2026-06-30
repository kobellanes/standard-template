<?php

declare(strict_types=1);

function generateCsrfToken(): void
{
    if (!isset($_SESSION['csrf_token']))
    {
        $_SESSION['csrf_token'] =
            bin2hex(
                random_bytes(32)
            );
    }
}

function csrfField(): void
{
    generateCsrfToken();

    echo '
        <input
            type="hidden"
            name="csrf_token"
            value="' .
                htmlspecialchars(
                    $_SESSION['csrf_token']
                ) .
            '">
    ';
}

function validateCsrfToken(): bool
{
    return
        isset($_SESSION['csrf_token']) &&
        isset($_POST['csrf_token']) &&
        hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        );
}