@extends('layouts.app')

@section('title', 'Ubah jadwal')
@section('page_title', 'Ubah jadwal')

@section('content')
<form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')
    @include('admin.jadwal._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan perubahan', 'batal' => route('admin.jadwal.index')])
</form>
@endsection
