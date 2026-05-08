<?php include 'controller.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Keluar Masuk Barang - Bengkel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="wrap">
            <h1>Keluar Masuk Barang - Bengkel</h1>
            <div class="muted">Sistem Inventaris Berbasis PHP & PostgreSQL</div>
        </div>
    </header>

    <main class="wrap">
        <?php if ($error): ?><div class="card" style="color:red; margin-bottom:10px"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="card" style="color:green; margin-bottom:10px"><?= $success ?></div><?php endif; ?>

        <div class="grid two">
            <section class="card">
                <h2 style="margin-top:0"><?= ($action === 'edit') ? 'Edit Transaksi' : 'Tambah Transaksi' ?></h2>
                <form method="POST" action="?action=<?= ($action === 'edit') ? 'edit' : 'create' ?>">
                    <?php if($action === 'edit' && isset($edit_data['id'])): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php endif; ?>

                    <div style="margin-bottom:10px">
                        <label>Jenis</label>
                        <select name="type">
                            <option value="in" <?= (($edit_data['jenis']??'') == 'in') ? 'selected' : '' ?>>Masuk</option>
                            <option value="out" <?= (($edit_data['jenis']??'') == 'out') ? 'selected' : '' ?>>Keluar</option>
                        </select>
                    </div>

                    <div style="margin-bottom:10px">
                        <label>Nama Barang</label>
                        <input name="itemName" required value="<?= htmlspecialchars($edit_data['nama_barang'] ?? '') ?>">
                    </div> 

                    <div style="margin-bottom:10px">
                        <label>Harga Barang (Satuan)</label>
                        <input name="price" type="number" required value="<?= $edit_data['harga'] ?? 0 ?>">
                    </div>

                    <div style="display:flex; gap:10px; margin-bottom:10px">
                        <div style="flex:1">
                            <label>Jumlah</label>
                            <input name="qty" type="number" min="1" value="<?= $edit_data['jumlah'] ?? 1 ?>" required>
                        </div>
                    
                        <div style="width:160px">
                            <label>Tanggal</label>
                            <input name="date" type="date" value="<?= $edit_data['tanggal'] ?? date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div style="margin-bottom:10px">
                        <label>Catatan</label>
                        <textarea name="note" rows="2"><?= htmlspecialchars($edit_data['catatan'] ?? '') ?></textarea>
                    </div>

                    <button type="submit"><?= ($action === 'edit') ? 'Update Transaksi' : 'Simpan Transaksi' ?></button>
                    <?php if($action === 'edit'): ?>
                        <a href="index.php" style="margin-left:10px; text-decoration:none; color:gray">Batal</a>
                    <?php endif; ?>
                </form>
            </section>

            <aside class="card">
                <h3 style="margin-top:0">Ringkasan Stok</h3>
                <table width="100%">
                    <thead><tr><th>Nama Barang</th><th>Stok</th></tr></thead>
                    <tbody>
                        <?php
                        $stok = [];
                        if (isset($transaksi_list)) {
                            foreach ($transaksi_list as $t) {
                                $nama = strtolower($t['nama_barang']);
                                if (!isset($stok[$nama])) $stok[$nama] = ['ori' => $t['nama_barang'], 'qty' => 0];
                                $stok[$nama]['qty'] += ($t['jenis'] == 'in' ? $t['jumlah'] : -$t['jumlah']);
                            }
                        }
                        foreach ($stok as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['ori']) ?></td>
                            <td><strong><?= $s['qty'] ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </aside>
        </div>

        <div class="card" style="margin-top:18px">
            <h3 style="margin-top:0">Daftar Transaksi Terkini</h3>
            <table id="txTable">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($transaksi_list)): foreach ($transaksi_list as $row): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= ($row['jenis'] == 'in') ? 'Masuk' : 'Keluar' ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td>Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.') ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td><?= htmlspecialchars($row['catatan'] ?? '') ?></td>
                        <td class="actions">
                            <a href="?action=edit&id=<?= $row['id'] ?>"><button style="padding:4px 8px">Edit</button></a>
                            <a href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">
                                <button style="padding:4px 8px; background:#ef4444">Hapus</button>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>