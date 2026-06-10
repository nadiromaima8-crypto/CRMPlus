@extends('layouts.app')
@section('title', 'Add Deal')
@section('content') @include('deals._form', ['clients' => $clients]) @endsection
