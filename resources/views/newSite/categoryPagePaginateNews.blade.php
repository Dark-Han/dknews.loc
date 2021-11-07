
								@foreach($categoryNews as $news)
								<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}' class=item>
									<div><img class="" data-src="{{showCover($news->cover1)}}" src="{{showCover($news->cover1)}}"></div>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
								@endforeach
