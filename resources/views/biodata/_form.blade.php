<div class="form-grid">
    <div class="field">
        <label for="nim">NIM <span class="required">*</span></label>
        <input id="nim" type="text" name="nim" maxlength="20" inputmode="numeric" pattern="[0-9]*"
               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
               value="{{ old('nim', $biodata->nim ?? '') }}" placeholder="Contoh: 32021001" required>
        @error('nim') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
        <input id="nama_lengkap" type="text" name="nama_lengkap" maxlength="100"
               value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? '') }}" placeholder="Nama lengkap mahasiswa" required>
        @error('nama_lengkap') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label for="program_studi">Program Studi <span class="required">*</span></label>
        <select id="program_studi" name="program_studi" required>
            <option value="">-- Pilih Program Studi --</option>
            @foreach ($programStudi as $kode => $nama)
                <option value="{{ $kode }}" {{ old('program_studi', $biodata->program_studi ?? '') === $kode ? 'selected' : '' }}>
                    {{ $nama }} ({{ $kode }})
                </option>
            @endforeach
        </select>
        @error('program_studi') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label for="tanggal_lahir">Tanggal Lahir <span class="required">*</span></label>
        <input id="tanggal_lahir" type="date" name="tanggal_lahir"
               value="{{ old('tanggal_lahir', isset($biodata) && $biodata->tanggal_lahir ? $biodata->tanggal_lahir->format('Y-m-d') : '') }}" required>
        @error('tanggal_lahir') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <fieldset class="field fieldset">
        <legend>Jenis Kelamin <span class="required">*</span></legend>
        <div class="radio-row">
            @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $kode => $label)
                <label class="radio">
                    <input type="radio" name="jenis_kelamin" value="{{ $kode }}"
                           {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') === $kode ? 'checked' : '' }} required>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('jenis_kelamin') <small class="field-error">{{ $message }}</small> @enderror
    </fieldset>

    <div class="field">
        <label for="no_hp">Nomor HP / WhatsApp <span class="required">*</span></label>
        <input id="no_hp" type="text" name="no_hp" maxlength="15" inputmode="numeric" pattern="[0-9]*"
               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
               value="{{ old('no_hp', $biodata->no_hp ?? '') }}" placeholder="08xxxxxxxxxx" required>
        @error('no_hp') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="field field-full">
        <label for="alamat">Alamat Domisili <span class="required">*</span></label>
        <textarea id="alamat" name="alamat" rows="4" maxlength="1000"
                  placeholder="Alamat lengkap" required>{{ old('alamat', $biodata->alamat ?? '') }}</textarea>
        @error('alamat') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="field field-full">
        <label for="foto">Foto Profil</label>
        <div class="dropzone">
            <input id="foto" type="file" name="foto" accept="image/jpeg,image/jpg,image/png">
            <p>JPG, JPEG, atau PNG &middot; maksimal 2MB</p>
        </div>
        @if (isset($biodata) && $biodata->foto)
            <div class="current-photo">
                <img src="{{ asset('storage/'.$biodata->foto) }}" alt="Foto saat ini">
                <span>Foto saat ini (akan diganti jika upload baru)</span>
            </div>
        @endif
        @error('foto') <small class="field-error">{{ $message }}</small> @enderror
    </div>
</div>
