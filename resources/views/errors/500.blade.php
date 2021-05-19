@extends('layout')

@section('main')

<div class='d-flex flex-column justify-content-center align-items-center' style='height:60vh'>
    <img src="{{asset('images/500.jpg')}}" height="70%"/>
    <a href='/{{$locale}}' class='btn btn-success'>@lang('list.На главную')</a>
</div>

@endsection