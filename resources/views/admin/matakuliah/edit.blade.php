@extends('layouts.app')

@section('title', 'Ubah mata kuliah')
@section('page_title', 'Ubah mata kuliah')

@section('content')
<form action="{{ route('admin.matakuliah.update', $matakuliah->id) }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')
    @include('admin.matakuliah._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan perubahan', 'batal' => route('admin.matakuliah.index')])
</form>
@endsection
