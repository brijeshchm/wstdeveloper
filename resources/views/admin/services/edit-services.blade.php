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
                                <button type="button" class="btn btn-primary"><a href="{{url('admin/serviceAdd/add')}}"> <i class="fa fa-plus" aria-hidden="true"></i> Add  Service</a></button>
                                 
                              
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
                        <div class="header">
                            <h2>{{$data['title']}}</h2>
                        </div>
                        <div class="body"> 
                    <span id="autosave-status" class="text-muted" role="status" aria-live="polite">Ready to save</span>
                         <div id="autosave-toast" role="status" hidden
                                     class="alert alert-success"
                                     style="position:fixed;top:1rem;right:1rem;z-index:9999;max-width:calc(100vw - 2rem);">
                                    Category saved successfully.
                                </div>
                   
                          <div class="successCourseOverview"></div><div class="errorCourseOverview"></div>
                  
                         
                         <form id="form" method="post" data-service-autosave autocomplete="off" action="{{ route('serviceEditSave',$edit_data->id)}}"  enctype="multipart/form-data">
                         
                        @csrf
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
                                        <input type="text" class="form-control" name ="name" value="{{ old('name',(isset($edit_data)) ? $edit_data->name:"")}}" placeholder="Enter product Name">
                                    </div>
                                </div>

								<div class="col-sm-6">
                                    <label>Service slug</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="service_slug" value="{{ old('service_slug',(isset($edit_data)) ? $edit_data->service_slug:"")}}" placeholder="Enter Service slug">
                                    </div>
                                </div>
								<div class="col-sm-6">
                                    <label>Meta title</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="meta_title" value="{{ old('meta_title',(isset($edit_data)) ? $edit_data->meta_title:"")}}" placeholder="Enter meta itle">
                                    </div>
                                </div>
									                               
                                  <div class="col-sm-6">
                                    <label>Meta Description</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="meta_description" value="{{ old('meta_description',(isset($edit_data)) ? $edit_data->meta_description:"")}}" placeholder="Enter meta description">
                                    </div>
                                </div>
