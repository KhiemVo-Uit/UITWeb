<?php ob_start(); ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <i class="bi bi-people"></i> Quản lý người dùng
        </h1>
        <a href="<?= BASE_URL ?>/admin/add-user" class="btn btn-success">
            <i class="bi bi-person-plus"></i> Thêm người dùng
        </a>
    </div>
    
    <?php if (!empty($users)): ?>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>SĐT</th>
                                <th>Vai trò</th>
                                <th>Ngày tạo</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-circle fs-4 me-2 text-muted"></i>
                                            <strong><?= htmlspecialchars($user['fullname']) ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="bi bi-envelope"></i> 
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>
                                    <td>
                                        <i class="bi bi-telephone"></i> 
                                        <?= htmlspecialchars($user['phone']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>">
                                            <?= $user['role'] === 'admin' ? 'Admin' : 'Khách hàng' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                                    <td class="text-end">
                                        <a href="<?= BASE_URL ?>/admin/edit-user/<?= $user['id'] ?>" 
                                           class="btn btn-sm btn-primary me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="<?= BASE_URL ?>/admin/delete-user/<?= $user['id'] ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Chưa có người dùng nào
        </div>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
$title = 'Quản lý người dùng - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
