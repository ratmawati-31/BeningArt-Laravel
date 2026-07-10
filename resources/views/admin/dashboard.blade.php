@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8">

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- Kategori -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.02] transition-all duration-300 border-t-4 border-blue-500 p-6 relative overflow-hidden group">

            <div class="flex justify-between items-center relative z-10">

                <div>

                    <p class="uppercase tracking-wider text-xs text-slate-400 font-semibold">
                        Total Kategori
                    </p>

                    <h2 class="text-5xl font-extrabold text-blue-600 mt-2">
                        {{ $totalKategori }}
                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">

                    <x-heroicon-o-folder class="w-7 h-7"/>

                </div>

            </div>

            <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>

        </div>

        <!-- Produk -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.02] transition-all duration-300 border border-slate-100 p-6 relative overflow-hidden group">

            <div class="flex justify-between items-center relative z-10">

                <div>

                    <p class="uppercase tracking-wider text-xs text-slate-400 font-semibold">
                        Total Produk
                    </p>

                    <h2 class="text-5xl font-extrabold text-cyan-500 mt-2">
                        {{ $totalProduk }}
                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-cyan-50 text-cyan-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">

                    <x-heroicon-o-squares-2x2 class="w-7 h-7"/>

                </div>

            </div>

            <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-cyan-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>

        </div>

        <!-- Pesanan -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.02] transition-all duration-300 border border-slate-100 p-6 relative overflow-hidden group">

            <div class="flex justify-between items-center relative z-10">

                <div>

                    <p class="uppercase tracking-wider text-xs text-slate-400 font-semibold">
                        Total Pesanan
                    </p>

                    <h2 class="text-5xl font-extrabold text-green-600 mt-2">
                        {{ $totalPesanan }}
                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">

                    <x-heroicon-o-shopping-bag class="w-7 h-7"/>

                </div>

            </div>

            <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>

        </div>

        <!-- Custom -->
        <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.02] transition-all duration-300 border border-slate-100 p-6 relative overflow-hidden group">

            <div class="flex justify-between items-center relative z-10">

                <div>

                    <p class="uppercase tracking-wider text-xs text-slate-400 font-semibold">
                        Pesanan Custom
                    </p>

                    <h2 class="text-5xl font-extrabold text-orange-500 mt-2">
                        {{ $totalCustom }}
                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">

                    <x-heroicon-o-pencil-square class="w-7 h-7"/>

                </div>

            </div>

            <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-orange-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>

        </div>

    </div>

    <!-- Grafik -->

    <div class="grid lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 border border-slate-100 p-8">

            <h2 class="text-lg font-bold text-slate-700 mb-6 flex items-center gap-2">
                <x-heroicon-o-chart-bar class="w-5 h-5 text-blue-500"/>
                Grafik Penjualan
            </h2>

            <canvas id="salesChart" height="120"></canvas>

        </div>

        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-slate-100 p-8">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
            <x-heroicon-o-chart-pie class="w-6 h-6 text-blue-600"/>
            Ringkasan Pesanan
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Distribusi status pesanan.
        </p>
    </div>

    <div class="h-[340px] flex items-center justify-center">
        <canvas id="donutChart"></canvas>
    </div>

</div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx=document.getElementById('salesChart');

new Chart(ctx,{
type:'line',
data:{
labels:['Sen','Sel','Rab','Kam','Jum','Sab','Min'],
datasets:[{
label:'Penjualan',
data:[10,30,15,40,25,35,50],
borderColor:'#2563EB',
backgroundColor:'rgba(37,99,235,.15)',
fill:true,
tension:.4
}]
}
});

const donut=document.getElementById('donutChart');

new Chart(donut,{
type:'doughnut',
data:{
labels:['Diproses','Dikirim','Selesai'],
datasets:[{
data:[12,8,20],
backgroundColor:[
'#2563EB',
'#22C55E',
'#F59E0B'
]
}]
}
});

</script>

<div class="text-center text-slate-400 mt-10">

© {{ date('Y') }}
Bening'Art Dashboard

</div>

@endpush
