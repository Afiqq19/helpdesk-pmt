<div id="detailModal" class="fixed inset-0 bg-black/60 hidden z-[50] flex justify-center items-center p-4 backdrop-blur-sm transition-opacity duration-300">
    
    <div class="bg-white rounded-2xl max-w-6xl w-full relative shadow-2xl overflow-hidden transform scale-100 transition-transform duration-300">
        
        <div class="bg-gradient-to-r from-blue-700 to-blue-600 p-5 text-white flex justify-between items-center shadow-md">
            <div>
                <h3 class="font-bold text-xl flex items-center gap-2">
                    <i class="fas fa-info-circle"></i> Detail Pengerjaan
                </h3>
                <p class="text-blue-100 text-xs mt-1 tracking-wide opacity-90">
                    KODE TIKET: <span id="detailCode" class="font-mono font-bold bg-white/20 px-2 py-0.5 rounded text-white"></span>
                </p>
            </div>
            <button onclick="closeDetailModal()" class="bg-white/10 hover:bg-white/20 w-8 h-8 rounded-full flex items-center justify-center transition text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto max-h-[80vh] space-y-6">
            
            <div class="flex flex-col md:flex-row justify-between items-start gap-4 border-b border-gray-100 pb-4">
                <div class="flex-1 space-y-2">
                    <div>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Judul Keluhan</span>
                        <h2 class="text-xl font-bold text-gray-800 leading-tight" id="detailTitle">-</h2>
                    </div>
                    <div class="flex flex-col gap-1 text-sm text-gray-600">
                         <p class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-red-500 w-4 text-center"></i> 
                            <span id="detailLocation" class="font-medium">-</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fas fa-user-tag text-indigo-500 w-4 text-center"></i>
                            <span>Pelapor: <strong id="detailReporter" class="text-gray-800">-</strong></span>
                        </p>
                    </div>
                </div>
                <div>
                    <span id="detailStatus" class="px-4 py-2 rounded-full text-xs font-bold shadow-sm uppercase tracking-wide">
                        -
                    </span>
                </div>
            </div>

            <div class="py-2">
                <h4 class="text-[10px] font-bold text-gray-400 uppercase mb-4 text-center">Timeline Pengerjaan</h4>
                <div class="flex items-center justify-center relative px-4">
                    <div class="absolute top-1/2 left-[15%] right-[15%] h-1 bg-gray-200 -translate-y-1/2 z-0"></div>
                    <div id="line1" class="absolute top-1/2 left-[15%] w-[35%] h-1 bg-gray-200 -translate-y-1/2 z-0 transition-all duration-500"></div>
                    <div id="line2" class="absolute top-1/2 left-[50%] w-[35%] h-1 bg-gray-200 -translate-y-1/2 z-0 transition-all duration-500"></div>

                    <div class="relative z-10 flex flex-col items-center w-1/3">
                        <div id="step1" class="w-8 h-8 bg-white border-2 border-gray-300 text-gray-400 rounded-full flex items-center justify-center shadow-sm transition-all duration-300 mb-2">
                            <i class="fas fa-file-alt text-xs"></i>
                        </div>
                        <span class="text-[10px] font-bold text-gray-700">Masuk</span>
                        <span id="timelineCreated" class="text-[9px] text-gray-500">-</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center w-1/3">
                        <div id="step2" class="w-8 h-8 bg-white border-2 border-gray-300 text-gray-400 rounded-full flex items-center justify-center shadow-sm transition-all duration-300 mb-2">
                            <i class="fas fa-tools text-xs"></i>
                        </div>
                        <span class="text-[10px] font-bold text-gray-700">Proses</span>
                        <span id="timelineStarted" class="text-[9px] text-gray-500">-</span>
                    </div>
                    <div class="relative z-10 flex flex-col items-center w-1/3">
                        <div id="step3" class="w-8 h-8 bg-white border-2 border-gray-300 text-gray-400 rounded-full flex items-center justify-center shadow-sm transition-all duration-300 mb-2">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <span class="text-[10px] font-bold text-gray-700">Selesai</span>
                        <span id="timelineFinished" class="text-[9px] text-gray-500">-</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white text-blue-600 rounded-full flex items-center justify-center font-bold shadow-sm border border-blue-100 text-lg">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Teknisi Bertugas</span>
                        <p class="font-bold text-gray-800 text-sm leading-tight" id="detailTechName">-</p>
                        <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                             <i class="fas fa-phone-alt text-[10px]"></i> <span id="detailTechPhone">-</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 pl-0 md:pl-4 md:border-l border-gray-200">
                    <div class="w-10 h-10 bg-white text-orange-500 rounded-full flex items-center justify-center font-bold shadow-sm border border-orange-100 text-lg">
                        <i class="fas fa-stopwatch"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Detail Waktu</span>
                        <div class="flex items-center gap-2 text-xs mt-0.5">
                            <span class="bg-white px-2 py-0.5 rounded border text-gray-600" id="detailTimeStart">-</span>
                            <i class="fas fa-arrow-right text-gray-300 text-[10px]"></i>
                            <span class="bg-green-50 px-2 py-0.5 rounded border border-green-200 text-green-700 font-bold" id="detailTimeEnd">-</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-[10px] font-bold text-gray-400 uppercase mb-2">Catatan Teknisi</h4>
                <div class="bg-amber-50 border-l-4 border-amber-400 p-4 rounded-r-lg text-sm text-gray-700 italic relative">
                    <i class="fas fa-quote-left absolute top-2 left-2 text-amber-200 text-xl opacity-50"></i>
                    <span id="detailNote" class="pl-4 block">Tidak ada catatan.</span>
                </div>
            </div>

            <div>
                <h4 class="text-[10px] font-bold text-gray-400 uppercase mb-3 text-center">Dokumentasi Foto</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <div class="group relative bg-gray-100 rounded-xl overflow-hidden border border-gray-200 h-48 shadow-sm">
                        <div class="absolute top-0 left-0 bg-purple-600/90 text-white text-[10px] px-3 py-1 rounded-br-lg z-10 font-bold backdrop-blur-sm shadow-sm">
                            DARI PELAPOR (USER)
                        </div>
                        <img id="detailImgUser" src="" class="w-full h-full object-contain bg-gray-200 cursor-pointer hover:scale-105 transition duration-500" onclick="viewFullImage(this.src, 'Foto dari Pelapor')" alt="Foto User">
                        
                        <div id="noImgUser" class="hidden absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-image-slash text-3xl mb-2"></i>
                            <span class="text-xs">User tidak kirim foto</span>
                        </div>
                    </div>

                    <div class="group relative bg-gray-100 rounded-xl overflow-hidden border border-gray-200 h-48 shadow-sm">
                        <div class="absolute top-0 left-0 bg-blue-600/90 text-white text-[10px] px-3 py-1 rounded-br-lg z-10 font-bold backdrop-blur-sm shadow-sm">
                            PROSES PENGERJAAN
                        </div>
                        <img id="detailImgProcess" src="" class="w-full h-full object-contain bg-gray-200 cursor-pointer hover:scale-105 transition duration-500" onclick="viewFullImage(this.src, 'Foto Proses')" alt="Foto Proses">
                        
                        <div id="noImgProcess" class="hidden absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-image-slash text-3xl mb-2"></i>
                            <span class="text-xs">Tidak ada foto proses</span>
                        </div>
                    </div>

                    <div class="group relative bg-gray-100 rounded-xl overflow-hidden border border-gray-200 h-48 shadow-sm">
                        <div class="absolute top-0 left-0 bg-green-600/90 text-white text-[10px] px-3 py-1 rounded-br-lg z-10 font-bold backdrop-blur-sm shadow-md">
                            HASIL AKHIR (SELESAI)
                        </div>
                        <img id="detailImgAfter" src="" class="w-full h-full object-contain bg-gray-200 cursor-pointer hover:scale-105 transition duration-500" onclick="viewFullImage(this.src, 'Hasil Akhir')" alt="Foto Akhir">
                        
                        <div id="noImgAfter" class="hidden absolute inset-0 flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-image-slash text-3xl mb-2"></i>
                            <span class="text-xs">Tidak ada foto hasil</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        
        <div class="bg-gray-50 p-4 text-right border-t border-gray-100">
            <button onclick="closeDetailModal()" class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-bold text-sm transition shadow-sm">
                Tutup
            </button>
        </div>
    </div>
</div>