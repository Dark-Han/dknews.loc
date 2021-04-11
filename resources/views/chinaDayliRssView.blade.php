
<div class="row">
	<div class="col-12" style="height:31px !important;">
		<a href="{{$data['logoLink']}}" target="_blank">
			<img src="{{$data['logo']}}" style="
                    width: 204px;
                    height: 21px;
                    margin-top: 5px;
                    margin-bottom: 5px;
                ">
		</a>
	</div>

	@foreach($data['news'] as $value)
	<div class="col-xl-3 col-md-4 col-sm-6">
		<div class="category-news">
			<a href="{{$value['link']}}" target="_blank">
				<div class="category-img">
					<img src="{{$value['image']}}" class="img-fluid" alt="">
				</div>
				<div class="date">
				</div>
				<p style="margin-top:12px">{{$value['title']}}</p>
			</a>
		</div>
	</div>
	@endforeach
</div>