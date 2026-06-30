<?php

return [
    'up' => "
        CREATE TABLE documents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255),
            content LONGTEXT,
            owner_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ",

    'down' => "
        DROP TABLE documents
    "

];