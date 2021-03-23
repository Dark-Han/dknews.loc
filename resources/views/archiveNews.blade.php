@extends('layout')

@section('main')
<div class="container">
	<div class="row">
		<div class="col-sm-12">
			<div class="breadcrumbs wow fadeInLeft" style="visibility: visible;">
				<ul>
					<li><a href="/">@lang('list.Главная')</a></li>
					<li>/</li>
					<li>Архив новостей</li>
				</ul>
			</div>
			<div class="main-title">
				<h4>Архив новостей</h4>
			</div>
		</div>
		<div class="col-sm-12">
			<div class="main-white-section wow fadeIn" style="visibility: visible;">
				<div class="row">
					<div class="col-sm-12">
						<div class="row">
							@foreach($archiveNews as $i=>$news)
							<div class="col-sm-3">
								<div class="inner-lang-news">
									<a href='{{"/$locale/$news->categorySlug/$news->slug"}}'>
										<div class="category-img">
											<img src='{{asset("storage/$news->cover1")}}' class="img-fluid" alt="">
										</div>
										<div class="date">
											<p>{{formatDate($news->date_st)}}<span><img src="images/view-icon.png" alt="">{{$news->seen}}</span>
											</p>
										</div>
										<h6>{{$news->title}}</h6>
									</a>
								</div>
							</div>
							@endforeach
						</div>
					</div>
					<div id="inner_news" class="row">

					</div>
					<div class="col-sm-12" onclick="show_more('WHERE category_id=15',window.serial_number)"
					     id="show_more_button">
						<div class="show-more" data-toggle="collapse" data-target="#demo45">
							<p id="sh_hi">@lang('list.Показать ещё')</p>
						</div>
					</div>

				</div>
			</div>
		</div>
		<div class="col-sm-12">
			<div class="top-btn" style="display: none;">
				<a onclick="topFunction()"><img src="images/scroll-top.png" alt=""></a>
			</div>
		</div>
	</div>
</div>
@endsection