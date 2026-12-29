@extends('layouts.app')

@section('title', 'Tambah mata kuliah')
@section('page_title', 'Tambah mata kuliah')

@section('content')
<form action="{{ route('admin.matakuliah.store') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @include('admin.matakuliah._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan', 'batal' => route('admin.matakuliah.index')])
</form>
@endsection
