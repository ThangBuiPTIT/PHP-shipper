<?php
require_once __DIR__ . '/../CONFIG/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../DAL/ShipperDAL.php';
$dal = new ShipperDAL($pdo);
$shippers = $dal->getShippers();

// Đếm thống kê
$totalShippers = count($shippers);
$activeCount = 0;
$busyCount = 0;
foreach ($shippers as $s) {
    if ($s['status'] === 'active') {
        $activeCount++;
    } elseif ($s['status'] === 'busy') {
        $busyCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Người vận chuyển (Shipper)</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; color: white; font-weight: 500; }
        .alert-success { background-color: var(--success-color); }
        .alert-error { background-color: var(--danger-color); }

        .stat-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .stat-icon.purple { background: #ede9fe; color: #7c3aed; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.green { background: #d1fae5; color: #059669; }
        .stat-icon.orange { background: #ffedd5; color: #ea580c; }
        
        .stat-info h3 { font-size: 26px; font-weight: 700; margin-bottom: 2px; }
        .stat-info p { font-size: 13px; color: var(--text-muted); margin: 0; }

        .edit-row input, .edit-row select {
            width: 100%;
            padding: 6px 10px;
            border: 1px solid var(--primary-color);
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: box-shadow 0.2s;
        }
        .edit-row input:focus, .edit-row select:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .shipper-name {
            font-weight: 600;
            color: var(--text-main);
        }
        .shipper-info {
            color: var(--text-muted);
            font-size: 13px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i {
            font-size: 48px;
            color: #d1d5db;
            margin-bottom: 16px;
        }
        .empty-state h3 {
            font-size: 18px;
            color: var(--text-muted);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fa-solid fa-truck"></i> Quản Lý Shipper</h2>
            </div>
            <ul class="nav-links">
                <li><a href="shippers.php" class="active"><i class="fa-solid fa-users"></i> Người vận chuyển</a></li>
            </ul>
            <ul class="nav-links" style="margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <div></div>
                <div class="user-profile">
                    <?php $fullname = !empty($_SESSION['full_name']) ? $_SESSION['full_name'] : ($_SESSION['username'] ?? 'Admin'); ?>
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($fullname) ?>&background=0D8ABC&color=fff" alt="User">
                    <div>
                        <span><?= htmlspecialchars($fullname) ?></span><br>
                        <small style="color: <?= ($_SESSION['role'] ?? '') === 'admin' ? '#f59e0b' : '#10b981' ?>; font-weight: 600; font-size: 11px; text-transform: uppercase;">
                            <?= ($_SESSION['role'] ?? '') === 'admin' ? 'Quản trị viên' : 'Nhân viên' ?>
                        </small>
                    </div>
                </div>
            </header>

            <!-- Stat Cards -->
            <div class="stat-cards">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?= $totalShippers ?></h3>
                        <p>Tổng số shipper</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fa-solid fa-user-check"></i></div>
                    <div class="stat-info">
                        <h3><?= $activeCount ?></h3>
                        <p>Đang rảnh (Hoạt động)</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fa-solid fa-truck-fast"></i></div>
                    <div class="stat-info">
                        <h3><?= $busyCount ?></h3>
                        <p>Đang bận giao hàng</p>
                    </div>
                </div>
            </div>

            <!-- Content Header -->
            <div class="content-header">
                <div class="title">
                    <h1>Danh sách Người vận chuyển</h1>
                    <p>Quản lý hồ sơ, phương tiện, khu vực hoạt động và trạng thái shipper.</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="openAddModal()">
                        <i class="fa-solid fa-plus"></i> Thêm Shipper Mới
                    </button>
                </div>
            </div>

            <!-- Thanh Tìm Kiếm Shipper -->
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <div class="search-box position-relative" style="min-width: 320px;">
                    <span class="position-absolute" style="left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" id="shipperSearchInput" class="form-control ps-5 py-2" placeholder="Tìm kiếm shipper theo tên..." style="border-radius: var(--radius-md); font-size: 14px; border-color: var(--border-color); outline: none;" oninput="filterShippers()">
                </div>
            </div>

            <div class="table-container table-responsive bg-white rounded shadow-sm p-3">
                <table class="table table-hover table-bordered align-middle" id="shipperTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Họ và tên</th>
                            <th>Số điện thoại</th>
                            <th>Phương tiện</th>
                            <th>Khu vực hoạt động</th>
                            <th style="width: 150px;">Trạng thái</th>
                            <th style="width: 180px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="shipperTableBody">
                        <?php if ($totalShippers > 0): ?>
                            <?php foreach ($shippers as $ship): ?>
                                <tr id="row-<?= $ship['shipper_id'] ?>" class="category-row">
                                    <!-- Cột hiển thị bình thường -->
                                    <td class="display-cell">#<?= $ship['shipper_id'] ?></td>
                                    <td class="display-cell">
                                        <span class="shipper-name"><?= htmlspecialchars($ship['shipper_name']) ?></span>
                                    </td>
                                    <td class="display-cell">
                                        <span class="shipper-info"><i class="fa-solid fa-phone me-1 text-muted"></i><?= htmlspecialchars($ship['phone']) ?></span>
                                    </td>
                                    <td class="display-cell">
                                        <span class="badge bg-secondary"><?= htmlspecialchars($ship['vehicle']) ?></span>
                                    </td>
                                    <td class="display-cell">
                                        <span class="shipper-info"><?= htmlspecialchars($ship['area'] ?? 'Chưa xác định') ?></span>
                                    </td>
                                    <td class="display-cell">
                                        <?php if ($ship['status'] === 'active'): ?>
                                            <span class="status-badge status-active"><i class="fa-solid fa-circle-dot me-1"></i>Hoạt động</span>
                                        <?php elseif ($ship['status'] === 'busy'): ?>
                                            <span class="status-badge status-busy"><i class="fa-solid fa-truck me-1"></i>Đang bận</span>
                                        <?php else: ?>
                                            <span class="status-badge status-inactive"><i class="fa-solid fa-circle-xmark me-1"></i>Ngoại tuyến</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="display-cell action-btns">
                                        <button class="btn btn-icon" title="Chi tiết đơn hàng" 
                                            onclick="showShipperDetails(<?= $ship['shipper_id'] ?>, '<?= htmlspecialchars($ship['shipper_name']) ?>', '<?= htmlspecialchars($ship['phone']) ?>', '<?= htmlspecialchars($ship['vehicle']) ?>', '<?= htmlspecialchars($ship['area'] ?? '') ?>')">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <button class="btn btn-icon" title="Sửa" 
                                            onclick="startEdit(<?= $ship['shipper_id'] ?>, '<?= htmlspecialchars($ship['shipper_name']) ?>', '<?= htmlspecialchars($ship['phone']) ?>', '<?= htmlspecialchars($ship['vehicle']) ?>', '<?= htmlspecialchars($ship['area'] ?? '') ?>', '<?= htmlspecialchars($ship['status']) ?>')">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                        <button class="btn btn-danger btn-sm" title="Xóa"
                                            onclick="deleteShipper(<?= $ship['shipper_id'] ?>, '<?= htmlspecialchars($ship['shipper_name']) ?>')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Cột chế độ chỉnh sửa inline -->
                                    <td class="edit-cell" style="display:none;">#<?= $ship['shipper_id'] ?></td>
                                    <td class="edit-cell" style="display:none;">
                                        <input type="text" id="editName-<?= $ship['shipper_id'] ?>" value="<?= htmlspecialchars($ship['shipper_name']) ?>">
                                    </td>
                                    <td class="edit-cell" style="display:none;">
                                        <input type="text" id="editPhone-<?= $ship['shipper_id'] ?>" value="<?= htmlspecialchars($ship['phone']) ?>">
                                    </td>
                                    <td class="edit-cell" style="display:none;">
                                        <select id="editVehicle-<?= $ship['shipper_id'] ?>">
                                            <option value="Xe máy" <?= $ship['vehicle'] === 'Xe máy' ? 'selected' : '' ?>>Xe máy</option>
                                            <option value="Ô tô" <?= $ship['vehicle'] === 'Ô tô' ? 'selected' : '' ?>>Ô tô</option>
                                            <option value="Xe điện" <?= $ship['vehicle'] === 'Xe điện' ? 'selected' : '' ?>>Xe điện</option>
                                            <option value="Xe đạp" <?= $ship['vehicle'] === 'Xe đạp' ? 'selected' : '' ?>>Xe đạp</option>
                                        </select>
                                    </td>
                                    <td class="edit-cell" style="display:none;">
                                        <input type="text" id="editArea-<?= $ship['shipper_id'] ?>" value="<?= htmlspecialchars($ship['area'] ?? '') ?>">
                                    </td>
                                    <td class="edit-cell" style="display:none;">
                                        <select id="editStatus-<?= $ship['shipper_id'] ?>">
                                            <option value="active" <?= $ship['status'] === 'active' ? 'selected' : '' ?>>Hoạt động (Rảnh)</option>
                                            <option value="busy" <?= $ship['status'] === 'busy' ? 'selected' : '' ?>>Đang bận</option>
                                            <option value="inactive" <?= $ship['status'] === 'inactive' ? 'selected' : '' ?>>Ngoại tuyến</option>
                                        </select>
                                    </td>
                                    <td class="edit-cell action-btns" style="display:none;">
                                        <button class="btn btn-primary btn-sm" onclick="saveEdit(<?= $ship['shipper_id'] ?>)">
                                            <i class="fa-solid fa-check"></i> Lưu
                                        </button>
                                        <button class="btn btn-secondary btn-sm" onclick="cancelEdit(<?= $ship['shipper_id'] ?>)">
                                            <i class="fa-solid fa-xmark"></i> Hủy
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr id="emptyRow">
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-folder-open"></i>
                                        <h3>Chưa có người vận chuyển nào trong hệ thống</h3>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal Thêm Shipper Mới -->
    <div class="modal-overlay" id="addModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5><i class="fa-solid fa-plus" style="color: var(--primary-color); margin-right: 8px;"></i> Thêm Người Vận Chuyển Mới</h5>
                <button class="close-btn" onclick="closeAddModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="addShipperName">Họ và tên <span style="color: var(--danger-color);">*</span></label>
                    <input type="text" id="addShipperName" placeholder="Nhập họ và tên shipper...">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="addPhone">Số điện thoại <span style="color: var(--danger-color);">*</span></label>
                        <input type="text" id="addPhone" placeholder="Nhập số điện thoại...">
                    </div>
                    <div class="form-group">
                        <label for="addVehicle">Phương tiện</label>
                        <select id="addVehicle">
                            <option value="Xe máy">Xe máy</option>
                            <option value="Ô tô">Ô tô</option>
                            <option value="Xe điện">Xe điện</option>
                            <option value="Xe đạp">Xe đạp</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="addArea">Khu vực hoạt động</label>
                        <input type="text" id="addArea" placeholder="Ví dụ: Quận 1, TP.HCM...">
                    </div>
                    <div class="form-group">
                        <label for="addStatus">Trạng thái ban đầu</label>
                        <select id="addStatus">
                            <option value="active">Hoạt động (Rảnh)</option>
                            <option value="busy">Đang bận</option>
                            <option value="inactive">Ngoại tuyến</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeAddModal()">Hủy</button>
                <button class="btn btn-primary" onclick="addShipper()">
                    <i class="fa-solid fa-plus"></i> Thêm Shipper
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Xem Chi Tiết Shipper & Đơn Hàng Đã Giao -->
    <div class="modal-overlay" id="detailsModal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h5><i class="fa-solid fa-clipboard-list" style="color: var(--primary-color); margin-right: 8px;"></i> Chi Tiết Giao Hàng & Đơn Hàng</h5>
                <button class="close-btn" onclick="closeDetailsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Thông tin shipper -->
                <div class="row mb-4 p-3 bg-light rounded align-items-center mx-0 border">
                    <div class="col-md-7 px-0">
                        <h6 class="text-uppercase text-muted fw-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Nhân viên vận chuyển</h6>
                        <h4 id="detShipperName" class="fw-bold text-primary mb-1">--</h4>
                        <p class="mb-0 text-muted" id="detShipperInfo" style="font-size: 13px;">
                            <i class="fa-solid fa-phone me-1"></i> -- | 
                            <i class="fa-solid fa-truck me-1"></i> -- | 
                            <i class="fa-solid fa-location-dot me-1"></i> --
                        </p>
                    </div>
                    <div class="col-md-5 text-md-end px-0 mt-2 mt-md-0">
                        <div class="d-inline-block text-start p-2 px-3 bg-white rounded shadow-sm border">
                            <span class="text-muted d-block text-uppercase fw-semibold" style="font-size: 10px;">Tổng tiền đã giao</span>
                            <span class="fw-bold text-success fs-5" id="detTotalEarnings">0 đ</span>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3 d-flex align-items-center text-secondary" style="font-size: 14px;">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i> LỊCH SỬ ĐƠN HÀNG ĐÃ GIAO
                </h6>

                <!-- Container danh sách đơn hàng -->
                <div id="detOrdersContainer" style="max-height: 400px; overflow-y: auto; padding-right: 8px;">
                    <!-- Dữ liệu đơn hàng sẽ được tải qua AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeDetailsModal()">Đóng</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API_URL = '../API/ShipperAPI.php';

        function openAddModal() {
            document.getElementById('addShipperName').value = '';
            document.getElementById('addPhone').value = '';
            document.getElementById('addVehicle').value = 'Xe máy';
            document.getElementById('addArea').value = '';
            document.getElementById('addStatus').value = 'active';
            
            document.getElementById('addModal').classList.add('show');
            setTimeout(() => document.getElementById('addShipperName').focus(), 300);
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.remove('show');
        }

        // Gọi API thêm shipper
        async function addShipper() {
            const name = document.getElementById('addShipperName').value.trim();
            const phone = document.getElementById('addPhone').value.trim();
            const vehicle = document.getElementById('addVehicle').value;
            const area = document.getElementById('addArea').value.trim();
            const status = document.getElementById('addStatus').value;

            if (!name || !phone) {
                alert('Vui lòng điền họ tên và số điện thoại!');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('shipper_name', name);
            formData.append('phone', phone);
            formData.append('vehicle', vehicle);
            formData.append('area', area);
            formData.append('status', status);

            try {
                const response = await fetch(API_URL, { method: 'POST', body: formData });
                const data = await response.json();

                if (data.status === 'success') {
                    alert(data.message);
                    closeAddModal();
                    location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Lỗi kết nối máy chủ!');
            }
        }

        // Bật chế độ sửa inline
        function startEdit(id, name, phone, vehicle, area, status) {
            // Tắt các dòng đang sửa khác (nếu có)
            document.querySelectorAll('.category-row').forEach(row => {
                row.querySelectorAll('.display-cell').forEach(c => c.style.display = '');
                row.querySelectorAll('.edit-cell').forEach(c => c.style.display = 'none');
                row.classList.remove('edit-row');
            });

            const row = document.getElementById('row-' + id);
            row.querySelectorAll('.display-cell').forEach(c => c.style.display = 'none');
            row.querySelectorAll('.edit-cell').forEach(c => c.style.display = '');
            row.classList.add('edit-row');

            document.getElementById('editName-' + id).focus();
        }

        // Hủy chỉnh sửa inline
        function cancelEdit(id) {
            const row = document.getElementById('row-' + id);
            row.querySelectorAll('.display-cell').forEach(c => c.style.display = '');
            row.querySelectorAll('.edit-cell').forEach(c => c.style.display = 'none');
            row.classList.remove('edit-row');
        }

        // Lưu dữ liệu cập nhật inline
        async function saveEdit(id) {
            const name = document.getElementById('editName-' + id).value.trim();
            const phone = document.getElementById('editPhone-' + id).value.trim();
            const vehicle = document.getElementById('editVehicle-' + id).value;
            const area = document.getElementById('editArea-' + id).value.trim();
            const status = document.getElementById('editStatus-' + id).value;

            if (!name || !phone) {
                alert('Họ tên và số điện thoại không được để trống!');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'update');
            formData.append('shipper_id', id);
            formData.append('shipper_name', name);
            formData.append('phone', phone);
            formData.append('vehicle', vehicle);
            formData.append('area', area);
            formData.append('status', status);

            try {
                const response = await fetch(API_URL, { method: 'POST', body: formData });
                const data = await response.json();

                if (data.status === 'success') {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Lỗi kết nối máy chủ!');
            }
        }

        // Gọi API xóa shipper
        async function deleteShipper(id, name) {
            if (!confirm('Bạn có chắc chắn muốn xóa shipper ' + name + ' khỏi hệ thống?')) return;

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('shipper_id', id);

            try {
                const response = await fetch(API_URL, { method: 'POST', body: formData });
                const data = await response.json();

                if (data.status === 'success') {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Lỗi kết nối máy chủ!');
            }
        }

        // Xem chi tiết shipper và danh sách đơn hàng đã giao
        function showShipperDetails(id, name, phone, vehicle, area) {
            document.getElementById('detShipperName').textContent = name;
            document.getElementById('detShipperInfo').innerHTML = `
                <i class="fa-solid fa-phone me-1"></i> ${phone} | 
                <i class="fa-solid fa-truck me-1"></i> <span class="badge bg-secondary">${vehicle}</span> | 
                <i class="fa-solid fa-location-dot me-1"></i> ${area || 'Chưa xác định'}
            `;
            
            document.getElementById('detTotalEarnings').textContent = 'Đang tải...';
            document.getElementById('detOrdersContainer').innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Đang tải...</span>
                    </div>
                </div>
            `;
            
            document.getElementById('detailsModal').classList.add('show');
            fetchDeliveredOrders(id);
        }

        function closeDetailsModal() {
            document.getElementById('detailsModal').classList.remove('show');
        }

        async function fetchDeliveredOrders(shipperId) {
            const formData = new FormData();
            formData.append('action', 'get_delivered_orders');
            formData.append('shipper_id', shipperId);

            try {
                const response = await fetch(API_URL, { method: 'POST', body: formData });
                const data = await response.json();

                if (data.status === 'success') {
                    renderDeliveredOrders(data.orders);
                } else {
                    document.getElementById('detOrdersContainer').innerHTML = `
                        <div class="alert alert-danger">${data.message}</div>
                    `;
                    document.getElementById('detTotalEarnings').textContent = '0 đ';
                }
            } catch (error) {
                document.getElementById('detOrdersContainer').innerHTML = `
                    <div class="alert alert-danger">Lỗi kết nối máy chủ!</div>
                `;
                document.getElementById('detTotalEarnings').textContent = '0 đ';
            }
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
        }

        function renderDeliveredOrders(orders) {
            const container = document.getElementById('detOrdersContainer');
            let totalEarnings = 0;

            if (orders.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5 border rounded bg-light">
                        <i class="fa-solid fa-box-open fs-1 text-muted mb-3 d-block"></i>
                        <span class="text-muted">Shipper này chưa giao đơn hàng nào hoàn thành.</span>
                    </div>
                `;
                document.getElementById('detTotalEarnings').textContent = formatCurrency(0);
                return;
            }

            let html = '';
            orders.forEach(order => {
                totalEarnings += order.total_amount;
                
                let orderDate = order.order_date;
                try {
                    const date = new Date(order.order_date);
                    orderDate = date.toLocaleString('vi-VN');
                } catch(e) {}

                let itemsHtml = '';
                order.items.forEach(item => {
                    itemsHtml += `
                        <tr>
                            <td>${item.product_name}</td>
                            <td class="text-center">${item.quantity}</td>
                            <td class="text-end">${formatCurrency(item.unit_price)}</td>
                            <td class="text-end fw-semibold">${formatCurrency(item.subtotal)}</td>
                        </tr>
                    `;
                });

                html += `
                    <div class="card mb-3 border shadow-sm">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                            <div>
                                <strong class="text-primary">Đơn hàng #${order.order_id}</strong>
                                <span class="text-muted ms-2" style="font-size: 12px;">
                                    <i class="fa-regular fa-calendar me-1"></i> ${orderDate}
                                </span>
                            </div>
                            <span class="status-badge status-active">
                                <i class="fa-solid fa-circle-check me-1"></i>Đã giao thành công
                            </span>
                        </div>
                        <div class="card-body p-3" style="font-size: 13px;">
                            <div class="mb-3 p-2 bg-light rounded border">
                                <span class="text-muted text-uppercase fw-semibold d-block mb-1" style="font-size: 10px;">Thông tin nhận hàng</span>
                                <strong>${order.customer_name}</strong> - ${order.customer_phone || 'Không có SĐT'} <br>
                                <span class="text-muted"><i class="fa-solid fa-location-dot me-1"></i> ${order.customer_address}</span>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0 mt-2 border-top align-middle" style="font-size: 13px;">
                                    <thead>
                                        <tr class="text-muted" style="font-size: 11px;">
                                            <th>Sản phẩm</th>
                                            <th class="text-center" style="width: 60px;">SL</th>
                                            <th class="text-end" style="width: 120px;">Đơn giá</th>
                                            <th class="text-end" style="width: 130px;">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${itemsHtml}
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-top">
                                            <td colspan="3" class="text-end fw-bold">Tổng giá trị đơn:</td>
                                            <td class="text-end fw-bold text-danger fs-6">${formatCurrency(order.total_amount)}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            document.getElementById('detTotalEarnings').textContent = formatCurrency(totalEarnings);
        }

        // Tìm kiếm shipper theo tên (Real-time Filtering)
        function filterShippers() {
            const query = document.getElementById('shipperSearchInput').value.trim().toLowerCase();
            const rows = document.querySelectorAll('#shipperTableBody tr.category-row');
            let hasVisibleRows = false;

            rows.forEach(row => {
                const nameSpan = row.querySelector('.shipper-name');
                if (nameSpan) {
                    const name = nameSpan.textContent.toLowerCase();
                    if (name.includes(query)) {
                        row.style.display = '';
                        hasVisibleRows = true;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });

            // Hiển thị dòng thông báo nếu không tìm thấy kết quả nào
            let noResultRow = document.getElementById('noShipperResultRow');
            if (!hasVisibleRows) {
                if (!noResultRow) {
                    noResultRow = document.createElement('tr');
                    noResultRow.id = 'noShipperResultRow';
                    noResultRow.innerHTML = `
                        <td colspan="7" class="text-center py-5 text-muted bg-light">
                            <i class="fa-solid fa-user-slash fs-2 mb-2 d-block text-secondary"></i>
                            <span>Không tìm thấy shipper nào trùng khớp với từ khóa.</span>
                        </td>
                    `;
                    document.getElementById('shipperTableBody').appendChild(noResultRow);
                }
            } else {
                if (noResultRow) {
                    noResultRow.remove();
                }
            }
        }
    </script>
</body>
</html>
