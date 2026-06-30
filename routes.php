<?php

require_once __DIR__.'/router.php';

any('/standard-template', 'Views/login.php');
any('/standard-template/logout', 'Views/logout.php');
any('/standard-template/home', 'Views/Items/index.php');
any('/standard-template/create', 'Views/Items/Actions/create.php');
any('/standard-template/upload', 'Views/Items/Actions/upload.php');
any('/standard-template/edit', 'Views/Items/Actions/edit.php');
any('/standard-template/share', 'Views/Items/Actions/share.php');
any('/standard-template/delete', 'Views/Items/Actions/delete.php');
any('/standard-template/404','404.php');