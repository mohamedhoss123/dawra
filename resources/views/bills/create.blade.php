@extends('layouts.app')

@section('title', __('ui.bills.create_title'))

@section('content')
    @include('bills._form')
@endsection
