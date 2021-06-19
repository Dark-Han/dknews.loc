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
			<div class="col-sm-4 wow fadeIn col-lg-3" style="visibility: visible;">
				<div class="main-white-section fixed-block">
					<div class="sidebar-title">
						<h6>Выбор читателей</h6>
					</div>
					<div class="side-bar-scroll">
						@foreach($mostPopularNews as $news)
						<div class="news-lent-item">
							<div class="date">
								<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}"
								                                            alt="">{{$news->seen}}</span>
								</p>
							</div>
							<a href="{{"/$locale/$news->categorySlug/".$news->slug}}"
							target="_blank">{{$news->title}}</a>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection