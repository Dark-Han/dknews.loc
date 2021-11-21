@extends('newSite.layout')

@section('main')

<div class='errorBlock'>
    <img src="{{asset('images/500.png')}}"/>
    <a href='/{{$locale}}'>@lang('list.На главную')</a>
</div>

<style>
    .errorBlock{
        height:60vh;
        display:flex;
        flex-direction:column;
        align-items: center;
        padding-top: 2%;
    }

    .errorBlock img{
        width: 40%;
    }

    .errorBlock a{
        border: 1px solid;
        width: fit-content;
        padding: 10px;
        border-radius: 6px;
        background-color: #243754;
        color: white;
    }
</style>

@endsection