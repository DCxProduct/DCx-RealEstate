@extends('layouts.admin')
@section('title') Manage Villages @endsection
@section('content')
<div class="row justify-content-end mb-30">
	<div class="col-md-4">
		<a class="btn-one" href="{{ route('admin.villages-template') }}"><i class="fa-regular fa-download"></i> Download Villages Tempalte</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Update Villages</h4><hr>
			<form enctype="multipart/form-data" method="post" action="{{ route('admin.post-villages-template') }}">
				@csrf
				<div class="row">
					<div class="col-md-12">
						<div class="dash-input-wrapper mb-30">
							<label>File:</label>
							<input type="file" style="padding:14px;" accept=".xlsx,.xls" class="form-control" name="file" required>
						</div>
					</div>
					<div class="col-md-12">
						<div class="dash-input-wrapper mb-30">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-save text-white"></i> Update Villages</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
