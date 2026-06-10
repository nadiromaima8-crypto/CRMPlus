@extends('layouts.app')
@section('title', 'Edit Task')
@section('content') @include('tasks._form', ['task' => $task, 'teamMembers' => $teamMembers]) @endsection
