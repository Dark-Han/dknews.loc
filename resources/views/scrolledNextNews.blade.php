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