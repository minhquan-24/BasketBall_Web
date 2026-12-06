<?php
// Lấy danh sách category từ header nếu có để hiển thị pill lọc nhanh
$filter_categories = isset($all_categories) ? $all_categories : [];
$current_cat_id = isset($category_id) ? (int)$category_id : 0;
$current_keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
?>

<!-- HERO BANNER CHO TRANG SẢN PHẨM -->
<section class="products-hero-banner mb-4 shadow-sm">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2">
                <i class="bi bi-trophy-fill me-1"></i> BỘ SƯU TẬP CHÍNH HÃNG
            </span>
            <h1 class="display-5 font-display mb-1">
                <?php echo !empty($category_name) ? htmlspecialchars($category_name) : 'Tất Cả Trang Bị Bóng Rổ'; ?>
            </h1>
            <p class="text-white-50 mb-0">
                <?php if ($current_keyword !== ''): ?>
                    Kết quả tìm kiếm cho từ khóa: <strong class="text-warning">"<?php echo htmlspecialchars($current_keyword); ?>"</strong>
                <?php else: ?>
                    Lựa chọn đôi giày chiến, trái bóng chuẩn NBA &amp; phụ kiện thi đấu tốt nhất dành cho bạn.
                <?php endif; ?>
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-inline-flex align-items-center gap-3 bg-white bg-opacity-10 rounded-4 px-3 py-2">
                <div class="text-start">
                    <div class="small text-white-50">Tổng sản phẩm</div>
                    <div class="fs-4 fw-bold text-warning"><?php echo (int)$total_rows; ?> mẫu</div>
                </div>
                <i class="bi bi-bag-check fs-1 text-warning"></i>
            </div>
        </div>
    </div>
</section>

<!-- FILTER BAR & SORT -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 bg-white p-3 rounded-4 shadow-sm border">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="small fw-bold text-muted me-1"><i class="bi bi-funnel-fill text-danger"></i> Danh mục:</span>
        <a href="index.php?controller=products&action=index" class="category-pill-link <?php echo ($current_cat_id === 0) ? 'active' : ''; ?>">
            Tất cả
        </a>
        <?php foreach ($filter_categories as $cat): ?>
            <a href="index.php?controller=products&action=index&category_id=<?php echo (int)$cat['id']; ?>"
               class="category-pill-link <?php echo ($current_cat_id === (int)$cat['id']) ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form action="index.php" method="GET" class="d-flex align-items-center gap-2">
        <input type="hidden" name="controller" value="products">
        <input type="hidden" name="action" value="index">
        <?php if (!empty($category_id)): ?>
            <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
        <?php endif; ?>
        <?php if ($current_keyword !== ''): ?>
            <input type="hidden" name="keyword" value="<?php echo htmlspecialchars($current_keyword); ?>">
        <?php endif; ?>
        <label for="sort" class="form-label mb-0 small fw-bold text-muted text-nowrap"><i class="bi bi-sort-down"></i> Sắp xếp:</label>
        <select class="form-select form-select-sm rounded-pill w-auto px-3" id="sort" name="sort" onchange="this.form.submit()">
            <option value="created_at_desc" <?php echo ($sort == 'created_at_desc' ? 'selected' : ''); ?>>Mới nhất</option>
            <option value="price_asc" <?php echo ($sort == 'price_asc' ? 'selected' : ''); ?>>Tăng dần</option>
            <option value="price_desc" <?php echo ($sort == 'price_desc' ? 'selected' : ''); ?>>Giảm dần</option>
        </select>
    </form>
</div>

<!-- PRODUCT GRID -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3 motion-products-grid">
    <?php if ($num > 0): ?>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): extract($row); ?>
            <div class="col motion-product-item">
                <div class="card h-100 product-pro-card position-relative">
                    <?php if (!empty($usage_type)): ?>
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 z-1 rounded-pill" style="font-size: 0.7rem;">
                            <?php echo htmlspecialchars($usage_type); ?>
                        </span>
                    <?php endif; ?>
                    <a href="index.php?controller=products&action=show&id=<?php echo $id; ?>" class="product-img-box text-decoration-none" style="height: 210px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8fafc; padding: 12px;">
                        <img src="<?php echo htmlspecialchars($image_url ?? 'images/wilson.png'); ?>" alt="<?php echo htmlspecialchars($name); ?>" style="max-height: 186px; max-width: 100%; width: auto; height: auto; object-fit: contain;" onerror="this.src='images/wilson.png'">
                    </a>
                    <div class="card-body d-flex flex-column p-3">
                        <?php if (!empty($category_name)): ?>
                            <div class="mb-1">
                                <span class="badge bg-warning bg-opacity-25 text-dark fw-semibold rounded-pill" style="font-size: 0.72rem;">
                                    <?php echo htmlspecialchars($category_name); ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        <h6 class="card-title fw-bold mb-1">
                            <a href="index.php?controller=products&action=show&id=<?php echo $id; ?>" class="text-dark text-decoration-none">
                                <?php echo htmlspecialchars($name); ?>
                            </a>
                        </h6>
                        <p class="card-text text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?php echo htmlspecialchars($description); ?>
                        </p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="fs-6 fw-bold text-danger"><?php echo number_format($price, 0, ',', '.'); ?> đ</span>
                            <a href="index.php?controller=products&action=show&id=<?php echo $id; ?>" class="btn btn-sm btn-dark rounded-pill px-3">
                                Xem <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-search fs-1 text-muted"></i>
                <p class="mt-3 fs-5 fw-semibold">Không tìm thấy sản phẩm nào phù hợp.</p>
                <a href="index.php?controller=products&action=index" class="btn btn-warning rounded-pill fw-bold px-4">Xem tất cả sản phẩm</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- PAGINATION -->
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center gap-1">
        <?php
        $total_pages = ceil($total_rows / $records_per_page);

        if ($total_pages >= 1):
            $query_params = $_GET;

            if ($page_num > 1) {
                $query_params['page_num'] = $page_num - 1;
                echo "<li class='page-item'><a class='page-link rounded-pill px-3' href='index.php?" . http_build_query($query_params) . "'>&laquo; Trước</a></li>";
            }

            for ($i = 1; $i <= $total_pages; $i++) {
                $active_class = ($i == $page_num) ? 'active' : '';
                $query_params['page_num'] = $i;
                echo "<li class='page-item {$active_class}'><a class='page-link rounded-circle' style='width:38px;height:38px;display:flex;align-items:center;justify-content:center;' href='index.php?" . http_build_query($query_params) . "'>{$i}</a></li>";
            }

            if ($page_num < $total_pages) {
                $query_params['page_num'] = $page_num + 1;
                echo "<li class='page-item'><a class='page-link rounded-pill px-3' href='index.php?" . http_build_query($query_params) . "'>Sau &raquo;</a></li>";
            }
        endif;
        ?>
    </ul>
</nav>

<script type="module">
    import { animate, stagger } from "https://cdn.jsdelivr.net/npm/motion@11/+esm";
    const items = document.querySelectorAll(".motion-product-item");
    if (items.length > 0) {
        animate(
            items,
            { opacity: [0, 1], y: [20, 0] },
            { duration: 0.42, delay: stagger(0.045), easing: [0.22, 1, 0.36, 1] }
        );
    }
</script>
