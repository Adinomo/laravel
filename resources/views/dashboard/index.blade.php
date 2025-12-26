@extends('layouts.app')
@section('content_title', 'Dashboard')
@section('content')
 <dic class="card">
    <div class="card-body">
        welcome to PosAdi, <strong> {{ auth()->user()->name }} </strong>
    </div>
@endsection
        