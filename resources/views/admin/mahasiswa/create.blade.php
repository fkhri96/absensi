@extends('layouts.app')

@section('title', 'Tambah mahasiswa')
@section('page_title', 'Tambah mahasiswa')

@section('content')
<form action="{{ route('admin.mahasiswa.store') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @include('admin.mahasiswa._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan', 'batal' => route('admin.mahasiswa.index')])
</form>
@endsection
