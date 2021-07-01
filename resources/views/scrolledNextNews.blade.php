<div class="row" data-date-st="{{$news->date_st}}"
                 				    data-category-id="{{$news->category->id}}">
                    <div class="main-white-section">
                    					<div class="thin-title">
                    						<h4>{{$news->title}}</h4>
                    					</div>
                    					<div class="inner-news">
                    						<div class="date">
                    							<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">{{$news->seen}}</span></p>
                    						</div>
                    					</div>
                    					<div class="inner-text" id='innerNewsText'>
                    						<p>{!!$news->text!!}</p>
                    					</div>
                    				</div>
				</div>
				<script>
                		ga( 'set', 'page', location.pathname );
                        ga( 'send', 'pageview' );
                        //LiveInternet counter
                        new Image().src = "//counter.yadro.ru/hit?r"+
                        escape(document.referrer)+((typeof(screen)=="undefined")?"":
                        ";s"+screen.width+""+screen.height+""+(screen.colorDepth?
                        screen.colorDepth:screen.pixelDepth))+";u"+escape(document.URL)+
                        ";h"+escape(document.title.substring(0,150))+
                        ";"+Math.random();
                        //LiveInternet
                		</script>