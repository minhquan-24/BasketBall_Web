<div class="py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <span class="text-danger fw-bold small text-uppercase">Checkout &amp; Payment</span>
            <h2 class="font-display display-6 mb-0"><i class="bi bi-cart3 text-danger me-1"></i> Giỏ Hàng Của Bạn</h2>
        </div>
        <a href="index.php?controller=products&action=index" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Tiếp tục mua sắm
        </a>
    </div>

    <?php if(empty($cart)): ?>
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <p class="mt-3 fs-5 fw-semibold">Giỏ hàng của bạn đang trống.</p>
            <a href="index.php?controller=products&action=index" class="btn btn-warning fw-bold rounded-pill px-4">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <form action="index.php?controller=cart&action=checkout" method="POST" id="cart-form">
            <div class="row g-3">
                <!-- Danh sách sản phẩm -->
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-3">
                        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="select-all">
                                <label class="form-check-label fw-bold" for="select-all">
                                    Chọn tất cả (<?php echo count($cart); ?> sản phẩm)
                                </label>
                            </div>
                            <a href="index.php?controller=cart&action=clear" class="text-warning small text-decoration-none" onclick="return confirm('Xóa toàn bộ giỏ hàng?');">
                                <i class="bi bi-trash3"></i> Xóa tất cả
                            </a>
                        </div>
                        <div class="card-body p-0 table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;" class="ps-3"></th>
                                        <th>Sản phẩm</th>
                                        <th>Đơn giá</th>
                                        <th>SL</th>
                                        <th>Thành tiền</th>
                                        <th class="text-center pe-3">Xóa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($cart as $index => $item):
                                        $item_total = $item['price'] * $item['quantity'];
                                    ?>
                                    <tr>
                                        <td class="ps-3">
                                            <input class="form-check-input item-checkbox" type="checkbox"
                                                   name="selected_items[]"
                                                   value="<?php echo $index; ?>"
                                                   data-price="<?php echo $item_total; ?>">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars($item['image']); ?>"
                                                     class="rounded-3 border me-3" style="width: 64px; height: 64px; object-fit: contain; background:#f8fafc;">
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                    <span class="badge bg-light text-dark border mt-1">Size: <?php echo htmlspecialchars($item['size']); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                        <td>
                                            <span class="badge bg-dark rounded-pill px-2"><?php echo $item['quantity']; ?></span>
                                        </td>
                                        <td class="fw-bold text-danger">
                                            <?php echo number_format($item_total, 0, ',', '.'); ?> đ
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="index.php?controller=cart&action=remove&index=<?php echo $index; ?>"
                                               class="btn btn-sm btn-outline-danger rounded-circle"
                                               onclick="return confirm('Bạn muốn bỏ sản phẩm này?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Form thanh toán -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden sticky-top" style="top: 16px;">
                        <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #0f131a, #ff5722);">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card-2-front me-2"></i>Thông Tin Thanh Toán</h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between mb-2 align-items-center">
                                <span class="text-muted">Đã chọn:</span>
                                <span class="fw-bold" id="selected-count">0 sản phẩm</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 align-items-center">
                                <span class="fw-bold fs-5">Tổng tiền:</span>
                                <span class="fs-4 text-danger fw-bold" id="total-price">0 VNĐ</span>
                            </div>
                            <hr class="my-2">

                            <?php if(isset($_SESSION['user_id'])): ?>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Họ tên người nhận</label>
                                    <input type="text" name="fullname" class="form-control form-control-sm"
                                           value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Số điện thoại</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" required placeholder="090x xxx xxx">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Địa chỉ giao hàng</label>
                                    <textarea name="address" class="form-control form-control-sm" rows="2" required placeholder="Số nhà, đường, quận/huyện..."></textarea>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Phương thức thanh toán</label>
                                    <div class="d-flex flex-column gap-1">
                                        <label class="border rounded-3 p-2 d-flex align-items-center gap-2 small bg-light" style="cursor:pointer;">
                                            <input type="radio" name="payment_method" value="cod" checked class="form-check-input mt-0">
                                            <span><i class="bi bi-cash-coin text-success me-1"></i><strong>COD</strong> (Trả tiền khi nhận hàng)</span>
                                        </label>
                                        <label class="border rounded-3 p-2 d-flex align-items-center gap-2 small bg-light" style="cursor:pointer;">
                                            <input type="radio" name="payment_method" value="bank" class="form-check-input mt-0">
                                            <span><i class="bi bi-qr-code-scan text-primary me-1"></i><strong>Chuyển khoản QR</strong> (Tự động xác nhận đã thanh toán)</span>
                                        </label>
                                        <label class="border rounded-3 p-2 d-flex align-items-center gap-2 small bg-light" style="cursor:pointer;">
                                            <input type="radio" name="payment_method" value="momo" class="form-check-input mt-0">
                                            <span><i class="bi bi-wallet2 text-danger me-1"></i><strong>Ví MoMo / ZaloPay</strong> (Thanh toán ngay)</span>
                                        </label>
                                    </div>
                                </div>
                                <div id="qr-payment-box" class="alert alert-info py-2 px-3 small mb-2 d-none">
                                    <div class="fw-bold"><i class="bi bi-bank me-1"></i>Thông tin chuyển khoản nhanh:</div>
                                    <div>Ngân hàng: <strong>MB Bank</strong> • STK: <strong>0908234567</strong></div>
                                    <div>Chủ TK: <strong>BASKETBALL4LIFE</strong> • Nội dung: <strong>B4L + SĐT</strong></div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold mb-1">Ghi chú</label>
                                    <textarea name="note" class="form-control form-control-sm" rows="1" placeholder="Giao giờ hành chính..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-danger w-100 py-2 fw-bold rounded-pill" id="btn-checkout" disabled>
                                    <i class="bi bi-check2-circle me-1"></i> XÁC NHẬN ĐẶT HÀNG &amp; THANH TOÁN
                                </button>
                                <small class="text-muted d-block text-center mt-2">* Chọn ít nhất 1 sản phẩm để thanh toán</small>
                            <?php else: ?>
                                <div class="alert alert-warning text-center mb-0">
                                    <a href="index.php?controller=auth&action=login" class="fw-bold">Đăng nhập</a> để tiến hành thanh toán.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const totalPriceEl = document.getElementById('total-price');
    const selectedCountEl = document.getElementById('selected-count');
    const btnCheckout = document.getElementById('btn-checkout');
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const qrBox = document.getElementById('qr-payment-box');

    function formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + ' VNĐ';
    }

    function updateTotal() {
        let total = 0;
        let count = 0;

        itemCheckboxes.forEach(cb => {
            if (cb.checked) {
                total += parseInt(cb.getAttribute('data-price'));
                count++;
            }
        });

        totalPriceEl.textContent = formatCurrency(total);
        selectedCountEl.textContent = count + ' sản phẩm';

        if (btnCheckout) {
            btnCheckout.disabled = (count === 0);
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            itemCheckboxes.forEach(cb => { cb.checked = this.checked; });
            updateTotal();
        });
    }

    itemCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            if (!this.checked && selectAll) selectAll.checked = false;
            if (selectAll && document.querySelectorAll('.item-checkbox:checked').length === itemCheckboxes.length) {
                selectAll.checked = true;
            }
            updateTotal();
        });
    });

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (qrBox) {
                qrBox.classList.toggle('d-none', this.value === 'cod');
            }
        });
    });
});
</script>
