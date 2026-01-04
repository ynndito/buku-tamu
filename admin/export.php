<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Laporan - Admin KPU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
               <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-md bg-white">
    <img src="../assets/img/logo-kpu.png"
         alt="Logo KPU"
         class="w-9 h-9 object-contain">
</div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Export Laporan</h1>
                </div>
            </div>
            <div class="flex gap-4 items-center">
                <a href="dashboard.php" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition">Dashboard</a>
                <a href="visitors.php" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition">Data Tamu</a>
                <a href="logout.php" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Pilih Periode Laporan</h2>
            
            <form id="exportForm" class="space-y-6">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai *</label>
                        <input type="date" id="start_date" required 
                               value="<?php echo date('Y-m-01'); ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-[#8B1538] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Akhir *</label>
                        <input type="date" id="end_date" required 
                               value="<?php echo date('Y-m-t'); ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-[#8B1538] focus:outline-none">
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Tips:</strong> Pilih periode tanggal untuk laporan. Default: bulan berjalan.
                    </p>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="exportPDF()" 
                            class="flex-1 bg-[#8B1538] text-white px-6 py-3 rounded-lg hover:bg-[#6B0F2D] transition font-semibold">
                        📄 Export PDF
                    </button>
                    <button type="button" onclick="exportCSV()" 
                            class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                        📊 Export CSV
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Export</h3>
            <div class="space-y-2 text-sm text-gray-600">
                <p><strong>PDF:</strong> Format siap cetak (A4 Portrait), dengan header resmi KPU dan tanda tangan.</p>
                <p><strong>CSV:</strong> Format Excel, siap dibuka di Microsoft Excel atau Google Sheets.</p>
            </div>
        </div>
    </div>

    <script>
        function exportPDF() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            if (!startDate || !endDate) {
                alert('Silakan pilih tanggal mulai dan tanggal akhir');
                return;
            }
            
            if (startDate > endDate) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                return;
            }
            
            window.location.href = `export/export_pdf.php?start_date=${startDate}&end_date=${endDate}`;
        }

        function exportCSV() {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            if (!startDate || !endDate) {
                alert('Silakan pilih tanggal mulai dan tanggal akhir');
                return;
            }
            
            if (startDate > endDate) {
                alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
                return;
            }
            
            window.location.href = `export/export_csv.php?start_date=${startDate}&end_date=${endDate}`;
        }
    </script>
</body>
</html>