<div class="col-sm-6">
									<label>H1 Heading dd</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="h1_heading" value="{{ old('h1_heading',(isset($edit_data)) ? $edit_data->h1_heading:"")}}" placeholder="Enter h1 heading">
                                    </div>
                                </div>

								<div class="col-sm-12">
                                    <label>Defination</label>
                                    <div class="form-group">
                                        <textarea type="text" class="form-control" name ="defination" placeholder="Enter defination">{{ old('defination',(isset($edit_data)) ? $edit_data->defination:"")}}</textarea>
                                    </div>
                                </div>


								
							  <div class="col-sm-6">
								<div class="form-group mt-3">
									<label>Banner Image</label>
                                    @if(isset($edit_data) && $edit_data->image !='')									 
									<?php $vicons= unserialize($edit_data->image);  ?>
									<div >
									<img src="<?php echo asset('/'.$vicons['image']['src']); ?>" style="max-width:100px;" height="100" width="100">	
									<a href="/admin/service/del_icon/{{$edit_data->id}}" class="btn btn-inverse btn-circle m-b-5 deleteIcon"><i class="fa fa-trash" aria-hidden="true"></i></a>
									<input type="hidden" class="" name="image" value="{{ $edit_data->image }}" >
									</div>
									@else											 
									<input type="file" dir="auto" name="image" accept=".jpeg,.jpg,.png,.svg,.webp">
									@endif
							
							
									 
								</div>
								</div>
                                
                               								
                                
                            </div>
							
						 
						 
							<div class="row clearfix">
							 <div class="col-md-12">
							<div class="card-border">
							 
							<div class="header">
							
							<h2>Section One sss</h2>
							</div>
							<div class="row clearfix">
							<div class="col-sm-6">
                                    <label>Heading One</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="heading_one" value="{{ old('heading_one',(isset($edit_data)) ? $edit_data->heading_one:"")}}" placeholder="Enter Heading One">
                                    </div>
                                </div>
                                <div class="col-sm-6">
								<label>Photo one</label>
								<div class="form-group">
									
                                    @if(isset($edit_data) && $edit_data->image_one !='')									 
									<?php $vicons= unserialize($edit_data->image_one);  ?>
									<div >
									<img src="<?php echo asset('/'.$vicons['image_one']['src']); ?>" style="max-width:100px;" height="100" width="100">	
									<a href="/admin/product/del_icon/{{$edit_data->id}}" class="btn btn-inverse btn-circle m-b-5 deleteIcon"><i class="fa fa-trash" aria-hidden="true"></i></a>
									<input type="hidden" class="" name="image_one" value="{{ $edit_data->image }}" >
									</div>
									@else											 
									<input type="file" dir="auto" name="image_one" accept=".jpeg,.jpg,.png,.svg,.webp">
									@endif
							
							
								 
								</div>
								</div>
								
							</div>
							
							<div class="row clearfix">
                                <div class="col-sm-12">
                                    <label>Description One</label>
								    <div class="form-group ">
									    <textarea rows="4"  class="form-control no-resize summernote" name="description_one">{{ old('description_one',(isset($edit_data)) ? $edit_data->description_one:"")}}</textarea>
								    </div>
							    </div>
							</div>
							</div>
							</div>
							</div>
							
							<div class="row clearfix">
							 <div class="col-md-12">
							<div class="card-border">
							 
							<div class="header">
							
							<h2>Section Two</h2>
							</div>
							<div class="row clearfix">
                                <div class="col-sm-6">
									<label>Photo Two</label>
								<div class="form-group">
								
                                    @if(isset($edit_data) && $edit_data->image_two !='')									 
									<?php $vicons= unserialize($edit_data->image_two);  ?>
									<div >
									<img src="<?php echo asset('/'.$vicons['image_two']['src']); ?>" style="max-width:100px;" height="100" width="100">	
									<a href="/admin/product/del_icon/{{$edit_data->id}}" class="btn btn-inverse btn-circle m-b-5 deleteIcon"><i class="fa fa-trash" aria-hidden="true"></i></a>
									<input type="hidden" class="" name="image_two" value="{{ $edit_data->image }}" >
									</div>
									@else											 
									<input type="file" dir="auto" name="image_two" accept=".jpeg,.jpg,.png,.svg,.webp">
									@endif
							
							
									 
								</div>
								</div>
								<div class="col-sm-6">
                                    <label>Heading Two</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="heading_two" value="{{ old('heading_two',(isset($edit_data)) ? $edit_data->heading_two:"")}}" placeholder="Enter Heading Two">
                                    </div>
                                </div>
							</div>
							<div class="row clearfix">
                                <div class="col-sm-12">
                                    <label>Description Two</label>
								    <div class="form-group ">
									    <textarea rows="4"  class="form-control no-resize summernote" name="description_two">{{ old('description_two',(isset($edit_data)) ? $edit_data->description_two:"")}}</textarea>
								    </div>
							    </div>
							</div>
							</div>
							</div>
							</div>
							
							<div class="row clearfix">
							 <div class="col-md-12">
							<div class="card-border">
							 
							<div class="header">
							
							<h2>Section Three</h2>
							</div>
							<div class="row clearfix">
							<div class="col-sm-6">
                                    <label>Heading Three</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="heading_three" value="{{ old('heading_three',(isset($edit_data)) ? $edit_data->heading_three:"")}}" placeholder="Enter Heading Three">
                                    </div>
                                </div>
                                <div class="col-sm-6">
								<label>Photo Three</label>
								<div class="form-group">
									
                                    @if(isset($edit_data) && $edit_data->image_three !='')									 
									<?php $vicons= unserialize($edit_data->image_three);  ?>
									<div >
									<img src="<?php echo asset('/'.$vicons['image_three']['src']); ?>" style="max-width:100px;" height="100" width="100">	
									<a href="/admin/product/del_icon/{{$edit_data->id}}" class="btn btn-inverse btn-circle m-b-5 deleteIcon"><i class="fa fa-trash" aria-hidden="true"></i></a>
									<input type="hidden" class="" name="image_three" value="{{ $edit_data->image }}" >
									</div>
									@else											 
									<input type="file" dir="auto" name="image_three" accept=".jpeg,.jpg,.png,.svg,.webp">
									@endif
							
							
									 
								</div>
								</div>
								
							</div>
							<div class="row clearfix">
                                <div class="col-sm-12">
                                    <label>Description Three</label>
								    <div class="form-group ">
									    <textarea rows="4"  class="form-control no-resize summernote" name="description_three">{{ old('description_three',(isset($edit_data)) ? $edit_data->description_three:"")}}</textarea>
								    </div>
							    </div>
							</div>
							</div>
							</div>
							</div>
							
							<div class="row clearfix">
							 <div class="col-md-12">
							<div class="card-border">
							 
							<div class="header">
							
							<h2>Section Four</h2>
							</div>
							
							<div class="row clearfix">
							<div class="col-sm-6">
                                    <label>Heading Four</label>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name ="heading_four" value="{{ old('heading_four',(isset($edit_data)) ? $edit_data->heading_four:"")}}" placeholder="Enter Heading four">
                                    </div>
                                </div>
                                <div class="col-sm-6">
								<label>Photo Four</label>
								<div class="form-group">
									
                                    @if(isset($edit_data) && $edit_data->image_four !='')									 
									<?php $vicons= unserialize($edit_data->image_four);  ?>
									<div >
									<img src="<?php echo asset('/'.$vicons['image_four']['src']); ?>" style="max-width:100px;" height="100" width="100">	
									<a href="/admin/product/del_icon/{{$edit_data->id}}" class="btn btn-inverse btn-circle m-b-5 deleteIcon"><i class="fa fa-trash" aria-hidden="true"></i></a>
									<input type="hidden" class="" name="image_four" value="{{ $edit_data->image }}" >
									</div>
									@else											 
									<input type="file" dir="auto" name="image_four" accept=".jpeg,.jpg,.png,.svg,.webp">
									@endif
							
							
									 
								</div>
								</div>
								</div>
								
							 
							<div class="row clearfix">
                                <div class="col-sm-12">
                                    <label>Description Four</label>
								    <div class="form-group ">
									    <textarea rows="4"  class="form-control no-resize summernote" name="description_four">{{ old('description_four',(isset($edit_data)) ? $edit_data->description_four:"")}}</textarea>
								    </div>
							    </div>
							</div>
							
							
							</div>
							</div>
							</div>
							
							
							
							
							<div class="row clearfix">
								<div class="col-sm-6">
								 @php
    $ratings = [1,2,3,4, 4.5,4.6, 4.75, 4.8, 4.9, 5];
