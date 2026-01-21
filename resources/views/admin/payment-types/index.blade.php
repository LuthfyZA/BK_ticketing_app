@extends('layouts.app')


@section('content')
<div class="container">
    <h1>Manajemen Tipe Pembayaran</h1>

    @if(session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.payment-types.create') }}">
        Tambah Tipe Pembayaran
    </a>

    <table border="1" cellpadding="10" cellspacing="0" style="margin-top: 10px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tipe Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($paymentTypes as $paymentType)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $paymentType->nama }}</td>
                    <td>
                        <a href="{{ route('admin.payment-types.edit', $paymentType->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('admin.payment-types.destroy', $paymentType->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
