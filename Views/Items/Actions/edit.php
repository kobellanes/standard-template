<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

require_once __DIR__ . '/../../../conn/ControllerAPI.php';
require_once __DIR__ . '/../../../Helpers/Auth.php';
require_once __DIR__ . '/../../../Helpers/Security.php';

// requireLogin();

$db = (new ConnectionDatabase())->db();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: /standard-template/home');
    exit;
}

$stmt = $db->prepare("
    SELECT *
    FROM items
    WHERE id = ?
");

$stmt->execute([$id]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    exit('Item not found.');
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        if (!validateCsrfToken()) {
            throw new Exception('Invalid request.');
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            throw new Exception('Name is required.');
        }

        $update = $db->prepare("
            UPDATE items
            SET
                name = ?,
                description = ?
            WHERE id = ?
        ");

        $update->execute([
            $name,
            $description,
            $id
        ]);

        $item['name'] = $name;
        $item['description'] = $description;

        $success = true;

    } catch (Throwable $e) {

        $error = $e->getMessage();

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Edit Item</title>

    <?php require_once __DIR__ . '/../../../Assets/Styles.php'; ?>

    <style>

    body{
        background:#eef2ff;
        min-height:100vh;
    }

    .page-header{
        background:linear-gradient(135deg,#4f46e5,#7c3aed);
        color:#fff;
        padding:50px 0;
    }

    .page-title{
        font-weight:700;
    }

    .card-form{
        border:none;
        border-radius:20px;
        margin-top:-40px;
        box-shadow:0 15px 40px rgba(79,70,229,.15);
    }

    .form-control{
        border-radius:12px;
        border:1px solid #d6dcff;
        padding:12px;
    }

    .form-control:focus{
        border-color:#6366f1;
        box-shadow:0 0 0 .2rem rgba(99,102,241,.15);
    }

    .btn-primary{
        background:#4f46e5;
        border:none;
    }

    .btn-primary:hover{
        background:#4338ca;
    }

    .btn-secondary{
        border:none;
    }

    </style>

</head>

<body
    id="edit-item-page"
    data-success="<?= $success ? '1' : '0' ?>">

    <div class="page-header">

        <div class="container">

            <h2 class="page-title">

                <i class="fas fa-pen me-2"></i>

                Edit Item

            </h2>

            <p class="mb-0 opacity-75">

                Update your item information.

            </p>

        </div>

    </div>

    <div class="container pb-5">

        <div class="card card-form">

            <div class="card-body p-4">

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <form method="POST">
                    <?php csrfField(); ?>

                    <div class="mb-3">
                        <label class="form-label">

                            Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= htmlspecialchars($item['name']) ?>"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Description
                        </label>
                        <textarea
                            name="description"
                            rows="6"
                            class="form-control"><?= htmlspecialchars($item['description']) ?></textarea>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save me-2"></i>
                        Save Changes
                    </button>
                    
                    <a
                        href="/standard-template/home"
                        class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

    <?php require_once __DIR__ . '/../../../Assets/Scripts.php'; ?>
    <script src="/standard-template/Scripts/index.js"></script>

</body>

</html>