@extends('layouts.app')

@section('title', __('ui.goals.edit_title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.goals.edit_title') }}</h1>
            <p>{{ __('ui.goals.create_sub') }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('goals.show', $goal) }}" class="btn btn-dawra-outline">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>
                {{ __('ui.common.back') }}
            </a>
        </div>
    </div>

    @include('goals._form')
@endsection
