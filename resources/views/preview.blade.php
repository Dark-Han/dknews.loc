@extends('layout')

@section('main')
<div class="main">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="breadcrumbs wow fadeInLeft">
					<ul>
						<li><a href="/{{$locale}}">Главная</a></li>
						<li>/</li>
						<li><a href="#">Предпросмотр новости</a></li>
						<li>/</li>
						<li>{{$news->title}}</li>
					</ul>
				</div>
			</div>
			<div class="col-lg-9  col-sm-8 wow fadeIn" id='newsBlocks'>
				<div class="row"
				>
					<div class="main-white-section">
						<div class="thin-title">
							<h4>{{$news->title}}</h4>
						</div>
						<div class="inner-news">
							<div class="date">
								<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">0</span>
                                								</p>
							</div>
						</div>
						<div class="inner-text" id='innerNewsText'>
							<p>{!!$news->text!!}</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		</div>
		@endsection