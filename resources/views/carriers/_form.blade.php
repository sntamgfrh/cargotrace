<section class="panel">
    <form method="POST" action="{{ $action }}" class="panel-body">
        @csrf
        @if($method !== 'POST') @method($method) @endif
        <div class="form-grid">
            @foreach([
                'nama_perusahaan' => ['Nama Perusahaan', 'text'],
                'kode_perusahaan' => ['Kode Carrier', 'text'],
                'email' => ['Email', 'email'],
                'telepon' => ['Telepon', 'text'],
                'kota' => ['Kota', 'text'],
                'negara' => ['Negara', 'text'],
                'website' => ['Website', 'url'],
            ] as $name => [$label, $type])
                <div class="field">
                    <label for="{{ $name }}">{{ $label }}</label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $carrier?->{$name}) }}" @if(in_array($name, ['nama_perusahaan','kode_perusahaan','negara'], true)) required @endif>
                    @error($name)<span class="error">{{ $message }}</span>@enderror
                </div>
            @endforeach
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="aktif" @selected(old('status', $carrier?->status ?? 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $carrier?->status) === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field full">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat">{{ old('alamat', $carrier?->alamat) }}</textarea>
                @error('alamat')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="actions"><button class="btn" type="submit">Simpan Carrier</button><a class="btn secondary" href="{{ route('carriers.index') }}">Batal</a></div>
    </form>
</section>
