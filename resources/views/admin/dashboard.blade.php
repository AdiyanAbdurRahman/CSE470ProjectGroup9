@extends('layout')
@section('content')
<h2>Admin Dashboard</h2>
<p>Logged in as {{ auth()->user()->name }}.</p>
@endsection