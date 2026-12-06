<?php

require_once __DIR__ . '/../../../app/models/Category.php';
$header_db_conn = (new Database())->getConnection();
$category = new Category($header_db_conn);
$categories_stmt = $category->readAll();

$all_categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
$cart_count = 0;
if(isset($_SESSION['cart'])){
    foreach ($_SESSION['cart'] as $item){
        $cart_count += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($meta_desc) ? htmlspecialchars($meta_desc) : 'Cửa hàng giày bóng rổ chính hãng Basketball4Life. Cung cấp giày Nike, Jordan, Adidas chất lượng cao, giá tốt nhất TPHCM.'; ?>">
    <meta name="keywords" content="giày bóng rổ, basketball shoes, nike, jordan, adidas, phụ kiện bóng rổ">
    
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Basketball4Life - Giày bóng rổ chính hãng'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css?v=20261206">
</head>
<body class="d-flex flex-column min-vh-100">
<header>
    <nav class="navbar navbar-expand-lg bb-topbar py-2" data-bs-theme="dark">
        <div class="container-wide d-flex flex-wrap align-items-center justify-content-between">
            <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="index.php">
                <img src="images/logobasketball.png" alt="Logo" width="52" height="32" style="object-fit: contain;">
                <strong class="fire-text">Basketball4Life</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door me-1"></i>Trang chủ</a>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Quản lý Sản phẩm
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?area=admin&controller=product&action=manage">Xem tất cả sản phẩm</a></li>
                                <?php foreach ($all_categories as $row): ?>
                                    <li><a class="dropdown-item" href="index.php?area=admin&controller=product&action=manage&category_id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></a></li>
                                <?php endforeach; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="index.php?area=admin&controller=product&action=create"><i class="bi bi-plus-circle me-2"></i>Thêm sản phẩm</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?area=admin&controller=user&action=index">Quản lý Users</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?area=admin&controller=order&action=index">Quản lý Đơn hàng</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownProducts" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-grid me-1"></i>Sản phẩm
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownProducts">
                                <li><a class="dropdown-item fw-bold" href="index.php?controller=products&action=index">Tất cả sản phẩm</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php foreach ($all_categories as $row): ?>
                                    <li>
                                        <a class="dropdown-item" href="index.php?controller=products&action=index&category_id=<?php echo $row['id']; ?>">
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controller=contact&action=index"><i class="bi bi-telephone me-1"></i>Liên hệ</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <!-- PHẦN DÀNH CHO USER -->
                <ul class="navbar-nav align-items-center gap-2">
                    <?php if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'): ?>
                        <li class="nav-item me-2">
                            <a class="nav-link position-relative" href="index.php?controller=cart&action=index" title="Giỏ hàng">
                                <i class="bi bi-cart3 fs-5"></i>
                                <?php if ($cart_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">
                                        <?php echo $cart_count; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-5 text-warning"></i>
                                <span class="d-none d-xl-inline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                                <li>
                                    <a class="dropdown-item" href="index.php?controller=profile&action=index">
                                        <i class="bi bi-person-vcard me-2"></i>Hồ sơ (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)
                                    </a>
                                </li>
                                <?php if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'): ?>
                                    <li><a class="dropdown-item" href="index.php?controller=order&action=history"><i class="bi bi-clock-history me-2"></i>Lịch sử & Theo dõi đơn</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="index.php?controller=auth&action=logout"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controller=auth&action=login">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-warning btn-sm fw-bold rounded-pill px-3 text-dark" href="index.php?controller=auth&action=register">Đăng ký</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- SUB-HEADER SEARCH BAR (Đưa xuống dưới Topbar, thoáng và nổi bật hơn) -->
    <div class="bb-search-strip">
        <div class="container-wide">
            <div class="row align-items-center g-2">
                <div class="col-lg-7 mx-auto position-relative">
                    <form action="index.php" method="GET" class="bb-search-box d-flex align-items-center" id="main-search-form">
                        <input type="hidden" name="controller" value="products">
                        <input type="hidden" name="action" value="index">
                        <i class="bi bi-search text-muted me-2 fs-5"></i>
                        <input class="form-control" type="search" name="keyword" id="live-search-input"
                               value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>"
                               placeholder="Tìm kiếm giày LeBron, Curry, Jordan, bóng Wilson, phụ kiện..."
                               aria-label="Search" autocomplete="off">
                        <button type="submit" class="bb-search-btn ms-2 flex-shrink-0">
                            <i class="bi bi-search me-1"></i> Tìm kiếm
                        </button>
                    </form>
                    <div id="search-results" class="list-group position-absolute w-100 shadow-lg border-0 rounded-4 mt-2" style="top: 100%; left: 0; z-index: 9999; display: none; overflow: hidden;"></div>
                </div>
                <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-end gap-2 flex-wrap">
                    <span class="text-white-50 small fw-semibold"><i class="bi bi-fire text-warning"></i> Hot:</span>
                    <a href="index.php?controller=products&action=index&keyword=LeBron" class="search-hot-chip">LeBron 20</a>
                    <a href="index.php?controller=products&action=index&keyword=Curry" class="search-hot-chip">Curry 10</a>
                    <a href="index.php?controller=products&action=index&keyword=Jordan" class="search-hot-chip">Jordan</a>
                    <a href="index.php?controller=products&action=index&keyword=Wilson" class="search-hot-chip">Wilson</a>
                    <a href="index.php?controller=products&action=index&category_id=3" class="search-hot-chip">Jersey NBA</a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container-wide my-2">
    <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <?php foreach ($breadcrumbs as $i => $crumb): ?>
                    <?php if ($i == count($breadcrumbs) - 1): ?>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($crumb['label']); ?></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="<?php echo $crumb['url']; ?>"><?php echo htmlspecialchars($crumb['label']); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
    <?php endif; ?>
</div>

<main class="container-wide my-3 flex-grow-1">