@extends('frontend.master')
@section('content')
    <!-- Hero Section -->
    <section class="relative bg-teal"
        style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2000&auto=format&fit=crop'); background-size: cover; background-position: center; background-blend-mode: multiply; height: 90vh; min-height: 750px;">
        <div class="absolute inset-0 bg-gradient-to-r from-teal/90 to-transparent"></div>
        <div class="container mx-auto px-4 h-full flex items-center relative z-10 pt-16 pb-32">
            <div class="max-w-2xl text-white">
                <h5 class="text-orange font-semibold tracking-widest uppercase mb-4 text-sm flex items-center">
                    <span class="w-10 h-0.5 bg-orange mr-3"></span> Education for Everyone
                </h5>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6">
                    Education is the best key success in life
                </h1>
                <p class="text-lg text-gray-200 mb-10 w-4/5 leading-relaxed">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et dolore magna aliqua.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#"
                        class="bg-orange text-white px-9 py-4 rounded font-semibold hover:bg-orange-hover transition">Discover
                        More</a>
                    <a href="#"
                        class="bg-teal text-white border border-white/20 px-9 py-4 rounded font-semibold hover:bg-white hover:text-teal transition">Contact
                        Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Cards (Overlaps Hero) -->
    <!-- <div class="container mx-auto px-4 relative z-20 -mt-24 mb-24">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-0 shadow-2xl rounded-lg overflow-hidden">
                    <div class="bg-teal text-white p-10 flex items-start gap-5 hover:bg-navy transition duration-300">
                        <div class="w-16 h-16 rounded-full border border-white/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-microscope text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-3">Master of Science</h3>
                            <p class="text-gray-300 text-sm leading-relaxed mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing
                                elit, sed do eiusmod.</p>
                            <a href="#" class="text-orange font-semibold text-sm hover:text-white transition">Read More <i
                                    class="fa-solid fa-angles-right text-xs"></i></a>
                        </div>
                    </div>
                    <div class="bg-orange text-white p-10 flex items-start gap-5 hover:bg-orange-hover transition duration-300">
                        <div class="w-16 h-16 rounded-full border border-white/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-graduation-cap text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-3">Master of Arts</h3>
                            <p class="text-white/90 text-sm leading-relaxed mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing
                                elit, sed do eiusmod.</p>
                            <a href="#" class="text-white font-semibold text-sm hover:text-navy transition">Read More <i
                                    class="fa-solid fa-angles-right text-xs"></i></a>
                        </div>
                    </div>
                    <div class="bg-teal text-white p-10 flex items-start gap-5 hover:bg-navy transition duration-300">
                        <div class="w-16 h-16 rounded-full border border-white/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-book-open text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-3">Bachelor Degree</h3>
                            <p class="text-gray-300 text-sm leading-relaxed mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing
                                elit, sed do eiusmod.</p>
                            <a href="#" class="text-orange font-semibold text-sm hover:text-white transition">Read More <i
                                    class="fa-solid fa-angles-right text-xs"></i></a>
                        </div>
                    </div>
                    </div>
                    </div> -->

    <!-- Login & Verification Section -->
    <section class=" bg-white pb-24 border-t border-gray-50 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 gap-y-16 pt-12">
                <!-- Card 1 -->
                <a href="{{ route('centre.login') }}" class="block">
                    <div
                        class="bg-gradient-to-r from-teal to-navy text-white rounded-xl p-8 pt-16 text-center relative shadow-lg hover:-translate-y-2 transition duration-300 cursor-pointer">

                        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24">
                            <div
                                class="absolute inset-0 rounded-full border border-white/20 bg-white/5 backdrop-blur-sm animate-[spin_8s_linear_infinite]">
                                <div
                                    class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                                </div>
                                <div
                                    class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                                </div>
                            </div>
                            <div
                                class="absolute inset-0 m-auto w-[72px] h-[72px] rounded-full bg-gradient-to-b from-[#1b5b6d] to-navy flex items-center justify-center shadow-inner border border-white/10">
                                <i class="fa-solid fa-graduation-cap text-3xl text-white"></i>
                            </div>
                        </div>

                        <h3 class="font-bold text-lg mb-3 mt-4 tracking-wide">Center Login</h3>

                        <p class="text-[13px] text-gray-300 leading-relaxed font-light">
                            This Section is for Center Login
                        </p>

                    </div>
                </a>
                <!-- Card 2 -->
                <div
                    class="bg-gradient-to-r from-teal to-navy text-white rounded-xl p-8 pt-16 text-center relative shadow-lg hover:-translate-y-2 transition duration-300">
                    <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24">
                        <div
                            class="absolute inset-0 rounded-full border border-white/20 bg-white/5 backdrop-blur-sm animate-[spin_8s_linear_infinite]">
                            <div
                                class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                            </div>
                            <div
                                class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                            </div>
                        </div>
                        <div
                            class="absolute inset-0 m-auto w-[72px] h-[72px] rounded-full bg-gradient-to-b from-[#1b5b6d] to-navy flex items-center justify-center shadow-inner border border-white/10">
                            <i class="fa-solid fa-file-lines text-3xl text-white"></i>
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-3 mt-4 tracking-wide">Student Verification</h3>
                    <p class="text-[13px] text-gray-300 leading-relaxed font-light">This Section Is for Student
                        Verification</p>
                </div>
                <!-- Card 3 -->
                <a href="{{ route('student.login') }}" class="block cursor-pointer">
                    <div
                        class="bg-gradient-to-r from-teal to-navy text-white rounded-xl p-8 pt-16 text-center relative shadow-lg hover:-translate-y-2 transition duration-300">

                        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24">
                            <div
                                class="absolute inset-0 rounded-full border border-white/20 bg-white/5 backdrop-blur-sm animate-[spin_8s_linear_infinite]">
                                <div
                                    class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                                </div>
                                <div
                                    class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                                </div>
                            </div>

                            <div
                                class="absolute inset-0 m-auto w-[72px] h-[72px] rounded-full bg-gradient-to-b from-[#1b5b6d] to-navy flex items-center justify-center shadow-inner border border-white/10">
                                <i class="fa-solid fa-lock text-3xl text-white"></i>
                            </div>
                        </div>

                        <h3 class="font-bold text-lg mb-3 mt-4 tracking-wide">
                            Student Login
                        </h3>

                        <p class="text-[13px] text-gray-300 leading-relaxed font-light">
                            This Section is for Student Login
                        </p>

                    </div>
                </a>
                <!-- Card 4 -->
                <div
                    class="bg-gradient-to-r from-teal to-navy text-white rounded-xl p-8 pt-16 text-center relative shadow-lg hover:-translate-y-2 transition duration-300">
                    <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24">
                        <div
                            class="absolute inset-0 rounded-full border border-white/20 bg-white/5 backdrop-blur-sm animate-[spin_8s_linear_infinite]">
                            <div
                                class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                            </div>
                            <div
                                class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-3 h-3 bg-white rounded-full shadow-[0_0_8px_rgba(255,255,255,0.8)]">
                            </div>
                        </div>
                        <div
                            class="absolute inset-0 m-auto w-[72px] h-[72px] rounded-full bg-gradient-to-b from-[#1b5b6d] to-navy flex items-center justify-center shadow-inner border border-white/10">
                            <i class="fa-solid fa-user text-3xl text-white"></i>
                        </div>
                    </div>
                    <h3 class="font-bold text-lg mb-3 mt-4 tracking-wide">Skill Partner</h3>
                    <p class="text-[13px] text-gray-300 leading-relaxed font-light">This Section is for Skill Partner
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern About Section -->
    <section class="pb-24 bg-white relative overflow-hidden">
        <!-- Abstract Background Shapes -->
        <div
            class="absolute top-0 right-0 w-[500px] h-[500px] bg-teal/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-orange/5 rounded-full blur-3xl translate-y-1/3 -translate-x-1/2">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row gap-20 items-center">
                <!-- Images Left (Bento / Modern Grid) -->
                <div class="w-full lg:w-1/2 relative">
                    <div class="grid grid-cols-2 gap-4 relative">
                        <!-- Tall Image -->
                        <div
                            class="col-span-1 row-span-2 overflow-hidden rounded-3xl rounded-br-none shadow-2xl relative group">
                            <div
                                class="absolute inset-0 bg-[#062633]/20 group-hover:bg-transparent transition duration-500 z-10">
                            </div>
                            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=600&auto=format&fit=crop"
                                alt="Campus"
                                class="w-full h-full min-h-[500px] object-cover transform group-hover:scale-110 transition duration-700">
                        </div>
                        <!-- Top Right Image -->
                        <div
                            class="col-span-1 overflow-hidden rounded-3xl rounded-bl-none shadow-lg mt-8 relative group h-[240px]">
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=400&auto=format&fit=crop"
                                alt="Students"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        </div>
                        <!-- Bottom Right Decorative Box -->
                        <div
                            class="col-span-1 bg-teal rounded-3xl rounded-tl-none p-6 flex flex-col justify-center items-center text-white relative overflow-hidden group h-[240px] shadow-xl">
                            <!-- Background pattern -->
                            <div class="absolute inset-0 opacity-20"
                                style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 15px 15px;">
                            </div>

                            <h2
                                class="text-5xl lg:text-6xl font-extrabold mb-1 relative z-10 text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-300">
                                25+</h2>
                            <p class="text-sm uppercase font-bold tracking-widest relative z-10 text-center">Years of
                            </p>
                            <p class="text-sm uppercase font-bold tracking-widest text-orange relative z-10 text-center">
                                Excellence</p>

                            <!-- Glowing orb -->
                            <div
                                class="absolute top-0 right-0 w-24 h-24 bg-orange filter blur-3xl opacity-50 text-white group-hover:scale-150 transition duration-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Text Right -->
                <div class="w-full lg:w-1/2">
                    <div
                        class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-orange/10 text-orange font-bold text-sm tracking-wide mb-6 border border-orange/20 shadow-sm shadow-orange/5">
                        <i class="fa-solid fa-graduation-cap"></i> Discover Our University
                    </div>

                    <h2 class="text-4xl md:text-5xl lg:text-[54px] font-extrabold text-navy mb-8 leading-[1.15]">
                        Transforming Lives Through <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-orange to-red-500 relative inline-block">Modern
                            Education
                            <svg class="absolute -bottom-2 w-full h-3 text-orange opacity-40 mix-blend-multiply"
                                viewBox="0 0 100 20" preserveAspectRatio="none">
                                <path d="M0 10 Q50 20 100 10" fill="none" stroke="currentColor" stroke-width="4" />
                            </svg>
                        </span>
                    </h2>

                    <p class="text-gray-500 text-[16px] mb-10 leading-relaxed font-light">
                        We are committed to providing an exceptional educational experience that empowers students to
                        reach their full potential. Our modern approach blends tradition with innovative learning
                        strategies and world-class faculty.
                    </p>

                    <!-- Features Layout -->
                    <div class="space-y-4 mb-12">
                        <!-- Feature 1 -->
                        <div
                            class="flex items-center gap-5 p-4 rounded-xl hover:bg-gray-50 border border-transparent hover:border-gray-100 transition duration-300 cursor-pointer group shadow-sm hover:shadow-md bg-white">
                            <div
                                class="w-14 h-14 rounded-full bg-teal/10 flex items-center justify-center shrink-0 group-hover:bg-teal transition duration-300 shadow-inner">
                                <i
                                    class="fa-solid fa-chalkboard-user text-xl text-teal group-hover:text-white transition duration-300"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-navy text-lg group-hover:text-teal transition duration-300">
                                    Expert Instructors</h4>
                                <p class="text-sm text-gray-500 mt-1 font-light">Learn from industry leaders</p>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div
                            class="flex items-center gap-5 p-4 rounded-xl hover:bg-gray-50 border border-transparent hover:border-gray-100 transition duration-300 cursor-pointer group shadow-sm hover:shadow-md bg-white">
                            <div
                                class="w-14 h-14 rounded-full bg-orange/10 flex items-center justify-center shrink-0 group-hover:bg-orange transition duration-300 shadow-inner">
                                <i
                                    class="fa-solid fa-laptop-code text-xl text-orange group-hover:text-white transition duration-300"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-navy text-lg group-hover:text-orange transition duration-300">
                                    Modern Curriculum</h4>
                                <p class="text-sm text-gray-500 mt-1 font-light">Up-to-date and carefully crafted</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-8">
                        <a href="#"
                            class="relative inline-flex items-center justify-center px-10 py-4 overflow-hidden font-bold text-white bg-navy rounded-full group shadow-lg shadow-navy/30">
                            <span
                                class="absolute w-0 h-0 transition-all duration-500 ease-out bg-orange rounded-full group-hover:w-64 group-hover:h-56"></span>
                            <span class="relative flex items-center gap-3">Discover More <i
                                    class="fa-solid fa-arrow-right-long"></i></span>
                        </a>

                        <!-- Pulsating Video Button -->
                        <a href="#" class="flex items-center gap-4 group cursor-pointer">
                            <div class="relative w-14 h-14 flex items-center justify-center">
                                <span class="absolute inset-0 bg-orange/30 rounded-full animate-ping"></span>
                                <span
                                    class="absolute inset-0 bg-orange rounded-full flex items-center justify-center text-white scale-100 group-hover:scale-110 shadow-lg shadow-orange/40 transition duration-300">
                                    <i class="fa-solid fa-play ml-1"></i>
                                </span>
                            </div>
                            <span
                                class="font-bold text-navy uppercase tracking-widest text-sm group-hover:text-orange transition duration-300 border-b-2 border-transparent group-hover:border-orange pb-1">Watch
                                Intro</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Courses Section -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h4
                    class="text-orange font-semibold mb-3 flex items-center justify-center uppercase tracking-wider text-sm">
                    <i class="fa-solid fa-award text-orange mr-2 text-lg"></i> Popular Courses
                </h4>
                <h2 class="text-4xl md:text-5xl font-extrabold text-navy leading-tight">
                    Job Oriented <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-teal to-blue-600">Courses</span>
                </h2>
                <div class="w-24 h-1 bg-orange mx-auto mt-6 rounded-full"></div>
            </div>

            <!-- Courses Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Course 1 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Basic Computer">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Basic Computer</h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-solid fa-desktop text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Basic Computer</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 2 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1568227451240-b6f79029bfb1?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Ms Office">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Ms Office</h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-regular fa-file-word text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Ms Office</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 3 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1543286386-2e659306cd6c?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Advance Excel">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Advance Excel</h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-regular fa-file-excel text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Advance Excel</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 4 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="CCC">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">CCC</h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-solid fa-certificate text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">CCC</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 5 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Graphic Designing">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Graphic Designing
                                </h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-solid fa-pen-nib text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Graphic Designing</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 6 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Tally Prime">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Tally Prime</h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-solid fa-calculator text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Tally Prime</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 7 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Web Development">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Web Development</h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-solid fa-code text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Web Development</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course 8 -->
                <div class="group h-[320px] [perspective:1000px]">
                    <div
                        class="relative w-full h-full transition-all duration-700 [transform-style:preserve-3d] group-hover:[transform:rotateY(180deg)] shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-2xl rounded-2xl cursor-pointer">
                        <!-- Front Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-white rounded-2xl [backface-visibility:hidden] overflow-hidden flex flex-col border border-gray-100">
                            <!-- Image Header -->
                            <div class="h-[160px] w-full relative border-b border-gray-100">
                                <img src="https://images.unsplash.com/photo-1432888117426-1e5af10e623b?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover" alt="Digital Marketing">
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow bg-white">
                                <div class="flex justify-between items-center text-[11px] mb-3 font-semibold">
                                    <span class="text-[#2e52e0]"><i class="fa-solid fa-bookmark mr-1 text-[#2e52e0]"></i>
                                        Professional</span>
                                    <span class="text-orange"><i class="fa-solid fa-star text-orange mr-1"></i>
                                        4.9</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-auto tracking-tight">Digital Marketing
                                </h3>
                                <div class="text-[12px] text-[#4d2ee0] font-bold mt-4 flex items-center pb-1">
                                    Hover for Details <i class="fa-solid fa-arrows-rotate ml-2"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Back Side -->
                        <div
                            class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#0b3342] to-navy text-white rounded-2xl [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden flex flex-col items-center justify-center p-6 text-center border-2 border-teal">
                            <div
                                class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 border border-white/20 shadow-inner">
                                <i class="fa-solid fa-bullseye text-2xl text-orange"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Digital Marketing</h3>
                            <p class="text-gray-300 text-[13px] mb-6 font-light leading-relaxed">Explore our
                                comprehensive curriculum and start learning today.</p>
                            <a href="#"
                                class="inline-flex items-center gap-2 bg-orange hover:bg-[#ff4122] text-white px-6 py-2.5 rounded-full text-sm font-bold transition-all hover:scale-105 shadow-md shadow-orange/30 uppercase tracking-wider">
                                Enroll Now <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="#"
                    class="inline-flex items-center justify-center px-10 py-4 font-bold text-navy hover:text-orange transition-colors border-2 border-navy hover:border-orange rounded-full group bg-transparent">
                    View All Courses <i
                        class="fa-solid fa-arrow-right-long ml-3 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- News & Features Section -->
    <style>
        @keyframes custom-scroll-up {
            0% {
                transform: translateY(100%);
            }

            100% {
                transform: translateY(-100%);
            }
        }

        .animate-custom-scroll-up {
            animation: custom-scroll-up 15s linear infinite;
        }

        .animate-custom-scroll-up:hover {
            animation-play-state: paused;
        }

        @keyframes custom-scroll-left {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-custom-scroll-left {
            animation: custom-scroll-left 25s linear infinite;
            display: flex;
            width: max-content;
        }

        .animate-custom-scroll-left:hover {
            animation-play-state: paused;
        }

        @keyframes staff-scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-staff-scroll {
            animation: staff-scroll 30s linear infinite;
            display: flex;
            width: max-content;
        }

        .animate-staff-scroll:hover {
            animation-play-state: paused;
        }

        @keyframes gallery-scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-gallery-scroll {
            animation: gallery-scroll 40s linear infinite;
            display: flex;
            width: max-content;
        }

        .animate-gallery-scroll:hover {
            animation-play-state: paused;
        }
    </style>
    <section class="py-16 bg-white overflow-hidden border-t border-gray-100">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-12">

                <!-- Left Side: Latest News -->
                <div class="w-full lg:w-1/3">
                    <div
                        class="bg-gradient-to-r from-teal to-navy text-white p-5 rounded-t-2xl flex justify-between items-center shadow-lg">
                        <h3 class="font-bold tracking-wide text-lg"><i
                                class="fa-regular fa-bell mr-2 animate-[ring_2s_ease-in-out_infinite]"></i> Latest News
                        </h3>
                        <span
                            class="text-[10px] bg-orange px-2 py-1 rounded font-bold uppercase tracking-widest animate-pulse">Updates</span>
                    </div>
                    <div
                        class="bg-gray-50 border border-t-0 border-gray-200 rounded-b-2xl h-[380px] relative overflow-hidden shadow-inner">
                        <!-- Mask Gradients -->
                        <div
                            class="absolute inset-x-0 top-0 h-10 bg-gradient-to-b from-gray-50 to-transparent z-10 pointer-events-none">
                        </div>
                        <div
                            class="absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-gray-50 to-transparent z-10 pointer-events-none">
                        </div>

                        <div class="absolute inset-x-0 top-0 pt-4 px-6 mb-20 animate-custom-scroll-up">
                            <ul class="space-y-6 text-sm text-gray-700 font-medium">
                                <li class="flex gap-4 items-start border-b border-gray-300/60 pb-5 border-dashed">
                                    <div
                                        class="bg-white min-w-8 min-h-8 rounded-full flex items-center justify-center shadow-sm text-base">
                                        🎓</div>
                                    <p class="leading-relaxed">Participate in the SKiiTM Institute National Scholarship
                                        Exam across all India branches; visit your nearest center to apply.</p>
                                </li>
                                <li class="flex gap-4 items-start border-b border-gray-300/60 pb-5 border-dashed">
                                    <div
                                        class="bg-white min-w-8 min-h-8 rounded-full flex items-center justify-center shadow-sm text-base">
                                        📝</div>
                                    <p class="leading-relaxed">Bring two Blue/Black Ballpoints, an exam board, and your
                                        Admit Card for the scholarship examination.</p>
                                </li>
                                <li class="flex gap-4 items-start border-b border-gray-300/60 pb-5 border-dashed">
                                    <div
                                        class="bg-white min-w-8 min-h-8 rounded-full flex items-center justify-center shadow-sm text-base">
                                        ⏰</div>
                                    <p class="leading-relaxed">Report to the center on time; the SKiiTM Institute
                                        scholarship exam strictly commences at 09:00 AM</p>
                                </li>
                                <li class="flex gap-4 items-start border-b border-gray-300/60 pb-5 border-dashed">
                                    <div
                                        class="bg-white min-w-8 min-h-8 rounded-full flex items-center justify-center shadow-sm text-base">
                                        ⚠️</div>
                                    <p class="leading-relaxed">Appearing in the Offline Scholarship Exam is mandatory to
                                        avail of results and scholarship benefits.</p>
                                </li>
                                <li class="flex gap-4 items-start">
                                    <div
                                        class="bg-white min-w-8 min-h-8 rounded-full flex items-center justify-center shadow-sm text-base">
                                        ✨</div>
                                    <p class="leading-relaxed">New batches for Advanced Courses start on the 5th of next
                                        month! Ask reception.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Students Features -->
                <div class="w-full lg:w-2/3">
                    <div class="mb-8">
                        <h4 class="text-orange font-semibold flex items-center uppercase tracking-widest text-sm mb-2">
                            <i class="fa-solid fa-star text-orange mr-2"></i> Facilities
                        </h4>
                        <h2 class="text-4xl font-extrabold text-navy">Students To Features</h2>
                        <p class="text-sm text-gray-500 font-light mt-2">Explore our premium facilities developed
                            exactly to suit your needs</p>
                    </div>

                    <div
                        class="bg-gradient-to-r from-lightbg to-[#f0f9fa] rounded-2xl h-[330px] border border-gray-100 flex items-center relative overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.03)]">
                        <!-- Mask Gradients -->
                        <div
                            class="absolute inset-y-0 left-0 w-28 bg-gradient-to-r from-lightbg to-transparent z-10 pointer-events-none">
                        </div>
                        <div
                            class="absolute inset-y-0 right-0 w-28 bg-gradient-to-l from-[#f0f9fa] to-transparent z-10 pointer-events-none">
                        </div>

                        <div class="animate-custom-scroll-left gap-6 px-6">
                            <!-- Pack 1 -->
                            <div class="flex gap-6 shrink-0">
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-chalkboard-user text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Smart Classes</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-wifi text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Free Wi-Fi</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-computer text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Per Day Lab</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-file-signature text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Weekly Test</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-video text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Video Class</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-brands fa-youtube text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Revision Class</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-circle-question text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Doubt Class</h4>
                                </div>
                            </div>

                            <!-- Pack 2 (Duplicate for seamless endless scroll) -->
                            <div class="flex gap-6 shrink-0">
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-chalkboard-user text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Smart Classes</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-wifi text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Free Wi-Fi</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-computer text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Per Day Lab</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-file-signature text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Weekly Test</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-video text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Video Class</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-brands fa-youtube text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Revision Class</h4>
                                </div>
                                <div
                                    class="w-64 h-56 bg-white rounded-2xl shadow-md border-b-4 border-teal flex flex-col justify-center items-center text-center p-6 shrink-0 hover:-translate-y-3 transition-transform duration-300 cursor-pointer group">
                                    <i
                                        class="fa-solid fa-circle-question text-[40px] text-teal group-hover:text-orange transition-colors duration-300 mb-5"></i>
                                    <h4 class="font-bold text-navy text-[15px] group-hover:text-teal transition-colors">
                                        Facility of Doubt Class</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Important Fact Section -->
    <section class="py-10 bg-[#374b5c] relative">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-10">
                <h2
                    class="inline-block bg-[#8db4e2]/30 text-white font-extrabold text-4xl px-6 py-2 tracking-wide backdrop-blur-sm">
                    Important Fact</h2>
            </div>

            <!-- Facts Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 max-w-7xl mx-auto px-4">

                <!-- Fact 1: Purple -->
                <div class="flex justify-center">
                    <div
                        class="relative w-[240px] h-[240px] rounded-full border-[12px] border-[#a855f7] bg-white flex flex-col justify-center items-center text-center shadow-[0_10px_30px_rgba(0,0,0,0.3)] hover:scale-105 transition-transform duration-300">
                        <!-- Badge -->
                        <div
                            class="absolute -top-4 left-2 w-[70px] h-[70px] rounded-full bg-[#a855f7] text-white flex justify-center items-center text-3xl shadow-md">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h4 class="text-[#a855f7] text-sm mt-4 font-bold tracking-widest uppercase mb-1">Our Visitors
                        </h4>
                        <span class="text-[#a855f7] text-[40px] font-extrabold tracking-tight">100000 +</span>
                    </div>
                </div>

                <!-- Fact 2: Slate/Dark Blue -->
                <div class="flex justify-center">
                    <div
                        class="relative w-[240px] h-[240px] rounded-full border-[12px] border-[#314358] bg-white flex flex-col justify-center items-center text-center shadow-[0_10px_30px_rgba(0,0,0,0.3)] hover:scale-105 transition-transform duration-300">
                        <!-- Badge -->
                        <div
                            class="absolute -top-4 left-2 w-[70px] h-[70px] rounded-full bg-[#314358] text-white flex justify-center items-center text-[28px] shadow-md">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h4 class="text-[#314358] text-sm mt-4 font-bold tracking-widest uppercase mb-1">Total Center
                        </h4>
                        <span class="text-[#314358] text-[40px] font-extrabold tracking-tight">500 +</span>
                    </div>
                </div>

                <!-- Fact 3: Orange -->
                <div class="flex justify-center">
                    <div
                        class="relative w-[240px] h-[240px] rounded-full border-[12px] border-[#ea580c] bg-white flex flex-col justify-center items-center text-center shadow-[0_10px_30px_rgba(0,0,0,0.3)] hover:scale-105 transition-transform duration-300">
                        <!-- Badge -->
                        <div
                            class="absolute -top-4 left-2 w-[70px] h-[70px] rounded-full bg-[#ea580c] text-white flex justify-center items-center text-[28px] shadow-md">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h4
                            class="text-[#ea580c] text-sm mt-4 font-bold tracking-widest uppercase mb-1 px-8 leading-tight">
                            Students<br>Enrolled</h4>
                        <span class="text-[#ea580c] text-[40px] font-extrabold tracking-tight">6000 +</span>
                    </div>
                </div>

                <!-- Fact 4: Green -->
                <div class="flex justify-center">
                    <div
                        class="relative w-[240px] h-[240px] rounded-full border-[12px] border-[#22c55e] bg-white flex flex-col justify-center items-center text-center shadow-[0_10px_30px_rgba(0,0,0,0.3)] hover:scale-105 transition-transform duration-300">
                        <!-- Badge -->
                        <div
                            class="absolute -top-4 left-2 w-[70px] h-[70px] rounded-full bg-[#22c55e] text-white flex justify-center items-center text-[28px] shadow-md">
                            <i class="fa-solid fa-book"></i>
                        </div>
                        <h4 class="text-[#22c55e] text-sm mt-4 font-bold tracking-widest uppercase mb-1">Our Courses
                        </h4>
                        <span class="text-[#22c55e] text-[40px] font-extrabold tracking-tight">50 +</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Experienced Staff Section -->
    <section class="py-10 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h4
                    class="text-orange font-semibold mb-2 flex items-center justify-center uppercase tracking-wider text-sm">
                    <i class="fa-solid fa-users-gear text-orange mr-2"></i> Our Team
                </h4>
                <h2 class="text-4xl font-bold text-navy uppercase">Our Experienced Staffs</h2>
                <div class="w-24 h-1 bg-orange mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="relative overflow-hidden">
                <!-- Mask Gradients -->
                <div
                    class="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none">
                </div>
                <div
                    class="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none">
                </div>

                <div class="animate-staff-scroll gap-8 flex pb-12">
                    <!-- Staff Set 1 -->
                    <div class="flex gap-8">
                        <!-- Staff 1 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Irshad Ali">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Mr.
                                    IRSHAD ALI</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Chairman</p>
                            </div>
                        </div>

                        <!-- Staff 2 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Sahiba">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-instagram"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Miss.
                                    Sahiba</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Caller
                                    Executive</p>
                            </div>
                        </div>

                        <!-- Staff 3 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Imran Khan">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Mr.
                                    Imran Khan</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Sales
                                    Manager</p>
                            </div>
                        </div>

                        <!-- Staff 4 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Naushad Ali">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Mr.
                                    Naushad Ali</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Director</p>
                            </div>
                        </div>
                    </div>

                    <!-- Staff Set 2 (Duplicated for seamless loop) -->
                    <div class="flex gap-8">
                        <!-- Staff 1 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Irshad Ali">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Mr.
                                    IRSHAD ALI</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Chairman</p>
                            </div>
                        </div>

                        <!-- Staff 2 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Sahiba">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-instagram"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Miss.
                                    Sahiba</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Caller
                                    Executive</p>
                            </div>
                        </div>

                        <!-- Staff 3 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Imran Khan">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Mr.
                                    Imran Khan</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Sales
                                    Manager</p>
                            </div>
                        </div>

                        <!-- Staff 4 -->
                        <div
                            class="w-[300px] bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden group hover:-translate-y-3 transition-all duration-500">
                            <div class="relative h-[320px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=400&fit=crop"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                    alt="Naushad Ali">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-navy/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center pb-8">
                                    <div class="flex gap-4">
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-twitter"></i></a>
                                        <a href="#"
                                            class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center hover:bg-orange hover:text-white transition-all"><i
                                                class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-xl font-bold text-navy group-hover:text-teal transition-colors">Mr.
                                    Naushad Ali</h3>
                                <p class="text-orange font-semibold text-sm uppercase tracking-widest mt-1">Director</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Business Models -->
    <section class="pb-10 bg-white relative">
        <div class="absolute inset-0 opacity-5"
            style="background-image: radial-gradient(#062633 1px, transparent 1px); background-size: 30px 30px;"></div>
        <div class="container max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center mb-5">
                <h4
                    class="text-orange font-semibold mb-2 flex items-center justify-center uppercase tracking-wider text-sm">
                    <i class="fa-solid fa-book-open text-orange mr-2"></i> Event
                </h4>
                <h2 class="text-4xl font-bold text-navy">Business Models</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-8 gap-y-12">

                <!-- Image Card 1 -->
                <div class="rounded overflow-hidden shadow-sm">
                    <img src="https://skiitminstitute.com/head_office/upload/370_252_67607370_252_66546premium_photo-1661331911412-330f2e99cf53.jpg"
                        alt="Event Image" class="w-full h-full object-cover">
                </div>

                <!-- Image Card 2 -->
                <div class="rounded overflow-hidden shadow-sm">
                    <img src="https://skiitminstitute.com/head_office/upload/370_252_64022370_252_73982Computer-Lab-02-q59alxkw3d4s38f3mk860lgxajiebl1sxa0uxckqzk.jpg"
                        alt="Event Image" class="w-full h-full object-cover">
                </div>

                <!-- Image Card 3 -->
                <div class="rounded overflow-hidden shadow-sm">
                    <img src="https://skiitminstitute.com/head_office/upload/370_252_589760cfd1ee17de80fe86fc745321eebb564.jpg"
                        alt="Event Image" class="w-full h-full object-cover">
                </div>

                <!-- Image Card 4 -->
                <div class="rounded overflow-hidden shadow-sm">
                    <img src="https://skiitminstitute.com/head_office/upload/370_252_589760cfd1ee17de80fe86fc745321eebb564.jpg"
                        alt="Event Image" class="w-full h-full object-cover">
                </div>

            </div>
        </div>
    </section>


    <!-- Upcoming Events Section -->
    <section class="pb-10 bg-white relative">
        <div class="absolute inset-0 opacity-5"
            style="background-image: radial-gradient(#062633 1px, transparent 1px); background-size: 30px 30px;"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <h4
                    class="text-orange font-semibold mb-2 flex items-center justify-center uppercase tracking-wider text-sm">
                    <i class="fa-solid fa-book-open text-orange mr-2"></i> Event
                </h4>
                <h2 class="text-4xl font-bold text-navy">Upcoming Events</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                <!-- Event Card 1 -->
                <div
                    class="bg-cardbg rounded p-8 pt-10 relative mt-6 border-b-2 border-transparent hover:border-orange transition duration-300 group shadow-sm">
                    <div
                        class="absolute -top-6 left-8 bg-orange text-white w-[60px] h-[70px] flex flex-col items-center justify-center rounded shadow-lg">
                        <span class="text-2xl font-bold leading-none">24</span>
                        <span class="text-[11px] uppercase tracking-wider mt-1">May</span>
                    </div>
                    <ul class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">
                        <li class="flex items-center"><i class="fa-solid fa-clock text-orange mr-2"></i> 8:00 AM - 5:00
                            PM</li>
                    </ul>
                    <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                            href="#">Start a
                            Web Design class in the new session</a></h3>
                    <p class="text-gray-500 flex items-center mb-5 text-[15px]"><i
                            class="fa-solid fa-location-dot text-orange mr-2"></i> New York, USA</p>
                    <a href="#" class="text-orange font-semibold text-sm hover:underline">Read More <i
                            class="fa-solid fa-arrow-right-long ml-1"></i></a>
                </div>
                <!-- Event Card 2 -->
                <div
                    class="bg-cardbg rounded p-8 pt-10 relative mt-6 border-b-2 border-transparent hover:border-orange transition duration-300 group shadow-sm">
                    <div
                        class="absolute -top-6 left-8 bg-orange text-white w-[60px] h-[70px] flex flex-col items-center justify-center rounded shadow-lg">
                        <span class="text-2xl font-bold leading-none">25</span>
                        <span class="text-[11px] uppercase tracking-wider mt-1">May</span>
                    </div>
                    <ul class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">
                        <li class="flex items-center"><i class="fa-solid fa-clock text-orange mr-2"></i> 9:00 AM - 3:00
                            PM</li>
                    </ul>
                    <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a href="#">A
                            new
                            seminar will be held on tech trending</a></h3>
                    <p class="text-gray-500 flex items-center mb-5 text-[15px]"><i
                            class="fa-solid fa-location-dot text-orange mr-2"></i> Washington, USA</p>
                    <a href="#" class="text-orange font-semibold text-sm hover:underline">Read More <i
                            class="fa-solid fa-arrow-right-long ml-1"></i></a>
                </div>
                <!-- Event Card 3 -->
                <div
                    class="bg-cardbg rounded p-8 pt-10 relative mt-6 border-b-2 border-transparent hover:border-orange transition duration-300 group shadow-sm">
                    <div
                        class="absolute -top-6 left-8 bg-orange text-white w-[60px] h-[70px] flex flex-col items-center justify-center rounded shadow-lg">
                        <span class="text-2xl font-bold leading-none">28</span>
                        <span class="text-[11px] uppercase tracking-wider mt-1">May</span>
                    </div>
                    <ul class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">
                        <li class="flex items-center"><i class="fa-solid fa-clock text-orange mr-2"></i> 10:00 AM - 4:00
                            PM</li>
                    </ul>
                    <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                            href="#">Learn
                            UX/UI complete class starting soon</a></h3>
                    <p class="text-gray-500 flex items-center mb-5 text-[15px]"><i
                            class="fa-solid fa-location-dot text-orange mr-2"></i> Boston, USA</p>
                    <a href="#" class="text-orange font-semibold text-sm hover:underline">Read More <i
                            class="fa-solid fa-arrow-right-long ml-1"></i></a>
                </div>
                <!-- Event Card 4 -->
                <div
                    class="bg-cardbg rounded p-8 pt-10 relative mt-6 border-b-2 border-transparent hover:border-orange transition duration-300 group shadow-sm">
                    <div
                        class="absolute -top-6 left-8 bg-orange text-white w-[60px] h-[70px] flex flex-col items-center justify-center rounded shadow-lg">
                        <span class="text-2xl font-bold leading-none">30</span>
                        <span class="text-[11px] uppercase tracking-wider mt-1">May</span>
                    </div>
                    <ul class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">
                        <li class="flex items-center"><i class="fa-solid fa-clock text-orange mr-2"></i> 9:00 AM - 1:00
                            PM</li>
                    </ul>
                    <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                            href="#">Graphic
                            design class advanced topic overview</a></h3>
                    <p class="text-gray-500 flex items-center mb-5 text-[15px]"><i
                            class="fa-solid fa-location-dot text-orange mr-2"></i> Chicago, USA</p>
                    <a href="#" class="text-orange font-semibold text-sm hover:underline">Read More <i
                            class="fa-solid fa-arrow-right-long ml-1"></i></a>
                </div>
                <!-- Event Card 5 -->
                <div
                    class="bg-cardbg rounded p-8 pt-10 relative mt-6 border-b-2 border-transparent hover:border-orange transition duration-300 group shadow-sm">
                    <div
                        class="absolute -top-6 left-8 bg-orange text-white w-[60px] h-[70px] flex flex-col items-center justify-center rounded shadow-lg">
                        <span class="text-2xl font-bold leading-none">02</span>
                        <span class="text-[11px] uppercase tracking-wider mt-1">Jun</span>
                    </div>
                    <ul class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">
                        <li class="flex items-center"><i class="fa-solid fa-clock text-orange mr-2"></i> 10:00 AM - 5:00
                            PM</li>
                    </ul>
                    <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                            href="#">Annual
                            Sports day and culture program</a></h3>
                    <p class="text-gray-500 flex items-center mb-5 text-[15px]"><i
                            class="fa-solid fa-location-dot text-orange mr-2"></i> Miami, USA</p>
                    <a href="#" class="text-orange font-semibold text-sm hover:underline">Read More <i
                            class="fa-solid fa-arrow-right-long ml-1"></i></a>
                </div>
                <!-- Event Card 6 -->
                <div
                    class="bg-cardbg rounded p-8 pt-10 relative mt-6 border-b-2 border-transparent hover:border-orange transition duration-300 group shadow-sm">
                    <div
                        class="absolute -top-6 left-8 bg-orange text-white w-[60px] h-[70px] flex flex-col items-center justify-center rounded shadow-lg">
                        <span class="text-2xl font-bold leading-none">05</span>
                        <span class="text-[11px] uppercase tracking-wider mt-1">Jun</span>
                    </div>
                    <ul class="flex items-center gap-4 text-xs font-semibold text-gray-500 mb-4 uppercase tracking-wider">
                        <li class="flex items-center"><i class="fa-solid fa-clock text-orange mr-2"></i> 8:00 AM - 2:00
                            PM</li>
                    </ul>
                    <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                            href="#">Global
                            alumni meet & startup exhibition</a></h3>
                    <p class="text-gray-500 flex items-center mb-5 text-[15px]"><i
                            class="fa-solid fa-location-dot text-orange mr-2"></i> Seattle, USA</p>
                    <a href="#" class="text-orange font-semibold text-sm hover:underline">Read More <i
                            class="fa-solid fa-arrow-right-long ml-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-24 bg-lightbg relative">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h4
                    class="text-orange font-semibold mb-2 flex items-center justify-center uppercase tracking-wider text-sm">
                    <i class="fa-solid fa-book-open text-orange mr-2"></i> Testimonial
                </h4>
                <h2 class="text-4xl font-bold text-navy">What Our Clients Says</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Client 1 -->
                <div
                    class="bg-cardbg p-10 rounded-lg text-center shadow-sm relative pt-12 transform hover:-translate-y-2 transition duration-300">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop"
                            alt="Sarah" class="w-[80px] h-[80px] rounded-full border-[5px] border-white shadow-md">
                    </div>
                    <div class="text-orange text-4xl mb-4 opacity-50"><i class="fa-solid fa-quote-left"></i></div>
                    <p class="text-gray-500 mb-6 italic leading-relaxed text-[15px]">"Lorem ipsum dolor sit amet,
                        consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."
                    </p>
                    <h4 class="font-bold text-navy h-5">Sarah Johnson</h4>
                    <span class="text-xs text-orange uppercase tracking-widest font-semibold block mt-1">Student</span>
                </div>
                <!-- Client 2 -->
                <div
                    class="bg-white p-10 rounded-lg text-center shadow-[0_5px_20px_rgba(0,0,0,0.05)] border-b-4 border-orange relative pt-12 transform md:-translate-y-4">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop"
                            alt="Michael" class="w-[80px] h-[80px] rounded-full border-[5px] border-white shadow-md">
                    </div>
                    <div class="text-orange text-4xl mb-4 opacity-50"><i class="fa-solid fa-quote-left"></i></div>
                    <p class="text-gray-500 mb-6 italic leading-relaxed text-[15px]">"Ut enim ad minim veniam, quis
                        nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute irure."
                    </p>
                    <h4 class="font-bold text-navy h-5">Michael Bean</h4>
                    <span class="text-xs text-orange uppercase tracking-widest font-semibold block mt-1">Developer</span>
                </div>
                <!-- Client 3 -->
                <div
                    class="bg-cardbg p-10 rounded-lg text-center shadow-sm relative pt-12 transform hover:-translate-y-2 transition duration-300">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop"
                            alt="David" class="w-[80px] h-[80px] rounded-full border-[5px] border-white shadow-md">
                    </div>
                    <div class="text-orange text-4xl mb-4 opacity-50"><i class="fa-solid fa-quote-left"></i></div>
                    <p class="text-gray-500 mb-6 italic leading-relaxed text-[15px]">"Duis aute irure dolor in
                        reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur excepteur sint."
                    </p>
                    <h4 class="font-bold text-navy h-5">David Smith</h4>
                    <span class="text-xs text-orange uppercase tracking-widest font-semibold block mt-1">Designer</span>
                </div>
            </div>

            <!-- Pagination Docs -->
            <div class="flex justify-center mt-12 gap-2">
                <button class="w-8 h-2 rounded bg-orange transition-all"></button>
                <button class="w-2 h-2 rounded-full bg-gray-300 hover:bg-orange transition-all"></button>
                <button class="w-2 h-2 rounded-full bg-gray-300 hover:bg-orange transition-all"></button>
            </div>
        </div>
    </section>

    <!-- GALLERY Section -->
    <section class="py-10 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <!-- Header mirrored from screenshot -->
            <div class="text-center mb-6 relative">
                <div class="inline-block relative">
                    <h2 class="text-4xl font-extrabold text-[#1e293b] tracking-widest uppercase relative z-10">Gallery
                    </h2>
                    <div class="absolute -bottom-4 left-0 right-0 h-1 bg-navy/20"></div>
                </div>
                <div class="mt-4 flex flex-col items-center">
                    <i class="fa-solid fa-graduation-cap text-navy text-2xl -mt-2"></i>
                </div>
            </div>

            <!-- Certificates Continuous Slider -->
            <div class="relative overflow-hidden group">
                <!-- Soft Glow Edges -->
                <div
                    class="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none">
                </div>
                <div
                    class="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none">
                </div>

                <div class="animate-gallery-scroll gap-10 py-5">
                    <!-- Set 1 -->
                    <div class="flex gap-10 items-center">
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/671607f23c932.jpg"
                                class="max-w-full max-h-full object-contain" alt="Certificate of Incorporation">
                        </div>
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/671608240f9f8.jpg"
                                class="max-w-full max-h-full object-contain" alt="UDYAM Registration">
                        </div>
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/671608489c68c.jpg"
                                class="max-w-full max-h-full object-contain" alt="ISO 9001:2015 Certificate">
                        </div>
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/6716086f669a0.jpg"
                                class="max-w-full max-h-full object-contain" alt="ISO Quality Management">
                        </div>
                    </div>
                    <!-- Duplicate Set for loop -->
                    <div class="flex gap-10 items-center">
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/671607f23c932.jpg"
                                class="max-w-full max-h-full object-contain" alt="Certificate of Incorporation">
                        </div>
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/671608240f9f8.jpg"
                                class="max-w-full max-h-full object-contain" alt="UDYAM Registration">
                        </div>
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/671608489c68c.jpg"
                                class="max-w-full max-h-full object-contain" alt="ISO 9001:2015 Certificate">
                        </div>
                        <div
                            class="w-[350px] bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:scale-105 transition-transform duration-500 cursor-pointer p-4 h-[500px] flex items-center justify-center">
                            <img src="https://skiitminstitute.com/admin/uploads/gallery/6716086f669a0.jpg"
                                class="max-w-full max-h-full object-contain" alt="ISO Quality Management">
                        </div>
                    </div>
                </div>
            </div>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="https://skiitminstitute.com/gallery.php" target="_blank"
                    class="inline-block bg-[#007bff] hover:bg-[#0056b3] text-white px-10 py-4 rounded-md font-bold text-lg shadow-lg hover:shadow-xl transition-all uppercase tracking-wide">
                    View All Gallery Images
                </a>
            </div>
        </div>
    </section>

    <!-- Latest Blog Section -->
    <section class="py-24 bg-lightbg relative">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h4
                    class="text-orange font-semibold mb-2 flex items-center justify-center uppercase tracking-wider text-sm">
                    <i class="fa-solid fa-book-open text-orange mr-2"></i> News & Blog
                </h4>
                <h2 class="text-4xl font-bold text-navy">Latest Blog & News</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Blog 1 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition duration-300 group">
                    <div class="relative h-[220px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=600&auto=format&fit=crop"
                            alt="Blog 1"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute bottom-4 left-4 bg-orange text-white text-[11px] font-bold px-3 py-1 rounded shadow-md uppercase tracking-wider">
                            Education</div>
                    </div>
                    <div class="p-8">
                        <div
                            class="flex items-center text-[12px] font-semibold text-gray-400 mb-4 uppercase tracking-widest gap-6 border-b border-gray-100 pb-4">
                            <span class="text-orange flex items-center"><i class="fa-solid fa-user mr-2"></i>
                                Admin</span>
                            <span class="flex items-center"><i class="fa-solid fa-calendar mr-2"></i> 10 May,
                                2023</span>
                        </div>
                        <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                                href="#">How
                                to promote your education in life</a></h3>
                        <p class="text-gray-500 text-[15px] mb-5 leading-relaxed">Lorem ipsum dolor sit amet,
                            consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                        <a href="#"
                            class="text-orange font-bold text-[13px] uppercase tracking-widest flex items-center hover:text-navy transition">Read
                            More <i class="fa-solid fa-plus text-[10px] ml-1"></i></a>
                    </div>
                </div>
                <!-- Blog 2 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition duration-300 group">
                    <div class="relative h-[220px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=600&auto=format&fit=crop"
                            alt="Blog 2"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute bottom-4 left-4 bg-orange text-white text-[11px] font-bold px-3 py-1 rounded shadow-md uppercase tracking-wider">
                            Business</div>
                    </div>
                    <div class="p-8">
                        <div
                            class="flex items-center text-[12px] font-semibold text-gray-400 mb-4 uppercase tracking-widest gap-6 border-b border-gray-100 pb-4">
                            <span class="text-orange flex items-center"><i class="fa-solid fa-user mr-2"></i>
                                Admin</span>
                            <span class="flex items-center"><i class="fa-solid fa-calendar mr-2"></i> 12 May,
                                2023</span>
                        </div>
                        <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                                href="#">We
                                provide wellness for your future</a></h3>
                        <p class="text-gray-500 text-[15px] mb-5 leading-relaxed">Lorem ipsum dolor sit amet,
                            consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                        <a href="#"
                            class="text-orange font-bold text-[13px] uppercase tracking-widest flex items-center hover:text-navy transition">Read
                            More <i class="fa-solid fa-plus text-[10px] ml-1"></i></a>
                    </div>
                </div>
                <!-- Blog 3 -->
                <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition duration-300 group">
                    <div class="relative h-[220px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=600&auto=format&fit=crop"
                            alt="Blog 3"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute bottom-4 left-4 bg-orange text-white text-[11px] font-bold px-3 py-1 rounded shadow-md uppercase tracking-wider">
                            Learning</div>
                    </div>
                    <div class="p-8">
                        <div
                            class="flex items-center text-[12px] font-semibold text-gray-400 mb-4 uppercase tracking-widest gap-6 border-b border-gray-100 pb-4">
                            <span class="text-orange flex items-center"><i class="fa-solid fa-user mr-2"></i>
                                Admin</span>
                            <span class="flex items-center"><i class="fa-solid fa-calendar mr-2"></i> 15 May,
                                2023</span>
                        </div>
                        <h3 class="text-xl font-bold text-navy mb-4 group-hover:text-orange transition"><a
                                href="#">A
                                new way to learn things easily</a></h3>
                        <p class="text-gray-500 text-[15px] mb-5 leading-relaxed">Lorem ipsum dolor sit amet,
                            consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                        <a href="#"
                            class="text-orange font-bold text-[13px] uppercase tracking-widest flex items-center hover:text-navy transition">Read
                            More <i class="fa-solid fa-plus text-[10px] ml-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
