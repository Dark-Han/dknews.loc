@extends('layout')

@section('main')
<div class="main">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="breadcrumbs wow fadeInLeft" style="visibility: visible;">
					<ul>
						<li><a href="/">@lang('list.Главная')</a></li>
						<li>/</li>
						<li>@lang("list.$journalTitle")</li>
					</ul>
				</div>
				<div class="main-title">
					<h4>@lang("list.$journalTitle")</h4>
				</div>
			</div>
			<div class="col-sm-12 wow fadeIn" style="visibility: visible;">
				<div class="main-white-section">
					<div class="row">
						@foreach($journals as $journal)
						<div class="col-sm-2">
							<div class="archive-item">
							    @php
							        if($journal->journal_type_id===1){
                                        $type='belt-and-road';
							        }else{
                                        $type='silk-and-road';
							        }
							    @endphp
								<a href="/{{$locale}}/journals/{{$type}}/{{$journal->for_all_time_serial_number}}/{{$journal->for_year_serial_number}}"
								 target='_blank'>
									<img src="/storage/{{$journal->cover}}" class="img-fluid" alt="">
									<p>
										<span style="font-weight: bold;">{{$journal->name}}</span>
										<br>
										{{ substr(formatDate($journal->release_date),0,-7)}}</p>
								</a>
							</div>
						</div>
						@endforeach
					</div>
					<div class="col-sm-12">
						<div class="pagination">
								{{ $journals->links('pagination::bootstrap-4') }}
						</div>
					</div>
				</div>
			</div>

			<div class="col-sm-12">
				<div class="top-btn" style="display: none;">
					<a onclick="topFunction()"><img src="images/scroll-top.png" alt=""></a>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection