<div class="row justify-content-center my-4">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="row g-0">
                <!-- Cột Trái -->
                <div class="col-md-4 d-none d-md-flex flex-column justify-content-between p-4 text-white"
                     style="background: linear-gradient(160deg, #0f131a 0%, #1e293b 60%, #c2410c 100%);">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-3">JOIN THE TEAM</span>
                        <h2 class="font-display display-5 mb-2">TẠO TÀI KHOẢN BALLER</h2>
                        <p class="small text-white-50">Điền thông tin để đặt hàng nhanh hơn và nhận tư vấn giày đúng vị trí thi đấu của bạn.</p>
                    </div>
                    <div class="small text-white-50">
                        <div><i class="bi bi-shield-check text-warning me-2"></i>Bảo mật thông tin tuyệt đối</div>
                        <div><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Thanh toán nhanh 1 chạm</div>
                    </div>
                </div>

                <!-- Cột Phải: Form Đăng ký đầy đủ thông tin -->
                <div class="col-md-8 p-4 p-lg-5 bg-white">
                    <h3 class="font-display fs-2 mb-1">Đăng Ký Thành Viên</h3>
                    <p class="text-muted small mb-3">Nhập đầy đủ thông tin cá nhân bên dưới.</p>

                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger py-2 small rounded-3">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?controller=auth&action=register" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-bold">Họ và tên *</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" placeholder="Nguyễn Văn A" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-bold">Số điện thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone"
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="090x xxx xxx">
                            </div>
                            <div class="col-md-7">
                                <label for="email" class="form-label small fw-bold">Địa chỉ Email *</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" placeholder="baller@gmail.com" required>
                            </div>
                            <div class="col-md-5">
                                <label for="playstyle" class="form-label small fw-bold">Vị trí chơi bóng</label>
                                <select class="form-select" id="playstyle" name="playstyle">
                                    <option value="All-Around">All-Around (Toàn diện)</option>
                                    <option value="Point Guard (PG)">Point Guard (PG)</option>
                                    <option value="Shooting Guard (SG)">Shooting Guard (SG)</option>
                                    <option value="Small Forward (SF)">Small Forward (SF)</option>
                                    <option value="Power Forward (PF)">Power Forward (PF)</option>
                                    <option value="Center (C)">Center (C)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label small fw-bold">Địa chỉ giao hàng mặc định</label>
                                <input type="text" class="form-control" id="address" name="address"
                                       value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" placeholder="Số nhà, tên đường, phường/xã, quận/huyện...">
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-bold">Mật khẩu (ít nhất 8 ký tự) *</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label small fw-bold">Xác nhận mật khẩu *</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold rounded-pill mt-4">
                            <i class="bi bi-person-plus-fill me-1"></i> Tạo tài khoản ngay
                        </button>
                    </form>

                    <p class="text-center mt-3 mb-0 small text-muted">
                        Đã có tài khoản? <a href="index.php?controller=auth&action=login" class="fw-bold text-danger text-decoration-none">Đăng nhập tại đây</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
