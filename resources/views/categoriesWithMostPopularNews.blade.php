@foreach($categories as $category)
					<div class="col-sm-6">

						<div class="inner-category-item">
							<div class="title-block" style="width:fit-content">
								<p><a style="color: white" href="/{{$locale}}/{{$category->slug}}">{{$category->name}}</a></p>
							</div>
							<div class="inner-category">
								<a href="/{{$locale}}/{{$category->slug}}/{{$category->news[0]->slug}}">
									<div class="inner-cat-img">
										<img src="{{asset('storage/'.$category->news[0]->cover1)}}" alt=""
										     style="width: 170px;height: 114px;">
									</div>
									<div class="inner-category-text">
										<div class="date">
											<p>{{formatDate($category->news[0]->date_st)}}
											<span>
											<img src="images/view-icon.png"
											                                   alt="">
											                                   {{$category->news[0]->seen}}
											                                   </span>
											                                   </p>
										</div>
										<p>{{$category->news[0]->title}}</p>
									</div>
								</a>
							</div>
						</div>

					</div>
					@endforeach