@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Edit Tipe Pembayaran</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.payment-types.update', $paymentType->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Tipe Pembayaran</label><br>
            <input type="text" name="nama" value="{{ old('nama', $paymentType->nama) }}">
        </div>

        <br>

        <button type="submit">Update</button>
        <a href="{{ route('admin.payment-types.index') }}">Kembali</a>
    </form>
</div>
@endsection
