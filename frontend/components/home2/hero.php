<?php
/**
 * Home V2 - Split Hero Section Component
 */
?>
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50 border-b border-slate-100">
    <!-- Subtle Background Accent -->
    <div class="pointer-events-none absolute -top-24 right-0 w-[520px] h-[520px] rounded-full bg-gradient-to-br from-red-100/60 via-amber-100/50 to-sky-100/40 blur-3xl"></div>

    <div class="relative w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Content -->
            <div class="lg:col-span-7 space-y-6">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-50 border border-red-100 text-red-600 text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-red-600"></span>
                    Full-Stack Digital Agency
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 leading-[1.1]">
                    We Build Digital Products That
                    <span class="bg-gradient-to-r from-red-600 to-amber-500 bg-clip-text text-transparent">
                        Grow Your Business
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed">
                    Addymize Web Solutions blends conversion-focused UI/UX design, fast PHP &amp; modern web engineering,
                    and performance marketing to turn ideas into scalable digital brands.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a
                        href="#get-a-quote"
                        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-lg text-sm font-bold uppercase tracking-wider text-white bg-gradient-to-r from-red-600 to-amber-500 shadow-md hover:opacity-95 transition-opacity"
                    >
                        <span>Start a Project</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </a>
                    <a
                        href="#services-v2"
                        class="inline-flex items-center gap-2 px-7 py-3.5 rounded-lg text-sm font-bold uppercase tracking-wider text-slate-800 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition-colors"
                    >
                        Explore Services
                    </a>
                </div>

                <!-- Trust Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-slate-200/80 max-w-xl">
                    <div>
                        <p class="text-2xl sm:text-3xl font-black text-slate-900">120+</p>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium">Projects Delivered</p>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-black text-slate-900">98%</p>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium">Client Retention</p>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-black text-slate-900">5+ Yrs</p>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium">Industry Experience</p>
                    </div>
                </div>
            </div>

            <!-- Right Showcase Card -->
            <div class="lg:col-span-5">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-slate-200 bg-slate-900">
                    <img
                        src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80"
                        alt="Addymize Team Collaboration"
                        class="w-full h-[380px] sm:h-[460px] object-cover opacity-90"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>

                    <!-- Floating Bottom Summary Card -->
                    <div class="absolute bottom-5 left-5 right-5 bg-white/95 backdrop-blur rounded-xl p-4 sm:p-5 shadow-lg flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-red-600">Web Design &amp; Dev</p>
                            <p class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">
                                Custom Solutions Built for Speed
                            </p>
                        </div>
                        <span class="shrink-0 w-10 h-10 rounded-full bg-slate-900 text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
