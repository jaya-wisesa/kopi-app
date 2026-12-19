@extends('layouts.app')
@section('title', 'Penjualan Baru')

@push('styles')
<style>
    .menu-item { cursor: pointer; border: 1px solid #eee; border-radius: 12px; transition: .2s; }
    .menu-item:hover { border-color: var(--kopi-light); background: var(--krem); transform: translateY(-2px); }
    .menu-item.habis { opacity: .45; pointer-events: none; }
    #tblItem td { vertical-align: middle; }
</style>
@endpush

@section('content')
<h4 class="page-title mb-3"><i class="bi bi-cart-plus me-1"></i> Transaksi Penjualan Baru</h4>

<form method="POST" action="{{ route('penjualan.store') }}" id="formJual">
    @csrf
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card mb-3">
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label small text-muted mb-0">No Transaksi</label>
                        <input class="form-control fw-semibold" value="{{ $noTransaksi }}" readonly>
                        <div class="form-text">Nomor final dibuat saat disimpan.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted mb-0">Tanggal</label>
                        <input class="form-control" id="jam" value="{{ now()->format('d/m/Y H:i:s') }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted mb-0">Kasir</label>
                        <input class="form-control" value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-0">Nama Pelanggan</label>
                        <input name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" placeholder="Umum">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-0">Catatan</label>
                        <input name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Less sugar, dll">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-ul me-1"></i> Item Penjualan</span>
                    <button type="button" class="btn btn-sm btn-kopi" id="btnTambah"><i class="bi bi-plus-lg"></i> Tambah Baris</button>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0" id="tblItem">
                        <thead><tr><th style="min-width:260px">Kopi</th><th width="130" class="text-end">Harga</th><th width="110">Qty</th><th width="150" class="text-end">Subtotal</th><th width="50"></th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="card-body text-muted small py-2" id="emptyInfo">Klik menu kopi di samping atau tombol "Tambah Baris".</div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="grand-total-box mb-3">
                <div class="small opacity-75">GRAND TOTAL</div>
                <div class="value" id="grandTotal">Rp 0</div>
                <div class="small"><span id="totalItem">0</span> item</div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <label class="form-label">Bayar</label>
                    <div class="input-group mb-2"><span class="input-group-text">Rp</span>
                        <input type="number" name="bayar" id="bayar" min="0" class="form-control form-control-lg" value="{{ old('bayar') }}" required></div>
                    <div class="d-flex flex-wrap gap-1 mb-3" id="quickPay"></div>
                    <div class="d-flex justify-content-between"><span>Kembali</span><span class="fw-bold fs-5" id="kembali">Rp 0</span></div>
                    <button class="btn btn-kopi btn-lg w-100 mt-3" id="btnSimpan"><i class="bi bi-save"></i> Simpan Transaksi</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="bi bi-card-list me-1"></i> Price List Kopi</div>
                <div class="card-body" style="max-height: 420px; overflow:auto">
                    <input type="text" class="form-control form-control-sm mb-2" id="cariMenu" placeholder="Cari menu...">
                    <div class="d-grid gap-2" id="menuList">
                        @foreach ($kopi as $k)
                            <div class="menu-item p-2 d-flex justify-content-between {{ $k->stok < 1 ? 'habis' : '' }}" data-id="{{ $k->id }}" data-nama="{{ strtolower($k->nama) }}">
                                <div>
                                    <div class="fw-semibold small">{{ $k->nama }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $k->jenisKopi->nama }} · stok {{ $k->stok }}</div>
                                </div>
                                <div class="fw-semibold text-kopi small">Rp {{ number_format($k->harga, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Data price list dari database
    const KOPI = @json($kopiJs);
    const tbody = document.querySelector('#tblItem tbody');
    let idx = 0;

    function optionHtml(selected) {
        return '<option value="">-- Pilih Kopi --</option>' + KOPI.map(k =>
            `<option value="${k.id}" ${k.id == selected ? 'selected' : ''} ${k.stok < 1 ? 'disabled' : ''}>${k.kode} - ${k.nama} (stok ${k.stok})</option>`
        ).join('');
    }

    function addRow(kopiId = '', qty = 1) {
        // Jika item sudah ada, tambah qty saja
        if (kopiId) {
            const exist = [...tbody.querySelectorAll('select')].find(s => s.value == kopiId);
            if (exist) {
                const q = exist.closest('tr').querySelector('.qty');
                q.value = parseInt(q.value) + 1; hitung(); return;
            }
        }
        const i = idx++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="items[${i}][kopi_id]" class="form-select form-select-sm pilih" required>${optionHtml(kopiId)}</select></td>
            <td class="text-end harga">Rp 0</td>
            <td><input type="number" name="items[${i}][qty]" class="form-control form-control-sm qty" min="1" value="${qty}" required></td>
            <td class="text-end fw-semibold subtotal">Rp 0</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger hapus"><i class="bi bi-x-lg"></i></button></td>`;
        tbody.appendChild(tr);
        hitung();
    }

    function hitung() {
        let total = 0, item = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const k = KOPI.find(x => x.id == tr.querySelector('.pilih').value);
            const qtyEl = tr.querySelector('.qty');
            let qty = parseInt(qtyEl.value) || 0;
            if (k && qty > k.stok) { qty = k.stok; qtyEl.value = k.stok; toast(`Stok ${k.nama} hanya ${k.stok}`); }
            if (k) qtyEl.max = k.stok;
            const harga = k ? k.harga : 0;
            tr.querySelector('.harga').textContent = rupiah(harga);
            tr.querySelector('.subtotal').textContent = rupiah(harga * qty);
            total += harga * qty; item += k ? qty : 0;
        });
        document.getElementById('grandTotal').textContent = rupiah(total);
        document.getElementById('totalItem').textContent = item;
        document.getElementById('emptyInfo').style.display = tbody.children.length ? 'none' : '';
        const bayar = parseFloat(document.getElementById('bayar').value) || 0;
        const kembali = bayar - total;
        const el = document.getElementById('kembali');
        el.textContent = rupiah(kembali);
        el.className = 'fw-bold fs-5 ' + (kembali < 0 ? 'text-danger' : 'text-success');
        renderQuickPay(total);
        window.__total = total;
    }

    function renderQuickPay(total) {
        const box = document.getElementById('quickPay');
        if (!total) { box.innerHTML = ''; return; }
        const opsi = [...new Set([total, Math.ceil(total / 10000) * 10000, Math.ceil(total / 50000) * 50000, Math.ceil(total / 100000) * 100000])];
        box.innerHTML = opsi.map(v => `<button type="button" class="btn btn-sm btn-outline-kopi" data-v="${v}">${v === total ? 'Uang Pas' : rupiah(v)}</button>`).join('');
    }

    document.getElementById('quickPay').addEventListener('click', e => {
        if (e.target.dataset.v) { document.getElementById('bayar').value = e.target.dataset.v; hitung(); }
    });
    tbody.addEventListener('change', hitung);
    tbody.addEventListener('input', e => { if (e.target.classList.contains('qty')) hitung(); });
    tbody.addEventListener('click', e => { if (e.target.closest('.hapus')) { e.target.closest('tr').remove(); hitung(); } });
    document.getElementById('bayar').addEventListener('input', hitung);
    document.getElementById('btnTambah').addEventListener('click', () => addRow());
    document.querySelectorAll('.menu-item').forEach(m => m.addEventListener('click', () => addRow(m.dataset.id)));
    document.getElementById('cariMenu').addEventListener('input', function () {
        document.querySelectorAll('.menu-item').forEach(m => m.style.display = m.dataset.nama.includes(this.value.toLowerCase()) ? '' : 'none');
    });

    document.getElementById('formJual').addEventListener('submit', async e => {
        e.preventDefault();
        const form = e.target;
        if (!tbody.children.length) return peringatan('Tambahkan minimal 1 item kopi dulu ya.', 'Keranjang masih kosong');
        const bayar = parseFloat(document.getElementById('bayar').value) || 0;
        if (bayar < window.__total) return peringatan('Jumlah bayar kurang dari grand total ' + rupiah(window.__total) + '.', 'Pembayaran kurang');
        const ok = await konfirmasi('Grand total ' + rupiah(window.__total) + ', kembalian ' + rupiah(bayar - window.__total) + '.', {
            title: 'Simpan transaksi?', ok: 'Ya, simpan',
        });
        if (ok) form.submit();
    });

    setInterval(() => document.getElementById('jam').value = new Date().toLocaleString('id-ID').replace(/\./g, ':'), 1000);

    // Kembalikan item lama jika validasi gagal
    @foreach (old('items', []) as $it)
        addRow('{{ $it['kopi_id'] ?? '' }}', {{ (int) ($it['qty'] ?? 1) }});
    @endforeach
    hitung();
</script>
@endpush
