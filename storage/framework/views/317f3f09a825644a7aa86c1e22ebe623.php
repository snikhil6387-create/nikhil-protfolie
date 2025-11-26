<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $aboutStats = [
        ['value' => $projects->count() ? $projects->count() . '+' : '20+', 'label' => 'Product launches'],
        ['value' => $experiences->count() ? $experiences->count() . '+' : '8+', 'label' => 'Years crafting UX'],
        ['value' => $skills->count() ? $skills->count() : '35+', 'label' => 'Design & dev tools'],
    ];

    $aboutHighlights = [
        ['icon' => 'psychology_alt', 'title' => 'Strategy + Systems', 'description' => 'I link business KPIs with design operations so usability never sacrifices conversion.'],
        ['icon' => 'rocket_launch', 'title' => 'Launch Partner', 'description' => 'Hands-on with PMs and engineers to ship calm, confident releases.'],
        ['icon' => 'palette', 'title' => 'Brand-grade Craft', 'description' => 'Micro interactions, motion studies, and components ready for dev handoff.'],
    ];
?>
<section id="home" class="relative overflow-hidden bg-gradient-to-br from-[#060918] via-[#0a1a2f] to-[#102040] dark:from-[#03050d] dark:via-[#050a18] dark:to-[#0b1224]">
    <div class="absolute inset-0">
        <div class="absolute left-1/3 top-10 h-72 w-72 rounded-full bg-primary/30 blur-[140px] opacity-60"></div>
        <div class="absolute -bottom-10 right-10 h-80 w-80 rounded-full bg-sky-500/30 blur-[150px] opacity-70"></div>
    </div>
    <div class="motion-bubble-layer motion-bubble-layer--cool">
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
    </div>
    <div class="container relative z-10 mx-auto flex min-h-[calc(100vh-4rem)] max-w-6xl items-center px-4 py-16 sm:py-24">
        <div class="grid w-full grid-cols-1 items-center gap-12 lg:grid-cols-5">
            <div class="col-span-1 flex flex-col items-center gap-8 lg:col-span-3 lg:items-start">
                <div class="text-center text-white lg:text-left">
                    
                    <h1 class="mt-4 text-4xl font-black leading-tight tracking-tight text-white sm:text-6xl md:text-7xl">
                        <?php echo e($name ?? 'John Doe'); ?>

                    </h1>
                    <p class="mt-4 max-w-2xl text-lg text-white/70 md:text-xl">
                        <?php echo e($bio ?? 'I design advanced product journeys where accessibility, conversion, and brand moments work together. From 0→1 launches to optimising mature platforms, I partner with teams as a strategic co-builder.'); ?>

                    </p>
                </div>
                <div class="flex flex-col gap-4 sm:flex-row">
                    <a href="#projects" class="group inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-primary to-sky-500 px-8 py-4 text-base font-semibold text-white shadow-lg shadow-primary/40 transition-all duration-300 hover:scale-[1.02]">
                        View My Work
                        <span class="material-symbols-outlined ml-2 transition-transform duration-300 group-hover:translate-x-1">arrow_forward</span>
                    </a>
                    <?php if(!empty($email)): ?>
                        <a href="mailto:<?php echo e($email); ?>" class="inline-flex items-center justify-center rounded-2xl border border-white/40 bg-white/10 px-8 py-4 text-base font-semibold text-white shadow-sm backdrop-blur transition hover:bg-white/20">
                            Contact Me
                        </a>
                    <?php endif; ?>
                </div>
                <div class="grid w-full grid-cols-1 gap-4 rounded-3xl border border-white/10 bg-white/5 p-6 text-white shadow-2xl backdrop-blur sm:grid-cols-3">
                    <?php $__currentLoopData = $aboutStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                            <p class="text-3xl font-black"><?php echo e($stat['value']); ?></p>
                            <p class="text-sm uppercase tracking-[0.3em] text-white/60"><?php echo e($stat['label']); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="relative col-span-1 lg:col-span-2">
                <div class="relative mx-auto w-full max-w-sm rounded-[2.5rem] border border-white/20 bg-gradient-to-br from-white/10 via-transparent to-white/5 p-4 shadow-[0_25px_70px_-40px_rgba(15,23,42,1)] backdrop-blur">
                    <div class="absolute -top-8 right-6 hidden rounded-2xl bg-white/90 px-4 py-3 text-sm font-semibold text-gray-900 shadow-lg lg:flex lg:flex-col">
                        <span class="text-xs uppercase tracking-[0.2em] text-gray-500">Focus</span>
                        Experience-first Systems
                    </div>
                    <div class="absolute bottom-8 -left-6 hidden min-w-[180px] rounded-2xl bg-white px-4 py-3 text-gray-900 shadow-xl lg:flex lg:flex-col">
                        <span class="text-xs font-semibold uppercase tracking-[0.3em] text-gray-500">Next slot</span>
                        <span class="text-lg font-bold text-primary">Apr 2026</span>
                    </div>
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[2rem] border border-white/30 bg-white shadow-inner dark:border-white/5 dark:bg-[#0B0F1A]">
                        <?php if(!empty($profileImage)): ?>
                            <div class="h-full w-full bg-cover bg-center" style='background-image: url("<?php echo e(asset("storage/" . $profileImage)); ?>");'></div>
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary/20 via-white to-sky-100 dark:from-primary/30 dark:via-[#0f172a] dark:to-[#020617]">
                                <span class="material-symbols-outlined text-8xl text-primary/50">person</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="pointer-events-auto absolute bottom-8 left-0 right-0 mx-auto flex w-full max-w-6xl justify-center px-4 lg:justify-start">
            <div class="flex items-center gap-4 rounded-full border border-white/30 bg-white/10 px-5 py-2.5 text-white shadow-lg backdrop-blur-xl">
                <?php if(!empty($email)): ?>
                    <a aria-label="Email" class="rounded-full p-2 transition-colors hover:text-primary" href="mailto:<?php echo e($email); ?>">
                        <span class="material-symbols-outlined">alternate_email</span>
                    </a>
                    <div class="h-6 w-px bg-white/30"></div>
                <?php endif; ?>
                <?php if(!empty($socialLinks['linkedin'])): ?>
                    <a aria-label="LinkedIn" class="rounded-full p-2 transition-colors hover:text-primary" href="<?php echo e($socialLinks['linkedin']); ?>" target="_blank">
                        <svg class="feather feather-linkedin" fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect height="12" width="4" x="2" y="9"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                    </a>
                <?php endif; ?>
                <?php if(!empty($socialLinks['github'])): ?>
                    <div class="h-6 w-px bg-white/30"></div>
                    <a aria-label="GitHub" class="rounded-full p-2 transition-colors hover:text-primary" href="<?php echo e($socialLinks['github']); ?>" target="_blank">
                        <svg class="feather feather-github" fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section id="experience" class="relative overflow-hidden bg-gradient-to-br from-[#FFF4E5] via-[#FFE4EC] to-[#F4E7FF] py-24 dark:from-[#2a0f23] dark:via-[#26112a] dark:to-[#1e0d2b]">
    <div class="absolute inset-y-0 left-1/2 hidden w-1/2 bg-gradient-to-l from-white/40 via-transparent to-transparent opacity-60 blur-3xl lg:block"></div>
    <div class="motion-bubble-layer motion-bubble-layer--warm">
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
    </div>
    <div class="container relative z-10 mx-auto max-w-6xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#1A1A1A] dark:text-white mb-4">Work Experience</h2>
            <p class="text-gray-600 dark:text-gray-400">My professional journey</p>
        </div>
        <div class="relative">
            <!-- Timeline line -->
            <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-300 dark:bg-gray-700 hidden md:block"></div>
            
            <div class="space-y-8">
                <?php $__currentLoopData = $experiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $experience): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative flex flex-col md:flex-row md:items-start gap-6">
                        <!-- Timeline dot -->
                        <div class="absolute left-6 w-4 h-4 rounded-full bg-primary border-4 border-white dark:border-background-dark shadow-lg hidden md:block"></div>
                        
                        <!-- Content card -->
                        <div class="md:ml-16 w-full bg-white/90 dark:bg-white/5 rounded-2xl p-6 border border-white/40 dark:border-white/10 shadow-xl transition-all duration-300">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-[#1A1A1A] dark:text-white mb-1"><?php echo e($experience->title); ?></h3>
                                    <p class="text-lg font-semibold text-primary mb-2"><?php echo e($experience->company); ?></p>
                                    <?php if($experience->location): ?>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                                            <span class="material-symbols-outlined text-sm align-middle">location_on</span>
                                            <?php echo e($experience->location); ?>

                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-semibold">
                                        <?php if($experience->current): ?>
                                            <span class="flex items-center gap-1">
                                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                                Current
                                            </span>
                                        <?php else: ?>
                                            <?php echo e($experience->start_date->format('M Y')); ?> - <?php echo e($experience->end_date ? $experience->end_date->format('M Y') : 'Present'); ?>

                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 mb-4">
                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                <span>
                                    <?php echo e($experience->start_date->format('F Y')); ?> - 
                                    <?php echo e($experience->current ? 'Present' : ($experience->end_date ? $experience->end_date->format('F Y') : 'Present')); ?>

                                </span>
                            </div>
                            <?php if($experience->description): ?>
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e($experience->description); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<?php if($projects->count() > 0): ?>
<section id="projects" class="relative overflow-hidden py-24 bg-[#EEF4FF] dark:bg-[#080d19]">
    <div class="motion-bubble-layer motion-bubble-layer--mint">
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
    </div>
    <div class="container relative z-10 mx-auto max-w-6xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#1A1A1A] dark:text-white mb-4">Featured Projects</h2>
            <p class="text-gray-600 dark:text-gray-400">Check out some of my recent work</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group relative overflow-hidden rounded-2xl bg-white/80 dark:bg-white/5 border border-white/40 dark:border-white/10 shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                    <?php if($project->image): ?>
                        <div class="aspect-video overflow-hidden">
                            <img src="<?php echo e(asset('storage/' . $project->image)); ?>" alt="<?php echo e($project->title); ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                        </div>
                    <?php endif; ?>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-[#1A1A1A] dark:text-white mb-2"><?php echo e($project->title); ?></h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-2"><?php echo e(Str::limit($project->short_description, 100)); ?></p>
                        <?php if($project->technologies): ?>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <?php $__currentLoopData = array_slice($project->technologies, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-primary/10 text-primary"><?php echo e($tech); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                        <a href="<?php echo e(route('projects.show', $project->slug)); ?>" class="inline-flex items-center text-primary font-semibold hover:underline">
                            View Details
                            <span class="material-symbols-outlined ml-1 text-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($projects->count() >= 6): ?>
            <div class="text-center mt-12">
                <a href="<?php echo e(route('projects.index')); ?>" class="inline-flex items-center px-6 py-3 rounded-lg bg-primary text-white font-bold shadow-lg shadow-primary/30 transition-transform duration-300 hover:scale-105">
                    View All Projects
                    <span class="material-symbols-outlined ml-2">arrow_forward</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Skills Section -->
<?php if($skills->count() > 0): ?>
<section id="skills" class="relative overflow-hidden py-24 bg-[#F9F7EF] dark:bg-[#141107]">
    <div class="motion-bubble-layer motion-bubble-layer--sand">
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
    </div>
    <div class="container relative z-10 mx-auto max-w-6xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#1A1A1A] dark:text-white mb-4">Skills & Technologies</h2>
            <p class="text-gray-600 dark:text-gray-400">Technologies I work with</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php $__currentLoopData = $skills->groupBy('category'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categorySkills): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white dark:bg-white/5 rounded-2xl p-6 border border-gray-200 dark:border-white/10 shadow-lg">
                    <h3 class="text-xl font-bold text-[#1A1A1A] dark:text-white mb-6"><?php echo e($category ?: 'General'); ?></h3>
                    <?php $__currentLoopData = $categorySkills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-4">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium text-[#1A1A1A] dark:text-white"><?php echo e($skill->name); ?></span>
                                <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($skill->proficiency); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-primary h-2 rounded-full transition-all duration-300" style="width: <?php echo e($skill->proficiency); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- Contact Section -->
<section id="contact" class="relative overflow-hidden py-24 bg-[#0F172A] text-white dark:bg-[#050812]">
    <div class="motion-bubble-layer motion-bubble-layer--deep">
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
        <span class="motion-bubble"></span>
    </div>
    <div class="container relative z-10 mx-auto max-w-4xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-white mb-4">Get In Touch</h2>
            <p class="text-white/70">Let's discuss your next project</p>
        </div>
        <div class="max-w-2xl mx-auto">
            <form action="<?php echo e(route('contact.store')); ?>" method="POST" class="space-y-6 rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-white mb-2">Your Name</label>
                        <input type="text" name="name" id="name" required class="w-full px-4 py-3 rounded-lg border border-white/20 bg-white/10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-white mb-2">Your Email</label>
                        <input type="email" name="email" id="email" required class="w-full px-4 py-3 rounded-lg border border-white/20 bg-white/10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>
                <div>
                    <label for="subject" class="block text-sm font-medium text-white mb-2">Subject</label>
                    <input type="text" name="subject" id="subject" required class="w-full px-4 py-3 rounded-lg border border-white/20 bg-white/10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label for="message" class="block text-sm font-medium text-white mb-2">Message</label>
                    <textarea name="message" id="message" rows="6" required class="w-full px-4 py-3 rounded-lg border border-white/20 bg-white/10 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="inline-flex items-center px-8 py-4 rounded-2xl bg-gradient-to-r from-primary to-sky-500 text-white font-bold shadow-lg shadow-primary/30 transition-transform duration-300 hover:scale-105">
                        Send Message
                        <span class="material-symbols-outlined ml-2">send</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .motion-bubble-layer {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 0;
        --bubble-highlight: rgba(9, 8, 8, 0.7);
        --bubble-color: rgba(59, 130, 246, 0.18);
    }

    .motion-bubble {
        position: absolute;
        border-radius: 9999px;
        background: radial-gradient(circle at 30% 30%, var(--bubble-highlight), var(--bubble-color));
        opacity: 0.35;
        animation: floatBubble 20s ease-in-out infinite;
        filter: blur(0px);
    }

    .motion-bubble-layer .motion-bubble:nth-child(1) {
        width: 240px;
        height: 240px;
        left: 8%;
        top: 35%;
        animation-duration: 24s;
    }

    .motion-bubble-layer .motion-bubble:nth-child(2) {
        width: 170px;
        height: 170px;
        left: 65%;
        top: 12%;
        animation-duration: 18s;
        animation-delay: -6s;
    }

    .motion-bubble-layer .motion-bubble:nth-child(3) {
        width: 210px;
        height: 210px;
        right: 12%;
        bottom: 8%;
        animation-duration: 28s;
        animation-delay: -10s;
    }

    .motion-bubble-layer .motion-bubble:nth-child(4) {
        width: 140px;
        height: 140px;
        left: 30%;
        bottom: 18%;
        animation-duration: 16s;
        animation-delay: -4s;
    }

    .motion-bubble-layer--cool {
        --bubble-color: rgba(59, 130, 246, 0.18);
        --bubble-highlight: rgba(255, 255, 255, 0.65);
    }

   

    .motion-bubble-layer--mint {
        --bubble-color: #060918;
        --bubble-highlight: rgba(255, 255, 255, 0.6);
    }

    .motion-bubble-layer--sand {
        --bubble-color:#060918;
        --bubble-highlight: rgba(255, 255, 255, 0.6);
    }

    .motion-bubble-layer--violet {
        --bubble-color: rgba(167, 139, 250, 0.25);
        --bubble-highlight: rgba(255, 255, 255, 0.7);
    }

    .motion-bubble-layer--deep {
        --bubble-color: rgba(59, 130, 246, 0.25);
        --bubble-highlight: rgba(255, 255, 255, 0.75);
    }

    @keyframes floatBubble {
        0% {
            transform: translate3d(0, 0, 0) scale(1);
        }
        25% {
            transform: translate3d(20px, -30px, 0) scale(1.05);
        }
        50% {
            transform: translate3d(-10px, -60px, 0) scale(0.95);
        }
        75% {
            transform: translate3d(-30px, -20px, 0) scale(1.08);
        }
        100% {
            transform: translate3d(0, 0, 0) scale(1);
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.frontend', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/Portfolio/resources/views/frontend/home.blade.php ENDPATH**/ ?>