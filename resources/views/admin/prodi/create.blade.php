@extends('layouts.app')

@section('title', 'Tambah program studi')
@section('page_title', 'Tambah program studi')

@section('content')
<form action="{{ route('admin.prodi.store') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @include('admin.prodi._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan', 'batal' => route('admin.prodi.index')])
</form>
@endsection
