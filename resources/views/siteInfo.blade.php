@extends('layout')

@section('main')
    <div class='main'>
        <div class='container'>
            <div class='row'>
                <div class='col-sm-12'>
                    <div class="breadcrumbs wow fadeInLeft" style="visibility: visible;">
                                        <ul>
                                            <li><a href="/">Главная</a></li>
                                            <li>/</li>
                                            <li>{{$title}}</li>
                                        </ul>
                                    </div>
                </div>
                    <div class='col-sm-8'>
                        <div class='main-white-section about_us'>
                            {!!$text!!}
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection