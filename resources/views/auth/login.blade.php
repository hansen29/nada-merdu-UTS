<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Nada Merdu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-[#FAFAFA] text-zinc-900 font-sans min-h-screen flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-sm">
        <div class="flex items-center gap-3 mb-7">
            <span class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
            </span>
            <div class="leading-tight">
                <div class="text-sm font-bold tracking-tight text-zinc-900">Nada Merdu</div>
                <div class="text-xs text-zinc-500">Sistem Informasi Studio Musik</div>
            </div>
        </div>

        <div class="bg-white border border-zinc-200/90 rounded-xl p-6">
            <h1 class="text-lg font-bold tracking-tight text-zinc-900">Masuk ke Dashboard</h1>
            <p class="text-xs text-zinc-500 mt-1 mb-5">Gunakan akun studio atau akun Google Anda.</p>

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200/80 px-3.5 py-2.5 text-xs text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200/80 px-3.5 py-2.5 text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <a href="{{ route('auth.google') }}"
               class="w-full inline-flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-50 text-sm font-medium text-zinc-800 transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.39 3.62v3h3.87c2.26-2.08 3.56-5.15 3.56-8.65z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/>
                    <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.8.14-1.57.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1z"/>
                    <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/>
                </svg>
                Masuk dengan Google
            </a>

            @if (! $googleConfigured)
                <p class="text-[11px] text-zinc-400 mt-2 text-center">
                    Set <span class="font-mono">GOOGLE_CLIENT_ID</span> &amp; <span class="font-mono">GOOGLE_CLIENT_SECRET</span> di <span class="font-mono">.env</span> untuk mengaktifkan OAuth.
                </p>
            @endif

            <div class="relative my-5">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-zinc-200"></div>
                </div>
                <div class="relative flex justify-center text-[11px]">
                    <span class="bg-white px-2.5 text-zinc-400">atau masuk dengan email</span>
                </div>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@nadamerdu.test" required autofocus
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-zinc-600 select-none">
                    <input type="checkbox" name="remember" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    Ingat saya
                </label>

                <button type="submit"
                        class="w-full px-4 py-2.5 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 transition">
                    Masuk
                </button>
            </form>

            <p class="text-xs text-zinc-500 text-center mt-5">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-zinc-900 hover:underline">Daftar staf baru</a>
            </p>
        </div>

        <div class="mt-4 bg-white border border-zinc-200/80 rounded-xl px-4 py-3 text-[11px] text-zinc-500 space-y-1">
            <p class="font-semibold text-zinc-700">Akun Demo (Seeder)</p>
            <p>Admin: <span class="font-mono text-zinc-700">admin@nadamerdu.test</span> / <span class="font-mono text-zinc-700">password</span></p>
            <p>Staff: <span class="font-mono text-zinc-700">staff@nadamerdu.test</span> / <span class="font-mono text-zinc-700">password</span></p>
        </div>
    </div>
</body>
</html>
