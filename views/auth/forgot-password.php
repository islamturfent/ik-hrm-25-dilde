<?php
/** @var array $errors */
$errors = Validator::getFlashedErrors();
$base   = rtrim(str_replace('/index.php', '', dirname($_SERVER['SCRIPT_NAME'])), '/');
?>

<div>
    <!-- Icon -->
    <div class="flex items-center justify-center mb-3">
        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-950/50 rounded-xl flex items-center justify-center">
            <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
        </div>
    </div>

    <!-- Heading -->
    <div class="text-center mb-3.5">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white"><?= __('auth.forgot_password') ?></h2>
        <p class="mt-1 text-xs text-gray-500 dark:text-slate-400 max-w-xs mx-auto"><?= __('auth.forgot_password_subtitle') ?></p>
    </div>

    <!-- Flash success -->
    <?php foreach (get_flash('success') as $flashSuccess): ?>
    <div class="mb-3 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5">
        <div class="flex items-start gap-2.5">
            <svg class="h-4 w-4 flex-shrink-0 text-emerald-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-xs font-semibold text-emerald-800"><?= __('auth.email_sent') ?></p>
                <p class="mt-0.5 text-xs text-emerald-700"><?= e($flashSuccess) ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Flash error -->
    <?php foreach (get_flash('error') as $flashError): ?>
    <div class="mb-3 flex items-center gap-2.5 rounded-xl bg-red-50 border border-red-200 px-3.5 py-2 text-xs text-red-700">
        <svg class="h-4 w-4 flex-shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span><?= e($flashError) ?></span>
    </div>
    <?php endforeach; ?>

    <!-- Form -->
    <form action="<?= url('forgot-password') ?>" method="POST" class="space-y-3.5" novalidate>
        <?= csrf_field() ?>

        <!-- Email -->
        <div>
            <label for="email" class="block text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-slate-300 mb-1">
                <?= __('auth.email') ?>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                </div>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e(Validator::old('email')) ?>"
                    autocomplete="email"
                    placeholder="you@company.com"
                    class="w-full pl-9 pr-3.5 py-1.5 sm:py-2 rounded-xl border <?= isset($errors['email']) ? 'border-red-400 bg-red-50' : 'border-gray-300 dark:border-slate-700' ?> text-gray-900 dark:text-white text-xs sm:text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition shadow-sm dark:bg-slate-800"
                    required
                >
            </div>
            <?php if (isset($errors['email'])): ?>
            <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg>
                <?= e($errors['email'][0]) ?>
            </p>
            <?php endif; ?>
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="w-full flex items-center justify-center gap-2 py-2 sm:py-2.5 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-lg shadow-blue-500/25 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <?= __('auth.send_reset_link') ?>
        </button>

    </form>

    <!-- Back to login -->
    <div class="mt-3.5 text-center">
        <a href="<?= url('login') ?>" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-gray-700 dark:text-slate-400 dark:hover:text-slate-200 font-medium transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <?= __('auth.back_to_login') ?>
        </a>
    </div>
</div>
