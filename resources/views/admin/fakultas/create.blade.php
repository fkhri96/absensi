@extends('layouts.app')

@section('title', 'Tambah fakultas')
@section('page_title', 'Tambah fakultas')

@section('content')
<form action="{{ route('admin.fakultas.store') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @include('admin.fakultas._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan', 'batal' => route('admin.fakultas.index')])
</form>
@endsection
