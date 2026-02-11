<?php
require_once '../connect/connect.php';
$qProduk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$totalProduk = mysqli_fetch_assoc($qProduk)['total'];

$qCustomer = mysqli_query($conn, "
    SELECT COUNT(DISTINCT nama_pelanggan) AS total 
    FROM transaksi
    WHERE nama_pelanggan IS NOT NULL
    AND nama_pelanggan != ''
");
$totalCustomer = mysqli_fetch_assoc($qCustomer)['total'];

$qToday = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM transaksi 
    WHERE DATE(tanggal) = CURDATE()
");
$todayTransaksi = mysqli_fetch_assoc($qToday)['total'];

$qMonth = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM transaksi 
    WHERE MONTH(tanggal) = MONTH(CURDATE())
    AND YEAR(tanggal) = YEAR(CURDATE())
");
$monthTransaksi = mysqli_fetch_assoc($qMonth)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="flex min-h-screen bg-gray-100">
  <aside class="w-64 bg-white shadow-lg">
    <div class="p-4 border-b">
      <h2 class="text-lg font-bold text-blue-600">Kasir IQB4L</h2>
      <p class="text-sm text-gray-500">Welcome, Admin</p>
    </div>
    
<div class="flex flex-col h-174 w-65 bg-gray-200">
  
    <nav class="p-4 space-y-2">
      <a href="dashboard.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Dashboard</span>
      </a>
      <a href="produk.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Produk</span>
      </a>
      <a href="Datacustomer.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Customer</span>
      </a>
      <a href="transaksi.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Transaksi</span>
      </a>
    </nav>

    <a href="../auth/logout.php"
      class="mt-auto m-4 flex items-center px-3 py-2 rounded-lg hover:bg-red-100 text-red-600">
      <span class="ml-2">Logout</span>
    </a>

  </div>

  </aside>
  <main class="flex-1 p-6">
  <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-blue-400 hover:shadow-md transition">
      <p class="text-sm text-gray-500">Total Produk</p>
      <h2 class="text-3xl font-bold text-blue-600 mt-2">
      <?= $totalProduk ?>
    </h2>
    </div>

    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-cyan-400 hover:shadow-md transition">
      <p class="text-sm text-gray-500">Pelanggan Keseluruhan</p>
      <h2 class="text-3xl font-bold text-cyan-600 mt-2">
        <?= $totalCustomer ?>
    </h2>
    </div>

    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-blue-300 hover:shadow-md transition">
      <p class="text-sm text-gray-500">Transaksi hari ini</p>
      <h2 class="text-3xl font-bold text-blue-300 mt-2">
      <?= $todayTransaksi ?>
    </h2>

    </div>

    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-blue-200 hover:shadow-md transition">
      <p class="text-sm text- gray-500">Transaksi bulan ini</p>
      <h2 class="text-3xl font-bold text-blue-200 mt-2">
      <?= $monthTransaksi ?>
  </h2>

    </div>
</main>

</div>
</body>
</html>