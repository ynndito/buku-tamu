<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Buku Tamu Digital KPU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in { animation: fadeIn 0.6s ease-out; }
        
        .input-group input {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        
        .input-group input:focus {
            border-color: #8B1538;
            box-shadow: 0 0 0 3px rgba(139, 21, 56, 0.1);
            outline: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #8B1538 0%, #6B0F2D 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 21, 56, 0.3);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4 fade-in">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center shadow-md mx-auto mb-4 border-4 border-[##FFFFFF]">
        <img
            src="../assets/img/logo-kpu.png"
            alt="Logo KPU"
            class="w-12 h-12 object-contain"
        >
    </div>
                <h1 class="text-2xl font-bold text-gray-800">Login Admin</h1>
                <p class="text-sm text-gray-600 mt-2">Buku Tamu Digital KPU</p>
            </div>

            <form id="loginForm" class="space-y-6">
                <div id="errorMessage" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm"></div>

                <div class="input-group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                    <input type="text" id="username" required placeholder="Masukkan username" class="w-full px-4 py-3 rounded-lg">
                </div>

                <div class="input-group">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" required placeholder="Masukkan password" class="w-full px-4 py-3 rounded-lg">
                </div>

                <button type="submit" class="btn-primary w-full text-white font-semibold py-3 rounded-lg">
                    Masuk
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="../index.html" class="text-sm text-gray-600 hover:text-[#8B1538] transition">
                    ← Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('errorMessage');
            
            errorDiv.classList.add('hidden');
            
            try {
                const response = await fetch('login_check.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    errorDiv.textContent = data.message || 'Login gagal';
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                errorDiv.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>


