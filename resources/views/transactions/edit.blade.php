@extends('layouts.app')

@section('title', __('ui.transactions.edit_title'))

@section('content')
    @include('transactions._form')
@endsection
