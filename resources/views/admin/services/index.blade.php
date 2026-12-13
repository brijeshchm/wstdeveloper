@extends('admin.layouts.app')
@section('title')
  {{$data['title']}}
@endsection 
@section('keyword')
   {{$data['title']}}
@endsection
@section('description')
    {{$data['title']}}
@endsection
@section('content')

    <!-- mani page content body part -->
    <div id="main-content">
	<style>
	 .card-border{
		border: 1px solid;
		padding: 15px;
		margin-bottom: 20px;
	}
	</style>
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <h2>{{$data['header']}}</h2>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="fa fa-dashboard"></i></a></li>                            
                            <li class="breadcrumb-item"><a href="{{url('admin/service')}}">Service</a></li>
                            
                        </ul>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="d-flex flex-row-reverse">
                            <div class="page_action">
                                <button type="button" class="btn btn-primary"><a href="{{url('admin/serviceAdd/add')}}"> <i class="fa fa-plus" aria-hidden="true"></i> Add Service</a></button>
                                 
                            
                            </div>
                            <div class="p-2 d-flex">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            

            <div class="row clearfix">
                
                 @if(Request::segment(3)=='add'  || Request::segment(3)=='edit'  )
                  
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card">
                       
                        <div class="body"> 
                       
                         <form class="service_form" method="post" onsubmit="return serviceController.serviceSave(this)" autocomplete="off" enctype="multipart/form-data" > 
                         
                         
                            <div class="row clearfix">
                               
								<div class="col-sm-6">
									    <label>Category<span class="required">*</span></label>
									<div class="form-group">
								<select class="form-control" name="categories_id">
								 <option value="">Select Category</option>
								<?php if(!empty($categories) ){						 	
									foreach($categories as $category){

									?>
									<option value="<?php echo $category->id; ?>"  @if($category->id == old('categories_id'))
									selected="selected"	@else {{ (isset($edit_data) && $edit_data->categories_id == $category->id)? "selected":"" }}
									@endif><?php echo $category->name; ?></option>
					  
									<?php	   } } ?>
								</select>
									</div>
								</div>

								 
								 <div class="col-sm-6">
									  <label>Service Name</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="name" value="{{ old('name',(isset($edit_data)) ? $edit_data->name:"")}}" placeholder="Enter service Name">
                                    </div>
                                </div>

								 
								<div class="col-sm-6">
                                    <label>Meta title</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="meta_title" value="{{ old('meta_title',(isset($edit_data)) ? $edit_data->meta_title:"")}}" placeholder="Enter meta Title">
                                    </div>
                                </div>
								<div class="col-sm-6">
                                    <label>H1 Heading</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="h1_heading" value="{{ old('h1_heading',(isset($edit_data)) ? $edit_data->h1_heading:"")}}" placeholder="Enter h1_heading">
                                    </div>
                                </div>
									                               
                                  <div class="col-sm-6">
                                    <label>Meta Description</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="meta_description" value="{{ old('meta_description',(isset($edit_data)) ? $edit_data->meta_description:"")}}" placeholder="Enter meta description">
                                    </div>
                                </div>


								<div class="col-sm-12">
                                    <label>Defination</label>
                                    <div class="form-group">
                                        <textarea type="text" class="form-control" name ="defination" placeholder="Enter defination">{{ old('defination',(isset($edit_data)) ? $edit_data->defination:"")}}</textarea>
                                    </div>
                                </div>


						 
								<div class="col-sm-6">
									<select name="rating" class="form-control">
										<option value="">Select Rating</option>
										<option value="4" @if (4== old('rating'))
											selected="selected"	
										@else
										{{ (isset($edit_data) && $edit_data->rating == 4 ) ? "selected":"" }} @endif >4</option>
										<option value="4.5" @if (4.5== old('rating'))
											selected="selected"	
										@else
										{{ (isset($edit_data) && $edit_data->rating == 4.5 ) ? "selected":"" }} @endif >4.5</option>
										<option value="4.75" @if (4.75== old('rating'))
											selected="selected"	
										@else
										{{ (isset($edit_data) && $edit_data->rating == 4.75 ) ? "selected":"" }} @endif >4.75</option>
										<option value="4.8" @if (4.8== old('rating'))
											selected="selected"	
										@else
										{{ (isset($edit_data) && $edit_data->rating == 4.8 ) ? "selected":"" }} @endif >4.8</option>
										<option value="4.9" @if (4.9== old('rating'))
											selected="selected"	
										@else
										{{ (isset($edit_data) && $edit_data->rating == 4.9 ) ? "selected":"" }} @endif >4.9</option>
										<option value="5" @if (5== old('rating'))
											selected="selected"	
										@else
										{{ (isset($edit_data) && $edit_data->rating == 5 ) ? "selected":"" }} @endif >5</option>						  
									</select>
								</div>
								<div class="col-sm-6">
									<input class="form-control" type="text" name="total_rating" value="{{ old('total_rating',(isset($edit_data)) ? $edit_data->total_rating:"")}}" placeholder="Enter Total Rating"> </div>
							</div>	
                                
                               								
                       
							
						  	
							
							 

							
                            <div class="row clearfix">                                
                                
                                <div class="col-sm-12">
                                    <button type="submit" name="submit" value="submit"  class="btn btn-primary">Submit</button>
                                     
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                
                
                <div class="col-lg-12">
                    <div class="card">
                        <div class="header">
                            <h2>{{$data['title']}}</h2>                       
                        </div>
                        <div class="body">
                            <!--<button id="addToTable" class="btn btn-primary m-b-15" type="button">
                                <i class="icon wb-plus" aria-hidden="true"></i> Add row
                            </button>-->
							<div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped" cellspacing="0" id="datatable-all-service">
                                <thead>
                                    <tr>
                                        <th>Service Name</th>
                                        <th>Category</th> 	                                        
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                
                                
                            </table>
							</div>
                        </div>
                    </div>
                </div>
                
                @endif
            </div>

        </div>
    </div>
    
</div>
 


 
 <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script type="text/javascript">
$('.summernote').summernote({
height: 500
});
</script>
 @endsection