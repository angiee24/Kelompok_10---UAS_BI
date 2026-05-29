<?php
/**
 * @var array $users 
 */
?>

<div class="dashboard-header" style="margin-bottom: 24px;">
    <h1 style="color: #0f172a; margin-bottom: 8px;">Data Nasabah</h1>
    <p style="color: #64748b;">Kelola data nasabah yang terdaftar di sistem BlueBank.</p>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="chart-card glass-card">
        <div class="data-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Role</th>
                        <th>Tgl Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><strong>#<?= $user['id'] ?></strong></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                        <td><span class="badge badge-<?= $user['role'] == 'admin' ? 'info' : 'success' ?>"><?= ucfirst($user['role']) ?></span></td>
                        <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= BASE_URL ?>/admin/nasabah/<?= $user['id'] ?>" class="btn-icon view" title="Detail Nasabah"><i class="fa fa-eye"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
