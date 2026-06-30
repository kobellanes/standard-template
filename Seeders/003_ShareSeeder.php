<?php

return function(PDO $db)
{
    $stmt = $db->prepare("
        INSERT INTO document_shares
        (
            document_id,
            shared_user_id,
            permission
        )
        VALUES
        (
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        1,
        2,
        'editor'
    ]);
};