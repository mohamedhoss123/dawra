@extends('layouts.app')

@section('title', __('ui.transactions.create_title'))

@section('content')
    @include('transactions._form')
@endsection
