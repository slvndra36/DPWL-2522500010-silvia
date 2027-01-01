<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';

$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$rupiah = static fn($nilai): string => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
$tanggal = static fn(string $nilai): string => date('d-m-Y', strtotime($nilai));
?>
<style>
    .cetak-box { background: #fff; padding: 20px 9% 30px; }
    .cetak-judul { text-align: center; margin-bottom: 25px; }
    .cetak-judul h2 { margin: 0 0 6px; font-weight: 700; }
    .cetak-ringkasan { display: flex; gap: 15px; margin-bottom: 10px; }
    .cetak-ringkasan div { flex: 1; border: 1px solid #555; padding: 10px; }
    .cetak-ringkasan strong { display: block; font-size: 17px; margin-top: 4px; }
    .cetak-tabel > thead > tr > th,
    .cetak-tabel > tbody > tr > td { border: 1px solid #555 !important; }
    .cetak-tabel > thead > tr > th { background: #f4f4f4; }
    .cetak-aksi { text-align: center; margin-top: 25px; }

    @media print {
        @page { size: A4 landscape; margin: 12mm; }
        .main-header, .main-sidebar, .main-footer, .control-sidebar,
        .control-sidebar-bg, .cetak-aksi { display: none !important; }
        html, body, .wrapper { height: auto !important; min-height: 0 !important; background: #fff !important; }
        .content-wrapper { margin: 0 !important; min-height: 0 !important; background: #fff !important; }
        .content, .cetak-box { padding: 0 !important; margin: 0 !important; }
        .table-responsive { overflow: visible !important; border: 0 !important; }
        .cetak-tabel { font-size: 11px; }
        .cetak-tabel thead { display: table-header-group; }
        .cetak-tabel tr { page-break-inside: avoid; }
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="cetak-box">
            <div class="cetak-judul">
                <h2>LAPORAN SEWA KENDARAAN</h2>
                <div>Rekapitulasi transaksi penyewaan kendaraan</div>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <strong>Laporan belum dapat dicetak.</strong>
                    <ul><?php foreach ($errors as $pesan): ?><li><?= $e($pesan) ?></li><?php endforeach; ?></ul>
                </div>
            <?php else: ?>
                <p><strong>Periode:</strong> <?= $e($tanggal($filter['tanggal_mulai'])) ?> s.d. <?= $e($tanggal($filter['tanggal_selesai'])) ?></p>

                <div class="cetak-ringkasan">
                    <div>Total Pembayaran Sewa (Valid)<strong><?= $rupiah($total_pembayaran_sewa ?? 0) ?></strong></div>
                    <div>Total Denda<strong><?= $rupiah($total_denda ?? 0) ?></strong></div>
                    <div>Jumlah Transaksi<strong><?= count($laporan) ?> transaksi</strong></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered cetak-tabel">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Sewa</th>
                                <th>Penyewa</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Waktu Ambil</th>
                                <th>Jumlah Kendaraan</th>
                                <th>Status</th>
                                <th>Pembayaran Valid</th>
                                <th>Total Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$laporan): ?>
                                <tr><td colspan="10" class="text-center">Tidak terdapat transaksi sewa pada periode yang dipilih.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($laporan as $i => $baris): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= $e($baris['kode_sewa'] ?? '') ?></td>
                                    <td><?= $e($baris['nm_lngkp'] ?? '') ?><br><small><?= $e($baris['user_plg'] ?? '') ?></small></td>
                                    <td><?= $e($baris['tgl_mulai'] ?? '') ?></td>
                                    <td><?= $e($baris['tgl_selesai'] ?? '') ?></td>
                                    <td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
                                    <td class="text-center"><?= (int) ($baris['jumlah_kendaraan'] ?? 0) ?></td>
                                    <td><?= $e($baris['status_sewa'] ?? '') ?></td>
                                    <td class="text-right"><?= $rupiah($baris['total_pembayaran_valid'] ?? 0) ?></td>
                                    <td class="text-right"><?= $rupiah($baris['total_denda'] ?? 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div class="cetak-aksi">
                <?php if (!$errors): ?>
                    <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Cetak / Simpan sebagai PDF</button>
                <?php endif; ?>
                <a href="<?= $e(site_url('admin/laporan/sewa') . '?' . http_build_query($filter)) ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali ke Laporan</a>
            </div>
        </div>
    </section>
</div>
<?php require APPPATH . '/views/templates/footer.php'; ?>