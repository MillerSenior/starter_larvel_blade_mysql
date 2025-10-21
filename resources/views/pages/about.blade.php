<x-layout.app>
    <x-slot name="heading">About Us</x-slot>

    <!-- About Hero -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl shadow-2xl p-12 text-center mb-12">
        <h1 class="text-4xl font-bold text-white mb-4">About {{ config('app.name') }}</h1>
        <p class="text-xl text-purple-100 max-w-3xl mx-auto">
            Building modern web applications with cutting-edge technology
        </p>
    </div>

    <!-- Mission & Vision -->
    <div class="grid md:grid-cols-2 gap-8 mb-12">
        <div class="bg-white p-8 rounded-xl shadow-lg">
            <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
            <p class="text-gray-600 leading-relaxed">
                To provide developers with a robust, scalable, and modern starter template that accelerates
                the development process while maintaining best practices and industry standards.
            </p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-lg">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h2>
            <p class="text-gray-600 leading-relaxed">
                To become the go-to solution for building production-ready Laravel applications with 
                modern frontend technologies, empowering developers worldwide.
            </p>
        </div>
    </div>

    <!-- Timeline -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Journey</h2>
        <div class="space-y-8">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0 w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                    1
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Planning & Research</h3>
                    <p class="text-gray-600">Analyzed developer needs and identified key features for modern web applications.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0 w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                    2
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Development</h3>
                    <p class="text-gray-600">Built a robust architecture using Laravel 11, Livewire 3, and modern frontend tools.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0 w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">
                    3
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Testing & Refinement</h3>
                    <p class="text-gray-600">Rigorous testing and optimization to ensure production-ready quality.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0 w-12 h-12 bg-yellow-600 rounded-full flex items-center justify-center text-white font-bold">
                    4
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Launch & Beyond</h3>
                    <p class="text-gray-600">Continuous improvement and updates to stay current with best practices.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section Placeholder -->
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Team</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @for($i = 1; $i <= 3; $i++)
            <div class="text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-indigo-400 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-4xl font-bold">
                    {{ chr(64 + $i) }}
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Team Member {{ $i }}</h3>
                <p class="text-gray-600">Position Title</p>
            </div>
            @endfor
        </div>
    </div>
</x-layout.app>

