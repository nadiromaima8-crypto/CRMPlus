@extends('layouts.app')
@section('title', 'Edit Lead')
@section('content') @include('leads._form', ['lead' => $lead]) @endsection
