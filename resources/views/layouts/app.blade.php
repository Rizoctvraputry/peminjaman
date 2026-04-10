<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lumiere Library - Dashboard')</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .sidebar { overflow-y: auto; }
        .menu-title { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); padding: 10px 18px; margin-top: 15px; font-weight: 700; }
    </style>
</head>
<body>
    @php
        $role = Auth::user()->role ?? 'guest';
    @endphp

    <aside class="sidebar">
        <div class="logo-container">
            <div class="logo-icon"><i class='bx bx-book-bookmark'></i></div>
            <div class="logo-text">Lumiere</div>
        </div>

        <ul class="nav-links">
            <div class="menu-title">Main Menu</div>
            @if($role === 'admin')
            <li>
                <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class='bx bx-grid-alt'></i> Dashboard Admin
                </a>
            </li>
            <li>
                <a href="/barang" class="{{ request()->is('barang*') ? 'active' : '' }}">
                    <i class='bx bx-book-open'></i> Katalog Buku
                </a>
            </li>
            <li>
                <a href="/transaksi" class="{{ request()->is('transaksi*') ? 'active' : '' }}">
                    <i class='bx bx-history'></i> Kelola Transaksi
                </a>
            </li>

            <div class="menu-title">Administrator</div>
            <li>
                <a href="/anggota" class="{{ request()->is('anggota*') ? 'active' : '' }}">
                    <i class='bx bx-user-circle'></i> Kelola Anggota
                </a>
            </li>
            @else
            <li>
                <a href="/barang" class="{{ request()->is('barang*') ? 'active' : '' }}">
                    <i class='bx bx-book-open'></i> Katalog Buku
                </a>
            </li>
            <li>
                <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class='bx bx-grid-alt'></i> Dashboard Siswa
                </a>
            </li>
            <li>
                <a href="/transaksi" class="{{ request()->is('transaksi*') ? 'active' : '' }}">
                    <i class='bx bx-history'></i> Laporan Peminjaman
                </a>
            </li>
            @endif
            
            <li style="margin-top: 2rem;">
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" style="width:100%; border:none; display:flex; gap:10px; align-items:center; justify-content:center; padding:14px; background:#fee2e2; color:#ef4444; border-radius:12px; cursor:pointer; font-weight:600; font-size:1rem; transition:0.3s; font-family:'Outfit', sans-serif;">
                        <i class='bx bx-log-out'></i> Keluar Aplikasi
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-title">
                <h1>@yield('page_title', 'Overview')</h1>
            </div>
            <div class="user-profile">
                <span class="badge active">{{ ucfirst($role) }}</span>
                <span>Halo, {{ Auth::user()->name ?? 'Guest' }}</span>
                <div class="avatar"><i class='bx bxs-user'></i></div>
            </div>
        </header>

        @if(session('success'))
            <div style="background: #ecfdf5; color: #10b981; padding: 12px 20px; border-radius: 12px; margin-bottom: 20px; display:flex; align-items:center; gap:8px;">
                <i class='bx bx-check-circle'></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background: #fee2e2; color: #ef4444; padding: 12px 20px; border-radius: 12px; margin-bottom: 20px; display:flex; align-items:center; gap:8px;">
                <i class='bx bx-error-circle'></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- AI Chatbot UI Component -->
    @auth
    <div id="lumibot-container" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; font-family: 'Outfit', sans-serif;">
        <!-- Chat Window -->
        <div id="lumibot-window" style="display: none; width: 340px; height: 450px; background: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); overflow: hidden; flex-direction: column; border: 1px solid #e2e8f0; margin-bottom: 15px;">
            <div style="background: linear-gradient(135deg, #4f46e5, #ec4899); color: white; padding: 15px; display: flex; align-items: center; justify-content: space-between;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <i class='bx bx-bot' style="font-size: 1.8rem; background: rgba(255,255,255,0.2); padding: 5px; border-radius: 50%;"></i>
                    <div>
                        <h4 style="margin: 0; font-size: 1.1rem;">LumiBot AI</h4>
                        <small style="opacity: 0.9; font-size: 0.8rem;">Asisten Pintar Perpustakaan</small>
                    </div>
                </div>
                <i class='bx bx-x' style="font-size: 1.5rem; cursor: pointer; padding: 5px;" onclick="document.getElementById('lumibot-window').style.display='none'"></i>
            </div>
            
            <div id="lumibot-body" style="flex: 1; padding: 15px; overflow-y: auto; background: #f8fafc; display:flex; flex-direction:column; gap:12px;">
                <div style="background: white; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 15px 15px 15px 0; align-self: flex-start; max-width: 85%; font-size: 0.9rem; color: var(--text-main); box-shadow: 0 2px 4px rgba(0,0,0,0.02); line-height: 1.4;">
                    Halo, <strong>{{ Auth::user()->name }}</strong>! 👋<br>Saya🤖LumiBot. Anda butuh panduan untuk meminjam buku atau cek tagihan denda?
                </div>
            </div>
            
            <div style="padding: 12px; background: white; border-top: 1px solid #e2e8f0; display:flex; gap:10px;">
                <input type="text" id="lumibot-input" placeholder="Tanyakan sesuatu..." style="flex: 1; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 20px; outline: none; font-family:'Outfit', sans-serif;">
                <button onclick="sendLumiBotMessage()" style="background: #4f46e5; color: white; border: none; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;"><i class='bx bxs-send' style="font-size: 1.2rem;"></i></button>
            </div>
        </div>

        <button id="lumibot-toggle" onclick="document.getElementById('lumibot-window').style.display = document.getElementById('lumibot-window').style.display === 'none' ? 'flex' : 'none'" style="background: linear-gradient(135deg, #4f46e5, #ec4899); border: none; width: 65px; height: 65px; border-radius: 50%; color: white; font-size: 2.2rem; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(236, 72, 153, 0.4); float: right; transition: transform 0.2s;">
            <i class='bx bx-message-rounded-dots'></i>
        </button>
    </div>

    <script>
        document.getElementById('lumibot-input').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') sendLumiBotMessage();
        });

        async function sendLumiBotMessage() {
            var input = document.getElementById('lumibot-input');
            var msg = input.value.trim();
            if(!msg) return;

            var body = document.getElementById('lumibot-body');
            
            var userDiv = document.createElement('div');
            userDiv.style.cssText = 'background: #4f46e5; color: white; padding: 12px 15px; border-radius: 15px 15px 0 15px; align-self: flex-end; max-width: 85%; font-size: 0.9rem; box-shadow: 0 4px 6px rgba(79,70,229,0.2); line-height: 1.4;';
            userDiv.innerText = msg;
            body.appendChild(userDiv);
            
            input.value = '';
            body.scrollTop = body.scrollHeight;

            var loadDiv = document.createElement('div');
            loadDiv.style.cssText = 'background: white; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 15px 15px 15px 0; align-self: flex-start; font-size: 0.9rem; color: #94a3b8; font-style:italic;';
            loadDiv.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Mengetik balasan...";
            body.appendChild(loadDiv);
            body.scrollTop = body.scrollHeight;

            try {
                let response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message: msg })
                });
                let data = await response.json();
                
                body.removeChild(loadDiv);

                var botDiv = document.createElement('div');
                botDiv.style.cssText = 'background: white; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 15px 15px 15px 0; align-self: flex-start; max-width: 85%; font-size: 0.9rem; color: var(--text-main); box-shadow: 0 2px 4px rgba(0,0,0,0.02); line-height: 1.5;';
                botDiv.innerText = data.reply;
                body.appendChild(botDiv);
                
                body.scrollTop = body.scrollHeight;
            } catch (e) {
                body.removeChild(loadDiv);
                alert("Maaf LumiBot sedang gangguan koneksi.");
            }
        }
    </script>
    @endauth
</body>
</html>
