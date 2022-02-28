@extends('newSite.layout')
@section('main')
<div class=bd>
			<div class='wrapper col2grid'>
				<div class=r1>
					<div id="adfox_163583973105498134"></div>
					<script>
						window.yaContextCb.push(()=>{
							Ya.adfoxCode.createAdaptive({
								ownerId: 392397,
								containerId: 'adfox_163583973105498134',
								params: {
									pp: 'btuu',
									ps: 'fftk',
									p2: 'hkau'
								}
							}, ['desktop'], {
								tabletWidth: 1024,
								phoneWidth: 650,
								isAutoReloads: false
							})
						})
					</script>
				</div>
				<div class="newsline">
					<div class=newsitem>
						<div class="postIntro">
							<div class="speedbar">
								<div class="over">
									<span itemscope="" itemtype="https://schema.org/BreadcrumbList">
										<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="1">
											@if($locale==='ru')
											<a href="https://dknews.kz" itemprop="item">
											@else
											<a href="https://dknews.kz/{{$locale}}" itemprop="item">
											@endif
												<span itemprop="name">@lang('list.Новости')</span>
											</a>
										</span> » 
										<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="2">
											<a href="{{asset("$locale/".$innerNews->category->slug)}}" itemprop="item">
												<span itemprop="name">{{$innerNews->category->name}}</span>
											</a>
										</span>
									</span>
								</div>
							</div>
							<h1>{{$innerNews->title}}</h1>
						</div>
						<div class="divider">
							<div class="postBody">
								<div class='newsInfo'>
									<div>
										<time class='icon-time' datetime="{{date_format(date_create($innerNews->date_st),'c')}}">{{formatDate($innerNews->date_st)}}</time>
										<span class="icon-eye">{{$innerNews->seen}}</span>
									</div>
									@if(!is_null($innerNews->author))
									<div class='author icon-user'><a href=''>{{$innerNews->author->name}}</a></div>
									@endif
								</div>
								@if($innerNews->category->id===69)
								<div class="mainpic" style="display: none;">
								@else
								<div class="mainpic">
								@endif
									<picture>
										<source srcset="{{$innerNews->cover2}}" media="(min-width: 651px)"></source>
										<source srcset="{{$innerNews->cover1}}" media="(max-width: 650px)"></source>
										<img src="{{$innerNews->cover_initial}}" alt=''/>
									</picture>
									@if(!is_null($innerNews->cover_signature))
									<span>Фото: {{$innerNews->cover_signature}}</span>
									@endif
								</div>
								<div class=text>
									@if(is_null($innerNews->text_without_cover))
										{!!$innerNews->text!!}
									@else
										{!!$innerNews->text_without_cover!!}
									@endif
								</div>
								@if($locale==='ru')
								<div class="subscribe-dk">
									<a target="_blank" href="https://news.google.com/publications/CAAqBwgKMK66rQswu8XFAw?hl=ru&gl=RU&ceid=RU%3Aru">
										<span>Подписывайтесь на нас в Google News</span><img class=lazy data-src="/newSite/images/Google_News_icon.svg" src="data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7" alt="Google news icon">
									</a>
								</div>
								@endif
								<div class="readBlock">
									<div id="adfox_163613062109763358"></div>
									<script>
										window.yaContextCb.push(()=>{
											Ya.adfoxCode.createScroll({
												ownerId: 392397,
												containerId: 'adfox_163613062109763358',
												params: {
													pp: 'btxy',
													ps: 'fftk',
													p2: 'gqqu'
												},
												insertionCodeParams: {
													additionalClasses: [localStorage.getItem("theme")]
												}
											})
										})
									</script>
								</div>
							</div>
							<div class='aside'>
								<div class='sticky'>
									<div class='share'>
										<span class='icon-shortcut'>@lang('list.Поделиться новостью')</span>
										<div>
											@php
												$shareLink=asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug);
											@endphp
											<a href='http://www.facebook.com/sharer/sharer.php?u={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-fb"></a>
											<a href='whatsapp://send?text={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-wa"></a>
											<a href='http://twitter.com/share?text={{$innerNews->title}}&url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-tw"></a>
											<a href='https://t.me/share/url?url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-tg"></a>
											<a href='http://vk.com/share.php?url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-vk"></a>
											<a target="popup" onclick="window.open('https://api.qrserver.com/v1/create-qr-code/?size=154x154&amp;data={{$shareLink}}','popup','width=600,height=600')" class="icon-we"></a>
										</div>
									</div>
									<div class="r2">
										<div id="adfox_163583996710997574"></div>
										<script>
											window.yaContextCb.push(()=>{
												Ya.adfoxCode.createScroll({
													ownerId: 392397,
													containerId: 'adfox_163583996710997574',
													params: {
														pp: 'btuw',
														ps: 'fftk',
														p2: 'hkav'
													}
												})
											})
										</script>
									</div>
									<div class="rnews">
										<span class=bname>@lang('list.Сейчас читают')</span>
										<ul>
											@foreach($mostPopularNews->take(5) as $news)
											<li>
												<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}'>
													<div><img class="lazy" data-src="{{$news->cover1}}" src="data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7"></div>
													<span>{{$news->title}}</span>
													<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
												</a>
											</li>
											@endforeach
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class=r3>
							<div id="adfox_163584003853345921"></div>
							<script>
							window.yaContextCb.push(()=>{
								Ya.adfoxCode.createScroll({
								ownerId: 392397,
								containerId: 'adfox_163584003853345921',
								params: {
									pp: 'btux',
									ps: 'fftk',
									p2: 'hkax'
								}
								},
								['desktop'], // states
								{
								tabletWidth: 1024,
								phoneWidth: 650,
								isAutoReloads: false
								})
							})
							</script>
						</div>
						<div class=rm3>
							<div id="adfox_163584015916899117"></div>
							<script>
							window.yaContextCb.push(()=>{
								Ya.adfoxCode.createScroll({
								ownerId: 392397,
								containerId: 'adfox_163584015916899117',
								params: {
									pp: 'btuy',
									ps: 'fftk',
									p2: 'hkay'
								}
								},
								['tablet','phone'], // states
								{
								tabletWidth: 1024,
								phoneWidth: 650,
								isAutoReloads: false
								})
							})
							</script>
						</div>
					</div>
				</div>
			</div>
		</div>
@endsection