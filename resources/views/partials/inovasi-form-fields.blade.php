{{-- ═══════════════════════════════════════════════════ --}}
{{-- SECTION 1: INFORMASI DASAR                        --}}
{{-- ═══════════════════════════════════════════════════ --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center mr-3 shadow-sm">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Informasi Dasar</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Nama, inisiator, dan klasifikasi utama inovasi</p>
            </div>
        </div>
    </div>
    <div class="p-6 space-y-5">
        {{-- Nama Inovasi --}}
        <div>
            <label for="nama_inovasi" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                Nama Inovasi <span class="text-red-500">*</span>
            </label>
            <x-text-input id="nama_inovasi" name="nama_inovasi" type="text"
                class="block w-full rounded-xl border-gray-200 dark:border-slate-600 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800"
                :value="old('nama_inovasi', @$inovasi->nama_inovasi)" placeholder="Contoh: Aplikasi Pelayanan Publik Digital" required />
            <x-input-error :messages="$errors->get('nama_inovasi')" class="mt-1.5" />
        </div>

        {{-- Inisiator Inovasi Daerah (Radio Group — single select) --}}
        <div>
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                Inisiator Inovasi Daerah <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3"
                 x-data="{ selected: '{{ old('inisiator_inovasi_daerah', is_array(@$inovasi->inisiator_inovasi_daerah) ? (@$inovasi->inisiator_inovasi_daerah[0] ?? '') : @$inovasi->inisiator_inovasi_daerah) }}' }">
                @foreach (['Kepala Daerah', 'Anggota DPRD', 'OPD', 'ASN', 'Masyarakat'] as $initOption)
                    <label class="relative cursor-pointer">
                        <input type="radio"
                               name="inisiator_inovasi_daerah"
                               value="{{ $initOption }}"
                               x-model="selected"
                               @checked(old('inisiator_inovasi_daerah', is_array(@$inovasi->inisiator_inovasi_daerah) ? (@$inovasi->inisiator_inovasi_daerah[0] ?? '') : @$inovasi->inisiator_inovasi_daerah) === $initOption)
                               class="sr-only peer"
                               required>
                        <div class="rounded-xl border-2 p-3 text-center transition-all h-full flex flex-col items-center justify-center peer-checked:bg-indigo-50 peer-checked:border-indigo-400 peer-checked:shadow-sm dark:peer-checked:bg-indigo-900/30 dark:peer-checked:border-indigo-500"
                             :class="selected === '{{ $initOption }}'
                                 ? 'bg-indigo-50 border-indigo-400 shadow-sm dark:bg-indigo-900/30 dark:border-indigo-500'
                                 : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                            <div class="text-xs font-semibold peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300"
                                 :class="selected === '{{ $initOption }}' ? 'text-indigo-700 dark:text-indigo-300' : 'text-slate-400 dark:text-slate-500'">
                                {{ $initOption }}
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('inisiator_inovasi_daerah')" class="mt-1.5" />
        </div>

        {{-- Nama Inisiator --}}
        <div>
            <label for="inisiator" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                Nama Inisiator <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <x-text-input id="inisiator" name="inisiator" type="text"
                    class="block w-full pl-10 rounded-xl border-gray-200 dark:border-slate-600 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800"
                    :value="old('inisiator', @$inovasi->inisiator)" placeholder="Nama penanggung jawab / penemu" required />
            </div>
            <x-input-error :messages="$errors->get('inisiator')" class="mt-1.5" />
        </div>

        {{-- Klasifikasi Inovasi (Radio Group) --}}
        <div>
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                Klasifikasi Inovasi <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" x-data="{ klasifikasi: '{{ old('klasifikasi_inovasi', @$inovasi->klasifikasi_inovasi ?: '') }}' }">
                @foreach (['Inovasi Perangkat Daerah', 'Inovasi Desa dan Kelurahan', 'Inovasi Masyarakat'] as $klasifikasiOption)
                    <label class="relative cursor-pointer">
                        <input type="radio" name="klasifikasi_inovasi" value="{{ $klasifikasiOption }}" x-model="klasifikasi"
                               @checked(old('klasifikasi_inovasi', @$inovasi->klasifikasi_inovasi) === $klasifikasiOption)
                               class="sr-only peer" required>
                        <div class="rounded-xl border-2 p-3 text-center transition-all h-full flex flex-col items-center justify-center peer-checked:bg-indigo-50 peer-checked:border-indigo-400 peer-checked:shadow-sm dark:peer-checked:bg-indigo-900/30 dark:peer-checked:border-indigo-500"
                            :class="klasifikasi === '{{ $klasifikasiOption }}'
                                ? 'bg-indigo-50 border-indigo-400 shadow-sm dark:bg-indigo-900/30 dark:border-indigo-500'
                                : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                            <div class="text-xs font-semibold peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300" :class="klasifikasi === '{{ $klasifikasiOption }}' ? 'text-indigo-700 dark:text-indigo-300' : 'text-slate-400 dark:text-slate-500'">{{ $klasifikasiOption }}</div>
                        </div>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('klasifikasi_inovasi')" class="mt-1.5" />
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════ --}}
{{-- SECTION 2: RANCANG BANGUN                         --}}
{{-- ═══════════════════════════════════════════════════ --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center mr-3 shadow-sm">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Rancang Bangun</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Penjelasan detail rancang bangun inovasi</p>
            </div>
        </div>
    </div>
    <div class="p-6">
        <div x-data="{
            text: `{{ old('rancang_bangun', @$inovasi->rancang_bangun) }}`,
            get wordCount() {
                return this.text.trim() ? this.text.trim().split(/\s+/).length : 0;
            },
            get isValid() {
                return this.wordCount >= 300;
            }
        }">
            <label for="rancang_bangun" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                Rancang Bangun Inovasi <span class="text-red-500">*</span>
            </label>
            <textarea id="rancang_bangun" name="rancang_bangun" rows="10" x-model="text" placeholder="Jelaskan rancang bangun inovasi Anda secara detail (minimal 300 kata)..."
                class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 resize-y" required></textarea>
            
            <div class="flex justify-between items-center mt-1.5">
                <span x-text="`${wordCount} / 300 kata`"
                      :class="isValid ? 'text-emerald-500 font-semibold' : 'text-amber-500 font-semibold'"
                      class="text-xs"></span>
                <span x-show="!isValid && wordCount > 0"
                      class="text-xs text-red-500 font-medium">
                    ⚠ Minimal 300 kata diperlukan
                </span>
            </div>
            <x-input-error :messages="$errors->get('rancang_bangun')" class="mt-1.5" />
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════ --}}
{{-- SECTION 3: URUSAN PEMERINTAH                       --}}
{{-- ═══════════════════════════════════════════════════ --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center mr-3 shadow-sm">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Urusan Pemerintah</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pilih urusan pemerintah utama yang beririsan dengan inovasi ini</p>
            </div>
        </div>
    </div>
    @php
        $pelayananDasar = [
            'Pendidikan',
            'Kesehatan',
            'Pekerjaan Umum dan Penataan Ruang',
            'Perumahan Rakyat dan Kawasan Permukiman',
            'Ketentraman, Ketertiban Umum, dan Pelindungan Masyarakat',
            'Sosial',
        ];
        $allUrusan = [
            'Pendidikan',
            'Kesehatan',
            'Pekerjaan Umum dan Penataan Ruang',
            'Perumahan Rakyat dan Kawasan Permukiman',
            'Ketentraman, Ketertiban Umum, dan Pelindungan Masyarakat',
            'Sosial',
            'Tenaga Kerja',
            'Pemberdayaan Perempuan dan Perlindungan Anak',
            'Pangan',
            'Pertanahan',
            'Lingkungan Hidup',
            'Administrasi Kependudukan dan Pecatatan Sipil',
            'Pemberdayaan Masyarakat dan Desa',
            'Pengendalian dan Keluarga Berencana',
            'Perhubungan',
            'Komunikasi dan Informatika',
            'Koperasi, Usaha Kecil dan Menengah',
            'Penanaman Modal',
            'Kepemudaan dan Olahraga',
            'Statistik',
            'Kebudayaan',
            'Perpustakaan',
            'Kearsipan',
            'Kelautan dan Perikanan',
            'Pariwisata',
            'Pertanian',
            'Kehutanan',
            'Energi dan Sumber Daya Mineral',
            'Perdagangan',
            'Perindustrian',
            'Transmigrasi',
            'Perencanaan',
            'Keuangan',
            'Kepegawaian',
            'Pendidikan dan Pelatihan',
            'Penelitian dan Pengembangan',
            'Fungsi lain sesuai dengan ketentuan peraturan perundang-undangan',
        ];
        $currentUrusanUtama = old('urusan_utama', @$inovasi->urusan_utama);
        $currentUrusanBeririsan = old('urusan_beririsan', @$inovasi->urusan_beririsan);
    @endphp
    <div class="p-6 space-y-6" x-data="{
        urusanUtama: '{{ $currentUrusanUtama }}',
        urusanBeririsan: '{{ $currentUrusanBeririsan }}',
        pelayananDasar: {{ json_encode($pelayananDasar) }},
        get isPelayananDasar() {
            return this.pelayananDasar.includes(this.urusanUtama);
        }
    }">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Urusan Utama --}}
            <div>
                <label for="urusan_utama" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                    Urusan Utama <span class="text-red-500">*</span>
                </label>
                <select id="urusan_utama" name="urusan_utama" x-model="urusanUtama" @change="urusanUtama = $event.target.value; if (urusanUtama === urusanBeririsan) urusanBeririsan = ''"
                    class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800" required>
                    <option value="">-- Pilih Urusan Utama --</option>
                    @foreach ($allUrusan as $opt)
                        <option value="{{ $opt }}" @selected($currentUrusanUtama === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('urusan_utama')" class="mt-1.5" />
                
                {{-- Dynamic Badge --}}
                <div class="mt-2.5" x-show="Boolean(urusanUtama)" style="display: {{ $currentUrusanUtama ? 'block' : 'none' }};">
                    <span x-show="pelayananDasar.includes(urusanUtama)"
                          style="display: {{ ($currentUrusanUtama && in_array($currentUrusanUtama, $pelayananDasar)) ? 'inline-flex' : 'none' }};"
                          class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800/30">
                        Urusan Wajib Pelayanan Dasar
                    </span>
                    <span x-show="urusanUtama && !pelayananDasar.includes(urusanUtama)"
                          style="display: {{ ($currentUrusanUtama && !in_array($currentUrusanUtama, $pelayananDasar)) ? 'inline-flex' : 'none' }};"
                          class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-800/30">
                        Urusan Wajib Non Pelayanan Dasar
                    </span>
                </div>
            </div>

            {{-- Urusan Beririsan --}}
            <div>
                <label for="urusan_beririsan" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                    Urusan Lain yang Beririsan <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                </label>
                <select id="urusan_beririsan" name="urusan_beririsan" x-model="urusanBeririsan"
                    class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                    <option value="">-- Pilih Urusan Beririsan --</option>
                    @foreach ($allUrusan as $opt)
                        <option value="{{ $opt }}" :disabled="urusanUtama === '{{ addslashes($opt) }}'" @selected($currentUrusanBeririsan === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('urusan_beririsan')" class="mt-1.5" />
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════ --}}
{{-- SECTION 4: KLASIFIKASI & WAKTU                    --}}
{{-- ═══════════════════════════════════════════════════ --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center mr-3 shadow-sm">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Klasifikasi & Waktu</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Bentuk, tahapan, jenis inovasi, dan periode pelaksanaan</p>
            </div>
        </div>
    </div>
    <div class="p-6 space-y-5">
        {{-- Bentuk Inovasi --}}
        <div>
            <label for="bentuk_inovasi" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                Bentuk Inovasi <span class="text-red-500">*</span>
            </label>
            <select id="bentuk_inovasi" name="bentuk_inovasi" required
                class="block w-full rounded-xl border-gray-200 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-300 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800">
                <option value="">-- Pilih Bentuk Inovasi --</option>
                <option value="Inovasi Tata Kelola Pemerintah Daerah" @selected(old('bentuk_inovasi', @$inovasi->bentuk_inovasi) === 'Inovasi Tata Kelola Pemerintah Daerah')>Inovasi Tata Kelola Pemerintah Daerah</option>
                <option value="Inovasi Pelayanan Publik" @selected(old('bentuk_inovasi', @$inovasi->bentuk_inovasi) === 'Inovasi Pelayanan Publik')>Inovasi Pelayanan Publik</option>
                <option value="Inovasi Bentuk Lainnya" @selected(old('bentuk_inovasi', @$inovasi->bentuk_inovasi) === 'Inovasi Bentuk Lainnya')>Inovasi Bentuk Lainnya</option>
                <option value="Inovasi Masyarakat" @selected(old('bentuk_inovasi', @$inovasi->bentuk_inovasi) === 'Inovasi Masyarakat')>Inovasi Masyarakat</option>
            </select>
            <x-input-error :messages="$errors->get('bentuk_inovasi')" class="mt-1.5" />
        </div>

        {{-- Tahapan (card-style radio) --}}
        <div>
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                Tahapan Inovasi <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-3 gap-3" x-data="{ tahapan: '{{ old('tahapan', @$inovasi->tahapan ?: 'Inisiatif') }}' }">
                {{-- Inisiatif --}}
                <label class="relative cursor-pointer">
                    <input type="radio" name="tahapan" value="Inisiatif" x-model="tahapan"
                           @checked(old('tahapan', @$inovasi->tahapan ?: 'Inisiatif') === 'Inisiatif')
                           class="sr-only peer">
                    <div class="rounded-xl border-2 p-3 text-center transition-all h-full flex flex-col items-center justify-center peer-checked:bg-indigo-50 peer-checked:border-indigo-400 peer-checked:shadow-sm dark:peer-checked:bg-indigo-900/30 dark:peer-checked:border-indigo-500"
                        :class="tahapan === 'Inisiatif'
                            ? 'bg-indigo-50 border-indigo-400 shadow-sm dark:bg-indigo-900/30 dark:border-indigo-500'
                            : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                        <div class="text-xl mb-1">💡</div>
                        <div class="text-xs font-semibold peer-checked:text-indigo-700 dark:peer-checked:text-indigo-300" :class="tahapan === 'Inisiatif' ? 'text-indigo-700 dark:text-indigo-300' : 'text-slate-400 dark:text-slate-500'">Inisiatif</div>
                    </div>
                </label>
                {{-- Uji Coba --}}
                <label class="relative cursor-pointer">
                    <input type="radio" name="tahapan" value="Uji Coba" x-model="tahapan"
                           @checked(old('tahapan', @$inovasi->tahapan) === 'Uji Coba')
                           class="sr-only peer">
                    <div class="rounded-xl border-2 p-3 text-center transition-all h-full flex flex-col items-center justify-center peer-checked:bg-amber-50 peer-checked:border-amber-400 peer-checked:shadow-sm dark:peer-checked:bg-amber-900/30 dark:peer-checked:border-amber-500"
                        :class="tahapan === 'Uji Coba'
                            ? 'bg-amber-50 border-amber-400 shadow-sm dark:bg-amber-900/30 dark:border-amber-500'
                            : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                        <div class="text-xl mb-1">🧪</div>
                        <div class="text-xs font-semibold peer-checked:text-amber-700 dark:peer-checked:text-amber-300" :class="tahapan === 'Uji Coba' ? 'text-amber-700 dark:text-amber-300' : 'text-slate-400 dark:text-slate-500'">Uji Coba</div>
                    </div>
                </label>
                {{-- Penerapan --}}
                <label class="relative cursor-pointer">
                    <input type="radio" name="tahapan" value="Penerapan" x-model="tahapan"
                           @checked(old('tahapan', @$inovasi->tahapan) === 'Penerapan')
                           class="sr-only peer">
                    <div class="rounded-xl border-2 p-3 text-center transition-all h-full flex flex-col items-center justify-center peer-checked:bg-emerald-50 peer-checked:border-emerald-400 peer-checked:shadow-sm dark:peer-checked:bg-emerald-900/30 dark:peer-checked:border-emerald-500"
                        :class="tahapan === 'Penerapan'
                            ? 'bg-emerald-50 border-emerald-400 shadow-sm dark:bg-emerald-900/30 dark:border-emerald-500'
                            : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                        <div class="text-xl mb-1">🚀</div>
                        <div class="text-xs font-semibold peer-checked:text-emerald-700 dark:peer-checked:text-emerald-300" :class="tahapan === 'Penerapan' ? 'text-emerald-700 dark:text-emerald-300' : 'text-slate-400 dark:text-slate-500'">Penerapan</div>
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('tahapan')" class="mt-1.5" />
        </div>

        {{-- Jenis + Link Aplikasi --}}
        <div x-data="{ jenis: '{{ old('jenis', @$inovasi->jenis ?: 'Digital') }}' }">
            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                Jenis Inovasi <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="relative cursor-pointer">
                    <input type="radio" name="jenis" value="Digital" x-model="jenis"
                           @checked(old('jenis', @$inovasi->jenis ?: 'Digital') === 'Digital')
                           class="sr-only peer">
                    <div class="rounded-xl border-2 p-3.5 text-center transition-all peer-checked:bg-blue-50 peer-checked:border-blue-400 peer-checked:shadow-sm dark:peer-checked:bg-blue-900/30 dark:peer-checked:border-blue-500"
                        :class="jenis === 'Digital'
                            ? 'bg-blue-50 border-blue-400 shadow-sm dark:bg-blue-900/30 dark:border-blue-500'
                            : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                        <svg class="w-6 h-6 mx-auto mb-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <div class="text-xs font-semibold peer-checked:text-blue-700 dark:peer-checked:text-blue-300" :class="jenis === 'Digital' ? 'text-blue-700 dark:text-blue-300' : 'text-slate-400 dark:text-slate-500'">Digital</div>
                    </div>
                </label>
                <label class="relative cursor-pointer">
                    <input type="radio" name="jenis" value="Non Digital" x-model="jenis"
                           @checked(old('jenis', @$inovasi->jenis) === 'Non Digital')
                           class="sr-only peer">
                    <div class="rounded-xl border-2 p-3.5 text-center transition-all peer-checked:bg-emerald-50 peer-checked:border-emerald-400 peer-checked:shadow-sm dark:peer-checked:bg-emerald-900/30 dark:peer-checked:border-emerald-500"
                        :class="jenis === 'Non Digital'
                            ? 'bg-emerald-50 border-emerald-400 shadow-sm dark:bg-emerald-900/30 dark:border-emerald-500'
                            : 'border-gray-200 dark:border-slate-600 hover:border-gray-300 dark:hover:border-slate-500'">
                        <svg class="w-6 h-6 mx-auto mb-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                        <div class="text-xs font-semibold peer-checked:text-emerald-700 dark:peer-checked:text-emerald-300" :class="jenis === 'Non Digital' ? 'text-emerald-700 dark:text-emerald-300' : 'text-slate-400 dark:text-slate-500'">Non Digital</div>
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('jenis')" class="mt-1.5" />

            {{-- Link Aplikasi (conditional) --}}
            <div class="mt-4" x-show="jenis === 'Digital'" x-transition x-cloak>
                <label for="link_aplikasi" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                    Link Aplikasi <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <x-text-input id="link_aplikasi" name="link_aplikasi" type="url"
                        class="block w-full pl-10 rounded-xl border-gray-200 dark:border-slate-600 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800"
                        :value="old('link_aplikasi', @$inovasi->link_aplikasi)" placeholder="https://contoh-aplikasi.com" />
                </div>
                <p class="mt-1 text-xs text-slate-400">URL lengkap jika inovasi berupa aplikasi web/mobile</p>
                <x-input-error :messages="$errors->get('link_aplikasi')" class="mt-1.5" />
            </div>
        </div>

        {{-- Waktu --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="waktu_pengembangan" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                    Waktu Pengembangan <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                </label>
                <x-text-input id="waktu_pengembangan" name="waktu_pengembangan" type="date"
                    class="block w-full rounded-xl border-gray-200 dark:border-slate-600 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800"
                    :value="old('waktu_pengembangan', @$inovasi->waktu_pengembangan ? \Carbon\Carbon::parse(@$inovasi->waktu_pengembangan)->format('Y-m-d') : '')" />
                <x-input-error :messages="$errors->get('waktu_pengembangan')" class="mt-1.5" />
            </div>
            <div>
                <label for="waktu_penerapan" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                    Waktu Penerapan <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                </label>
                <x-text-input id="waktu_penerapan" name="waktu_penerapan" type="date"
                    class="block w-full rounded-xl border-gray-200 dark:border-slate-600 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800"
                    :value="old('waktu_penerapan', @$inovasi->waktu_penerapan ? \Carbon\Carbon::parse(@$inovasi->waktu_penerapan)->format('Y-m-d') : '')" />
                <x-input-error :messages="$errors->get('waktu_penerapan')" class="mt-1.5" />
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════ --}}
{{-- SECTION 5: LOKASI                                  --}}
{{-- ═══════════════════════════════════════════════════ --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center mr-3 shadow-sm">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lokasi Inovasi</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Cari atau klik pada peta untuk menentukan koordinat</p>
            </div>
        </div>
    </div>
    <div class="p-6 space-y-4">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none z-10">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <x-text-input id="pac-input" type="text" placeholder="Ketik nama jalan, gedung, atau lokasi..."
                class="block w-full pl-10 rounded-xl border-gray-200 dark:border-slate-600 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800" />
        </div>
        <div id="map" class="rounded-xl border border-gray-200 dark:border-slate-600" style="height: 400px; width: 100%;"></div>
        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', @$inovasi->latitude) }}">
        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', @$inovasi->longitude) }}">
        <div class="flex items-center text-sm text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-700/30 rounded-xl px-4 py-2.5">
            <svg class="w-4 h-4 mr-2 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Koordinat: <span id="koordinat-terpilih" class="font-medium text-slate-700 dark:text-slate-300 ml-1">Memuat...</span>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════ --}}
{{-- SECTION 6: DOKUMEN & MEDIA                        --}}
{{-- ═══════════════════════════════════════════════════ --}}
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/30">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mr-3 shadow-sm">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Dokumen & Media</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Upload proposal dan gambar sampul inovasi</p>
            </div>
        </div>
    </div>
    <div class="p-6 space-y-5">
        {{-- Proposal --}}
        <div>
            <label for="proposal" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                @if (isset($inovasi))
                    Upload Proposal Baru <span class="text-slate-400 font-normal normal-case">(Opsional, Maks. 5MB)</span>
                @else
                    Upload Proposal <span class="text-red-500">*</span> <span class="text-slate-400 font-normal normal-case">(PDF/DOC/DOCX, Maks. 5MB)</span>
                @endif
            </label>
            @if (isset($inovasi) && $inovasi->proposal_path)
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                    <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    File saat ini:
                    <a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank" class="text-indigo-500 hover:text-indigo-700 underline font-medium">Lihat Proposal</a>
                </div>
            @endif
            <div class="relative"
                x-data="{ fileName: '' }"
                x-on:change="fileName = $event.target.files[0]?.name || ''">
                <label for="proposal"
                    class="flex items-center justify-center w-full px-4 py-3 border-2 border-dashed rounded-xl cursor-pointer transition-colors
                    border-gray-200 dark:border-slate-600 hover:border-indigo-300 dark:hover:border-indigo-600
                    bg-slate-50/50 dark:bg-slate-700/20 hover:bg-indigo-50/50 dark:hover:bg-indigo-900/10">
                    <svg class="w-5 h-5 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    <span class="text-sm text-slate-500 dark:text-slate-400" x-text="fileName || 'Pilih file proposal...'"></span>
                </label>
                <input type="file" name="proposal" id="proposal" class="sr-only" accept=".pdf,.doc,.docx"
                    {{ isset($inovasi) ? '' : 'required' }}>
            </div>
            <x-input-error :messages="$errors->get('proposal')" class="mt-1.5" />
        </div>

        {{-- Cover Image --}}
        <div x-data="{ preview: null, fileName: '' }">
            <label for="cover_image" class="block text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                Gambar Sampul <span class="text-slate-400 font-normal normal-case">(Opsional, Maks. 2MB)</span>
            </label>
            @isset($inovasi)
                @if ($inovasi->cover_thumbnail_path || $inovasi->cover_image_path)
                    <div class="mb-3">
                        <img src="{{ Storage::url($inovasi->cover_thumbnail_path ?: $inovasi->cover_image_path) }}" alt="Cover saat ini"
                            class="w-full max-w-xs h-auto rounded-xl border border-gray-200 dark:border-slate-600 shadow-sm">
                    </div>
                @endif
            @endisset
            <div class="relative"
                x-on:change="
                    const file = $event.target.files[0];
                    fileName = file?.name || '';
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => preview = e.target.result;
                        reader.readAsDataURL(file);
                    } else { preview = null; }
                ">
                <label for="cover_image"
                    class="flex flex-col items-center justify-center w-full px-4 py-6 border-2 border-dashed rounded-xl cursor-pointer transition-colors
                    border-gray-200 dark:border-slate-600 hover:border-indigo-300 dark:hover:border-indigo-600
                    bg-slate-50/50 dark:bg-slate-700/20 hover:bg-indigo-50/50 dark:hover:bg-indigo-900/10">
                    <template x-if="preview">
                        <img :src="preview" class="max-h-32 rounded-lg mb-2 shadow-sm">
                    </template>
                    <template x-if="!preview">
                        <svg class="w-8 h-8 text-slate-300 dark:text-slate-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </template>
                    <span class="text-sm text-slate-500 dark:text-slate-400" x-text="fileName || 'Klik untuk upload gambar sampul...'"></span>
                    <span class="text-xs text-slate-400 mt-0.5">JPG, PNG, GIF — maks 2MB</span>
                </label>
                <input type="file" name="cover_image" id="cover_image" class="sr-only" accept="image/*">
            </div>
            <x-input-error :messages="$errors->get('cover_image')" class="mt-1.5" />
        </div>

        {{-- Featured (Super Admin only) --}}
        @if (auth()->user()->isSuperAdmin())
            <div class="flex items-center bg-amber-50 dark:bg-amber-900/10 border border-amber-200 dark:border-amber-800/30 rounded-xl px-4 py-3">
                <input id="is_featured" type="checkbox" name="is_featured" value="1"
                    @if (isset($inovasi)) @checked(old('is_featured', $inovasi->is_featured)) @else @checked(old('is_featured', false)) @endif
                    class="w-4 h-4 text-amber-500 border-amber-300 rounded focus:ring-amber-400 dark:bg-slate-700 dark:border-slate-600">
                <label for="is_featured" class="ml-3">
                    <span class="text-sm font-medium text-amber-800 dark:text-amber-300">⭐ Tandai sebagai Inovasi Unggulan</span>
                    <span class="text-xs text-amber-600/70 dark:text-amber-400/70 block">Akan ditampilkan dengan highlight khusus di portal publik</span>
                </label>
            </div>
        @endif
    </div>
</div>
