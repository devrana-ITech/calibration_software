<div class="container-fluid">
    <form action="welcome.php?page=john_process" method="post">
    <div class="row">		
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Number of Rows</label>
				<input type="number" id="rows" name="rows" class="form-control" required>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Number of Trials</label>
				<input type="number" id="rows" name="trials" class="form-control" required>
			</div>
		</div>
		<div class="col-md-12">
	        <div class="card-footer border-top border-info">
        		<div class="d-flex w-100 justify-content-center align-items-center">
        			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2"  value="Create Table">
        			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_category'">Cancel</button>
        		</div>
	        </div>
	    </div>
	</div>
	
    </form>
