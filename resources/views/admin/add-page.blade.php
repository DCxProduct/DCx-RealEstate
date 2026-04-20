@extends('layouts.admin')
@section('title') Add Page @endsection
@section('content')
<div class="row">
	<div class="col-md-12 mb-5">
		<div class="bg-white card-box border-20">
			<h4><i class="fa-regular fa-plus"></i>Add New Page</h4><hr>
			<form method="post" action="{{ route('admin.submit-page') }}">
				@csrf
				<div class="row">
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (EN):</label>
							<input class="form-control" value="{{ old('title_en') }}"  name="title_en" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="dash-input-wrapper mb-30">
							<label>Title (KM):</label>
							<input class="form-control" value="{{ old('title_km') }}"  name="title_km" required>
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>Status:</label>
								<input name="status" value="active" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> Active" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> Inactive">
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>In Header:</label>
								<input name="in_header" value="yes" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> Yes" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> No">
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash-input-wrapper mb-30">
							<label>In Footer:</label>
								<input name="in_footer" value="yes" type="checkbox" data-toggle="switchbutton" checked data-onlabel="<i class='fa-regular fa-check text-white'></i> Yes" data-offlabel="<i class='fa-regular fa-multiply text-danger'></i> No">
						</div>
					</div>
					<div class="col-md-12">
						<div class="dash-input-wrapper mb-30">
							<label>&nbsp;</label>
							<div class="d-grid">
								<button type="submit" class="btn btn-two btn-block"><i class="fa-regular fa-plus text-white"></i> Add New Page</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
