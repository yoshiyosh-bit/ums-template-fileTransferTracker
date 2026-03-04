<!-- Create File Transfer Ticket -->
@section('content')
<div class="modal-body">
	<form action="/createRequest" method="POST">
                @csrf
			<div>
				<h5 class="modal-title fw-bold" id="createFileTransferModalLabel">
					<i class="bi bi-plus-circle"></i> Create File Transfer Request
				</h5>
			</div>

			<div class="row mb-3">                     
				<div class="col-md-12">
					<label for="file_Origin" class="form-label"><b> File Origin </b> (Abbreviated Department)</label>
					<input type="text" class="form-control" id="file_Origin" name="file_Origin" required>
				</div>
			</div>

			<div class="row mb-3">                     
				<div class="col-md-12">
					<label for="file_Destination" class="form-label"><b> File Destination </b> (Abbreviated Department)</label>
					<input type="text" class="form-control" id="file_Destination" name="file_Destination" required>
				</div>
			</div>

			<div class="row mb-3">
				<div class="col-md-12">
					<label for="file_Description" class="form-label"> <b> File Description </b></label>
					<input type="text" class="form-control" id="file_Description" name="file_Description" required>
				</div>
			</div>

			{{-- <div class="row mb-3">
				<div class="col-md-12">
					<label for="created_At" class="form-label"> <b> Created At </b> (YYYY-MM-DD Hour:Minutes:Seconds)</label>
					<input type="text" class="form-control" id="created_At" name="requested_At" required>
				</div>
			</div> --}}

			<div class="col-md-3">
				<label for="file_Count" class="form-label"> <b> File Count </b></label>
				<input type="number" class="form-control" id="file_Count" name="file_Count" min="0" value="1" required>
			</div>
			<div class="modal-footer">
				<div class="mx-auto">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-custom">Create File Transfer Request</button>
				</div>
			</div>
			<div class="container mt-4">
				<div class="modal-header">
					<div class="mx-auto">
						<h3>File Upload (No backend yet)</h3>
					</div>
				</div>
			</div>
				<form>
					<div class="mb-3">
						<label class="form-label">Choose a file</label>
						<input type="file" class="form-control">
					</div>
					<div class="modal-footer">
						<div class="mx-auto">
							<button type="button" class="btn btn-custom"> Upload </button>
						</div>
					</div>
				</form>
			</div>
	</form>
</div>
