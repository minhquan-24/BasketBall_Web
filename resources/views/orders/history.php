<?php
// Helper tính bước hiện tại của timeline 4 bước:
// 1: Đã xác nhận (confirmed / pending)
// 2: Đã thanh toán (paid)
// 3: Đang giao (shipping)
// 4: Đã giao thành công (delivered)
function getTimelineStep($status) {
    $map = [
        'pending'   => 1,
        'confirmed' => 1,
        'paid'      => 2,
        'shipping'  => 3,
        'delivered' => 4,
    ];
    return $map[$status] ?? 0;
}

$status_badge = [
    'pending'   => ['class' => 'bg-warning text-dark', 'label' => 'Đã xác nhận (Chờ xử lý)'],
    'confirmed' => ['class' => 'bg-info text-dark',    'label' => 'Đã xác nhận'],
    'paid'      => ['class' => 'bg-primary',           'label' => 'Đã thanh toán'],
    'shipping'  => ['class' => 'bg-warning text-dark', 'label' => 'Đang giao hàng'],
    'delivered' => ['class' => 'bg-success',           'label' => 'Đã giao thành công'],
    'cancelled' => ['class' => 'bg-danger',            'label' => 'Đã hủy'],
];
?>

<div class="py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <span class="text-danger fw-bold small text-uppercase">Order Tracking</span>
            <h2 class="font-display display-6 mb-0"><i class="bi bi-clock-history text-danger me-1"></i> Lịch Sử &amp; Theo Dõi Đơn Hàng</h2>
        </div>
        <a href="index.php?controller=products&action=index" class="btn btn-warning fw-bold rounded-pill px-4 text-dark">
            <i class="bi bi-cart-plus me-1"></i> Tiếp tục mua sắm
        </a>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'order_success'): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
            <strong><i class="bi bi-check-circle-fill me-1"></i> Đặt hàng thành công!</strong>
            Đơn hàng của bạn đã được ghi nhận vào hệ thống theo dõi bên dưới.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="alert alert-light border text-center py-5 rounded-4 shadow-sm">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <p class="mt-3 fs-5">Bạn chưa có đơn hàng nào.</p>
            <a href="index.php" class="btn btn-dark rounded-pill px-4">Khám phá sản phẩm ngay</a>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($orders as $order):
                $st = $order['status'];
                $step = getTimelineStep($st);
                $badge = $status_badge[$st] ?? ['class' => 'bg-secondary', 'label' => $st];
                $is_paid = ($step >= 2);
            ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-dark rounded-pill px-3 py-2">Đơn #<?php echo $order['id']; ?></span>
                            <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></span>
                            <span class="badge <?php echo $is_paid ? 'bg-success-subtle text-success border border-success' : 'bg-warning-subtle text-dark border border-warning'; ?> rounded-pill">
                                <i class="bi <?php echo $is_paid ? 'bi-check-circle-fill' : 'bi-hourglass-split'; ?> me-1"></i>
                                <?php echo $is_paid ? 'Đã thanh toán' : 'Chưa thanh toán / COD'; ?>
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge <?php echo $badge['class']; ?> rounded-pill px-3 py-2"><?php echo $badge['label']; ?></span>
                            <strong class="text-danger fs-5 ms-2"><?php echo number_format($order['total_money'], 0, ',', '.'); ?> đ</strong>
                        </div>
                    </div>

                    <div class="card-body">
                        <?php if ($st === 'cancelled'): ?>
                            <div class="alert alert-danger mb-3 py-2 small">
                                <i class="bi bi-x-octagon-fill me-1"></i> Đơn hàng này đã bị hủy.
                            </div>
                        <?php else: ?>
                            <!-- 4-STEP COLORFUL TRACKING TIMELINE -->
                            <div class="order-timeline">
                                <?php
                                $steps = [
                                    1 => ['label' => 'Đã xác nhận', 'icon' => 'bi-clipboard-check'],
                                    2 => ['label' => 'Đã thanh toán', 'icon' => 'bi-credit-card-2-back'],
                                    3 => ['label' => 'Đang giao', 'icon' => 'bi-truck'],
                                    4 => ['label' => 'Đã giao thành công', 'icon' => 'bi-house-check'],
                                ];
                                foreach ($steps as $num => $info):
                                    $cls = ($step > $num) ? 'done' : (($step === $num) ? 'active' : '');
                                ?>
                                    <div class="timeline-step <?php echo $cls; ?>">
                                        <div class="timeline-icon"><i class="bi <?php echo $info['icon']; ?>"></i></div>
                                        <div class="timeline-label"><?php echo $info['label']; ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 pt-2 border-top gap-2">
                            <div class="small text-muted">
                                <i class="bi bi-person me-1"></i><strong><?php echo htmlspecialchars($order['fullname']); ?></strong>
                                &bull; <?php echo htmlspecialchars($order['phone']); ?>
                                &bull; <?php echo htmlspecialchars($order['address']); ?>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="index.php?controller=order&action=detail&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i> Xem chi tiết
                                </a>
                                <?php if (in_array($st, ['pending', 'confirmed'])): ?>
                                    <a href="index.php?controller=order&action=cancel&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
                                        <i class="bi bi-x-circle me-1"></i> Hủy đơn
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    if (window.history.replaceState) {
        const url = new URL(window.location.href);
        if (url.searchParams.has('status')) {
            url.searchParams.delete('status');
            window.history.replaceState(null, '', url.toString());
        }
    }
</script>
