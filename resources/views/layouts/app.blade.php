<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengajuan Dosen Pembimbing') - Universitas Widyatama</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    
    <style>
        /* Style untuk Dropdown Menu di Navbar */
        .nav-dropdown {
            position: relative;
            display: inline-block;
        }

        .nav-dropdown-content {
            display: none;
            position: absolute;
            background-color: #fff;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.1);
            z-index: 1000;
            border-radius: 8px;
            top: 100%;
            left: 0;
            margin-top: 10px;
            border: 1px solid #eee;
        }

        .nav-dropdown-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 14px;
        }

        .nav-dropdown-content a:hover {
            background-color: #f8f9fa;
            color: #002060; /* Biru Utama */
        }

        .nav-dropdown.active .nav-dropdown-content {
            display: block;
        }

        /* Panah kecil di sebelah teks menu */
        .dropdown-toggle::after {
            content: " ▼";
            font-size: 10px;
            margin-left: 5px;
        }
    </style>

    @stack('css')
</head>
<body>
    <div class="app-container">
        @include('components.navbar')
        
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        @include('components.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logic untuk Dropdown User (Pojok Kanan)
            const userMenuBtn = document.querySelector('.user-menu-btn');
            const userDropdown = document.querySelector('.user-dropdown');
            
            if (userMenuBtn && userDropdown) {
                userMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('active');
                    // Tutup dropdown admin jika terbuka
                    document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('active'));
                });
            }

            // Logic untuk Dropdown Navbar (Data Master)
            const adminDropdowns = document.querySelectorAll('.nav-dropdown-toggle');
            
            adminDropdowns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const parent = this.closest('.nav-dropdown');
                    parent.classList.toggle('active');
                    
                    // Tutup user dropdown jika terbuka
                    if(userDropdown) userDropdown.classList.remove('active');
                });
            });

            // Klik di luar untuk menutup semua dropdown
            document.addEventListener('click', function() {
                if (userDropdown) userDropdown.classList.remove('active');
                document.querySelectorAll('.nav-dropdown').forEach(d => d.classList.remove('active'));
            });
        });
    </script>
    @stack('scripts')
</body>
</html>