@extends('layouts.app')

@section('title', 'Edit Client')

@section('content')
@include('clients._form', ['client' => $client])
@endsection
