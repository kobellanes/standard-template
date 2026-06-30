<?php

return [
    'up' => "
        CREATE TABLE document_shares (
            id INT AUTO_INCREMENT PRIMARY KEY,
            document_id INT NOT NULL,
            shared_user_id INT NOT NULL,
            permission ENUM('viewer', 'editor') NOT NULL DEFAULT 'viewer',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ",

    'down' => "
        DROP TABLE document_shares
    "
];