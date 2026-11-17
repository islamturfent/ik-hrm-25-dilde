<!DOCTYPE html>
<html lang="<?= e(Lang::getLocale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — <?= __('general.page_not_found') ?></title>
    <link rel="stylesheet" href="<?= asset('css/inter.css') ?>">
    <script src="<?= asset('js/tailwind.min.js') ?>"></script>


    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50 flex items-center justify-center p-6">

    <div class="text-center max-w-md">

        <!-- Animated illustration -->
        <div class="relative mb-8">
            <div class="text-[140px] font-black text-transparent bg-clip-text bg-gradient-to-br from-blue-200 to-indigo-300 leading-none select-none">
                404
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-32 h-32 bg-white dark:bg-slate-900 rounded-3xl shadow-xl border border-gray-100 dark:border-slate-800 flex items-center justify-center">
                    <svg class="h-16 w-16 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Text content -->
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-3"><?= __('general.page_not_found') ?></h1>
        <p class="text-gray-500 text-base leading-relaxed mb-8">
            <?= __('general.page_not_found_desc') ?>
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