@endphp

<select name="rating" class="form-control">
    <option value="">Select Rating</option>

    @foreach($ratings as $rating)
        <option value="{{ $rating }}"
            {{ old('rating', isset($edit_data) ? $edit_data->rating : '') == $rating ? 'selected' : '' }}>
            {{ $rating }}
        </option>
    @endforeach
</select>
								</div>
								<div class="col-sm-6">
									<input class="form-control" type="number" name="total_rating" value="{{ old('total_rating',(isset($edit_data)) ? $edit_data->total_rating:"")}}" placeholder="Enter Total Rating"> </div>
							</div>	
							
                            


							<div class="row clearfix">
							 <div class="col-md-12">
							<div class="card-border">
							 
							<div class="header">
							
							<h2>FAQ</h2>
							</div>
							 

							
							
							 



@for($i = 1; $i <= 10; $i++)
    <div class="row clearfix">
        <div class="col-sm-6">
            <label>Question {{ $i }}</label>
            <div class="form-group">
                <input
                    type="text"
                    class="form-control"
                    name="faqq{{ $i }}"
                    value="{{ old('faqq'.$i, $edit_data->{'faqq'.$i} ?? '') }}"
                    placeholder="Enter Question {{ $i }}"
                >
            </div>
        </div>

        <div class="col-sm-6">
            <label>Answer {{ $i }}</label>
            <div class="form-group">
                <textarea
                    rows="4"
                    class="form-control no-resize"
                    name="faqa{{ $i }}"
                    placeholder="Enter Answer {{ $i }}"
                >{{ old('faqa'.$i, $edit_data->{'faqa'.$i} ?? '') }}</textarea>
            </div>
        </div>
    </div>
@endfor



							</div>
							</div>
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
                            <table class="table table-bordered table-hover table-striped" cellspacing="0" id="datatable-all-product">
                                <thead>
                                    <tr>
                                        <th>product Name</th>
                                        <th>product Title</th>
                                        <th>product Fees</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                       <th>product Name</th>
                                       <th>product Title</th>
                                       <th>product Fees</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                                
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
 
 
 
{{-- Load these once. If your layout already loads full jQuery and Bootstrap 4, reuse them. --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css">

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>
jQuery(function ($) {
    $('textarea.summernote[name]').each(function () {
        const textarea = this;
        const form = textarea.form;
        const $editor = $(textarea);

        if (!form) return;

        function syncEditor() {
            textarea.value = $editor.summernote('isEmpty')
                ? ''
                : $editor.summernote('code');

            return textarea.value;
        }

        function notifyAutosave() {
            syncEditor();
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
        }

        if (!$editor.data('summernote')) {
            $editor.summernote({ height: 500 });
        }

        $editor.on('summernote.change.categorySave', notifyAutosave);
        $editor.on('summernote.change.codeview.categorySave', notifyAutosave);

        // Sync before submit handlers that read or serialize the form.
        form.addEventListener('submit', syncEditor, true);

        // Include the latest editor HTML when autosave calls new FormData(form).
        form.addEventListener('formdata', function (event) {
            if (!textarea.disabled) {
                event.formData.set(textarea.name, syncEditor());
            }
        });
    });
});
</script>


<style>
    #category-save-popup {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        max-width: calc(100vw - 40px);
        padding: 13px 20px;
        border-radius: 8px;
        background: #166534;
        color: #fff;
        font-weight: 600;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .18);
        opacity: 0;
        transform: translateY(-8px);
        transition: opacity .2s ease, transform .2s ease;
        pointer-events: none;
    }

    #category-save-popup.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        #category-save-popup { transition: none; }
    }
