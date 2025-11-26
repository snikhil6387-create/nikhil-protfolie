<?php $__env->startSection('title', $project->title); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusStyles = $project->status === 'published'
        ? 'bg-green-500/10 text-green-400 ring-1 ring-green-500/30'
        : 'bg-amber-500/10 text-amber-400 ring-1 ring-amber-500/30';

    $metaCards = [
        [
            'label' => 'Published on',
            'value' => $project->created_at->format('d M Y'),
            'icon' => 'calendar_month',
        ],
    ];

    if ($project->short_description) {
        $metaCards[] = [
            'label' => 'Project Snapshot',
            'value' => $project->short_description,
            'icon' => 'bolt',
        ];
    }
?>
<section class="relative overflow-hidden bg-gradient-to-br from-[#040b1c] via-[#050f28] to-[#071330] py-24 text-white">
    <div class="absolute inset-0">
        <div class="absolute -left-20 top-10 h-64 w-64 rounded-full bg-primary/25 blur-[140px]"></div>
        <div class="absolute right-0 bottom-0 h-72 w-72 rounded-full bg-sky-400/20 blur-[160px]"></div>
    </div>
    <div class="container relative z-10 mx-auto max-w-6xl px-4">
        <div class="grid gap-12 lg:grid-cols-2">
            <div class="space-y-8">
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.4em] text-white/70">
                        <span class="size-2 rounded-full bg-primary"></span>
                        Case Study
                    </div>
                    <h1 class="text-4xl font-black leading-tight md:text-5xl"><?php echo e($project->title); ?></h1>
                    <?php if($project->short_description): ?>
                        <p class="text-white/70 text-lg"><?php echo e($project->short_description); ?></p>
                    <?php endif; ?>
                    <div class="inline-flex items-center gap-2 rounded-full px-4 py-1 text-sm font-semibold <?php echo e($statusStyles); ?>">
                        <span class="material-symbols-outlined text-base">verified</span>
                        <?php echo e(ucfirst($project->status)); ?>

                    </div>
                </div>

                <?php if($project->technologies): ?>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.4em] text-white/50">Stack</p>
                        <div class="mt-3 flex flex-wrap gap-3">
                            <?php $__currentLoopData = $project->technologies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="rounded-full border border-white/20 bg-white/5 px-4 py-2 text-sm text-white/80"><?php echo e($tech); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="flex flex-wrap gap-4">
                    <?php if($project->live_url): ?>
                        <a href="<?php echo e($project->live_url); ?>" target="_blank" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-primary to-sky-500 px-6 py-3 text-base font-semibold shadow-lg shadow-primary/30 transition hover:translate-y-0.5">
                            View Live
                            <span class="material-symbols-outlined text-lg">open_in_new</span>
                        </a>
                    <?php endif; ?>
                    <?php if($project->github_url): ?>
                        <a href="<?php echo e($project->github_url); ?>" target="_blank" class="inline-flex items-center gap-2 rounded-2xl border border-white/30 px-6 py-3 text-base font-semibold text-white/80 transition hover:bg-white/10">
                            GitHub Repo
                            <span class="material-symbols-outlined text-lg">code</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="relative">
                <div class="rounded-[2.5rem] border border-white/10 bg-white/5 p-2 shadow-[0_40px_120px_-60px_rgba(15,23,42,1)] backdrop-blur">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900">
                        <?php if($project->image): ?>
                            <img src="<?php echo e(asset('storage/' . $project->image)); ?>" alt="<?php echo e($project->title); ?>" class="h-full w-full object-cover">
                        <?php else: ?>
                            <div class="flex h-full items-center justify-center text-white/40">
                                <span class="material-symbols-outlined text-6xl">image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#f8fafc] py-20 dark:bg-[#030712]">
    <div class="container mx-auto max-w-6xl px-4">
        <div class="grid gap-10 lg:grid-cols-[2fr,1fr]">
            <div class="space-y-10">
                <div class="rounded-3xl border border-gray-200 bg-white p-8 shadow-xl dark:border-white/10 dark:bg-white/5">
                    <div class="flex items-center gap-3 text-sm font-semibold uppercase tracking-[0.3em] text-gray-500 dark:text-gray-400">
                        <span class="material-symbols-outlined text-lg text-primary">description</span>
                        Overview
                    </div>
                    <div class="prose prose-lg mt-6 max-w-none text-gray-700 dark:prose-invert dark:text-gray-100">
                        <?php echo nl2br(e($project->description)); ?>

                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <?php $__currentLoopData = $metaCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg dark:border-white/10 dark:bg-white/5">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-3xl text-primary/80"><?php echo e($card['icon']); ?></span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gray-500 dark:text-gray-400"><?php echo e($card['label']); ?></p>
                                <p class="mt-1 text-base font-semibold text-gray-900 dark:text-white"><?php echo e($card['value']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>

<?php if($relatedProjects->count() > 0): ?>
<section class="bg-white py-20 dark:bg-black">
    <div class="container mx-auto max-w-6xl px-4">
        <div class="mb-12 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.4em] text-gray-500">More Work</p>
                <h2 class="text-3xl font-black text-gray-900 dark:text-white">Related Projects</h2>
            </div>
            <span class="text-sm text-gray-500 dark:text-gray-400">Curated for you</span>
        </div>
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <?php $__currentLoopData = $relatedProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('projects.show', $related->slug)); ?>" class="group relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-6 shadow-lg ring-1 ring-transparent transition hover:-translate-y-1 hover:ring-primary/30 dark:border-white/10 dark:bg-white/5">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-lg font-semibold text-gray-900 transition group-hover:text-primary dark:text-white"><?php echo e($related->title); ?></h3>
                        <span class="material-symbols-outlined text-primary/60 transition group-hover:translate-x-1">north_east</span>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 dark:text-gray-400"><?php echo e(Str::limit($related->short_description, 110)); ?></p>
                    <div class="mt-6 flex flex-wrap gap-2 text-xs text-gray-400">
                        <?php if($related->technologies): ?>
                            <?php $__currentLoopData = array_slice($related->technologies, 0, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="rounded-full border border-gray-200 px-3 py-1 dark:border-white/10 dark:text-gray-300"><?php echo e($tech); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.frontend', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/Portfolio/resources/views/frontend/projects/show.blade.php ENDPATH**/ ?>