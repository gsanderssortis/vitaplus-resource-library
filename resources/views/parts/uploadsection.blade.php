<div class="row row-spacing">
	<div class="col col-sm-6">
		<div class="form-group">
		    <label for="document[][category]" class="col col-sm-5 control-label">Category <span class="required">*</span></label>
		    <div class="col col-sm-7">
		        <select class="form-control" name="document[][category]" required>
		            <option value="" selected="selected">Please Select...</option>
		            @foreach($categories[0] as $category)
		            	<option value="{{ $category->id }}" @if(isset($document) && $document->category_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
		            @endforeach
		        </select>
			</div>
		</div>
		<div class="form-group">
		    <label for="document[][subcategory]" class="col col-sm-5 control-label">Subcategory <span class="required">*</span></label>
		    <div class="col col-sm-7">
		        <select class="form-control" name="document[][subcategory]" required>
		        	<option value="">Please Select...</option>
		            @foreach($categories[1] as $category)
		            	<option value="{{ $category->id }}" @if(isset($document) && $document->subcategory_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
		            @endforeach
		        </select>
			</div>
		</div>
		<div class="form-group">
		    <label for="document[][tertiary]" class="col col-sm-5 control-label">Tertiary Category</label>
		    <div class="col col-sm-7">
		        <select class="form-control" name="document[][tertiary]">
		        	<option value="">Please Select...</option>
		            @foreach($categories[2] as $category)
		            	<option value="{{ $category->id }}" @if(isset($document) && $document->tertiarycategory_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
		            @endforeach
		        </select>
			</div>
		</div>
		<div class="form-group">
		    <label for="document[][title]" class="col col-sm-5 control-label">File Title <span class="required">*</span></label>
		
		    <div class="col col-sm-7">
		        <input type="text" class="form-control" name="document[][title]" value="{{ old('document[][title]',((isset($document))?$document->title:'')) }}" required>
		    </div>
		</div>
		<div class="form-group">
		    <label for="document[][file]" class="col col-sm-5 control-label">{{ (isset($document))?'New ':'' }}File <span class="required">*</span></label>
		    <div class="col col-sm-7">
		        <input type="file" class="form-control" name="document[][file]" value="" {{(!isset($fileNotRequired))?'required':''}}>
				@if(isset($document))
					<div class="red-note">Current File: <strong>{{ $document->original_filename }}</strong></div>
				@endif
		    </div>
		</div>
	</div>
	<div class="col col-sm-6">
		@if(isset($document))
			<div class="form-group">
			    <label for="document[][upload_date]" class="col col-sm-5 control-label">Expiration Date <span class="required">*</span></label>
			
			    <div class="col col-sm-7">
			        <input type="text" class="form-control datepicker" name="document[][upload_date]" value="{{ old('document[][upload_date]',((isset($document))?date("m/d/Y",strtotime("+1 year",$document->upload_date)):'')) }}" required>
			    </div>
			</div>
		@endif
		<div class="form-group">
		    <label for="document[][author_date]" class="col col-sm-5 control-label">Date Authored <span class="required">*</span></label>
		
		    <div class="col col-sm-7">
		        <input type="text" class="form-control datepicker" name="document[][author_date]" value="{{ old('document[][author_date]',((isset($document))?date("m/d/Y",$document->author_date):'')) }}" required>
		    </div>
		</div>
		<div class="form-group">
		    <label for="document[][author_email]" class="col col-sm-5 control-label">Author's E-mail <span class="required">*</span></label>
		
		    <div class="col col-sm-7">
		        <input type="email" class="form-control" name="document[][author_email]" value="{{ old('document[][author_email]',((isset($document))?$document->author_email:'')) }}" required>
		    </div>
		</div>
		<div class="form-group">
		    <label for="document[][author_email_confirmation]" class="col col-sm-5 control-label">Confirm E-mail <span class="required">*</span></label>
		
		    <div class="col col-sm-7">
		        <input type="email" class="form-control" name="document[][author_email_confirmation]" value="{{ old('document[][author_email]',((isset($document))?$document->author_email:'')) }}" required>
		    </div>
		</div>
		<div class="form-group">
		    <label for="document[][permission]" class="col col-sm-5 control-label">Viewable By <span class="required">*</span></label>
		
		    <div class="col col-sm-7">
		        <select class="form-control" name="document[][permission]" required>
		        	<option value="All" @if(isset($document) && $document->document_permissions->user_type=='All') selected="selected" @endif>All</option>
		        	<option value="Employ" @if(isset($document) && $document->document_permissions->user_type=='Employ') selected="selected" @endif>Employees Only</option>
		        </select>
		    </div>
		</div>
{{--		<p>&nbsp;</p>
		<div class="form-group">
			<div class="col col-sm-6 col-sm-offset-3">
			    <label for="document[][keywords]"><strong>Keywords:</strong></label>
		
		        <input type="text" class="form-control" name="document[][keywords]" value="">
		        <div class="red-note">Comma separate multiple values</div>
		    </div>
		</div> --}}
	</div>
</div>