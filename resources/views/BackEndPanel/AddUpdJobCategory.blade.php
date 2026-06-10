@extends('layouts.adminMaster')







@section('title')
    Mohit Minerals| Add/Upt JobCategory : Administrator
@endsection



@section('headerscripts')
    <script type="text/javascript">
        function numeralsOnly(evt) {



            evt = (evt) ? evt : event;



            var charCode = (evt.charCode) ? evt.charCode : ((evt.keyCode) ? evt.keyCode : ((evt.which) ? evt.which : 0));



            if (charCode > 31 && (charCode < 48 || charCode > 57) && (charCode != 46)) {



                alert("Enter Digit only in this field!");



                return false;



            }



            return true;



        }
    </script>
@endsection



@section('content')
    <div class="row">



        <div class="col-12">



            <div class="card">



                @if (session('fail'))
                    <div class="alert alert-danger" role="alert">{{ session('fail') }}</div>
                @endif



                <h5 class="card-header">Add/Update Job Category Data</h5>



                <form id="formValidationExamples" name="formValidationExamples" method="post"
                    class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation"
                    enctype="multipart/form-data">



                    {{ csrf_field() }}



                    @if (isset($JobCategory->JobCategoryID))
                        {{ method_field('PUT') }}
                    @endif



                    <div class="tab-content">



                        <div class="tab-pane fade active show" id="JobCategory_data" role="tabpanel">



                            <div class="card-body">



                                <div class="form row">



                                    <div class="col-md-12 fv-plugins-icon-container">



                                        <label class="form-label" for="JobCategoryName">*Title</label>



                                        <input type="text" id="JobCategoryName"
                                            class="form-control autosuggest @error('JobCategoryName') is-invalid @enderror"
                                            placeholder="Commercial " name="JobCategoryName"
                                            value="{{ isset($JobCategory->JobCategoryName) ? $JobCategory->JobCategoryName : old('JobCategoryName') }}" />



                                        @error('JobCategoryName')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror



                                    </div>


                                       <div class="col-md-12 fv-plugins-icon-container">



                                        <label class="form-label" for="JobCategoryLocation">*Location</label>



                                        <input type="text" id="JobCategoryLocation"
                                            class="form-control autosuggest @error('JobCategoryLocation') is-invalid @enderror"
                                            placeholder="Gurgaon " name="JobCategoryLocation"
                                            value="{{ isset($JobCategory->JobCategoryLocation) ? $JobCategory->JobCategoryLocation : old('JobCategoryLocation') }}" />



                                        @error('JobCategoryLocation')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror



                                    </div>

                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="JobCategoryDescription">Description</label>



                                        <textarea id="JobCategoryDescription" name="JobCategoryDescription" class="mnswnvr">{{ isset($JobCategory->JobCategoryDescription) ? $JobCategory->JobCategoryDescription : old('JobCategoryDescription') }}</textarea>



                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>



                                    </div>



                                    <div class="col-md-2 fv-plugins-icon-container">



                                        <label class="form-label" for="DisplayOrder">Display Order</label>



                                        <input type="number" id="DisplayOrder" class="form-control" placeholder="0"
                                            name="DisplayOrder" onkeypress="return numeralsOnly(event)"
                                            value="{{ isset($JobCategory->DisplayOrder) ? $JobCategory->DisplayOrder : (isset($DisplayOrder) ? $DisplayOrder : 0) }}" />



                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>



                                    </div>



                                    <div class="col-md-3 fv-plugins-icon-container">



                                        <div class="form-check" style="margin-top: 36px;margin-bottom:0rem">



                                            <label class="form-check-label"
                                                for="ActiveStatus">Status(Active/Inactive)</label>



                                            <input type="checkbox" class="form-check-input" id="ActiveStatus"
                                                name="ActiveStatus"
                                                {{ isset($JobCategory->ActiveStatus) && $JobCategory->ActiveStatus == 1 ? 'checked' : '' }}>



                                        </div>



                                    </div>



                                </div>



                            </div>



                        </div>



                        <div class="col-12">



                            @if (isset($JobCategory->JobCategoryID))
                                <button type="submit" name="UpdateButton" class="btn btn-primary"
                                    formaction="{{ url('/mohit-minerals-admin/addupd-job-category/' . $JobCategory->JobCategoryID) }}">Update</button>
                            @else
                                <button type="submit" name="submitButton" class="btn btn-primary"
                                    formaction="/mohit-minerals-admin/addupd-job-category">Submit</button>
                            @endif



                            <a href="/mohit-minerals-admin/manage-job-category" class="btn btn-dark">Back</a>



                        </div>



                    </div>



                </form>



            </div>



        </div>



    </div>
@endsection







@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/lang/summernote-ko-KR.min.js"></script>



    <script type="text/javascript">
        $(function() {



            //Network



            var val = '/mohit-minerals-admin/manage-job-category';



            $('.menu-item > a[href="' + val + '"]').parent('.menu-item').addClass('active');



            $('.sub_active.active').parents('.active_Submenu_by_js').addClass("active open");



            var val = $('select#Network').val();



            CheckNetworkHand(val);



            function CheckNetworkHand(e) {



                $('.row[data-network]').each(function() {



                    var net = $(this).attr('data-network');



                    if (net == e) {



                        $(this).show()



                    } else {



                        $(this).hide();



                    }



                })



            };



            $('select#Network').on('change', function() {



                var value = $(this).val();



                CheckNetworkHand(value)



            })







            var $placeholder = $('.placeholder');



            //            var Swn = $('.note-editable').text();



            $('.mnswnvr').summernote({



                height: 300,



                codemirror: {



                    mode: 'text/html',



                    htmlMode: true,



                    lineNumbers: true,



                    theme: 'monokai'



                },



                callbacks: {



                    onInit: function() {



                        $placeholder.show();



                    },



                    onFocus: function() {



                        $placeholder.hide();



                    },



                    onBlur: function() {



                        var $self = $(this);



                        setTimeout(function() {



                            if ($self.summernote('isEmpty') && !$self.summernote(
                                    'codeview.isActivated')) {



                                $placeholder.show();



                            }



                        }, 300);



                    }



                }



            });



        });
    </script>



    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.js"></script>



    <script type="text/javascript">
        $(function()



            {



                if (location.search != "") {



                    $("#formValidationExamples").validate(



                        {



                            rules: {



                                JobCategoryName:



                                {



                                    required: true



                                }



                            },



                            messages: {



                                JobCategoryName:



                                {



                                    required: "Please enter title."



                                }



                            }



                        });



                } else {



                    $("#formValidationExamples").validate(



                        {



                            rules: {



                                JobCategoryName:



                                {



                                    required: true



                                }



                            },



                            messages: {



                                JobCategoryName:



                                {



                                    required: "Please enter title."



                                }



                            }



                        });



                }



            });
    </script>
@endsection
