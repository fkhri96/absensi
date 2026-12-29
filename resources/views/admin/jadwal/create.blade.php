@extends('layouts.app')

@section('title', 'Tambah jadwal')
@section('page_title', 'Tambah jadwal')

@section('content')
<form action="{{ route('admin.jadwal.store') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @include('admin.jadwal._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan', 'batal' => route('admin.jadwal.index')])
</form>
@endsection
