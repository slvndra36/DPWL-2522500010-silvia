<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';
$daftarPelunasan = $daftarPelunasan ?? [];
$flash = $flash ?? null;
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<style>
    /* Memastikan area konten AdminLTE tetap terang, penuh, dan tidak bergeser keluar layar */
    .wrapper {
        overflow-x: hidden;
    }
    .content-wrapper {
        background-color: #ecf0f5 !important;
        min-height: calc(100vh - 101px);
    }
    .table-pelunasan th,
    .table-pelunasan td {
        vertical-align: middle !important;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Pelunasan Transaksi
            <small>Daftar transaksi dengan sisa kewajiban pembayaran</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Pelunasan Transaksi</li>
        </ol>
    </section>

    <section class="content">
        <?php if (is_array($flash) && !empty($flash['message'])): ?>
            <?php
            $jenisFlash = ($flash['type'] ?? '') === 'success'
                ? 'success'
                : (($flash['type'] ?? '') === 'info' ? 'info' : 'danger');
            ?>
            <div class="alert alert-<?= $e($jenisFlash) ?> alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?= $e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Transaksi yang Dapat Diproses Pelunasannya</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-pelunasan">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 40px;">No.</th>
                                <th>Kode Sewa</th>
                                <th>Penyewa</th>
                                <th>No. HP</th>
                                <th>Periode Sewa</th>
                                <th class="text-center">Status</th>
                                <th class="text-right">Total Transaksi</th>
                                <th class="text-right">Total Terbayar</th>
                                <th class="text-right">Sisa Kewajiban</th>
                                <th class="text-center" style="width: 115px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$daftarPelunasan): ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted">
                                        Tidak ada transaksi yang memiliki sisa kewajiban untuk dilunasi.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($daftarPelunasan as $i => $item): ?>
                                    <?php $sisa = (int) ($item['sisa_kewajiban'] ?? 0); ?>
                                    <tr>
                                        <td class="text-center"><?= (int) $i + 1 ?></td>
                                        <td><strong><?= $e($item['kode_sewa'] ?? '') ?></strong></td>
                                        <td>
                                            <?= $e($item['nm_lngkp'] ?? '') ?><br>
                                            <small class="text-muted"><?= $e($item['user_plg'] ?? '') ?></small>
                                        </td>
                                        <td><?= $e($item['no_hp'] ?? '') ?></td>
                                        <td>
                                            <?= $e($item['tgl_mulai'] ?? '') ?><br>
                                            <small class="text-muted">s.d. <?= $e($item['tgl_selesai'] ?? '') ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="label label-info"><?= $e($item['status_sewa'] ?? '') ?></span>
                                            <?php if ($sisa === 0): ?>
                                                <br><span class="label label-success" style="display: inline-block; margin-top: 4px;">Lunas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            Rp <?= number_format((int) ($item['total_transaksi'] ?? 0), 0, ',', '.') ?>
                                        </td>
                                        <td class="text-right">
                                            Rp <?= number_format((int) ($item['total_terbayar'] ?? 0), 0, ',', '.') ?>
                                        </td>
                                        <td class="text-right">
                                            <strong class="<?= $sisa === 0 ? 'text-success' : 'text-danger' ?>">
                                                Rp <?= number_format($sisa, 0, ',', '.') ?>
                                            </strong>
                                        </td>
                                        <td class="text-center">
                                            <a class="btn btn-primary btn-xs"
                                               href="<?= $e(site_url('admin/pembayaran/pelunasan/' . str_replace('/', '~', (string) ($item['kode_sewa'] ?? '')))) ?>">
                                                <i class="fa fa-search"></i> Detail / Proses
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>