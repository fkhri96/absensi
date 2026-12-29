@extends('layouts.app')

@section('title', 'Ubah data mahasiswa')
@section('page_title', 'Ubah data mahasiswa')

@section('content')
<form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')
    @include('admin.mahasiswa._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan perubahan', 'batal' => route('admin.mahasiswa.index')])
</form>
@endsection
