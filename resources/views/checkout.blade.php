<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Transaksi - ReWear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@include('partials.navbar')
<main style="max-width:760px;margin:48px auto;padding:0 24px">
    <a href="{{ route('dashboard') }}" style="color:var(--primary);font-weight:700">← Kembali</a>
    <section style="margin-top:20px;padding:28px;background:white;border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow)">
        <p class="eyebrow">SELESAIKAN TRANSAKSI</p>
        <h1 style="font-family:'Playfair Display',serif;margin:8px 0 20px">Checkout Tukar Tambah</h1>
        <p>Barang diminta: <strong>{{ $pengajuan->barangDiminta?->nama_barang }}</strong></p>
        <p>Barang ditawarkan: <strong>{{ $pengajuan->barangDitawarkan?->nama_barang }}</strong></p>
        <p style="margin-top:16px">Kedua barang akan dikirim. Pengaju membayar total ongkir untuk dua paket, biaya proteksi, uang tambahan, serta donasi 5% dari jumlah tersebut.</p>

        @if (session('success'))
            <p role="status" style="margin-top:16px;padding:12px;background:#ecfdf3;color:#027a48;border-radius:8px">{{ session('success') }}</p>
        @endif
        @error('pengiriman')
            <p role="alert" style="margin-top:16px;padding:12px;background:#fef3f2;color:#b42318;border-radius:8px">{{ $message }}</p>
        @enderror

        <form action="{{ route('transaksi.quote', $pengajuan) }}" method="POST" style="display:grid;gap:12px;margin-top:24px">
            @csrf
            <h2 style="font-size:18px">Alamat penerima</h2>
            <label for="alamat_pengiriman" style="font-weight:700">Alamat lengkap pengaju</label>
            <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" maxlength="2000" required style="width:100%;padding:12px;border:1px solid var(--border);border-radius:8px;font:inherit">{{ old('alamat_pengiriman', $checkoutRates['input']['alamat_pengiriman'] ?? $pengguna->alamat) }}</textarea>
            @error('alamat_pengiriman')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror
            <label for="no_hp_pengiriman" style="font-weight:700">Nomor HP pengaju</label>
            <input id="no_hp_pengiriman" name="no_hp_pengiriman" type="tel" maxlength="30" required value="{{ old('no_hp_pengiriman', $checkoutRates['input']['no_hp_pengiriman'] ?? $pengguna->no_hp) }}">
            @error('no_hp_pengiriman')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror
            <label for="kode_pos_pengiriman" style="font-weight:700">Kode pos pengaju</label>
            <input id="kode_pos_pengiriman" name="kode_pos_pengiriman" type="text" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" required value="{{ old('kode_pos_pengiriman', $checkoutRates['input']['kode_pos_pengiriman'] ?? $pengguna->kode_pos) }}">
            @error('kode_pos_pengiriman')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror

            <h2 style="font-size:18px;margin-top:12px">Berat paket</h2>
            <p style="color:var(--muted)">Masukkan berat aktual dalam gram untuk masing-masing paket (100–30.000 gram).</p>
            <label for="berat_barang_diminta" style="font-weight:700">Berat {{ $pengajuan->barangDiminta?->nama_barang }}</label>
            <input id="berat_barang_diminta" name="berat_barang_diminta" type="number" min="100" max="30000" step="1" required value="{{ old('berat_barang_diminta', $checkoutRates['input']['berat_barang_diminta'] ?? '') }}">
            @error('berat_barang_diminta')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror
            <label for="berat_barang_ditawarkan" style="font-weight:700">Berat {{ $pengajuan->barangDitawarkan?->nama_barang }}</label>
            <input id="berat_barang_ditawarkan" name="berat_barang_ditawarkan" type="number" min="100" max="30000" step="1" required value="{{ old('berat_barang_ditawarkan', $checkoutRates['input']['berat_barang_ditawarkan'] ?? '') }}">
            @error('berat_barang_ditawarkan')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror
            <button type="submit" class="btn-primary" style="border:0;margin-top:8px">Hitung Ongkir Kedua Paket</button>
        </form>

        @if (is_array($checkoutRates))
            @php
                $ratesBarangDiminta = $checkoutRates['rates']['barang_diminta'];
                $ratesBarangDitawarkan = $checkoutRates['rates']['barang_ditawarkan'];
                $baseAmount = (int) round((float) $pengajuan->uang_tambahan) + 5000;
            @endphp
            <form action="{{ route('transaksi.store', $pengajuan) }}" method="POST" style="display:grid;gap:16px;margin-top:32px;padding-top:24px;border-top:1px solid var(--border)">
                @csrf
                <h2 style="font-size:20px">Pilih layanan kurir</h2>
                @foreach ([
                    'barang_diminta' => ['title' => 'Barang diminta: pemilik mengirim ke pengaju', 'rates' => $ratesBarangDiminta],
                    'barang_ditawarkan' => ['title' => 'Barang ditawarkan: pengaju mengirim ke pemilik', 'rates' => $ratesBarangDitawarkan],
                ] as $direction => $section)
                    <fieldset style="display:grid;gap:10px;padding:16px;border:1px solid var(--border);border-radius:10px">
                        <legend style="padding:0 6px;font-weight:700">{{ $section['title'] }}</legend>
                        @foreach ($section['rates'] as $rate)
                            <label style="display:flex;align-items:flex-start;gap:10px;padding:10px;border:1px solid var(--border);border-radius:8px">
                                <input
                                    type="radio"
                                    name="kurir_{{ $direction }}"
                                    value="{{ $rate['key'] }}"
                                    data-price="{{ $rate['price'] }}"
                                    required
                                    @checked(old('kurir_'.$direction, $section['rates'][0]['key'] ?? '') === $rate['key'])
                                >
                                <span>
                                    <strong>{{ $rate['name'] }}</strong><br>
                                    <span>Rp{{ number_format($rate['price'], 0, ',', '.') }} · {{ $rate['duration'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </fieldset>
                @endforeach
                @error('kurir_barang_diminta')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror
                @error('kurir_barang_ditawarkan')<p role="alert" style="color:#b42318">{{ $message }}</p>@enderror

                <div style="padding:16px;background:#f8faf8;border-radius:10px">
                    <div style="display:flex;justify-content:space-between;gap:16px;padding:6px 0">
                        <span>Uang tambahan + proteksi</span>
                        <strong>Rp{{ number_format($baseAmount, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;gap:16px;padding:6px 0">
                        <span>Total ongkir dua arah</span>
                        <strong id="checkout-shipping-total">-</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;gap:16px;padding:6px 0">
                        <span>Donasi 5%</span>
                        <strong id="checkout-donation-total">-</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;gap:16px;margin-top:8px;padding-top:12px;border-top:1px solid var(--border);font-weight:700">
                        <span>Total pembayaran Midtrans</span>
                        <strong id="checkout-grand-total">-</strong>
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="border:0">Lanjutkan ke Pembayaran Midtrans</button>
            </form>
            <script>
                (() => {
                    const baseAmount = {{ $baseAmount }};
                    const formatRupiah = (amount) => `Rp${new Intl.NumberFormat('id-ID').format(amount)}`;
                    const updateTotals = () => {
                        const selected = [...document.querySelectorAll('input[type="radio"]:checked')];
                        const shipping = selected.reduce((total, input) => total + Number(input.dataset.price), 0);
                        const donation = Math.round((baseAmount + shipping) * 0.05);
                        document.getElementById('checkout-shipping-total').textContent = formatRupiah(shipping);
                        document.getElementById('checkout-donation-total').textContent = formatRupiah(donation);
                        document.getElementById('checkout-grand-total').textContent = formatRupiah(baseAmount + shipping + donation);
                    };
                    document.querySelectorAll('input[type="radio"]').forEach((input) => input.addEventListener('change', updateTotals));
                    updateTotals();
                })();
            </script>
        @endif
    </section>
</main>
</body>
</html>
