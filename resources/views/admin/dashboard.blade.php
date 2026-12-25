@extends('layouts.app')
@section('content')
<h1>Tableau de bord</h1>
<div class="row g-3 mb-4">
    @foreach($stats as $label => $value)
        <div class="col-6 col-lg-3"><div class="panel h-100"><div class="number">{{ $value }}</div>{{ $label }}</div></div>
    @endforeach
</div>
<h2 class="h5">Dernières tentatives</h2>
@include('admin.table')
@endsection
