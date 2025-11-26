<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Portfolio'); ?> - Portfolio</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <?php
        $primaryColor = $primaryColor ?? '#13a4ec';
    ?>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "<?php echo e($primaryColor); ?>",
              "background-light": "#f6f7f8",
              "background-dark": "#101c22",
            },
            fontFamily: {
              "display": ["Inter", "sans-serif"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
    <style>
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      .gradient-background {
        background: radial-gradient(circle at 10% 20%, rgba(19, 164, 236, 0.15), transparent 30%), 
                    radial-gradient(circle at 90% 80%, rgba(19, 164, 236, 0.15), transparent 40%);
      }
      .dark .gradient-background {
        background: radial-gradient(circle at 10% 20%, rgba(19, 164, 236, 0.1), transparent 30%), 
                    radial-gradient(circle at 90% 80%, rgba(19, 164, 236, 0.1), transparent 40%);
      }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#1A1A1A] dark:text-gray-200">
<div class="relative flex min-h-screen w-full flex-col">
    <header class="sticky top-0 z-50 w-full bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
        <div class="container mx-auto max-w-6xl px-4">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="size-6 text-primary">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path clip-rule="evenodd" d="M24 4H6V17.3333V30.6667H24V44H42V30.6667V17.3333H24V4Z" fill="currentColor" fill-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold leading-tight tracking-tight text-[#1A1A1A] dark:text-white"><?php echo e($headerName ?? config('app.name')); ?></h2>
                </div>
                <div class="hidden items-center gap-8 md:flex">
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary transition-colors" href="<?php echo e(route('home')); ?>#home">Home</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary transition-colors" href="<?php echo e(route('home')); ?>#projects">Projects</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary transition-colors" href="<?php echo e(route('home')); ?>#experience">Experience</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary transition-colors" href="<?php echo e(route('about')); ?>">About</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary transition-colors" href="<?php echo e(route('home')); ?>#contact">Contact</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <?php if(session('success')): ?>
            <div class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php
        $siteEmail = $siteEmail ?? ($email ?? config('mail.from.address', 'hello@example.com'));
        $siteLocation = $siteLocation ?? 'Remote • Worldwide';
        $footerNav = [
            'Navigate' => [
                ['label' => 'Home', 'href' => route('home') . '#home'],
                ['label' => 'Projects', 'href' => route('home') . '#projects'],
                ['label' => 'Experience', 'href' => route('home') . '#experience'],
                ['label' => 'Contact', 'href' => route('home') . '#contact'],
            ],
            'Resources' => [
                ['label' => 'About', 'href' => route('about')],
                ['label' => 'Admin', 'href' => route('admin.login')],
            ],
        ];
        $footerSocial = [
            ['label' => 'LinkedIn', 'icon' => 'public', 'href' => $socialLinks['linkedin'] ?? '#'],
            ['label' => 'GitHub', 'icon' => 'terminal', 'href' => $socialLinks['github'] ?? '#'],
        ];
    ?>
    <footer class="relative mt-16 bg-[#050D1A] text-white">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-transparent to-sky-500/20 opacity-70"></div>
        <div class="container relative mx-auto max-w-6xl px-4 py-16">
            <div class="grid gap-12 lg:grid-cols-[2fr,1fr,1fr,1fr]">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="size-8 rounded-xl bg-white/10 p-1 text-primary">
                            <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd" d="M24 4H6V17.3333V30.6667H24V44H42V30.6667V17.3333H24V4Z" fill="currentColor" fill-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="text-xl font-bold"><?php echo e($headerName ?? config('app.name')); ?></p>
                    </div>
                    <p class="text-sm text-white/70 max-w-sm">
                        Designing and building delightful digital experiences with a systems-first mindset.
                    </p>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary">alternate_email</span>
                        <a class="text-sm text-white/70 hover:text-white transition" href="mailto:<?php echo e($siteEmail); ?>"><?php echo e($siteEmail); ?></a>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-white/70">
                        <span class="material-symbols-outlined text-primary">location_on</span>
                        <?php echo e($siteLocation); ?>

                    </div>
                </div>

                <?php $__currentLoopData = $footerNav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading => $links): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.4em] text-white/50"><?php echo e($heading); ?></p>
                        <ul class="mt-4 space-y-2 text-sm text-white/70">
                            <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a class="transition hover:text-white" href="<?php echo e($link['href']); ?>"><?php echo e($link['label']); ?></a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.4em] text-white/50">Connect</p>
                    <div class="mt-4 flex flex-col gap-3 text-sm text-white/70">
                        <?php $__currentLoopData = $footerSocial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="inline-flex items-center gap-2 transition hover:text-white" href="<?php echo e($social['href']); ?>" target="_blank" rel="noopener">
                                <span class="material-symbols-outlined text-base text-primary"><?php echo e($social['icon']); ?></span>
                                <?php echo e($social['label']); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="mt-6 rounded-2xl border border-white/20 bg-white/5 p-4 text-sm text-white/70">
                        <p class="font-semibold text-white">Let’s build together</p>
                        <p class="mt-1">Looking for collaboration? Drop a note and we’ll schedule a call.</p>
                        <a href="<?php echo e(route('home')); ?>#contact" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:gap-3">
                            Start a project
                            <span class="material-symbols-outlined text-base">arrow_outward</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t border-white/10 pt-6 text-center text-xs text-white/50">
                &copy; <?php echo e(date('Y')); ?> <?php echo e($headerName ?? config('app.name')); ?>. All rights reserved.
            </div>
        </div>
    </footer>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /var/www/html/Portfolio/resources/views/layouts/frontend.blade.php ENDPATH**/ ?>