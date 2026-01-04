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
    <title>Kelola Data Tamu - Admin KPU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .input-group input, .input-group textarea {
            text-transform: uppercase;
        }
        .input-group input#no_hp, .input-group input#email, .input-group input#waktu_tamu {
            text-transform: none;
        }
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
                    <h1 class="text-xl font-bold text-gray-800">Kelola Data Tamu</h1>
                </div>
            </div>
            <div class="flex gap-4 items-center">
                <a href="dashboard.php" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition">Dashboard</a>
                <a href="export.php" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Export Laporan</a>
                <a href="logout.php" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Search & Add -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="grid md:grid-cols-3 gap-4 mb-4">
                <input type="text" id="searchInput" placeholder="🔍 Cari nama, instansi, atau nomor HP..." 
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:border-[#8B1538] focus:outline-none">
                <button onclick="searchVisitors()" class="bg-[#8B1538] text-white px-4 py-2 rounded-lg hover:bg-[#6B0F2D] transition">Cari</button>
                <button onclick="showAddModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">+ Tambah Data Tamu</button>
            </div>
            <div id="message" class="hidden mb-4 p-4 rounded-lg"></div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-[#8B1538] to-[#6B0F2D] text-white">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Nama Tamu</th>
                            <th class="px-4 py-3 text-left">HP</th>
                            <th class="px-4 py-3 text-left">Instansi</th>
                            <th class="px-4 py-3 text-left">Tujuan</th>
                            <th class="px-4 py-3 text-left">Pengikut</th>
                            <th class="px-4 py-3 text-left">Total</th>
                            <th class="px-4 py-3 text-left">Tanggal & Waktu</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="pagination" class="mt-4 flex justify-between items-center"></div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800" id="modalTitle">Tambah Data Tamu</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
            <form id="visitorForm" class="p-6 space-y-4">
                <input type="hidden" id="edit_id">
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" id="nama" required class="w-full px-4 py-2 border rounded-lg" oninput="this.value = this.value.toUpperCase()">
                    </div>
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor HP *</label>
                        <input type="text" id="no_hp" required class="w-full px-4 py-2 border rounded-lg" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>

                <div class="input-group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" class="w-full px-4 py-2 border rounded-lg">
                </div>

                <div class="input-group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Asal / Instansi *</label>
                    <input type="text" id="instansi" required class="w-full px-4 py-2 border rounded-lg" oninput="this.value = this.value.toUpperCase()">
                </div>

                <div class="input-group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Tamu *</label>
                    <textarea id="tujuan_tamu" required class="w-full px-4 py-2 border rounded-lg" rows="3" oninput="this.value = this.value.toUpperCase()"></textarea>
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Tamu *</label>
                        <input type="date" id="tanggal_tamu" required class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu Tamu *</label>
                        <input type="time" id="waktu_tamu" required class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Pengikut</label>
                        <input type="number" id="jumlah_pengikut" min="0" value="0" class="w-full px-4 py-2 border rounded-lg" onchange="updateTotal()">
                    </div>
                </div>

                <div class="input-group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pengikut</label>
                    <input type="text" id="nama_pengikut" class="w-full px-4 py-2 border rounded-lg" oninput="this.value = this.value.toUpperCase()">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-[#8B1538] text-white px-4 py-2 rounded-lg hover:bg-[#6B0F2D] transition">Simpan</button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const limit = 10;

        function updateTotal() {
            const jumlah = parseInt(document.getElementById('jumlah_pengikut').value) || 0;
            // Total akan dihitung di backend
        }

        function showAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Data Tamu';
            document.getElementById('visitorForm').reset();
            document.getElementById('edit_id').value = '';
            document.getElementById('tanggal_tamu').value = new Date().toISOString().split('T')[0];
            document.getElementById('waktu_tamu').value = new Date().toTimeString().slice(0, 5);
            document.getElementById('modal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        async function searchVisitors() {
            currentPage = 1;
            loadVisitors();
        }

        async function loadVisitors() {
            const keyword = document.getElementById('searchInput').value;
            const url = `../api/search_visitor.php?q=${encodeURIComponent(keyword)}&page=${currentPage}&limit=${limit}`;
            
            try {
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    renderTable(result.data);
                    renderPagination(result.pagination);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function renderTable(data) {
            const tbody = document.getElementById('tableBody');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">Tidak ada data</td></tr>';
                return;
            }
            
            tbody.innerHTML = data.map((visitor, idx) => {
                const no = (currentPage - 1) * limit + idx + 1;
                return `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">${no}</td>
                        <td class="px-4 py-3 font-semibold">${escapeHtml(visitor.nama)}</td>
                        <td class="px-4 py-3">${escapeHtml(visitor.no_hp)}</td>
                        <td class="px-4 py-3">${escapeHtml(visitor.instansi || '')}</td>
                        <td class="px-4 py-3">${escapeHtml((visitor.tujuan_tamu || '').substring(0, 30))}${(visitor.tujuan_tamu || '').length > 30 ? '...' : ''}</td>
                        <td class="px-4 py-3">${visitor.jumlah_pengikut || 0}</td>
                        <td class="px-4 py-3 font-semibold">${visitor.total_orang || 1}</td>
                        <td class="px-4 py-3">${visitor.tanggal_tamu} ${visitor.waktu_tamu}</td>
                        <td class="px-4 py-3">
                            <button onclick="editVisitor(${visitor.id})" class="text-blue-600 hover:text-blue-800 mr-2">✏️ Edit</button>
                            <button onclick="deleteVisitor(${visitor.id})" class="text-red-600 hover:text-red-800">🗑️ Hapus</button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function renderPagination(pagination) {
            const paginationDiv = document.getElementById('pagination');
            paginationDiv.innerHTML = `
                <div class="text-sm text-gray-600">
                    Menampilkan ${(pagination.page - 1) * pagination.limit + 1} - ${Math.min(pagination.page * pagination.limit, pagination.total)} dari ${pagination.total} data
                </div>
                <div class="flex gap-2">
                    <button onclick="prevPage()" ${pagination.page <= 1 ? 'disabled' : ''} class="px-3 py-1 border rounded-lg ${pagination.page <= 1 ? 'opacity-50' : 'hover:bg-gray-100'}">← Prev</button>
                    <button onclick="nextPage()" ${pagination.page >= pagination.total_pages ? 'disabled' : ''} class="px-3 py-1 border rounded-lg ${pagination.page >= pagination.total_pages ? 'opacity-50' : 'hover:bg-gray-100'}">Next →</button>
                </div>
            `;
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                loadVisitors();
            }
        }

        function nextPage() {
            currentPage++;
            loadVisitors();
        }

        async function editVisitor(id) {
            try {
                const response = await fetch(`../api/search_visitor.php?q=&page=1&limit=1000`);
                const result = await response.json();
                const visitor = result.data.find(v => v.id == id);
                
                if (visitor) {
                    document.getElementById('modalTitle').textContent = 'Edit Data Tamu';
                    document.getElementById('edit_id').value = visitor.id;
                    document.getElementById('nama').value = visitor.nama;
                    document.getElementById('no_hp').value = visitor.no_hp;
                    document.getElementById('email').value = visitor.email || '';
                    document.getElementById('instansi').value = visitor.instansi;
                    document.getElementById('tujuan_tamu').value = visitor.tujuan_tamu;
                    
                    // Convert date format (handle both DD/MM/YYYY and YYYY-MM-DD)
                    let tanggalValue = visitor.tanggal_tamu;
                    if (tanggalValue.includes('/')) {
                        const tanggalParts = tanggalValue.split('/');
                        tanggalValue = `${tanggalParts[2]}-${tanggalParts[1]}-${tanggalParts[0]}`;
                    }
                    document.getElementById('tanggal_tamu').value = tanggalValue;
                    
                    // Handle waktu format (HH:MM or HH:MM:SS)
                    let waktuValue = visitor.waktu_tamu;
                    if (waktuValue && waktuValue.length > 5) {
                        waktuValue = waktuValue.substring(0, 5);
                    }
                    document.getElementById('waktu_tamu').value = waktuValue || '';
                    document.getElementById('jumlah_pengikut').value = visitor.jumlah_pengikut || 0;
                    document.getElementById('nama_pengikut').value = visitor.nama_pengikut || '';
                    document.getElementById('modal').classList.remove('hidden');
                }
            } catch (error) {
                showMessage('Gagal memuat data', 'error');
            }
        }

        async function deleteVisitor(id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;
            
            try {
                const response = await fetch('../api/delete_visitor.php', {
                    method: 'DELETE',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id})
                });
                
                const result = await response.json();
                if (result.success) {
                    showMessage('Data berhasil dihapus', 'success');
                    loadVisitors();
                } else {
                    showMessage(result.message || 'Gagal menghapus data', 'error');
                }
            } catch (error) {
                showMessage('Terjadi kesalahan', 'error');
            }
        }

        document.getElementById('visitorForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                nama: document.getElementById('nama').value.trim().toUpperCase(),
                no_hp: document.getElementById('no_hp').value.trim(),
                email: document.getElementById('email').value.trim(),
                instansi: document.getElementById('instansi').value.trim().toUpperCase(),
                tujuan_tamu: document.getElementById('tujuan_tamu').value.trim().toUpperCase(),
                tanggal_tamu: document.getElementById('tanggal_tamu').value,
                waktu_tamu: document.getElementById('waktu_tamu').value,
                jumlah_pengikut: parseInt(document.getElementById('jumlah_pengikut').value) || 0,
                nama_pengikut: document.getElementById('nama_pengikut').value.trim().toUpperCase() || null
            };
            
            const editId = document.getElementById('edit_id').value;
            const url = editId ? '../api/update_visitor.php' : '../api/add_visitor_admin.php';
            const method = editId ? 'PUT' : 'POST';
            
            if (editId) formData.id = editId;
            
            try {
                const response = await fetch(url, {
                    method,
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                if (result.success) {
                    showMessage(result.message, 'success');
                    closeModal();
                    loadVisitors();
                } else {
                    showMessage(result.message || 'Gagal menyimpan data', 'error');
                }
            } catch (error) {
                showMessage('Terjadi kesalahan', 'error');
            }
        });

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchVisitors();
        });

        function showMessage(msg, type) {
            const msgDiv = document.getElementById('message');
            msgDiv.className = type === 'success' 
                ? 'bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg' 
                : 'bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg';
            msgDiv.textContent = msg;
            msgDiv.classList.remove('hidden');
            setTimeout(() => msgDiv.classList.add('hidden'), 3000);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Load on page load
        loadVisitors();
    </script>
</body>
</html>

