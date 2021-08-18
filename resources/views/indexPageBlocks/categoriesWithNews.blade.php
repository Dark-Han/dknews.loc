@php
$row=-1;;
@endphp

@foreach($categories as $i=>$category)

@php
$row++;
@endphp

<div class="col-sm-12">
	<div class="link-title">
		<span>■</span>
		<a href="{{"/$locale/$category->slug"}}">
		{{$category->name}}
		</a>
	</div>
</div>
@foreach($category->news->take(4) as $col=>$news)
@if(!empty(categoryBlockIndexPageBanner($row,$col)))
<div class="col-xl-3 col-md-4 col-sm-6">
	<div class="banner-m bannerBlock" data-id="{{categoryBlockIndexPageBanner($row,$col)->id}}">
		<a href="{{categoryBlockIndexPageBanner($row,$col)->link}}" target="_blank">
		    <img src="{{categoryBlockIndexPageBanner($row,$col)->cover}}"
		    class="img-fluid"
		    alt="">
		</a>
	</div>
</div>
@elseif($row===1 AND $col===3 AND in_array($locale,['ru','kz']))
<div class="col-xl-3 col-md-4 col-sm-6">
	<div class="banner-m">
		<a href="https://eamedia.org" target="_blank">
		    @if($locale==='ru')
		    <img src="{{asset('images/EAMF_ru.jpg')}}"
		    class="img-fluid"
		    alt="">
		    @else
		    <img src="{{asset('images/EAMF_kz.jpg')}}"
            		    class="img-fluid"
            		    alt="">
		    @endif
		</a>
	</div>
</div>
@else
<div class="col-xl-3 col-md-4 col-sm-6" data-row="{{$row}}" data-col="{{$col}}">
	<div class="category-news">
		<a href="{{"/$locale/$category->slug/$news->slug"}}">
		<div class="category-img">
			<img src="{{showCover($news->cover2)}}" class="img-fluid" alt="">
		</div>
		<div class="date">
			<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">{{$news->seen}}</span>
			</p>
		</div>
		<p>{{$news->title}}</p>
		</a>
	</div>
</div>
@endif
@endforeach
@endforeach