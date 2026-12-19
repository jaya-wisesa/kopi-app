<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh; margin: 0; overflow: hidden;
            /* Latar belakang kopi: foto (online) + ilustrasi SVG lokal sebagai cadangan offline */
            background:
                linear-gradient(120deg, rgba(20,10,6,.85) 0%, rgba(43,27,23,.55) 45%, rgba(20,10,6,.25) 100%),
                url('https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat,
                url('{{ asset('images/coffee-bg.svg') }}') center/cover no-repeat,
                #2b1b17;
            display: flex; align-items: center;
        }

        /* Uap kopi melayang di background */
        .steam-bg span {
            position: fixed; bottom: -60px; width: 18px; height: 140px; border-radius: 50%;
            background: rgba(255,255,255,.08); filter: blur(10px);
            animation: rise 9s linear infinite;
        }
        @keyframes rise {
            0% { transform: translateY(0) scaleX(1); opacity: 0; }
            20% { opacity: 1; }
            100% { transform: translateY(-110vh) scaleX(3); opacity: 0; }
        }

        .login-wrap { width: 100%; max-width: 1100px; margin: auto; padding: 1.5rem; display: flex; align-items: center; gap: 3rem; }
        .tagline { color: #f5ebe0; flex: 1; animation: slideIn 1s ease both; }
        .tagline h1 { font-family: 'Pacifico', cursive; font-size: 3.4rem; color: #e6c39a; text-shadow: 0 4px 20px rgba(0,0,0,.5); }
        .tagline p { font-size: 1.1rem; opacity: .9; max-width: 430px; }

        .login-card {
            width: 100%; max-width: 410px; padding: 2.3rem;
            background: rgba(255,248,240,.12); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,.2); border-radius: 22px; color: #fff;
            box-shadow: 0 20px 60px rgba(0,0,0,.45); animation: popIn .8s cubic-bezier(.2,.9,.3,1.3) both;
        }
        .login-card .logo { width: 70px; height: 70px; border-radius: 50%; display: grid; place-items: center; margin: 0 auto 1rem;
            background: linear-gradient(135deg,#c69c6d,#6f4e37); font-size: 2rem; box-shadow: 0 8px 20px rgba(0,0,0,.3); }
        .login-card .form-control { background: rgba(255,255,255,.9); border: 0; padding: .75rem 1rem .75rem 2.75rem; border-radius: 12px; }
        .input-icon { position: relative; }
        .input-icon > i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #6f4e37; z-index: 5; }
        .input-icon > .toggle-pass { left: auto; right: 1rem; top: 50%; transform: translateY(-50%); color: #6f4e37; cursor: pointer; z-index: 5; }
        .btn-login { background: linear-gradient(135deg,#c69c6d,#8b5e3c); border: 0; color: #fff; padding: .8rem; border-radius: 12px; font-weight: 600; transition: .3s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(198,156,109,.45); color: #fff; }
        .shake { animation: shake .5s; }
        @keyframes shake { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-10px)} 40%,80%{transform:translateX(10px)} }
        @keyframes popIn { from { opacity: 0; transform: scale(.85) translateY(30px); } to { opacity: 1; transform: none; } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-40px); } to { opacity: 1; transform: none; } }

        /* ====== OVERLAY ANIMASI LOGIN BERHASIL ====== */
        #successOverlay {
            position: fixed; inset: 0; z-index: 9999; display: none; flex-direction: column;
            align-items: center; justify-content: center; color: #f5ebe0;
            background: radial-gradient(circle at center, #4b2e2a 0%, #1a0f0b 75%);
        }
        #successOverlay.show { display: flex; animation: fadeIn .4s ease both; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .cup-wrap { position: relative; width: 200px; height: 200px; }
        .cup-wrap svg { overflow: visible; }
        #coffeeFill { transform: translateY(100px); animation: fillCup 1.4s .2s ease-in-out forwards; }
        @keyframes fillCup { to { transform: translateY(0); } }
        .steam path { stroke-dasharray: 60; stroke-dashoffset: 60; opacity: 0; animation: steam 1.8s 1.3s ease-in-out infinite; }
        .steam path:nth-child(2) { animation-delay: 1.5s; }
        .steam path:nth-child(3) { animation-delay: 1.7s; }
        @keyframes steam { 0% { stroke-dashoffset: 60; opacity: 0; transform: translateY(10px); } 50% { opacity: .9; } 100% { stroke-dashoffset: 0; opacity: 0; transform: translateY(-20px); } }

        .check-badge { position: absolute; right: 10px; bottom: 10px; width: 56px; height: 56px; border-radius: 50%;
            background: #4caf50; display: grid; place-items: center; transform: scale(0);
            box-shadow: 0 0 0 0 rgba(76,175,80,.6); animation: badge .5s 1.6s cubic-bezier(.2,1.6,.4,1) forwards, pulse 1.5s 2.1s infinite; }
        .check-badge svg path { stroke-dasharray: 30; stroke-dashoffset: 30; animation: draw .4s 1.9s forwards; }
        @keyframes badge { to { transform: scale(1); } }
        @keyframes draw { to { stroke-dashoffset: 0; } }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(76,175,80,.6); } 100% { box-shadow: 0 0 0 22px rgba(76,175,80,0); } }

        .success-text { opacity: 0; animation: textUp .6s 1.9s ease forwards; text-align: center; margin-top: 1.5rem; }
        .success-text h2 { font-family: 'Pacifico', cursive; color: #e6c39a; font-size: 2.3rem; }
        @keyframes textUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: none; } }
        .loading-bar { width: 220px; height: 5px; background: rgba(255,255,255,.15); border-radius: 5px; overflow: hidden; margin: 1rem auto 0; }
        .loading-bar div { height: 100%; width: 0; background: linear-gradient(90deg,#c69c6d,#e6c39a); animation: load 1.2s 2.1s ease forwards; }
        @keyframes load { to { width: 100%; } }

        /* Biji kopi berjatuhan saat sukses */
        .bean-drop { position: fixed; top: -30px; width: 16px; height: 22px; background: #6f4e37; border-radius: 50%; z-index: 10000;
            animation: drop linear forwards; }
        .bean-drop::after { content: ''; position: absolute; left: 7px; top: 3px; width: 2px; height: 16px; background: #2b1b17; border-radius: 2px; }
        @keyframes drop { to { transform: translateY(110vh) rotate(720deg); } }

        @media (max-width: 991px) { .tagline { display: none; } .login-card { margin: auto; } body { overflow: auto; } }
    </style>
</head>
<body>
    <div class="steam-bg">
        <span style="left:15%;animation-delay:0s"></span>
        <span style="left:35%;animation-delay:3s"></span>
        <span style="left:60%;animation-delay:1.5s"></span>
        <span style="left:80%;animation-delay:4.5s"></span>
    </div>

    <div class="login-wrap">
        <div class="tagline d-none d-lg-block">
            <h1>Kopi Nusantara</h1>
            <p>Sistem Informasi Penjualan Kopi — kelola jenis kopi, stok, kasir, dan transaksi penjualan dalam satu aplikasi.</p>
            <div class="d-flex gap-4 mt-4 opacity-75">
                <div><i class="bi bi-cup-hot fs-3"></i><div class="small">Penjualan</div></div>
                <div><i class="bi bi-box-seam fs-3"></i><div class="small">Stok</div></div>
                <div><i class="bi bi-file-earmark-bar-graph fs-3"></i><div class="small">Laporan</div></div>
            </div>
        </div>

        <div class="login-card" id="loginCard">
            <div class="logo"><i class="bi bi-cup-hot-fill"></i></div>
            <h4 class="text-center fw-bold mb-1">Selamat Datang</h4>
            <p class="text-center small opacity-75 mb-4">Silakan login untuk melanjutkan</p>

            @if (session('success'))
                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
            @endif

            <div id="errorBox" class="alert alert-danger py-2 small {{ $errors->any() ? '' : 'd-none' }}">
                {{ $errors->first() }}
            </div>

            <form id="loginForm" method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3 input-icon">
                    <i class="bi bi-person"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username atau email" value="{{ old('username') }}" required autofocus>
                </div>
                <div class="mb-3 input-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <i class="bi bi-eye toggle-pass" id="togglePass"></i>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-login w-100" id="btnLogin">
                    <span class="btn-text"><i class="bi bi-box-arrow-in-right me-1"></i> Login</span>
                    <span class="spinner-border spinner-border-sm d-none"></span>
                </button>
            </form>
            <p class="text-center small mt-4 mb-0 opacity-50">&copy; {{ date('Y') }} Kopi Nusantara</p>
        </div>
    </div>

    <!-- ====== Overlay animasi login berhasil ====== -->
    <div id="successOverlay">
        <div class="cup-wrap">
            <svg viewBox="0 0 200 200" width="200" height="200">
                <defs>
                    <clipPath id="cupClip"><path d="M45 80 L155 80 L145 165 Q143 178 130 178 L70 178 Q57 178 55 165 Z"/></clipPath>
                    <linearGradient id="coffeeGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#c69c6d"/><stop offset=".15" stop-color="#6f4e37"/><stop offset="1" stop-color="#3b2219"/>
                    </linearGradient>
                </defs>
                <g class="steam" stroke="#f5ebe0" stroke-width="5" fill="none" stroke-linecap="round">
                    <path d="M75 65 C65 50 85 40 75 20"/>
                    <path d="M100 65 C90 50 110 40 100 15"/>
                    <path d="M125 65 C115 50 135 40 125 20"/>
                </g>
                <path d="M155 100 C190 100 190 150 150 150" stroke="#f5ebe0" stroke-width="10" fill="none"/>
                <g clip-path="url(#cupClip)">
                    <rect x="40" y="75" width="120" height="110" fill="#f5ebe0"/>
                    <rect id="coffeeFill" x="40" y="88" width="120" height="100" fill="url(#coffeeGrad)"/>
                </g>
                <path d="M45 80 L155 80 L145 165 Q143 178 130 178 L70 178 Q57 178 55 165 Z" fill="none" stroke="#f5ebe0" stroke-width="5"/>
                <ellipse cx="100" cy="186" rx="70" ry="7" fill="#f5ebe0" opacity=".3"/>
            </svg>
            <div class="check-badge">
                <svg width="28" height="28" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5" stroke="#fff" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
        </div>
        <div class="success-text">
            <h2>Login Berhasil!</h2>
            <p class="mb-0">Selamat datang, <strong id="welcomeName"></strong> ☕</p>
            <small class="opacity-75">Menyiapkan dashboard...</small>
            <div class="loading-bar"><div></div></div>
        </div>
    </div>

    <script>
        // Tampilkan / sembunyikan password
        document.getElementById('togglePass').addEventListener('click', function () {
            const p = document.getElementById('password');
            p.type = p.type === 'password' ? 'text' : 'password';
            this.classList.toggle('bi-eye'); this.classList.toggle('bi-eye-slash');
        });

        // Login via AJAX supaya bisa tampilkan animasi sukses
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('btnLogin');
        const errorBox = document.getElementById('errorBox');
        const card = document.getElementById('loginCard');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            errorBox.classList.add('d-none');
            btn.disabled = true;
            btn.querySelector('.btn-text').classList.add('d-none');
            btn.querySelector('.spinner-border').classList.remove('d-none');

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form)
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    showSuccess(data.name, data.redirect);
                } else {
                    const msg = data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Login gagal.');
                    showError(msg);
                }
            } catch (err) {
                showError('Terjadi kesalahan koneksi. Coba lagi.');
            }
        });

        function showError(msg) {
            errorBox.textContent = msg;
            errorBox.classList.remove('d-none');
            card.classList.remove('shake'); void card.offsetWidth; card.classList.add('shake');
            btn.disabled = false;
            btn.querySelector('.btn-text').classList.remove('d-none');
            btn.querySelector('.spinner-border').classList.add('d-none');
        }

        function showSuccess(name, redirect) {
            document.getElementById('welcomeName').textContent = name;
            document.getElementById('successOverlay').classList.add('show');

            // Hujan biji kopi
            for (let i = 0; i < 25; i++) {
                const b = document.createElement('div');
                b.className = 'bean-drop';
                b.style.left = Math.random() * 100 + 'vw';
                b.style.animationDuration = (1.5 + Math.random() * 2) + 's';
                b.style.animationDelay = (1.6 + Math.random() * 1) + 's';
                const sz = 0.6 + Math.random() * 0.8;
                b.style.width = (16 * sz) + 'px'; b.style.height = (22 * sz) + 'px';
                document.body.appendChild(b);
            }

            setTimeout(() => window.location.href = redirect, 3500);
        }
    </script>
</body>
</html>
