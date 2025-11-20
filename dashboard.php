<?php
session_start();

// pastikan login
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

// definisi 5 produk (kode, nama, harga dalam rupiah integer)
$products = [
    ['kode'=>'BRG001','nama'=>'Beras 5kg','harga'=>45000],
    ['kode'=>'BRG002','nama'=>'Gula 1kg','harga'=>12000],
    ['kode'=>'BRG003','nama'=>'Minyak 1L','harga'=>18000],
    ['kode'=>'BRG004','nama'=>'Telur 1 lusin','harga'=>22000],
    ['kode'=>'BRG005','nama'=>'Sarden','harga'=>10000],
];

// Logika penjualan random:
// - Pilih antara 1 sampai 5 item untuk ditampilkan (random)
// - Untuk setiap item pilih produk random dan jumlah pembelian random 1..5
// Gunakan array untuk menyimpan detail pembelian
$purchaseList = [];
$selectedCount = rand(3,5); // tampilkan 3-5 baris agar menarik

for ($i = 0; $i < $selectedCount; $i++) {
    $p = $products[array_rand($products)];
    // jika produk sama sudah ada, tambahkan jumlah
    $found = false;
    foreach ($purchaseList as &$item) {
        if ($item['kode'] === $p['kode']) {
            $item['jumlah'] += rand(1,5);
            $item['total'] = $item['jumlah'] * $item['harga'];
            $found = true;
            break;
        }
    }
    unset($item);
    if (!$found) {
        $jumlah = rand(1,5);
        $purchaseList[] = [
            'kode' => $p['kode'],
            'nama' => $p['nama'],
            'harga' => $p['harga'],
            'jumlah' => $jumlah,
            'total' => $p['harga'] * $jumlah
        ];
    }
}

// Hitung total belanja (grand total)
$grandTotal = 0;
foreach ($purchaseList as $it) {
    $grandTotal += $it['total'];
}

// Hitung diskon sesuai ketentuan:
// jika total < 50.000 -> diskon 5%
// jika total antara 50.000 - 100.000 -> diskon 10%
// jika total > 100.000 -> diskon 15%
$diskon_persen = 0;
if ($grandTotal < 50000) {
    $diskon_persen = 5;
} elseif ($grandTotal <= 100000) {
    $diskon_persen = 10;
} else {
    $diskon_persen = 15;
}
$diskon_nominal = round($grandTotal * ($diskon_persen / 100));
$total_bayar = $grandTotal - $diskon_nominal;

function rp($n){
    return 'Rp '.number_format($n,0,',','.');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard - POLGAN MART</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;margin:0;padding:20px}
    .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
    .card{background:#fff;padding:18px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.05)}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #ececec;text-align:left}
    th{background:#f8fbff;color:#333}
    .right{text-align:right}
    .small{font-size:13px;color:#666}
    .logout{background:#fff;border:1px solid #ccc;padding:6px 10px;border-radius:6px;text-decoration:none;color:#333}
    .header-title{font-weight:bold;color:#1e63d6}
    .summary{margin-top:12px;padding:12px;border-radius:8px;background:#fafafa}
  </style>
</head>
<body>
  <div class="top">
    <div>
      <div class="header-title">POLGAN MART</div>
      <div class="small">Selamat datang, <b><?=htmlspecialchars($_SESSION['username'])?></b></div>
    </div>
    <div>
      <a class="logout" href="logout.php">Logout</a>
    </div>
  </div>

  <div class="card">
    <h3>Daftar Pembelian (acak)</h3>
    <table>
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Barang</th>
          <th class="right">Harga</th>
          <th class="right">Jumlah</th>
          <th class="right">Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($purchaseList as $row): ?>
          <tr>
            <td><?=htmlspecialchars($row['kode'])?></td>
            <td><?=htmlspecialchars($row['nama'])?></td>
            <td class="right"><?=rp($row['harga'])?></td>
            <td class="right"><?=number_format($row['jumlah'])?></td>
            <td class="right"><?=rp($row['total'])?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="summary">
      <div><strong>Total Belanja:</strong> <?=rp($grandTotal)?></div>
      <div><strong>Diskon (<?=$diskon_persen?>%):</strong> <?=rp($diskon_nominal)?></div>
      <div style="margin-top:6px;font-size:18px"><strong>Total Bayar:</strong> <?=rp($total_bayar)?></div>
    </div>
  </div>
</body>
</html>