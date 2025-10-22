@extends('layouts.app')

@section('header')
@include('layouts.components.nav')
@foreach($profiles as $profile)
<p class="text-light">{{ $profile->user->name }}</p>
@endforeach
@endsection

@section('main')


@endsection