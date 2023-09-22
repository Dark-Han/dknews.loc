
								@foreach($categoryNews as $news)
                                    @if($news->categoryName==='Казахстанская фондовая биржа')
                                        <div class=mq>
                                            <a target=_blank class="ff" href="https://ffin.kz/?utm_source=delovoi_kazakhstan&utm_medium=widget&utm_campaign=Global_mkting_2022_widget_delovoi_kazakhstan" >
                                                <img class='lazy' data-src="https://dknews.kz/newSite/images/fflogo_new.svg" src='data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7'>
                                            </a>
                                            <!-- TradingView Widget BEGIN -->
                                            <div class="tradingview-widget-container">
                                                <div class="tradingview-widget-container__widget"></div>
                                                <style>
                                                    .mq {padding-bottom:5px;}
                                                    .tradingview-widget-container__widget {margin-top:-5px;}
                                                    .tradingview-widget-container {margin-left:85px;height:34px!important}
                                                    .tradingview-widget-container iframe {height:34px!important;}
                                                </style>
                                            </div>
                                            <!-- TradingView Widget END -->
                                        </div>
                                    @endif
								<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}' class=item>
									<div><img class="" data-src="{{showCover($news->cover1)}}" src="{{showCover($news->cover1)}}"></div>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
								@endforeach
