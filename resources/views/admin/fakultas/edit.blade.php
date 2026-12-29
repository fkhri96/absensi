@extends('layouts.app')

@section('title', 'Ubah fakultas')
@section('page_title', 'Ubah fakultas')

@section('content')
<form action="{{ route('admin.fakultas.update', $fakultas->id) }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')
    @include('admin.fakultas._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan perubahan', 'batal' => route('admin.fakultas.index')])
</form>
@endsection
