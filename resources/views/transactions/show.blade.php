@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 p-4" id="printableArea">
            <div class="text-center mb-3">
                <h4 class="fw-bold">STORE POS MINI</h4>
                <p class="text-muted mb-0">No Transaksi: {{ $transaction->no_transaksi }}</p>
                <small class="text-muted">{{ $transaction->created_at->format('d-m-Y H:i') }}</small>
            </div>
            <hr>
            <table class="table table-borderless table-sm">
                @foreach($transaction->details as $d)
                <tr>
                    <td>{{ $d->product->nama_produk }} x{{ $d->jumlah }}</td>
                    <td class="text-end">Rp {{ number_format($d->subtotal) }}</td>
                </tr>
                @endforeach
            </table>
            <hr>
            <div class="d-flex justify-content-between">
                <span>Total Belanja:</span>
                <span class="fw-bold">Rp {{ number_format($transaction->total_harga) }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Bayar:</span>
                <span>Rp {{ number_format($transaction->bayar) }}</span>
            </div>
            <div class="d-flex justify-content-between fw-bold text-success fs-5">
                <span>Kembalian:</span>
                <span>Rp {{ number_format($transaction->kembalian) }}</span>
            </div>
            <hr>
            <div class="text-center text-muted">
                <small>Terima kasih telah berbelanja!</small>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">← Transaksi Baru</a>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Struk</button>
        </div>
    </div>
</div>
@endsection