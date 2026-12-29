@extends('layouts.app')

@section('title', 'Ubah program studi')
@section('page_title', 'Ubah program studi')

@section('content')
<form action="{{ route('admin.prodi.update', $prodi->id) }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')
    @include('admin.prodi._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan perubahan', 'batal' => route('admin.prodi.index')])
</form>
@endsection
