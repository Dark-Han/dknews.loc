@foreach($categoryNews as $news)
<div class="col-sm-3" style="margin-top: 20px;">
	<div class="inner-lang-news">
		<a href="{{"/$locale/$news->categorySlug/".$news->slug}}">
		<div class="category-img">
			<img src='{{asset("storage/".$news->cover1)}}' class="img-fluid" alt="">
		</div>
		<div class="date">
			<p>{{formatDate($news->date_st)}}<span><img src="images/view-icon.png"
			                                            alt="">{{$news->seen}}</span></p>
		</div>
		<h6>{{$news->title}}</h6>
		</a>
	</div>
</div>
@endforeach