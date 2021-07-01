@foreach($categories as $row=>$category)
<div class="col-sm-12">
	<div class="main-title wow slideInUp" style="visibility: visible;">
		<h4><a href="{{"/$locale/$category->slug"}}">{{$category->name}}</a></h4>
	</div>
</div>

<div class="col-sm-12">
	<div class="main-white-section wow fadeIn" style="visibility: visible;">
		<div class="row">
		@foreach($category->news->take(3) as $news)
		{{-- $row=3 означает что это первая медиа категория (комментарии) --}}
		    @if($row===3 AND !empty(bannerBySerialNumber(7)))
			<div class="col-sm-3">
			@else
			<div class="col-sm-4">
			@endif
				<div class="category-news">
					<a href="{{"/$locale/$category->slug/$news->slug"}}"
					   style="font:16px 'RCR',sans-serif !important;color: #717171">
						<div class="category-img">
							<img src="{{showCover($news->cover2)}}" style="margin: 0px;" alt="">
						</div>
					</a>
					<div class="date">
						<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">{{$news->seen}}</span></p>
					</div>
					<a href="inner-news.php?id_cat=69 &amp;&amp; id=168959"
					   style="font:16px 'RCR',sans-serif !important;color: #717171">
					   {{$news->title}}
					   </a>
				</div>
			</div>
	    @endforeach
	    @if($row===3 AND !empty(bannerBySerialNumber(7)))
                        <div class="col-xl-3 col-md-4 col-sm-6">
                        	<div class="banner-m bannerBlock" data-id="{{bannerBySerialNumber(7)->id}}">
                        		<a href="{{bannerBySerialNumber(7)->link}}" target="_blank">
                        		    <img src="{{bannerBySerialNumber(7)->cover}}"
                        		    class="img-fluid"
                        		    alt="">
                        		</a>
                        	</div>
                        </div>
        			@endif
			<div class="col-sm-12">
				<div class="show-more-link">
					<a href="{{"/$locale/$category->slug"}}">@lang('list.Показать ещё')</a>
				</div>
			</div>
		</div>
	</div>
</div>
@endforeach