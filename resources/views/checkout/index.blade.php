<x-public-layout pageTitle="Checkout Pesanan" metaDescription="Checkout pesanan penyuntingan naskah akademik Juri Lingua Academica.">
    <!-- Premium CSS Styles for Checkout Redesign -->
    <style>
        :root {
            --navy-dark: #0F172A;
            --teal-accent: #537A7A;
            --teal-accent-hover: #436363;
            --emerald-success: #10B981;
            --indigo-brand: #4F46E5;
            --slate-light: #F8FAFC;
            --border-color: #E2E8F0;
            --card-bg: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #64748B;
        }

        .dark {
            --navy-dark: #F8FAFC;
            --teal-accent: #82A6A4;
            --teal-accent-hover: #6e908e;
            --emerald-success: #34D399;
            --indigo-brand: #818CF8;
            --slate-light: #0B0F19;
            --border-color: #1E293B;
            --card-bg: #111827;
            --text-primary: #F8FAFC;
            --text-secondary: #CBD5E1;
            --text-muted: #94A3B8;
        }

        body {
            background-color: var(--slate-light);
            color: var(--text-secondary);
        }

        /* Premium Minimalist Card */
        .checkout-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 10px 20px -5px rgba(0, 0, 0, 0.02);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .checkout-card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.03);
        }

        /* Sleek Form Input Elements */
        .form-input-neat {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            background-color: var(--card-bg);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            transition: all 0.15s ease;
        }
        .form-input-neat:focus {
            border-color: var(--teal-accent);
            box-shadow: 0 0 0 3px rgba(83, 122, 122, 0.1);
        }

        .form-textarea-neat {
            width: 100%;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            background-color: var(--card-bg);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            transition: all 0.15s ease;
        }
        .form-textarea-neat:focus {
            border-color: var(--teal-accent);
            box-shadow: 0 0 0 3px rgba(83, 122, 122, 0.1);
        }

        .form-select-neat {
            width: 100%;
            height: 42px;
            padding: 0 36px 0 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            background-color: var(--card-bg);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .form-select-neat:focus {
            border-color: var(--teal-accent);
            box-shadow: 0 0 0 3px rgba(83, 122, 122, 0.1);
        }

        /* Compact Drag-and-Drop Dropzone */
        .dropzone-compact {
            border: 2px dashed rgba(83, 122, 122, 0.25);
            background: rgba(248, 250, 252, 0.5);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .dark .dropzone-compact {
            border-color: rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.3);
        }
        .dropzone-compact:hover {
            border-color: var(--teal-accent);
            background: var(--card-bg);
        }

        /* Service Cards Radio Options */
        .service-option {
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
            position: relative;
        }
        .service-option:hover {
            border-color: var(--teal-accent);
        }
        .service-option.active {
            border-color: var(--teal-accent);
            background-color: rgba(83, 122, 122, 0.03);
            box-shadow: 0 0 0 3px rgba(83, 122, 122, 0.08);
        }

        /* Delivery Speed Schedule Rows */
        .speed-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .speed-row:hover {
            border-color: var(--teal-accent);
        }
        .speed-row.active {
            border-color: var(--teal-accent);
            background-color: rgba(83, 122, 122, 0.03);
            box-shadow: 0 0 0 3px rgba(83, 122, 122, 0.08);
        }

        /* Modern Checkbox / Radio styling */
        .custom-checkbox {
            accent-color: var(--teal-accent);
        }
    </style>

    <div x-data="checkoutApp()" class="py-8 bg-slate-50 dark:bg-slate-950/40 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            
            <!-- Sleek Top Promo Bar -->
            <div class="mb-6 py-2.5 px-4 bg-teal-500/10 border border-teal-500/20 text-teal-800 dark:text-teal-300 rounded-xl flex items-center justify-between text-xs font-semibold">
                <div class="flex items-center gap-2">
                    <span>✨</span>
                    <span>Flat 24% off all academic editing services this month. Use code: <strong class="text-teal-600 dark:text-teal-400 font-extrabold select-all">LEGACY24</strong></span>
                </div>
            </div>

            <!-- Page Title header -->
            <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="font-heading font-black text-2xl text-slate-900 dark:text-white tracking-tight">Checkout Pemesanan</h1>
                    <p class="text-slate-400 text-xs mt-0.5">Lengkapi formulir terpadu satu layar di bawah ini untuk mengajukan naskah Anda.</p>
                </div>
                <!-- Status User Badge -->
                @auth
                    <div class="self-start md:self-auto flex items-center gap-2 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 px-3 py-1.5 rounded-lg text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Masuk sebagai: <strong class="text-slate-800 dark:text-slate-200">{{ auth()->user()->name }}</strong></span>
                    </div>
                @endauth
            </div>

            <!-- Main grid -->
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                
                <!-- LEFT CONTENT: Checkout Forms (8 cols) -->
                <div class="lg:col-span-8 space-y-6">
                                       <!-- CARD 1: Naskah & Unggah -->
                    <div class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">1. Unggah Naskah & Hitung Kata</h2>
                        </div>

                        <!-- Info Box: How to count words -->
                        <div class="p-3 bg-teal-500/5 dark:bg-teal-500/10 border border-teal-500/10 dark:border-teal-500/20 rounded-xl space-y-1">
                            <div class="text-[10px] font-bold text-teal-600 dark:text-teal-400 flex items-center gap-1.5">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Bagaimana cara menghitung jumlah kata?</span>
                            </div>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-normal">
                                Masukkan jumlah kata pada naskah Anda. Jumlah kata membantu kami memberikan estimasi biaya layanan yang akurat dan menawarkan layanan terbaik.
                            </p>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5 items-stretch">
                            <!-- Word Count input -->
                            <div class="flex flex-col justify-between">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Jumlah Kata Naskah</label>
                                    <div class="relative">
                                        <input type="number" min="0" x-model="wordCount" @input="calculatePricing" class="form-input-neat font-bold text-sm" placeholder="Contoh: 5000">
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400 select-none">Kata</span>
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5">Masukkan jumlah kata manual atau unggah file di samping.</p>
                            </div>

                            <!-- File dropzone -->
                            <div class="flex flex-col justify-between">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Unggah Berkas (.docx)</label>
                                    <div @dragover.prevent="dragOver = true" 
                                         @dragleave.prevent="dragOver = false" 
                                         @drop.prevent="handleDrop($event)"
                                         class="dropzone-compact h-[42px] border-2 border-dashed relative flex items-center justify-center px-4 rounded-xl">
                                        <input type="file" @change="handleFileSelect($event)" accept=".docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        <div class="flex items-center gap-2 justify-center">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 text-teal-600" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/></svg>
                                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Unggah naskah untuk kalkulasi kata otomatis</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5">Maks. file size 20 MB (.docx saja)</p>
                            </div>
                        </div>

                        <!-- Progress uploads -->
                        <div x-show="uploading" x-cloak class="p-3 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800/80 rounded-xl text-xs space-y-1.5">
                            <div class="flex justify-between font-bold text-slate-500 text-[10px] uppercase">
                                <span class="truncate max-w-[200px]" x-text="`Mengunggah: ${fileName}`"></span>
                                <span x-text="`${uploadPercent}%`"></span>
                            </div>
                            <div class="w-full bg-slate-200 dark:bg-slate-800 h-1 rounded-full overflow-hidden">
                                <div class="bg-teal-600 h-full transition-all duration-100" :style="`width: ${uploadPercent}%`"></div>
                            </div>
                        </div>

                        <!-- Success uploads info -->
                        <div x-show="(documentId || tempPath) && !uploading" x-cloak class="p-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 dark:text-emerald-300 rounded-xl flex items-center justify-between text-xs font-semibold">
                            <div class="flex items-center gap-2 truncate">
                                <span>📄</span>
                                <span class="truncate max-w-[280px] font-bold" x-text="fileName"></span>
                                <span class="text-[10px] text-emerald-500/70" x-text="`(${wordCount} kata)`"></span>
                            </div>
                            <button type="button" @click="resetUpload" class="text-rose-500 font-extrabold hover:underline text-[11px] ml-2">Hapus</button>
                        </div>

                        <!-- Error uploads -->
                        <div x-show="errorMessage" x-cloak class="p-2.5 bg-rose-500/10 border border-rose-500/20 text-rose-600 text-xs rounded-xl" x-text="errorMessage"></div>
                    </div>

                    <!-- CARD 2: Pilih Layanan Utama -->
                    <div class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l8.982-11.795H14.28l1.718-7.795L7 13.205h5.53l-2.717 2.7z"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">2. Pilih Layanan Utama</h2>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <template x-for="(svc, type) in serviceList" :key="type">
                                <div x-show="type === 'proofreading' || type === 'english_editing' || type === 'humbot' || type === 'plagiarism' || type === 'publication_assistance'"
                                     @click="selectService(type)"
                                     :class="serviceType === type ? 'active' : ''"
                                     class="service-option p-4 flex gap-3.5 items-start">
                                    <!-- Radio Check Indicator -->
                                    <div class="w-4 h-4 rounded-full border-2 border-slate-300 dark:border-slate-700 flex items-center justify-center mt-0.5 flex-shrink-0" :class="serviceType === type && 'border-teal-600'">
                                        <div class="w-2 h-2 rounded-full bg-teal-600" x-show="serviceType === type"></div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white" x-text="svc.title"></div>
                                        <p class="text-[10px] text-slate-400 mt-1 leading-normal" x-text="svc.desc"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- CARD 3: Jadwal Penyelesaian & Harga (Editage-Style) -->
                    <div x-show="serviceType" x-cloak class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">3. Pilih Tanggal Penyelesaian Naskah</h2>
                        </div>

                        <!-- Date/Price options matrix table -->
                        <div class="border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden shadow-sm">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr class="bg-slate-50 dark:bg-slate-900/60 border-b border-slate-200 dark:border-slate-800">
                                        <th class="text-left p-3 font-bold text-slate-400 uppercase tracking-wider text-[10px]">Jadwal Penyelesaian Naskah</th>
                                        <th class="text-right p-3 font-bold text-slate-400 uppercase tracking-wider text-[10px] w-32">Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(spd, tier) in speedList" :key="tier">
                                        <tr @click="selectSpeed(tier)"
                                            :class="speedTier === tier ? 'bg-teal-500/5 dark:bg-teal-900/10 border-teal-500/20' : ''"
                                            class="border-b border-slate-100 dark:border-slate-800/80 hover:bg-slate-50 dark:hover:bg-slate-900/40 cursor-pointer transition-colors">
                                            <td class="p-3">
                                                <div class="flex items-center gap-2.5">
                                                    <div class="w-4 h-4 rounded-full border-2 border-slate-300 dark:border-slate-700 flex items-center justify-center flex-shrink-0" :class="speedTier === tier && 'border-teal-600'">
                                                        <div class="w-2 h-2 rounded-full bg-teal-600" x-show="speedTier === tier"></div>
                                                    </div>
                                                    <div>
                                                        <span class="font-bold text-slate-800 dark:text-slate-200" x-text="spd.title"></span>
                                                        <span class="text-slate-400 text-[10px] ml-1" x-text="`(${spd.dur})`"></span>
                                                        <div class="text-[10px] text-teal-600 dark:text-teal-400 font-semibold mt-0.5" x-text="getDeadlineString(tier)"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-3 text-right">
                                                <div class="font-black text-slate-900 dark:text-white" x-text="getTierTotalPrice(tier)"></div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- CARD 4: Layanan Tambahan (Add-ons) -->
                    <div x-show="serviceType" x-cloak class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">4. Pilih Layanan Juri Lingua Untuk Sempurnakan Naskah Anda</h2>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(svc, type) in serviceList" :key="type">
                                <div x-show="type !== serviceType && (type === 'proofreading' || type === 'english_editing' || type === 'humbot' || type === 'plagiarism' || type === 'publication_assistance')"
                                     class="p-4 rounded-xl border border-slate-200 dark:border-slate-800/80 hover:bg-slate-50 dark:hover:bg-slate-900/30 flex items-start gap-3 transition-colors">
                                    <input type="checkbox" :id="`addon_${type}`" :value="type" x-model="additionalServices" @change="calculatePricing" class="custom-checkbox mt-1 rounded text-teal-600 focus:ring-teal-500">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <label :for="`addon_${type}`" class="font-bold text-slate-900 dark:text-white cursor-pointer text-xs sm:text-sm" x-text="svc.title"></label>
                                            <span x-show="type === 'plagiarism'" class="bg-teal-500/10 text-teal-600 dark:text-teal-400 font-extrabold text-[9px] uppercase tracking-wider px-1.5 py-0.5 rounded">FREE</span>
                                        </div>
                                        <p class="text-[10px] text-slate-400 mt-1 leading-normal" x-text="svc.desc"></p>
                                        
                                        <!-- For plagiarism specific, show Turnitin note -->
                                        <p x-show="type === 'plagiarism'" class="text-[10px] text-slate-500 mt-1">
                                            Pastikan keaslian karya ilmiah Anda dengan laporan similarity check resmi dari Turnitin/iThenticate.
                                        </p>

                                        <!-- For publication assistance specific, show details -->
                                        <p x-show="type === 'publication_assistance'" class="text-[10px] text-slate-500 mt-1">
                                            Membantu penyusunan format naskah, cover letter, dan rekomendasi target jurnal ilmiah.
                                        </p>

                                        <!-- Pricing badge/details -->
                                        <div class="text-[11px] font-extrabold text-teal-600 dark:text-teal-400 mt-1.5">
                                            <span x-show="type === 'plagiarism'">Gratis <span class="text-slate-400 line-through font-normal ml-1">Rp 500.000</span></span>
                                            <span x-show="type !== 'plagiarism'" x-text="getAddonPriceDisplay(type)"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div> 

                        <!-- Plagiarism Initial Score row -->
                        <div x-show="serviceType === 'plagiarism' || additionalServices.includes('plagiarism')" x-transition x-cloak class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Skor Kemiripan Awal (Turnitin %)</label>
                            <div class="relative max-w-xs">
                                <input type="number" min="0" max="100" x-model="initialSimilarityScore" placeholder="Contoh: 35" class="form-input-neat font-bold text-xs pr-10">
                                <span class="absolute right-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-xs">%</span>
                            </div>
                        </div>

                        <!-- Humbot AI screenshot row -->
                        <div x-show="serviceType === 'humbot' || additionalServices.includes('humbot')" x-transition x-cloak class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800 space-y-2">
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Unggah Bukti Deteksi AI (Screenshot / PDF)</label>
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <input type="file" @change="uploadScreenshot($event.target.files[0])" accept="image/*,application/pdf" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" :disabled="screenshotUploading || clientAiScreenshotPath">
                                    <button type="button" class="px-3 py-2 rounded-lg border border-teal-600 text-teal-600 dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-950/20 font-bold text-[11px] transition-all" :disabled="screenshotUploading || clientAiScreenshotPath">
                                        Pilih Tangkapan Layar
                                    </button>
                                </div>
                                <span class="text-[10px] text-slate-400">PNG, JPG, PDF (Maks 10 MB)</span>
                            </div>

                            <!-- Screen Upload progress -->
                            <div x-show="screenshotUploading" class="flex items-center gap-2 text-[10px] text-slate-400">
                                <span class="animate-spin inline-block w-2.5 h-2.5 border-2 border-teal-600 border-t-transparent rounded-full"></span>
                                <span x-text="`Mengunggah ${screenshotName}...`"></span>
                            </div>

                            <!-- Screen Upload success -->
                            <div x-show="clientAiScreenshotPath" class="p-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 dark:text-emerald-300 rounded-lg flex items-center justify-between text-[11px] font-semibold">
                                <span class="truncate max-w-[200px]" x-text="screenshotName"></span>
                                <button type="button" @click="resetScreenshot" class="text-rose-500 font-extrabold hover:underline">Hapus</button>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 5: Spesifikasi Dokumen -->
                    <div class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">5. Spesifikasi Dokumen</h2>
                        </div>

                        <!-- Scope selection -->
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Apakah ada bagian naskah yang tidak perlu diedit?</label>
                            <div class="grid sm:grid-cols-3 gap-3">
                                <div @click="scope = 'full'" :class="scope === 'full' ? 'active' : ''" class="service-option p-3 text-center text-xs font-bold">
                                    Edit seluruh dokumen
                                </div>
                                <div @click="scope = 'exclude_references'" :class="scope === 'exclude_references' ? 'active' : ''" class="service-option p-3 text-center text-xs font-bold">
                                    Kecualikan bagian tertentu
                                </div>
                                <div @click="scope = 'partial'" :class="scope === 'partial' ? 'active' : ''" class="service-option p-3 text-center text-xs font-bold">
                                    Hanya edit beberapa bagian
                                </div>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Tipe Naskah Akademik</label>
                                <select class="form-select-neat text-xs" name="manuscript_type">
                                    <option value="jurnal">Artikel Jurnal Ilmiah</option>
                                    <option value="tesis">Tesis Magister</option>
                                    <option value="disertasi">Disertasi Doktor</option>
                                    <option value="prosiding">Paper Prosiding Seminar</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kategori Bidang Ilmu</label>
                                <select x-model="fieldOfStudy" class="form-select-neat text-xs">
                                    <option value="Kedokteran">Life Sciences (Kedokteran / Biologi)</option>
                                    <option value="Humaniora">Humaniora / Seni</option>
                                    <option value="Teknik">Physical Sciences (Teknik / Rekayasa)</option>
                                    <option value="Sains">Sains / Kimia / Fisika</option>
                                    <option value="Sosial">Social Sciences (Ilmu Sosial)</option>
                                    <option value="Hukum">Hukum</option>
                                    <option value="Ekonomi">Ekonomi / Bisnis / Keuangan</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nama Bidang Subyek *</label>
                                <input type="text" x-model="subjectFieldName" required class="form-input-neat text-xs font-semibold" placeholder="Contoh: Acarology, Cardiology, Nanotechnology">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Gaya Bahasa Inggris</label>
                                <select x-model="languageStyle" class="form-select-neat text-xs">
                                    <option value="american">American English (US Style)</option>
                                    <option value="british">British English (UK Style)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Journal Specific Formatting -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Apakah anda membutuhkan penyesuaian format jurnal untuk naskah anda?</label>
                                <div class="grid grid-cols-2 gap-3 max-w-xs">
                                    <button type="button" @click="needJournalFormatting = 'ya'" :class="needJournalFormatting === 'ya' ? 'bg-teal-600 text-white border-teal-600' : 'border-slate-200 text-slate-700 dark:border-slate-800 dark:text-slate-300'" class="py-2 rounded-lg border text-xs font-bold hover:bg-teal-50 dark:hover:bg-teal-950/20 transition-all">Ya</button>
                                    <button type="button" @click="needJournalFormatting = 'tidak'" :class="needJournalFormatting === 'tidak' ? 'bg-teal-600 text-white border-teal-600' : 'border-slate-200 text-slate-700 dark:border-slate-800 dark:text-slate-300'" class="py-2 rounded-lg border text-xs font-bold hover:bg-teal-50 dark:hover:bg-teal-950/20 transition-all">Tidak</button>
                                </div>
                            </div>

                            <div x-show="needJournalFormatting === 'ya'" x-transition x-cloak class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Judul Jurnal *</label>
                                    <input type="text" x-model="journalTitle" class="form-input-neat text-xs font-semibold" placeholder="Select from list of 80,000+ journals...">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">URL Jurnal (Opsional)</label>
                                    <input type="text" x-model="journalUrl" class="form-input-neat text-xs" placeholder="https://www.nature.com/...">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Instruksi Khusus Untuk Editor (Opsional)</label>
                            <textarea x-model="notes" rows="2.5" placeholder="Tuliskan catatan khusus atau instruksi formatting jurnal di sini..." class="form-textarea-neat text-xs"></textarea>
                        </div>
                    </div>

                    <!-- CARD 6: Akun & Informasi Pribadi -->
                    <div class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">6. Informasi Kontak & Pembuat Akun</h2>
                        </div>

                        @auth
                            <!-- Logged In State Card -->
                            <div class="p-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800/80 rounded-xl flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-slate-900 dark:text-white">{{ auth()->user()->name }}</div>
                                    <div class="text-slate-400 mt-0.5">{{ auth()->user()->email }} · {{ auth()->user()->phone ?? 'Belum ada nomor WA' }}</div>
                                </div>
                                <span class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Sesi Aktif</span>
                            </div>
                        @else
                            <p class="text-[11px] text-slate-400">Pengguna baru akan dibuatkan akun otomatis untuk memantau status pengerjaan.</p>
                            
                            <div class="grid sm:grid-cols-6 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Gelar</label>
                                    <select x-model="reg.title" class="form-select-neat text-xs">
                                        <option value="">Pilih</option>
                                        <option value="Dr.">Dr.</option>
                                        <option value="Prof.">Prof.</option>
                                        <option value="Mr.">Mr.</option>
                                        <option value="Mrs.">Mrs.</option>
                                        <option value="Ms.">Ms.</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Depan *</label>
                                    <input type="text" x-model="reg.firstName" required class="form-input-neat text-xs" placeholder="Josua">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Belakang *</label>
                                    <input type="text" x-model="reg.lastName" required class="form-input-neat text-xs" placeholder="Sondakh">
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Email Utama *</label>
                                    <input type="email" x-model="reg.email" required class="form-input-neat text-xs" placeholder="alamat.email@kampus.ac.id">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nomor WhatsApp *</label>
                                    <div class="flex gap-2">
                                        <span class="inline-flex items-center px-3 h-[42px] rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-900 text-xs font-bold text-slate-400">+62</span>
                                        <input type="tel" x-model="reg.phone" required class="form-input-neat text-xs" placeholder="81234567890">
                                    </div>
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kata Sandi Baru *</label>
                                    <input type="password" x-model="reg.password" required class="form-input-neat text-xs" placeholder="Min. 8 Karakter">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Darimana Tahu Juri Lingua? *</label>
                                    <select x-model="reg.referral" class="form-select-neat text-xs">
                                        <option value="">Pilih</option>
                                        <option value="Google Search">Google Search</option>
                                        <option value="Teman/Rekan Dosen">Teman/Rekan Dosen</option>
                                        <option value="Grup WA Akademisi">Grup WA Akademisi</option>
                                        <option value="Sosial Media">Sosial Media</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        @endauth
                    </div>

                    <!-- CARD 7: Pengaturan Pengerjaan Awal -->
                    <div class="checkout-card p-5 sm:p-6 space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                            </div>
                            <h2 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">7. Persetujuan Awal Kerja</h2>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div @click="startNowChoice = 'immediate'"
                                 :class="startNowChoice === 'immediate' ? 'active' : ''"
                                 class="service-option p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-4 h-4 rounded-full border-2 border-slate-300 dark:border-slate-700 flex items-center justify-center flex-shrink-0" :class="startNowChoice === 'immediate' && 'border-teal-600'">
                                        <div class="w-2 h-2 rounded-full bg-teal-600" x-show="startNowChoice === 'immediate'"></div>
                                    </div>
                                    <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white">Langsung Kerjakan</div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2 leading-relaxed">Proses editing segera dimulai. Tagihan/Invoice dapat dibayar sebelum atau saat manuskrip selesai dikerjakan.</p>
                            </div>

                            <div @click="startNowChoice = 'quote'"
                                 :class="startNowChoice === 'quote' ? 'active' : ''"
                                 class="service-option p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-4 h-4 rounded-full border-2 border-slate-300 dark:border-slate-700 flex items-center justify-center flex-shrink-0" :class="startNowChoice === 'quote' && 'border-teal-600'">
                                        <div class="w-2 h-2 rounded-full bg-teal-600" x-show="startNowChoice === 'quote'"></div>
                                    </div>
                                    <div class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white">Unduh Surat Penawaran Dulu</div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2 leading-relaxed">Kami akan menerbitkan Surat Penawaran Biaya resmi (Quotation) untuk verifikasi/persetujuan kampus dalam 1 jam.</p>
                            </div>
                        </div>
                    </div></div>

                <!-- RIGHT CONTENT: Floating Sidebar Order Summary (4 cols) -->
                <div class="lg:col-span-4 sticky top-24">
                    <div class="checkout-card p-5 space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center flex-shrink-0">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4" style="stroke-width:2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <h3 class="font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider text-slate-900 dark:text-white">Ringkasan Pesanan</h3>
                            </div>
                            <!-- Download Quotation Link -->
                            <a href="#" @click.prevent="startNowChoice = 'quote'; submitOrder()" class="text-[10px] font-bold text-teal-600 dark:text-teal-400 hover:underline">Unduh surat penawaran</a>
                        </div>

                        <div class="space-y-3.5 text-xs">
                            <!-- File details -->
                            <div class="flex justify-between gap-3 text-slate-400">
                                <span>Berkas:</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200 truncate max-w-[150px]" x-text="fileName || '-'"></span>
                            </div>

                            <!-- Word count -->
                            <div class="flex justify-between text-slate-400">
                                <span>Jumlah Kata:</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200" x-text="wordCount > 0 ? `${wordCount} kata` : '-'"></span>
                            </div>

                            <hr class="border-slate-100 dark:border-slate-800 my-1">

                            <!-- Base service name and calculated price -->
                            <div class="flex justify-between text-slate-400">
                                <span x-text="serviceType ? serviceList[serviceType].title : 'Layanan Utama:'"></span>
                                <span class="font-bold text-slate-800 dark:text-slate-200" x-text="getBaseServicePrice()"></span>
                            </div>

                            <!-- Additional services (addons) list with individual pricing -->
                            <template x-for="addon in additionalServices" :key="addon">
                                <div class="flex justify-between text-slate-400">
                                    <span x-text="serviceList[addon].title"></span>
                                    <span class="font-bold text-slate-800 dark:text-slate-200" x-text="getAddonPriceDisplay(addon)"></span>
                                </div>
                            </template>

                            <!-- Speed/Schedule -->
                            <div class="flex justify-between text-slate-400">
                                <span>Paket Waktu:</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200" x-text="speedTier ? speedList[speedTier].title : '-'"></span>
                            </div>

                            <!-- Est. completion date styled as card banner -->
                            <div class="flex flex-col gap-1.5 p-3 rounded-xl bg-teal-500/5 dark:bg-teal-500/10 border border-teal-500/10 dark:border-teal-500/20">
                                <div class="flex items-center gap-1.5 text-slate-400 dark:text-slate-500">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-3.5 h-3.5 text-teal-600"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="font-bold uppercase tracking-wider text-[9px]">Estimasi Selesai Pengerjaan</span>
                                </div>
                                <div class="font-black text-slate-800 dark:text-slate-200 text-xs pl-5 leading-normal" x-text="deadlineFormatted || '-'"></div>
                            </div>

                            <!-- Coupon Promo inline form -->
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5 font-heading">Gunakan kupon?</label>
                                <div class="flex gap-2">
                                    <input type="text" x-model="couponCode" placeholder="LEGACY24" class="form-input-neat text-xs uppercase" style="height:36px; padding:0 10px;">
                                    <button type="button" @click="applyPromo" class="px-3.5 py-1.5 bg-slate-800 dark:bg-slate-900 border border-slate-700 dark:border-slate-800 hover:bg-slate-700 text-white rounded-lg text-xs font-bold transition-colors">Apply</button>
                                </div>
                                <div x-show="appliedCoupon" x-cloak class="mt-2 flex items-center justify-between p-2 rounded bg-teal-500/10 text-[10px] text-teal-800 dark:text-teal-300 font-semibold border border-teal-500/20">
                                    <span>Kupon <strong class="select-all" x-text="appliedCoupon"></strong> Aktif!</span>
                                    <button type="button" @click="removePromo" class="text-rose-500 font-extrabold hover:underline">Hapus</button>
                                </div>
                            </div>

                            <!-- Coupon discount display -->
                            <div x-show="discountAmount > 0" x-cloak class="flex justify-between text-teal-600 dark:text-teal-400 font-semibold pt-1">
                                <span>Diskon Kupon (24%):</span>
                                <span x-text="discountAmountFormatted"></span>
                            </div>

                            <hr class="border-slate-100 dark:border-slate-800 my-1">

                            <!-- Total Price -->
                            <div class="flex justify-between items-baseline pt-2">
                                <span class="font-black text-slate-950 dark:text-white text-sm">Yang Anda Bayar:</span>
                                <span class="text-lg font-black text-teal-600 dark:text-teal-400" x-text="totalPriceFormatted || 'Rp 0'"></span>
                            </div>
                        </div>

                        <!-- Final Action Submit Button -->
                        <button type="button" @click="submitOrder" :disabled="submitting || !serviceType || !speedTier || wordCount <= 0" class="w-full py-3.5 bg-teal-600 hover:bg-teal-500 text-white font-extrabold text-xs uppercase tracking-wider rounded-lg disabled:opacity-50 transition-all shadow-md shadow-teal-600/10 flex items-center justify-center gap-2">
                            <span x-show="submitting" class="animate-spin inline-block w-3 h-3 border-2 border-white border-t-transparent rounded-full"></span>
                            <span x-text="startNowChoice === 'quote' ? 'Unduh Penawaran Resmi' : 'Kirim Pesanan Sekarang'"></span>
                        </button>
                        
                        <p class="text-[9px] text-center text-slate-400 leading-relaxed">Proses checkout terlindungi enkripsi end-to-end SSL 256-bit.</p>
                    </div>
                </div></div>

            </div>
        </div>

    <!-- Script Application Logic Checkout -->
    <script>
        function checkoutApp() {
            return {
                wordCount: 5000,
                dragOver: false,
                uploading: false,
                fileName: '',
                uploadPercent: 0,
                excludeReferences: false,
                documentId: null,
                tempPath: null,
                hasReferences: false,
                errorMessage: '',

                // Service choices
                serviceType: 'proofreading',
                speedTier: 'standard',
                languageStyle: 'american',
                fieldOfStudy: 'Kedokteran',
                subjectFieldName: '',
                needJournalFormatting: 'tidak',
                journalTitle: '',
                journalUrl: '',
                scope: 'full',
                notes: '',
                initialSimilarityScore: null,
                clientAiScreenshotPath: null,
                screenshotUploading: false,
                screenshotName: '',

                // Workflow choice
                startNowChoice: 'immediate',

                // Coupon code states
                couponCode: 'LEGACY24',
                appliedCoupon: 'LEGACY24',
                discountAmount: 0,
                discountAmountFormatted: '',

                // Guest Registration states
                reg: {
                    title: '',
                    firstName: '',
                    lastName: '',
                    email: '',
                    password: '',
                    phone: '',
                    referral: ''
                },

                // Calculation Results
                pricePerWord: 0,
                totalPrice: 0,
                totalPriceFormatted: '',
                deadline: '',
                deadlineFormatted: '',

                // Submission states
                submitting: false,
                submitError: '',

                // Matrices
                serviceList: {
                    proofreading: { title: 'Proofreading', desc: 'Koreksi ejaan, grammar, & typo naskah.' },
                    english_editing: { title: 'English Editing', desc: 'Penyuntingan bahasa Inggris profesional.' },
                    plagiarism: { title: 'Similarity Check', desc: 'Parafrase profesional turunkan similarity.' },
                    humbot: { title: 'AI Humanization', desc: 'Bypass detektor AI Turnitin.' },
                    publication_assistance: { title: 'Publication Assistance', desc: 'Bantuan end-to-end publikasi jurnal.' }
                },

                speedList: {
                    standard: { title: 'Standar', dur: '2–3 Pekan' },
                    fast: { title: 'Cepat', dur: '1–2 Pekan' },
                    super_fast: { title: 'Super Cepat', dur: '< 1 Pekan' }
                },

                // Load Matrix from PHP backend
                matrix: @json($matrix),
                additionalServices: [],

                init() {
                    const params = new URLSearchParams(window.location.search);
                    if (params.has('service')) {
                        const svc = params.get('service');
                        const map = {
                            'proofreading': 'proofreading',
                            'english-editing': 'english_editing',
                            'english_editing': 'english_editing',
                            'similarity-check': 'plagiarism',
                            'similarity_check': 'plagiarism',
                            'plagiarism': 'plagiarism',
                            'ai-humanization': 'humbot',
                            'ai_humanization': 'humbot',
                            'humbot': 'humbot',
                            'publication-assistance': 'publication_assistance',
                            'publication_assistance': 'publication_assistance'
                        };
                        if (map[svc]) {
                            this.serviceType = map[svc];
                        }
                    }
                    if (params.has('speed')) {
                        const spd = params.get('speed');
                        if (['standard', 'fast', 'super_fast'].includes(spd)) {
                            this.speedTier = spd;
                        }
                    }
                    if (params.has('addons')) {
                        const addons = params.getAll('addons');
                        const parsedAddons = [];
                        addons.forEach(a => {
                            a.split(',').forEach(item => {
                                const map = {
                                    'proofreading': 'proofreading',
                                    'english-editing': 'english_editing',
                                    'english_editing': 'english_editing',
                                    'similarity-check': 'plagiarism',
                                    'similarity_check': 'plagiarism',
                                    'plagiarism': 'plagiarism',
                                    'ai-humanization': 'humbot',
                                    'ai_humanization': 'humbot',
                                    'humbot': 'humbot',
                                    'publication-assistance': 'publication_assistance',
                                    'publication_assistance': 'publication_assistance',
                                    're_editing': 're_editing',
                                    'graphical_abstract': 'graphical_abstract',
                                    'editage_plus': 'editage_plus'
                                };
                                if (map[item]) {
                                    parsedAddons.push(map[item]);
                                }
                            });
                        });
                        this.additionalServices = [...new Set(parsedAddons)].filter(svc => svc !== this.serviceType);
                    }
                    this.calculatePricing();
                },

                selectService(type) {
                    this.serviceType = type;
                    // Remove primary service from additional services if present
                    this.additionalServices = this.additionalServices.filter(svc => svc !== type);
                    this.calculatePricing();
                },

                selectSpeed(tier) {
                    this.speedTier = tier;
                    this.calculatePricing();
                },

                getPriceString(tier, type = null) {
                    const targetType = type || this.serviceType;
                    if (!targetType) return '';
                    const pricing = this.matrix.matrix[targetType];
                    if (!pricing || !pricing[tier]) return '';
                    return pricing[tier].price_formatted;
                },

                getBaseServicePrice() {
                    if (!this.serviceType || !this.speedTier || this.wordCount <= 0) return 'Rp 0';
                    const basePricing = this.matrix.matrix[this.serviceType];
                    if (!basePricing || !basePricing[this.speedTier]) return 'Rp 0';

                    const serviceConfig = this.matrix.services[this.serviceType];
                    if (serviceConfig && serviceConfig.is_flat) {
                        return basePricing[this.speedTier].price_formatted;
                    }

                    const pricePerWord = basePricing[this.speedTier].price_per_word;
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(pricePerWord * this.wordCount);
                },

                getAddonPriceDisplay(addon) {
                    if (addon === 'plagiarism') return 'FREE';
                    const serviceConfig = this.matrix.services[addon];
                    if (serviceConfig && serviceConfig.flat_price !== undefined) {
                        return '+ Rp ' + new Intl.NumberFormat('id-ID').format(serviceConfig.flat_price);
                    }
                    const pricing = this.matrix.matrix[addon];
                    if (pricing && pricing[this.speedTier]) {
                        if (serviceConfig && serviceConfig.is_flat) {
                            return '+ ' + pricing[this.speedTier].price_formatted;
                        }
                        const totalAddon = pricing[this.speedTier].price_per_word * (this.wordCount > 0 ? this.wordCount : 0);
                        return '+ Rp ' + new Intl.NumberFormat('id-ID').format(totalAddon);
                    }
                    return '';
                },

                getDeadlineString(tier) {
                    if (!this.serviceType) return '';
                    const pricing = this.matrix.matrix[this.serviceType];
                    return pricing && pricing[tier] ? pricing[tier].deadline_formatted : '';
                },

                getTierTotalPrice(tier) {
                    if (!this.serviceType || this.wordCount <= 0) return 'Rp 0';
                    const basePricing = this.matrix.matrix[this.serviceType];
                    if (!basePricing || !basePricing[tier]) return 'Rp 0';

                    const serviceConfig = this.matrix.services[this.serviceType];
                    const isPrimaryFlat = serviceConfig && serviceConfig.is_flat;

                    let rate = isPrimaryFlat ? 0 : basePricing[tier].price_per_word;
                    let flatAddons = isPrimaryFlat ? basePricing[tier].price_per_word : 0;

                    for (const addon of this.additionalServices) {
                        if (addon === 'plagiarism') continue;
                        const addonPricing = this.matrix.matrix[addon];
                        if (addonPricing && addonPricing[tier]) {
                            const addonConfig = this.matrix.services[addon];
                            if (addonConfig && (addonConfig.is_flat || addonConfig.flat_price !== undefined)) {
                                const val = addonConfig.flat_price !== undefined ? addonConfig.flat_price : addonPricing[tier].price_per_word;
                                flatAddons += val;
                            } else {
                                rate += addonPricing[tier].price_per_word;
                            }
                        }
                    }
                    let total = (rate * this.wordCount) + flatAddons;
                    if (total < 100000) total = 100000;
                    if (this.appliedCoupon === 'LEGACY24') total -= Math.round(total * 0.24);
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
                },

                handleDrop(e) {
                    this.dragOver = false;
                    const files = e.dataTransfer.files;
                    if (files.length) {
                        this.uploadFile(files[0]);
                    }
                },

                handleFileSelect(e) {
                    const files = e.target.files;
                    if (files.length) {
                        this.uploadFile(files[0]);
                    }
                },

                onScopeChanged() {
                    // Update scope settings if necessary
                },

                uploadFile(file) {
                    if (!file.name.endsWith('.docx')) {
                        this.errorMessage = 'Mohon unggah file naskah dengan format Word (.docx) saja.';
                        return;
                    }

                    this.errorMessage = '';
                    this.uploading = true;
                    this.fileName = file.name;
                    this.uploadPercent = 0;

                    const formData = new FormData();
                    formData.append('document', file);
                    formData.append('exclude_references', this.scope === 'exclude_references' ? 1 : 0);

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '{{ route("checkout.upload") }}');
                    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                    xhr.setRequestHeader('Accept', 'application/json');

                    xhr.upload.addEventListener('progress', (e) => {
                        if (e.lengthComputable) {
                            this.uploadPercent = Math.round((e.loaded / e.total) * 100);
                        }
                    });

                    xhr.addEventListener('load', () => {
                        this.uploading = false;
                        if (xhr.status >= 200 && xhr.status < 300) {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                this.documentId = response.document_id || null;
                                this.tempPath = response.temp_path || null;
                                this.wordCount = response.word_count;
                                this.hasReferences = response.has_references;
                                this.calculatePricing();
                            } else {
                                this.errorMessage = response.message || 'Gagal mengunggah naskah.';
                            }
                        } else {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                this.errorMessage = response.message || 'Gagal mengunggah naskah.';
                            } catch (error) {
                                this.errorMessage = 'Format file tidak valid atau ukuran berkas melebihi batas.';
                            }
                        }
                    });

                    xhr.addEventListener('error', () => {
                        this.uploading = false;
                        this.errorMessage = 'Koneksi bermasalah. Gagal menghubungi server.';
                    });

                    xhr.send(formData);
                },

                resetUpload() {
                    this.documentId = null;
                    this.tempPath = null;
                    this.wordCount = 0;
                    this.fileName = '';
                    this.hasReferences = false;
                    this.errorMessage = '';
                    this.calculatePricing();
                },

                applyPromo() {
                    if (this.couponCode.trim().toUpperCase() === 'LEGACY24') {
                        this.appliedCoupon = 'LEGACY24';
                        this.calculatePricing();
                    } else {
                        alert('Kode kupon promo tidak valid.');
                    }
                },

                removePromo() {
                    this.appliedCoupon = null;
                    this.couponCode = '';
                    this.calculatePricing();
                },

                calculatePricing() {
                    if (!this.serviceType || !this.speedTier || this.wordCount <= 0) {
                        this.pricePerWord = 0;
                        this.totalPrice = 0;
                        this.totalPriceFormatted = 'Rp 0';
                        this.discountAmount = 0;
                        return;
                    }

                    fetch('{{ route("checkout.calculate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            service_type: this.serviceType,
                            speed_tier: this.speedTier,
                            word_count: this.wordCount,
                            additional_services: this.additionalServices,
                            coupon_code: this.appliedCoupon
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            this.pricePerWord = res.price_per_word;
                            this.totalPrice = res.total_price;
                            this.totalPriceFormatted = res.total_price_formatted;
                            this.discountAmount = res.discount_amount;
                            this.discountAmountFormatted = res.discount_amount_formatted;
                            this.deadline = res.deadline;
                            this.deadlineFormatted = res.deadline_formatted;
                        }
                    })
                    .catch(err => {
                        console.error('Price calculation failed', err);
                    });
                },

                uploadScreenshot(file) {
                    if (!file) return;
                    this.screenshotUploading = true;
                    this.submitError = '';
                    this.screenshotName = file.name;

                    const formData = new FormData();
                    formData.append('screenshot', file);

                    fetch('{{ route("checkout.upload-screenshot") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(res => {
                        this.screenshotUploading = false;
                        if (res.success) {
                            this.clientAiScreenshotPath = res.path;
                        } else {
                            this.submitError = res.message || 'Gagal mengunggah tangkapan layar.';
                            this.screenshotName = '';
                        }
                    })
                    .catch(err => {
                        this.screenshotUploading = false;
                        this.submitError = 'Koneksi bermasalah. Gagal menghubungi server.';
                        this.screenshotName = '';
                    });
                },

                resetScreenshot() {
                    this.clientAiScreenshotPath = null;
                    this.screenshotName = '';
                    this.screenshotUploading = false;
                },

                submitOrder() {
                    if (!this.serviceType || !this.speedTier || this.wordCount <= 0) return;

                    this.submitting = true;
                    this.submitError = '';

                    const payload = {
                        service_type: this.serviceType,
                        speed_tier: this.speedTier,
                        language_style: this.languageStyle,
                        field_of_study: this.fieldOfStudy,
                        subject_field_name: this.subjectFieldName,
                        need_journal_formatting: this.needJournalFormatting,
                        journal_title: this.journalTitle,
                        journal_url: this.journalUrl,
                        scope: this.scope,
                        notes: this.notes,
                        initial_similarity_score: this.initialSimilarityScore,
                        client_ai_screenshot_path: this.clientAiScreenshotPath,
                        additional_services: this.additionalServices,
                        coupon_code: this.appliedCoupon,
                        start_now_choice: this.startNowChoice,
                        
                        // File details
                        document_id: this.documentId,
                        temp_path: this.tempPath,
                        original_filename: this.fileName || 'manuscript.docx',
                        word_count: this.wordCount
                    };

                    // Add registration fields if guest
                    @guest
                        payload.title = this.reg.title;
                        payload.first_name = this.reg.firstName;
                        payload.last_name = this.reg.lastName;
                        payload.email = this.reg.email;
                        payload.password = this.reg.password;
                        payload.phone = '+62' + this.reg.phone;
                        payload.referral = this.reg.referral;
                    @endguest

                    fetch('{{ route("checkout.submit") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(res => {
                        this.submitting = false;
                        if (res.success) {
                            window.location.href = res.redirect_url;
                        } else {
                            this.submitError = res.message || 'Gagal mengajukan pesanan.';
                        }
                    })
                    .catch(err => {
                        this.submitting = false;
                        this.submitError = 'Koneksi bermasalah. Gagal menghubungi server.';
                    });
                }
            };
        }
    </script>
</x-public-layout>
