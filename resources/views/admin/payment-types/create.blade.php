@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Tipe Pembayaran</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.payment-types.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Tipe Pembayaran</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}">
        </div>

        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.payment-types.index') }}">Kembali</a>
    </form>
</div>
@endsection
