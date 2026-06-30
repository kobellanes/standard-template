<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

require_once __DIR__ . '/../../conn/ControllerAPI.php';
require_once __DIR__ . '/../../Helpers/Auth.php';

// Uncomment if dashboard should require login
// requireLogin();

$db = (new ConnectionDatabase())->db();

$isLoggedIn = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? 'Guest';

$items = [];

try {

    $stmt = $db->prepare("
        SELECT *
        FROM items
        ORDER BY created_at DESC
    ");

    $stmt->execute();

    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    if (($e->errorInfo[1] ?? 0) !== 1146) {
        throw $e;
    }

    $items = [];

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>

        Dashboard

    </title>

    <?php require_once __DIR__ . '/../../Assets/Styles.php'; ?>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            background:
            linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );
        }

        .topbar{

            background:
            rgba(
                255,
                255,
                255,
                .15
            );

            backdrop-filter:blur(15px);

            padding:
            18px
            35px;

            border-bottom:
            1px solid
            rgba(
                255,
                255,
                255,
                .2
            );

        }

        .topbar h4{

            color:#fff;
            font-weight:700;

        }

        .topbar span,
        .topbar strong{

            color:#fff;

        }

        .main-wrapper{

            padding:
            45px
            0;

        }

        .dashboard-header{

            background:#fff;

            border-radius:20px;

            padding:25px;

            box-shadow:
            0 20px 45px
            rgba(
                0,
                0,
                0,
                .10
            );

            margin-bottom:30px;

        }

        .dashboard-title{

            font-size:30px;
            font-weight:700;

        }

        .dashboard-subtitle{

            color:#6b7280;

        }

        .btn-modern{

            border-radius:12px;
            font-weight:600;
            padding:10px 18px;

        }

        .item-card{

            background:#fff;

            border:none;

            border-radius:20px;

            overflow:hidden;

            box-shadow:
            0 12px 30px
            rgba(
                0,
                0,
                0,
                .08
            );

            transition:.25s;

            height:100%;

        }

        .item-card:hover{

            transform:
            translateY(-6px);

            box-shadow:
            0 20px 45px
            rgba(
                0,
                0,
                0,
                .15
            );

        }

        .item-header{

            background:
            linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );

            color:#fff;

            padding:20px;

        }

        .item-header h5{

            margin:0;
            font-weight:600;

        }

        .item-body{

            padding:22px;

        }

        .item-description{

            color:#6b7280;
            min-height:70px;

        }

        .item-footer{

            margin-top:20px;

        }

        .empty-state{

            background:#fff;

            border-radius:20px;

            padding:70px 20px;

            text-align:center;

            box-shadow:
            0 20px 45px
            rgba(
                0,
                0,
                0,
                .10
            );

        }

        .empty-state .fa-box-open{
            font-size:60px;
            color:#4f46e5;
            margin-bottom:20px;

        }

        .action-btn{

            width:100%;
            margin-bottom:10px;
            border-radius:10px;

        }

        .badge-date{

            background:#eef2ff;
            color:#4f46e5;
            padding:8px 12px;
            border-radius:30px;
            display:inline-block;
            font-size:13px;

        }

    </style>

</head>

<body>

    <div class="topbar">

        <div class="container">

            <div class="d-flex justify-content-between align-items-center">

                <h4>

                    Standard PHP Template

                </h4>

                <div>

                    <span>

                        Welcome,

                    </span>

                    <strong>

                        <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>

                    </strong>

                    <?php if ($isLoggedIn): ?>

                        <a
                            href="/standard-template/logout"
                            class="btn btn-danger btn-sm ms-3">

                            <i class="fas fa-sign-out-alt me-1"></i>

                            Logout

                        </a>

                    <?php else: ?>

                        <a
                            href="/standard-template"
                            class="btn btn-success btn-sm ms-3">

                            <i class="fas fa-sign-in-alt me-1"></i>

                            Login

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <div class="container main-wrapper">

        <div class="dashboard-header">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h2 class="dashboard-title">

                        Dashboard

                    </h2>

                    <p class="dashboard-subtitle">

                        Manage all your items from one place.

                    </p>

                </div>

                <a
                    href="/standard-template/create"
                    class="btn btn-primary btn-modern">

                    <i class="fas fa-plus me-2"></i>

                    Create Item

                </a>

            </div>

        </div>
            <?php if (empty($items)) : ?>

            <div class="empty-state">

                <i class="fas fa-box-open"></i>

                <h3>

                    No Items Found

                </h3>

                <p class="text-muted mb-4">

                    No items have been created yet. Click the button below to create your first item.

                </p>

                <a
                    href="/standard-template/create"
                    class="btn btn-primary btn-modern">
                <i class="fas fa-plus me-2"></i>

                    Create Your First Item

                </a>

            </div>

        <?php else : ?>

            <div class="row">

                <?php foreach ($items as $item) : ?>

                    <div class="col-lg-4 col-md-6 mb-4">

                        <div class="item-card">

                            <div class="item-header">

                                <h5>

                                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>

                                </h5>

                            </div>

                            <div class="item-body">

                                <p class="item-description">

                                    <?= nl2br(htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8')) ?>

                                </p>

                                <div class="mb-4">

                                    <span class="badge-date">

                                        <i class="fas fa-calendar-alt me-1"></i>

                                        <?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?>

                                    </span>

                                </div>

                                <div class="item-footer">

                                    <a
                                        href="/standard-template/view/<?= (int)$item['id'] ?>"
                                        class="btn btn-info text-white action-btn">

                                        <i class="fas fa-eye me-2"></i>

                                        View

                                    </a>

                                    <a
                                        href="/standard-template/edit?id=<?= (int)$item['id'] ?>"
                                        class="btn btn-warning action-btn">

                                        <i class="fas fa-pen me-2"></i>

                                        Edit

                                    </a>

                                <button
                                        type="button"
                                        class="btn btn-danger action-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="<?= (int)$item['id'] ?>">

                                        <i class="fas fa-trash me-2"></i>

                                        Delete

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

    <div
        class="modal fade"
        id="deleteModal"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        Delete Item

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <p class="mb-0">

                        Are you sure you want to delete this item?

                    </p>

                    <small class="text-muted">

                        This action cannot be undone.

                    </small>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <a
                        id="confirmDeleteBtn"
                        class="btn btn-danger"
                        data-id="<?= (int)$item['id'] ?>">
                        Delete
                    </a>

                </div>

            </div>

        </div>

    </div>

    <?php require_once __DIR__ . '/../../Assets/Scripts.php'; ?>
    <script src="/standard-template/Scripts/index.js"></script>

</body>

</html>