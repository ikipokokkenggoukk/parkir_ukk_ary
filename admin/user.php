<section id="user" class="admin-data-section">
    <div class="admin-section-heading">
        <h2>User</h2>
    </div>

    <form class="crud-form" method="post" action="action.php">
        <input type="hidden" name="aksi" value="user_tambah">
        <input name="nama_lengkap" placeholder="Nama lengkap" required>
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="owner">Owner</option>
        </select>
        <button class="btn-submit" type="submit">Tambah</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($userRows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                        <td><?= $row['status_aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
                        <td>
                            <?php if ((int) $row['id_user'] !== (int) $_SESSION['user_id']): ?>
                                <a class="table-delete"
                                   href="action.php?hapus=user&id=<?= $row['id_user'] ?>"
                                   onclick="return confirm('Hapus user?')">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
