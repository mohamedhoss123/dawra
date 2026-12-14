@extends('layouts.app')

@section('title', __('ui.bills.edit_title'))

@section('content')
    @include('bills._form')
@endsection
