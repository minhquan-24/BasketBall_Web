<div class="row justify-content-center my-4">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="row g-0">
                <!-- Cột Trái: Banner Basketball4Life -->
                <div class="col-md-5 d-none d-md-flex flex-column justify-content-between p-4 text-white"
                     style="background: linear-gradient(160deg, #0f131a 0%, #1e293b 60%, #c2410c 100%);">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-3">BALLER CLUB</span>
                        <h2 class="font-display display-5 mb-2">CHÀO MỪNG TRỞ LẠI</h2>
                        <p class="small text-white-50">Đăng nhập để theo dõi đơn hàng theo thời gian thực, nhận ưu đãi độc quyền và chọn giày chuẩn vị trí thi đấu.</p>
                    </div>
                    <div class="small text-white-50">
                        <div><i class="bi bi-check-circle-fill text-warning me-2"></i>100% Chính hãng Nike, Jordan, Curry</div>
                        <div><i class="bi bi-check-circle-fill text-warning me-2"></i>Theo dõi đơn hàng 4 bước trực quan</div>
                    </div>
                </div>

                <!-- Cột Phải: Form Đăng nhập -->
                <div class="col-md-7 p-4 p-lg-5 bg-white">
                    <h3 class="font-display fs-2 mb-1">Đăng Nhập</h3>
                    <p class="text-muted small mb-4">Nhập tài khoản của bạn hoặc đăng nhập nhanh qua mạng xã hội.</p>

                    <?php if (isset($_GET['register_success'])): ?>
                        <div class="alert alert-success py-2 small rounded-3">
                            <i class="bi bi-check-circle-fill me-1"></i> Đăng ký thành công! Vui lòng đăng nhập.
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger py-2 small rounded-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?controller=auth&action=login" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold">Địa chỉ Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" placeholder="baller@gmail.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu..." required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-2 fw-bold rounded-pill">
                            Đăng nhập <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <div class="d-flex align-items-center my-3">
                        <hr class="flex-grow-1">
                        <span class="px-2 small text-muted fw-semibold">HOẶC ĐĂNG NHẬP NHANH</span>
                        <hr class="flex-grow-1">
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" class="btn btn-social-google w-100 rounded-pill py-2 btn-sm"
                                    onclick="openSocialModal('google')">
                                <i class="bi bi-google text-danger me-1"></i> Google / Gmail
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-social-facebook w-100 rounded-pill py-2 btn-sm"
                                    onclick="openSocialModal('facebook')">
                                <i class="bi bi-facebook me-1"></i> Facebook
                            </button>
                        </div>
                    </div>

                    <p class="text-center mt-4 mb-0 small text-muted">
                        Chưa có tài khoản? <a href="index.php?controller=auth&action=register" class="fw-bold text-danger text-decoration-none">Đăng ký ngay</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal xác thực Social Login (Sẵn sàng nối OAuth2 khi lên production) -->
<div class="modal fade" id="socialLoginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="socialModalTitle">Đăng nhập nhanh</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?controller=auth&action=socialLogin" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="provider" id="social-provider" value="google">
                    <p class="small text-muted mb-3">
                        Nhập thông tin tài khoản liên kết để đăng nhập ngay (Chế độ giả lập OAuth trên Localhost — tự động tạo tài khoản nếu chưa tồn tại).
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Họ và tên hiển thị</label>
                        <input type="text" name="social_name" class="form-control" placeholder="VD: Nguyen Van A" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Email tài khoản</label>
                        <input type="email" name="social_email" class="form-control" placeholder="example@gmail.com" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Tiếp tục đăng nhập</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openSocialModal(provider) {
    document.getElementById('social-provider').value = provider;
    document.getElementById('socialModalTitle').innerHTML = provider === 'google'
        ? '<i class="bi bi-google text-danger me-2"></i>Đăng nhập bằng Google / Gmail'
        : '<i class="bi bi-facebook text-primary me-2"></i>Đăng nhập bằng Facebook';
    const modal = new bootstrap.Modal(document.getElementById('socialLoginModal'));
    modal.show();
}
</script>
