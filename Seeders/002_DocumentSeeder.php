<?php

return function(PDO $db)
{
    $stmt = $db->prepare("
        INSERT INTO documents
        (
            title,
            content,
            owner_id
        )
        VALUES
        (
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([

        'Welcome Document',

        '<h1>Welcome</h1>
         <p>This is a seeded document.</p>',

        1

    ]);

    $stmt->execute([

        'Project Notes',

        '<ul>
            <li>Build editor</li>
            <li>Add sharing</li>
         </ul>',

        1

    ]);
};