</style>



<div id="category-save-popup" role="status" aria-live="polite" aria-atomic="true"></div>

<script>
(() => {
    function initializeAutosave() {
        const form = document.querySelector('form[data-service-autosave]');
        const status = document.getElementById('autosave-status');
        const popup = document.getElementById('category-save-popup');

        if (!form || !status || !popup) return;
        document.body.appendChild(popup);

        const imageInput = form.querySelector('input[type="file"][name="image"]');
        const $ = window.jQuery;
        const about = form.elements.namedItem('about');
        const editor = $?.fn?.summernote && about ? $(about) : null;

        let saveTimer;
        let popupTimer;
        let revision = 0;
        let savedRevision = 0;
        let saving = false;

        function setStatus(message, color) {
            status.textContent = message;
            status.className = 'text-' + color;
        }

        function scheduleSave() {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(save, 1000);
        }

        function changed() {
            revision++;
            if (!saving) setStatus('Unsaved changes…', 'warning');
            scheduleSave();
        }

        function showPopup(message) {
            clearTimeout(popupTimer);
            popup.textContent = message;
            popup.classList.add('is-visible');
            popupTimer = setTimeout(() => {
                popup.classList.remove('is-visible');
                popup.textContent = '';
            }, 3000);
        }

        async function save() {
            if (saving || revision === savedRevision) return;

            if (!form.checkValidity()) {
                setStatus('Complete the required fields before saving.', 'warning');
                return;
            }

            const sentRevision = revision;
            const sentImage = imageInput?.files[0];
            saving = true;
            setStatus('Saving…', 'warning');

            try {
                const payload = new FormData(form);

                if (imageInput && !sentImage) payload.delete('image');

                if (editor) {
                    payload.set('about', editor.summernote('isEmpty') ? '' : editor.summernote('code'));
                }

                const response = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: payload,
                });

                if (response.status === 401 || response.status === 419) {
                    throw new Error('Session expired. Copy your unsaved changes before reloading.');
                }

                if (response.redirected) {
                    throw new Error('The save route redirected. Sign in again or return JSON from categoryEditSave.');
                }

                const result = await response.json().catch(() => null);
                const confirmed = [true, 1, '1', 'success'].includes(result?.success)
                    || [true, 1, '1', 'success'].includes(result?.status);
                const rejected = [false, 0, '0', 'error'].includes(result?.success)
                    || [false, 0, '0', 'error'].includes(result?.status);
                const validationError = Object.values(result?.errors ?? {}).flat()[0];

                if (!response.ok || !confirmed || rejected || validationError) {
                    throw new Error(validationError || result?.message || result?.msg
                        || 'Save failed. The categoryEditSave route must confirm success in JSON.');
                }

                savedRevision = sentRevision;

                if (sentImage && imageInput.files[0] === sentImage) {
                    imageInput.value = '';
                }

                if (savedRevision === revision) {
                    setStatus('All changes saved', 'success');
                    showPopup(result.message || result.msg || 'Category saved successfully.');
                } else {
                    setStatus('Unsaved changes…', 'warning');
                }
            } catch (error) {
                setStatus(error.message || 'Save failed. Use Save now to retry.', 'danger');
            } finally {
                saving = false;
                if (revision > sentRevision) scheduleSave();
            }
        }

        form.addEventListener('input', event => {
            const field = event.target;
            if (field.name && field.type !== 'file' && field.tagName !== 'SELECT') changed();
        });

        form.addEventListener('change', event => {
            const field = event.target;
            if (field.name && (field.type === 'file' || field.tagName === 'SELECT')) changed();
        });

        if (editor) {
            if (!editor.data('summernote')) editor.summernote({ height: 500 });
            editor.on('summernote.change.categoryAutosave summernote.change.codeview.categoryAutosave', changed);
        }

        if ($) {
            $(form).on('change.categoryAutosave', 'select', function (event) {
                if (!event.originalEvent) changed();
            });
        }

        form.addEventListener('submit', event => {
            event.preventDefault();
            clearTimeout(saveTimer);
            if (revision === savedRevision) revision++;
            save();
        }, true);

        window.addEventListener('beforeunload', event => {
            if (revision !== savedRevision) {
                event.preventDefault();
                event.returnValue = '';
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeAutosave, { once: true });
    } else {
        initializeAutosave();
    }
})();
</script>
 @endsection