@extends('layouts.app')

@section('title', 'Tambah dosen')
@section('page_title', 'Tambah dosen')

@section('content')
<form action="{{ route('admin.dosen.store') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @include('admin.dosen._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan', 'batal' => route('admin.dosen.index')])
</form>
@endsection
