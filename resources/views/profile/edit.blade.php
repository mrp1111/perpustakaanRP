<x-app-layout>
    <div class="py-12 bg-gray-50">
        <!-- Profile Header Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
            <div class="bg-white rounded-2xl p-8 shadow-md border border-gray-200">
                <div class="flex items-center space-x-6">
                    <div class="h-24 w-24 rounded-full bg-blue-100 flex items-center justify-center ring-4 ring-blue-200">
                        <i class="fas fa-user text-4xl text-blue-600"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">{{ Auth::user()->name }}</h1>
                        <p class="text-gray-600 mt-1">{{ Auth::user()->email }}</p>
                        <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Forms Section -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Profile Information -->
            <div class="bg-white shadow-md rounded-2xl overflow-hidden border border-gray-200">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <div class="flex items-center">
                        <i class="fas fa-user-circle text-blue-600 text-xl mr-3"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Informasi Profil</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Update Password -->
            <div class="bg-white shadow-md rounded-2xl overflow-hidden border border-gray-200">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <div class="flex items-center">
                        <i class="fas fa-key text-blue-600 text-xl mr-3"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Ubah Kata Sandi</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            
        </div>
    </div>
</x-app-layout>
