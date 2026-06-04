<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Qursiku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #080810; }
        .form-input { background: #13131f; border: 1px solid #1e1e30; color: #e2e2f0; border-radius: 10px; padding: 12px 16px; width: 100%; font-size: 14px; transition: all 0.2s; outline: none; }
        .form-input:focus { border-color: #E50914; box-shadow: 0 0 0 3px rgba(229,9,20,0.1); }
        .form-input::placeholder { color: #4b4b6a; }
        .bg-glow { position: fixed; width: 600px; height: 600px; border-radius: 50%; opacity: 0.04; pointer-events: none; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        .float { animation: float 4s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

<!-- Background glow -->
<div class="bg-glow" style="background:#E50914;top:-200px;left:-200px;"></div>
<div class="bg-glow" style="background:#3b82f6;bottom:-200px;right:-200px;"></div>

<div class="w-full max-w-sm mx-4 z-10">
    <!-- Logo -->
    <div class="text-center mb-10 float">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-4" style="background:linear-gradient(135deg,#E50914,#7b0009);box-shadow:0 10px 40px rgba(229,9,20,0.4);">
            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v8a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-white">Qursiku Admin</h1>
        <p class="text-gray-500 text-sm mt-1">Panel manajemen bioskop</p>
    </div>

    <!-- Card -->
    <div class="p-8 rounded-2xl" style="background:#0f0f1e;border:1px solid #1e1e30;box-shadow:0 25px 60px rgba(0,0,0,0.5);">
        <h2 class="text-lg font-semibold text-white mb-6">Masuk sebagai Admin</h2>

        @if($errors->any())
            <div class="mb-5 px-4 py-3 rounded-xl text-red-300 text-sm flex items-center gap-2" style="background:#2d050522;border:1px solid #7f1d1d;">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email Admin</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="admin@qursiku.com" required autofocus>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl font-semibold text-white text-sm transition-all" style="background:linear-gradient(135deg,#E50914,#a0060e);box-shadow:0 6px 20px rgba(229,9,20,0.35);"
                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 10px 30px rgba(229,9,20,0.45)'"
                onmouseout="this.style.transform='none';this.style.boxShadow='0 6px 20px rgba(229,9,20,0.35)'">
                Masuk ke Dashboard →
            </button>
        </form>

        <div class="mt-6 pt-5 text-center" style="border-top:1px solid #1e1e30;">
            <p class="text-xs text-gray-600">Hanya admin yang dapat mengakses panel ini.</p>
        </div>
    </div>

    <p class="text-center text-xs text-gray-700 mt-6">© {{ date('Y') }} Qursiku Cineplex</p>
</div>
</body>
</html>
