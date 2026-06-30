<?php

return function(PDO $db)
{
    $stmt = $db->prepare("
        INSERT INTO users
        (
            username,
            password
        )
        VALUES
        (
            ?,
            ?
        )
    ");

    $users = [

        [
            'alice',
            password_hash(
                '123456',
                PASSWORD_DEFAULT
            )
        ],

        [
            'bob',
            password_hash(
                '123456',
                PASSWORD_DEFAULT
            )
        ],

        [
            'charlie',
            password_hash(
                '123456',
                PASSWORD_DEFAULT
            )
        ]
    ];

    foreach($users as $user)
    {
        $stmt->execute($user);
    }
};