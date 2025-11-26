@extends('layouts.frontend')

@section('title', 'About')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden gradient-background py-24">
    <div class="container mx-auto max-w-6xl px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-center">
            <div class="lg:col-span-1 text-center lg:text-left">
                <div class="relative inline-block">
                    <div class="absolute -inset-4 rounded-full bg-gradient-to-tr from-primary/50 to-primary/20 blur-2xl"></div>
                    <div class="relative">
                        @if(!empty($profileImage))
                            <img src="{{ asset('storage/' . $profileImage) }}" alt="Profile" class="rounded-full w-64 h-64 object-cover mx-auto lg:mx-0 shadow-2xl">
                        @else
                            <div class="rounded-full w-64 h-64 bg-gradient-to-br from-primary/20 to-primary/10 flex items-center justify-center shadow-2xl mx-auto lg:mx-0">
                                <span class="material-symbols-outlined text-9xl text-primary/50">person</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2">
                <h1 class="text-5xl font-black leading-tight tracking-tighter text-[#1A1A1A] dark:text-white mb-6 sm:text-6xl">
                    About Me
                </h1>
                @if(!empty($bio))
                    <p class="text-xl font-semibold text-primary mb-4">{{ $bio }}</p>
                @endif
                @if(!empty($aboutMe))
                    <p class="text-base text-gray-600 dark:text-gray-400 leading-relaxed mb-4">{{ $aboutMe }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
@if($skills->count() > 0)
<section id="skills" class="py-24 bg-white dark:bg-background-dark">
    <div class="container mx-auto max-w-6xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#1A1A1A] dark:text-white mb-4">Skills & Technologies</h2>
            <p class="text-gray-600 dark:text-gray-400">Technologies I work with</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($skills->groupBy('category') as $category => $categorySkills)
                <div class="bg-background-light dark:bg-background-dark/50 rounded-xl p-6 border border-gray-200 dark:border-gray-800 shadow-lg">
                    <h3 class="text-xl font-bold text-[#1A1A1A] dark:text-white mb-6">{{ $category ?: 'General' }}</h3>
                    @foreach($categorySkills as $skill)
                        <div class="mb-4">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium text-[#1A1A1A] dark:text-white">{{ $skill->name }}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $skill->proficiency }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                <div class="bg-primary h-3 rounded-full transition-all duration-300" style="width: {{ $skill->proficiency }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Experience Section -->
@if($experiences->count() > 0)
<section id="experience" class="py-24 bg-background-light dark:bg-background-dark">
    <div class="container mx-auto max-w-6xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#1A1A1A] dark:text-white mb-4">Work Experience</h2>
            <p class="text-gray-600 dark:text-gray-400">My professional journey</p>
        </div>
        <div class="relative">
            <!-- Timeline line -->
            <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-300 dark:bg-gray-700 hidden md:block"></div>
            
            <div class="space-y-8">
                @foreach($experiences as $index => $experience)
                    <div class="relative flex flex-col md:flex-row md:items-start gap-6">
                        <!-- Timeline dot -->
                        <div class="absolute left-6 w-4 h-4 rounded-full bg-primary border-4 border-white dark:border-background-dark shadow-lg hidden md:block"></div>
                        
                        <!-- Content card -->
                        <div class="md:ml-16 w-full bg-white dark:bg-background-dark/50 rounded-xl p-6 border border-gray-200 dark:border-gray-800 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-[#1A1A1A] dark:text-white mb-1">{{ $experience->title }}</h3>
                                    <p class="text-lg font-semibold text-primary mb-2">{{ $experience->company }}</p>
                                    @if($experience->location)
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm">location_on</span>
                                            {{ $experience->location }}
                                        </p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-semibold">
                                        @if($experience->current)
                                            <span class="flex items-center gap-1">
                                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                                Current
                                            </span>
                                        @else
                                            {{ $experience->start_date->format('M Y') }} - {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 mb-4">
                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                <span>
                                    {{ $experience->start_date->format('F Y') }} - 
                                    {{ $experience->current ? 'Present' : ($experience->end_date ? $experience->end_date->format('F Y') : 'Present') }}
                                </span>
                            </div>
                            @if($experience->description)
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ $experience->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- Education Section -->
@if($education->count() > 0)
<section id="education" class="py-24 bg-white dark:bg-background-dark">
    <div class="container mx-auto max-w-6xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-[#1A1A1A] dark:text-white mb-4">Education</h2>
            <p class="text-gray-600 dark:text-gray-400">My educational background</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($education as $edu)
                <div class="bg-background-light dark:bg-background-dark/50 rounded-xl p-6 border border-gray-200 dark:border-gray-800 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary">school</span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-[#1A1A1A] dark:text-white mb-2">{{ $edu->degree }}</h3>
                            <p class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ $edu->institution }}</p>
                            @if($edu->field_of_study)
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ $edu->field_of_study }}</p>
                            @endif
                            @if($edu->location)
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">location_on</span>
                                    {{ $edu->location }}
                                </p>
                            @endif
                            <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 mb-3">
                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                <span>
                                    {{ $edu->start_date->format('Y') }} - 
                                    {{ $edu->current ? 'Present' : ($edu->end_date ? $edu->end_date->format('Y') : 'Present') }}
                                </span>
                            </div>
                            @if($edu->description)
                                <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">{{ $edu->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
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
@endpush
