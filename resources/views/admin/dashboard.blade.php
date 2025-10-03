<x-app-layout>
    <div class="bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
                <span class="text-sm text-gray-500">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</span>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Buku -->
                <a href="{{ route('books.index') }}" class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h5 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Buku</h5>
                            <span class="text-4xl font-bold text-gray-800">{{ $totalBuku }}</span>
                        </div>
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-book text-2xl text-blue-600"></i>
                        </div>
                    </div>
                </a>

                <!-- Peminjaman Aktif -->
                <a href="{{ route('admin.peminjaman.aktif') }}" class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h5 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Peminjaman Aktif</h5>
                            <span class="text-4xl font-bold text-gray-800">{{ $totalPeminjaman }}</span>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-clock text-2xl text-green-600"></i>
                        </div>
                    </div>
                </a>

                <!-- Terlambat -->
                <a href="{{ route('admin.peminjaman.terlambat') }}" class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h5 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Terlambat</h5>
                            <span class="text-4xl font-bold text-gray-800">{{ $totalTerlambat }}</span>
                        </div>
                        <div class="p-3 bg-red-100 rounded-lg">
                            <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                        </div>
                    </div>
                </a>

                <!-- Total Siswa -->
                <a href="{{ route('admin.siswa') }}" class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 p-6 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <h5 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Siswa</h5>
                            <span class="text-4xl font-bold text-gray-800">{{ $totalUser }}</span>
                        </div>
                        <div class="p-3 bg-indigo-100 rounded-lg">
                            <i class="fas fa-users text-2xl text-indigo-600"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Welcome & Quick Actions -->
                <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Selamat Datang, Admin!</h4>
                    <p class="text-gray-600 mb-6">Gunakan menu di bawah untuk akses cepat ke fitur-fitur penting.</p>
                    <div class="flex flex-col gap-3">
                        <a href="{{ route('admin.riwayat.peminjaman') }}" class="w-full text-left inline-flex items-center px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 font-medium">
                            <i class="fas fa-history w-6 text-center mr-2"></i>
                            <span>Riwayat Peminjaman</span>
                        </a>
                        <a href="{{ route('admin.siswa.menunggu') }}" class="w-full text-left inline-flex items-center px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 font-medium">
                            <i class="fas fa-user-clock w-6 text-center mr-2"></i>
                            <span>Persetujuan Siswa</span>
                        </a>
                        <a href="{{ route('books.create') }}" class="w-full text-left inline-flex items-center px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-300 font-medium">
                            <i class="fas fa-plus-circle w-6 text-center mr-2"></i>
                            <span>Tambah Buku Baru</span>
                        </a>
                    </div>
                </div>

                <!-- Statistik Diagram -->
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-chart-line mr-3 text-gray-600"></i>
                        Statistik Peminjaman per Bulan
                    </h3>
                    <div class="relative" style="height: 300px;">
                        <canvas id="peminjamanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
        
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const peminjamanData = @json($dataPeminjaman);

        const ctx = document.getElementById('peminjamanChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: peminjamanData,
                    backgroundColor: 'rgba(59, 130, 246, 0.5)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 4,
                    hoverBackgroundColor: 'rgba(59, 130, 246, 0.7)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: false 
                    },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 12,
                        displayColors: false,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#e5e7eb',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                family: "'Figtree', sans-serif",
                                size: 12
                            },
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                family: "'Figtree', sans-serif",
                                size: 12
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    });
    </script>
</x-app-layout>
