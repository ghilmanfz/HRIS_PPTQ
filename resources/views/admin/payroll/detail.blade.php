@extends('layouts.admin')
@section('title', 'Detail Payroll ' . $period->label . ' - HRIS PPTQ')

@section('content')
<div class="p-6 lg:p-8 space-y-6 max-w-[1400px] mx-auto">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
        <iconify-icon icon="lucide:check-circle" width="18"></iconify-icon>{{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
        <iconify-icon icon="lucide:alert-circle" width="18"></iconify-icon>{{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <a href="{{ route('payroll.index') }}" class="text-sm text-[#55616D] hover:text-[#14B866] flex items-center gap-1 mb-1">
                <iconify-icon icon="lucide:arrow-left" width="14"></iconify-icon> Kembali ke Payroll
            </a>
            <h1 class="text-2xl font-bold text-[#151A1E]" style="font-family:'Outfit',sans-serif;">Slip Gaji — {{ $period->label }}</h1>
            <p class="text-[#55616D] text-sm mt-1">
                Periode: {{ $period->period_start?->format('d M Y') }} s/d {{ $period->period_end?->format('d M Y') }}
                &nbsp;·&nbsp; Pembayaran: {{ $period->payment_date?->format('d M Y') }}
            </p>
        </div>
        <div class="flex gap-2">
            @if(!$period->isSelesai())
                @if(auth()->user()->hasPermission('payroll','create'))
                <form method="POST" action="{{ route('payroll.periods.process', $period) }}" onsubmit="return confirm('Proses ulang semua slip gaji?')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2.5 border border-purple-200 text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-xl text-sm font-medium transition-colors">
                        <iconify-icon icon="lucide:refresh-cw" width="15"></iconify-icon> Proses Ulang
                    </button>
                </form>
                @endif
                @if($period->isProses())
                @if(auth()->user()->hasPermission('payroll','update'))
                <form method="POST" action="{{ route('payroll.periods.finalize', $period) }}" onsubmit="return confirm('Selesaikan periode ini? Slip gaji akan menjadi Final.')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2.5 bg-[#14B866] hover:bg-[#17823B] rounded-xl text-white text-sm font-semibold transition-colors">
                        <iconify-icon icon="lucide:check-circle" width="15"></iconify-icon> Selesaikan Periode
                    </button>
                </form>
                @endif
                @endif
            @endif
        </div>
    </div>

    {{-- Summary stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $totalNet    = $entries->sum('net_income');
            $totalGross  = $entries->sum('gross_income');
            $totalDed    = $entries->sum('total_deduction');
            $countEmp    = $entries->count();
        @endphp
        @foreach([
            ['Total Pegawai',  $countEmp,                              'lucide:users',          '#3B82F6','#EFF6FF', false],
            ['Total Bruto',    'Rp '.number_format($totalGross,0,',','.'), 'lucide:trending-up', '#8B5CF6','#F5F3FF', true],
            ['Total Potongan', 'Rp '.number_format($totalDed,0,',','.'),   'lucide:minus-circle','#DD3C3C','#FFF5F5', true],
            ['Total Neto',     'Rp '.number_format($totalNet,0,',','.'),   'lucide:banknote',    '#14B866','#F0FDF4', true],
        ] as $s)
        <div class="bg-white rounded-2xl p-5 soft-shadow">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:{{ $s[4] }}">
                <iconify-icon icon="{{ $s[2] }}" style="color:{{ $s[3] }}" width="20"></iconify-icon>
            </div>
            <p class="text-xl font-extrabold text-[#151A1E]">{{ $s[1] }}</p>
            <p class="text-sm text-[#55616D]">{{ $s[0] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Entries Table --}}
    <div class="bg-white rounded-2xl soft-shadow overflow-hidden" x-data="{
        editEntry: null,
        entries: {{ $entries->map(fn($e) => [
            'id'                   => $e->id,
            'employee_name'        => $e->employee->full_name ?? '-',
            'tahfidz_bonus'        => (float)($e->tahfidz_bonus ?? 0),
            'other_income'         => (float)($e->other_income ?? 0),
            'other_income_note'    => $e->other_income_note ?? '',
            'other_deduction'      => (float)($e->other_deduction ?? 0),
            'other_deduction_note' => $e->other_deduction_note ?? '',
            'infaq'                => (float)($e->infaq ?? 0),
            'bpjs_health'          => (float)($e->bpjs_health ?? 0),
            'bpjs_employment'      => (float)($e->bpjs_employment ?? 0),
            'koperasi'             => (float)($e->koperasi ?? 0),
            'notes'                => $e->notes ?? '',
        ])->values()->toJson() }},
        getEntry(id) { return this.entries.find(e => e.id === id) || {}; }
    }">
        <div class="px-6 py-4 border-b border-[#DCE0E5]">
            <h2 class="font-semibold text-[#151A1E]">Daftar Slip Gaji</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#F3F5F6]/50 border-b border-[#DCE0E5]">
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Pegawai</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase">Tipe</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-right">Penghasilan</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-right">Potongan</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-right">Neto</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Status</th>
                        <th class="px-6 py-3 text-xs font-bold text-[#55616D] uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3F5F6]">
                    @forelse($entries as $entry)
                    <tr class="hover:bg-[#F9FAFB] transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#E8F5ED] flex items-center justify-center text-[#17823B] font-bold text-xs">
                                    {{ strtoupper(substr($entry->employee->full_name ?? 'U', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-[#151A1E]">{{ $entry->employee->full_name }}</p>
                                    <p class="text-xs text-[#55616D]">{{ $entry->employee->position }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php $typeMap = ['tetap'=>['bg-blue-50 text-blue-700','Tetap'],'honorer'=>['bg-yellow-50 text-yellow-700','Honorer'],'harian'=>['bg-orange-50 text-orange-700','Harian']]; $t = $typeMap[$entry->employment_type_snapshot] ?? ['bg-gray-50 text-gray-600',ucfirst($entry->employment_type_snapshot)]; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $t[0] }}">{{ $t[1] }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-medium text-[#151A1E]">Rp {{ number_format($entry->gross_income, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-red-600">Rp {{ number_format($entry->total_deduction, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-bold text-[#14B866]">Rp {{ number_format($entry->net_income, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            @php $stMap = ['draft'=>'bg-yellow-50 text-yellow-700','final'=>'bg-blue-50 text-blue-700','paid'=>'bg-green-50 text-green-700']; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $stMap[$entry->status] ?? 'bg-gray-50 text-gray-500' }}">{{ ucfirst($entry->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if(!$entry->isPaid() && !$period->isSelesai())
                            @if(auth()->user()->hasPermission('payroll','update'))
                            <button @click="editEntry = {{ $entry->id }}" class="p-2 text-[#55616D] hover:text-[#151A1E] hover:bg-gray-100 rounded-lg transition-colors" title="Edit">
                                <iconify-icon icon="lucide:pencil" width="15"></iconify-icon>
                            </button>
                            @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-[#55616D]">
                            <iconify-icon icon="lucide:file-x" width="40" class="mx-auto mb-2 text-gray-300"></iconify-icon>
                            <p class="text-sm">Belum ada slip gaji. Klik "Proses Ulang" untuk generate slip.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===== Modal Edit Entry (inside same x-data scope) ===== --}}
        <div x-show="editEntry !== null"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
             @keydown.escape.window="editEntry = null">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden"
                 @click.outside="editEntry = null">

                {{-- Modal header --}}
                <div class="px-6 py-4 border-b border-[#DCE0E5] flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#151A1E]">Edit Slip Gaji</h3>
                        <p class="text-xs text-[#55616D] mt-0.5" x-text="'Penyesuaian manual untuk: ' + (getEntry(editEntry).employee_name ?? '')"></p>
                    </div>
                    <button @click="editEntry = null" class="p-2 text-[#55616D] hover:bg-gray-100 rounded-lg transition-colors">
                        <iconify-icon icon="lucide:x" width="18"></iconify-icon>
                    </button>
                </div>

                {{-- Modal body: form --}}
                <template x-if="editEntry !== null">
                    <form :action="`{{ route('payroll.entries.update', '') }}/${editEntry}`" method="POST" class="p-6 space-y-5">
                        @csrf @method('PUT')

                        {{-- Penghasilan Tambahan --}}
                        <div>
                            <p class="text-xs font-bold text-[#55616D] uppercase tracking-wider mb-3">Penghasilan Tambahan</p>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">Bonus Tahfidz (Rp)</label>
                                    <input type="number" name="tahfidz_bonus" min="0" step="1000"
                                           :value="getEntry(editEntry).tahfidz_bonus"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/30 focus:border-[#14B866]">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#151A1E] mb-1">Lain-lain (Rp)</label>
                                        <input type="number" name="other_income" min="0" step="1000"
                                               :value="getEntry(editEntry).other_income"
                                               class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/30 focus:border-[#14B866]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#151A1E] mb-1">Keterangan</label>
                                        <input type="text" name="other_income_note"
                                               :value="getEntry(editEntry).other_income_note"
                                               placeholder="mis. Tunjangan khusus"
                                               class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#14B866]/30 focus:border-[#14B866]">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="border-[#F0F0EF]">

                        {{-- Potongan --}}
                        <div>
                            <p class="text-xs font-bold text-[#55616D] uppercase tracking-wider mb-3">Potongan</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">Infaq (Rp)</label>
                                    <input type="number" name="infaq" min="0" step="1000"
                                           :value="getEntry(editEntry).infaq"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">BPJS Kesehatan (Rp)</label>
                                    <input type="number" name="bpjs_health" min="0" step="1000"
                                           :value="getEntry(editEntry).bpjs_health"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">BPJS Ketenagakerjaan (Rp)</label>
                                    <input type="number" name="bpjs_employment" min="0" step="1000"
                                           :value="getEntry(editEntry).bpjs_employment"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">Koperasi (Rp)</label>
                                    <input type="number" name="koperasi" min="0" step="1000"
                                           :value="getEntry(editEntry).koperasi"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">Potongan Lain (Rp)</label>
                                    <input type="number" name="other_deduction" min="0" step="1000"
                                           :value="getEntry(editEntry).other_deduction"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#151A1E] mb-1">Keterangan Potongan</label>
                                    <input type="text" name="other_deduction_note"
                                           :value="getEntry(editEntry).other_deduction_note"
                                           placeholder="mis. Kasbon"
                                           class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                                </div>
                            </div>
                        </div>

                        <hr class="border-[#F0F0EF]">

                        <div>
                            <label class="block text-xs font-semibold text-[#151A1E] mb-1">Catatan Internal</label>
                            <textarea name="notes" rows="2"
                                      :value="getEntry(editEntry).notes"
                                      placeholder="Catatan untuk keperluan internal admin..."
                                      class="w-full px-3 py-2 border border-[#DCE0E5] rounded-lg text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#14B866]/30 focus:border-[#14B866]"></textarea>
                        </div>

                        <div class="flex gap-3 pt-1">
                            <button type="button" @click="editEntry = null"
                                    class="flex-1 px-4 py-2.5 border border-[#DCE0E5] text-[#55616D] rounded-xl text-sm font-medium hover:bg-[#F3F5F6] transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 px-4 py-2.5 bg-[#14B866] text-white rounded-xl text-sm font-bold hover:bg-[#17823B] transition-colors">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>

    </div>

</div>
@endsection
