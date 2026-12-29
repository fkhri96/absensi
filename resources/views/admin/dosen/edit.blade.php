@extends('layouts.app')

@section('title', 'Ubah data dosen')
@section('page_title', 'Ubah data dosen')

@section('content')
<form action="{{ route('admin.dosen.update', $dosen->id) }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')
    @include('admin.dosen._form')
    @include('partials.form.kaki', ['simpan' => 'Simpan perubahan', 'batal' => route('admin.dosen.index')])
</form>
@endsection
