@extends('layouts.admin')
@section('title') Edit Page @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-pencil"></i>Edit Page</h4><hr>
			<form method="post" action="{{ route('admin.update-page') }}">
				<input type="hidden" name="page" value="{{ $page->id }}">
				@csrf
				<div class="row">
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (EN):</label>
							<input class="form-control" value="{{ $page->title_en }}"  name="title_en" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (KM):</label>
							<input class="form-control" value="{{ $page->title_km }}"  name="title_km" required>
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>Status:</label>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" @if($page->status == 'active')checked @endif data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive">
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>In Header:</label>
								<input name="in_header" value="yes" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> Yes" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> No" @if($page->in_header == 'yes')checked @endif >
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>In Footer:</label>
								<input name="in_footer" value="yes" type="checkbox" data-toggle="switchbutton" data-onlabel="<i class='fa-regular fa-check text-white'></i> Yes" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> No" @if($page->in_footer == 'yes')checked @endif >
						</div>
					</div>
					<div class="col-md-12">
						<div class="dash-input-wrapper mb-30">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-save text-white"></i> Update Page</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
