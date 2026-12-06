<?php
$st = $order['status'];
$step_map = ['pending' => 1, 'confirmed' => 1, 'paid' => 2, 'shipping' => 3, 'delivered' => 4];
$current_step = $step_map[$st] ?? 0;
$status_label = [
    'pending'   => 'Đã xác nhận',
    'confirmed' => 'Đã xác nhận',
    'paid'      => 'Đã thanh toán',
    'shipping'  => 'Đang giao hàng',
    'delivered' => 'Đã giao thành công',
    'cancelled' => 'Đã hủy',
];
?>
<div class="py-2">
    <a href="index.php?controller=order&action=history" class="btn btn-outline-dark btn-sm rounded-pill px-3 mb-3">
        <i class="bi bi-arrow-left me-1"></i> Quay lại lịch sử
    </a>

    <!-- TIMELINE TRACKING CARD -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Theo dõi trạng thái đơn hàng #<?php echo $order['id']; ?></h5>
                <span class="badge <?php echo ($st === 'cancelled') ? 'bg-danger' : (($st === 'delivered') ? 'bg-success' : 'bg-warning text-dark'); ?> rounded-pill px-3 py-2">
                    <?php echo $status_label[$st] ?? $st; ?>
                </span>
            </div>

            <?php if ($st === 'cancelled'): ?>
                <div class="alert alert-danger mt-3 mb-0">Đơn hàng này đã bị hủy.</div>
            <?php else: ?>
                <div class="order-timeline">
                    <?php
                    $steps = [
                        1 => ['label' => 'Đã xác nhận', 'icon' => 'bi-clipboard-check'],
                        2 => ['label' => 'Đã thanh toán', 'icon' => 'bi-credit-card-2-back'],
                        3 => ['label' => 'Đang giao', 'icon' => 'bi-truck'],
                        4 => ['label' => 'Đã giao thành công', 'icon' => 'bi-house-check'],
                    ];
                    foreach ($steps as $num => $info):
                        $cls = ($current_step > $num) ? 'done' : (($current_step === $num) ? 'active' : '');
                    ?>
                        <div class="timeline-step <?php echo $cls; ?>">
                            <div class="timeline-icon"><i class="bi <?php echo $info['icon']; ?>"></i></div>
                            <div class="timeline-label"><?php echo $info['label']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                <div class="card-header bg-dark text-white py-3">
                    <i class="bi bi-bag me-1"></i> Chi tiết sản phẩm (#<?php echo $order['id']; ?>)
                </div>
                <div class="card-body table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Hình ảnh</th>
                                <th>Sản phẩm</th>
                                <th>Size</th>
                                <th>Đơn giá</th>
                                <th>SL</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($order['items'] as $item): ?>
                                <tr>
                                    <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="Product" width="60" class="rounded border" style="object-fit:contain;height:60px;"></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo $item['size']; ?></span></td>
                                    <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                    <td>x<?php echo $item['quantity']; ?></td>
                                    <td class="fw-bold text-danger"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end fw-bold">Tổng tiền thanh toán:</td>
                                <td class="text-danger fw-bold fs-5"><?php echo number_format($order['total_money'], 0, ',', '.'); ?> VNĐ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white py-3">
                    <i class="bi bi-truck me-1"></i> Thông tin giao hàng
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                    <hr>
                    <h6 class="fw-bold">Người nhận:</h6>
                    <p class="mb-1"><?php echo htmlspecialchars($order['fullname']); ?></p>
                    <p class="mb-1"><i class="bi bi-telephone me-1"></i> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p class="mb-2"><i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($order['address']); ?></p>
                    <?php if(!empty($order['note'])): ?>
                        <div class="alert alert-warning mt-3 mb-0 small">
                            <strong>Ghi chú / Thanh toán:</strong> <?php echo htmlspecialchars($order['note']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
