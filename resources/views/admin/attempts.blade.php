@extends('layouts.app')
@section('content')
<h1>Historique des tentatives</h1>
@include('admin.table')
{{ $attempts->links('pagination::simple-bootstrap-5') }}
@endsection
