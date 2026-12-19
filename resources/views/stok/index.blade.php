@extends('layouts.app')
@section('title', 'Stok Kopi')

@section('content')
<h4 class="page-title mb-3"><i class="bi bi-box-seam me-1"></i> Stok Kopi</h4>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Tambah Stok Masuk</div>
            <div class="card-body">
                <form method="POST" action="{{ route('stok.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kopi</label>
                        <select name="kopi_id" class="form-select" required>
                            <option value="">-- Pilih Kopi --</option>
                            @foreach ($kopi as $k)
                                <option value="{{ $k->id }}" @selected(old('kopi_id') == $k->id)>{{ $k->kode }} - {{ $k->nama }} (stok: {{ $k->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Qty Masuk</label>
                        <input type="number" name="qty" min="1" class="form-control" value="{{ old('qty') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Restock dari supplier...">
                    </div>
                    <button class="btn btn-kopi w-100"><i class="bi bi-save"></i> Simpan Stok</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-clipboard-data me-1"></i> Posisi Stok Saat Ini</div>
            <div class="table-responsive" style="max-height: 360px">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead class="sticky-top"><tr><th>Kode</th><th>Nama Kopi</th><th>Jenis</th><th class="text-center">Stok</th><th class="text-center">Min</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach ($kopi as $k)
                        <tr>
                            <td>{{ $k->kode }}</td>
                            <td>{{ $k->nama }}</td>
                            <td class="small">{{ $k->jenisKopi->nama }}</td>
                            <td class="text-center fw-bold">{{ $k->stok }} <small class="text-muted fw-normal">{{ $k->satuan }}</small></td>
                            <td class="text-center">{{ $k->stok_minimum }}</td>
                            <td>
                                @if ($k->stok == 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif ($k->stok_menipis)
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                @else
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-1"></i> Riwayat Stok Masuk</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead><tr><th>Tanggal</th><th>Kopi</th><th class="text-center">Qty</th><th>Keterangan</th><th>Diinput</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $r->kopi->nama }}</td>
                            <td class="text-center text-success fw-bold">+{{ $r->qty }}</td>
                            <td class="small">{{ $r->keterangan }}</td>
                            <td class="small">{{ $r->user->name }}</td>
                            <td>@include('partials.delete', ['action' => route('stok.destroy', $r), 'confirm' => 'Hapus riwayat ini? Stok akan dikurangi kembali.'])</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-body py-2">{{ $riwayat->links() }}</div>
        </div>
    </div>
</div>
@endsection
