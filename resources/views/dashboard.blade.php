<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Unfinished Card -->
                <div
                    class="relative overflow-hidden rounded-xl p-6 text-white bg-gradient-to-br from-red-400 to-orange-400 shadow-lg">
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white opacity-10 rounded-full"></div>
                    <div class="absolute -right-2 top-8 w-20 h-20 bg-white opacity-10 rounded-full"></div>

                    <p class="font-semibold text-sm opacity-90">Unfinished Tasks</p>
                    <p class="text-4xl font-bold mt-2">{{ $unfinished }}</p>
                    <p class="text-sm mt-4 opacity-90">Need your attention</p>
                </div>

                <!-- Done Card -->
                <div
                    class="relative overflow-hidden rounded-xl p-6 text-white bg-gradient-to-br from-emerald-400 to-teal-500 shadow-lg">
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white opacity-10 rounded-full"></div>
                    <div class="absolute -right-2 top-8 w-20 h-20 bg-white opacity-10 rounded-full"></div>

                    <p class="font-semibold text-sm opacity-90">Done Tasks</p>
                    <p class="text-4xl font-bold mt-2">{{ $done }}</p>
                    <p class="text-sm mt-4 opacity-90">Great job!</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
