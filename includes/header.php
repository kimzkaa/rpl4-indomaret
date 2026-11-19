<?php
// Mendeteksi halaman aktif berdasarkan URL saat ini
$current_uri = $_SERVER['REQUEST_URI'];
$base_url = '/rpl4-indomaret';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Indomaret</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <!-- Aksen Garis Tipis Khas Indomaret (Biru, Kuning, Merah) -->
        <div class="flex h-1 w-full">
            <div class="w-1/2 bg-blue-600"></div>
            <div class="w-1/4 bg-yellow-400"></div>
            <div class="w-1/4 bg-red-600"></div>
        </div>

        <nav class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
            <!-- Brand / Logo -->
            <a href="<?= $base_url ?>/pages/dashboard.php" class="flex items-center gap-2.5 group">
                <div class="bg-blue-600 text-white font-bold text-sm px-2.5 py-1 rounded-lg tracking-wider group-hover:bg-blue-700 transition-colors">
                    IDM
                </div>
                <span class="text-xl font-bold tracking-tight text-blue-600">
                    Indomaret
                </span>
            </a>

            <!-- Menu Navigasi -->
            <div class="flex items-center gap-1 sm:gap-2 text-sm font-medium">
                <a href="<?= $base_url ?>/pages/cashier/list.php" 
                   class="px-3.5 py-2 rounded-lg transition-colors <?= str_contains($current_uri, '/cashier') ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' ?>">
                    Cashier
                </a>
                <a href="<?= $base_url ?>/pages/products/list.php" 
                   class="px-3.5 py-2 rounded-lg transition-colors <?= str_contains($current_uri, '/products') ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' ?>">
                    Products
                </a>
                <a href="<?= $base_url ?>/pages/transactions/list.php" 
                   class="px-3.5 py-2 rounded-lg transition-colors <?= str_contains($current_uri, '/transactions') ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' ?>">
                    Transactions
                </a>
                <a href="<?= $base_url ?>/pages/donations/list.php" 
                   class="px-3.5 py-2 rounded-lg transition-colors <?= str_contains($current_uri, '/donations') ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' ?>">
                    Donations
                </a>
            </div>
        </nav>
    </header>