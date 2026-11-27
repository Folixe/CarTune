@php($sample = $detail->box_training_example ?? [])
<form method="POST" action="{{ route('admin.orders.box-price', $order) }}" class="space-y-3 rounded-xl border border-white/10 p-4 text-sm">
    @csrf
    @method('PUT')
    <h3 class="font-bold">Harga aktual untuk pelatihan</h3>
    <p>Catat harga satu boks yang telah disepakati. Ambil nominal dari nota atau penawaran yang disetujui untuk spesifikasi ini.</p>
    <div class="grid gap-3 sm:grid-cols-2">
        <label>Harga boks dan fabrikasi (Rp)
            <input required type="number" min="1" max="1000000000" name="settled_price" class="block w-full rounded bg-zinc-900 p-2" value="{{ old('settled_price', $sample['harga_boks_dan_jasa_disepakati_idr'] ?? '') }}">
        </label>
        <label>Tanggal kesepakatan
            <input required type="date" name="agreed_on" min="{{ $order->created_at->toDateString() }}" max="{{ today()->toDateString() }}" class="block w-full rounded bg-zinc-900 p-2" value="{{ old('agreed_on', $sample['tanggal_persetujuan'] ?? '') }}">
        </label>
        @foreach (['actual_design' => ['Desain akhir','jenis_boks',\App\Services\BoxPriceEstimator::DESIGNS], 'actual_finish' => ['Finishing akhir','finishing',\App\Services\BoxPriceEstimator::FINISHES]] as $input => [$label,$key,$choices])
            <label>{{ $label }}
                <select required name="{{ $input }}" class="block w-full rounded bg-zinc-900 p-2">
                    <option value="">Pilih</option>
                    @foreach (\Illuminate\Support\Arr::except($choices, ['bebas']) as $value => $text)
                        <option value="{{ $value }}" @selected(old($input, $sample[$key] ?? '') === $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach
    </div>
    <label class="block"><input required type="checkbox" name="box_only_confirmed" value="1"> Nominal khusus satu boks untuk kendaraan dan diameter di atas, di luar perangkat dan instalasi mobil.</label>
    @foreach ($errors->all() as $error)<p class="text-rose-400">{{ $error }}</p>@endforeach
    <button class="rounded bg-amber-500 px-4 py-2 font-bold text-zinc-950">Simpan data pekerjaan</button>
</form>
