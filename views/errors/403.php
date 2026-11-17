<!DOCTYPE html>
<html lang="<?= e(Lang::getLocale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — <?= __('general.access_forbidden') ?></title>
    <link rel="stylesheet" href="<?= asset('css/inter.css') ?>">
    <script src="<?= asset('js/tailwind.min.js') ?>"></script>


    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-red-50/20 to-rose-50 flex items-center justify-center p-6">

    <div class="text-center max-w-md">

        <!-- Illustration -->
        <div class="relative mb-8">
            <div class="text-[140px] font-black text-transparent bg-clip-text bg-gradient-to-br from-red-200 to-rose-300 leading-none select-none">
                403
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-32 h-32 bg-white dark:bg-slate-900 rounded-3xl shadow-xl border border-gray-100 dark:border-slate-800 flex items-center justify-center">
                    <svg class="h-16 w-16 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Text content -->
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-semibold mb-4">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
            <?= __('general.access_forbidden') ?>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-3"><?= __('general.access_forbidden') ?></h1>
        <p class="text-gray-500 text-base leading-relaxed mb-8">
            <?= __('general.access_forbidden_desc') ?>
        </p>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a
                href="javascript:history.back()"
                class="inline-flex items-center gap-2 px-5 py-2.5 border border-gray-300 dark:border-slate-700 rounded-lg text-sm font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-800/50 dark:bg-slate-800/60 hover:border-gray-400 transition-colors"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <?= __('general.go_back') ?>
            </a>
            <a
                href="<?= url('dashboard') ?>"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm shadow-blue-200 transition-colors"
            >
                <?= __('general.back_to_home') ?>
            </a>
        </div>

    </div>

</body>
</html>
