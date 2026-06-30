<?php

declare(strict_types=1);

function requireLogin(): void
{
    if (
        !isset($_SESSION['user_id'])
    ) {

        header(
            'Location: /standard-template'
        );

        exit;
    }
}