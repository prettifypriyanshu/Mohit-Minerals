@extends('layouts.adminMaster')
@section('title')
Mohit Minerals| Add/Upt Blog : Administrator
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
            @if(session('fail'))
                <div class="alert alert-danger" role="alert">{{ session('fail') }}</div>
            @endif
            <h5 class="card-header">Add/Update Blog Data</h5>
            <form id="formValidationExamples" name="formValidationExamples" method="post" class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation" enctype="multipart/form-data">
                {{ csrf_field() }}
                @if (isset($Blog->BlogID))
                    {{ method_field('PUT') }}
                @endif
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="Blog_data" role="tabpanel">
                        <div class="card-body">
                            <div class="form row">
                                <div class="col-md-2 fv-plugins-icon-container" style="display: none">
                                    <label class="form-label" for="BlogType">Select For*</label>
                                    <select class="form-select" id="BlogType" required="" name="BlogType">
                                        <option value="">Select For</option>
                                        @if (isset($Blog->BlogID))
                                            <option value="Service" {{ $Blog->BlogType == "Service" ? 'selected' : '' }}>Service</option>
                                            <option value="Feed and Supplements" {{ $Blog->BlogType == "Feed and Supplements" ? 'selected' : '' }}>Feed and Supplements</option>
                                            <option value="Training Equipments" {{ $Blog->BlogType == "Training Equipments" ? 'selected' : '' }}>Training Equipments</option>
                                        @else
                                            <option value="Service">Service</option>
                                            <option value="Feed and Supplements">Feed and Supplements</option>
                                            <option value="Training Equipments">Training Equipments</option>
                                        @endif
                                    </select>
                                    @error('BlogType')
                                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please select Status.</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 fv-plugins-icon-container">
                                    <label class="form-label" for="BlogName">*Title</label>
                                    <input type="text" id="BlogName" class="form-control autosuggest @error('BlogName') is-invalid @enderror" placeholder="How To Train High-Drive Dogs (And Should You Get One?)" name="BlogName" value="{{ isset($Blog->BlogName) ? $Blog->BlogName : old('BlogName') }}" />
                                    @error('BlogName')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title.</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 fv-plugins-icon-container">
                                    <label class="form-label" for="BlogNameURL">*Title URl</label>
                                    <input type="text" id="BlogNameURL" class="form-control @error('BlogNameURL') is-invalid @enderror" placeholder="how-to-train-high-drive-dogs-and-should-you-get-one" name="BlogNameURL" value="{{ isset($Blog->BlogNameURL) ? $Blog->BlogNameURL : old('BlogNameURL') }}" />
                                    @error('BlogNameURL')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title url.</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 fv-plugins-icon-container">
                                    <label class="form-label" for="BlogImage">*Image</label>
                                    <input type="file" class="form-control @error('BlogImage') is-invalid @enderror" name="BlogImage" id="BlogImage" accept="image/png, image/gif, image/jpeg">
                                    <span style="font-size:11px; color: Red;">(Image Size 385px X 263px)</span>
                                    @error('BlogImage')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Choose image to upload.</div>
                                    @enderror
                                </div>
                                <div class="col-md-2 fv-plugins-icon-container" style="display: flex; justify-content: center; align-items: center;">
                                    @if (isset($Blog->BlogID) && $Blog->BlogImage != "")
                                        <img src="../BackEndImage/BlogImage/{{ $Blog->BlogImage }}" alt="{{ $Blog->BlogNameURL }}" title="{{ $Blog->BlogName }}" height="50" />
                                    @endif
                                </div>
                                <div class="col-md-4 fv-plugins-icon-container">
                                    <label class="form-label" for="BlogBannerImage">*Banner Image</label>
                                    <input type="file" class="form-control @error('BlogBannerImage') is-invalid @enderror" name="BlogBannerImage" id="BlogBannerImage" accept="image/png, image/gif, image/jpeg">
                                    <span style="font-size:11px; color: Red;">(Image Size 1280px X 729px)</span>
                                    @error('BlogBannerImage')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Choose image to upload.</div>
                                    @enderror
                                </div>
                                <div class="col-md-2 fv-plugins-icon-container" style="display: flex; justify-content: center; align-items: center;">
                                    @if (isset($Blog->BlogID) && $Blog->BlogBannerImage != "")
                                        <img src="../BackEndImage/BlogImage/{{ $Blog->BlogBannerImage }}" alt="{{ $Blog->BlogNameURL }}" title="{{ $Blog->BlogName }}" height="50" />
                                    @endif
                                </div>
                                <div class="col-md-12 fv-plugins-icon-container">
                                    <label class="form-label" for="Description">Description</label>
                                    <textarea id="Description" name="Description" class="mnswnvr">{{ isset($Blog->Description) ? $Blog->Description : old('Description') }}</textarea>
                                </div>
                                <div class="col-md-3 fv-plugins-icon-container">
                                    <div class="form-check" style="margin-top: 36px;margin-bottom:0rem">
                                        <label class="form-check-label" for="ActiveStatus">Status(Active/Inactive)</label>
                                        <input type="checkbox" class="form-check-input" id="ActiveStatus" name="ActiveStatus" {{ old('ActiveStatus', isset($Blog->ActiveStatus) ? $Blog->ActiveStatus : 1) == 1 ? 'checked' : '' }}>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <h6 class="mt-2">Only for Seo Purpose (Meta Title, Meta Keywords and Meta Descriptions)</h6>
                                    <hr class="mt-0" />
                                </div>
                                <div class="col-md-12 fv-plugins-icon-container">
                                    <label class="form-label" for="MetaTitle">MetaTitle</label>
                                    <input type="text" id="MetaTitle" class="form-control" placeholder="How To Train High-Drive Dogs (And Should You Get One?) | Mohit Minerals" name="MetaTitle" value="{{ isset($Blog->MetaTitle) ? $Blog->MetaTitle:old('MetaTitle') }}" />
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                                </div>
                                <div class="col-md-12 fv-plugins-icon-container">
                                    <label class="form-label" for="MetaKeywords">MetaKeywords</label>
                                    <input type="text" id="MetaKeywords" class="form-control" placeholder="How To Train High-Drive Dogs (And Should You Get One?) | Mohit Minerals" name="MetaKeywords" value="{{ isset($Blog->MetaKeywords) ? $Blog->MetaKeywords:old('MetaKeywords') }}" />
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                                </div>
                                <div class="col-md-12 fv-plugins-icon-container">
                                    <label class="form-label" for="SamllDescription">MetaDescriptions</label>
                                    <input type="text" id="MetaDescriptions" class="form-control" placeholder="How To Train High-Drive Dogs (And Should You Get One?) | Mohit Minerals" name="MetaDescriptions" value="{{ isset($Blog->MetaDescriptions) ? $Blog->MetaDescriptions:old('MetaDescriptions') }}" />
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                                </div>
                                <div class="col-md-12 fv-plugins-icon-container">
                                    <label class="form-label" for="MetaSchema">MetaSchema</label>
                                    <input type="text" id="MetaSchema" class="form-control" placeholder="" name="MetaSchema" value="{{ isset($Blog->MetaSchema) ? $Blog->MetaSchema:old('MetaDescriptions') }}" />
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        @if (isset($Blog->BlogID))
                            <button type="submit" name="UpdateButton" class="btn btn-primary" formaction="{{url('/mohit-minerals-admin/addupd-blog/'.$Blog->BlogID)}}">Update</button>
                        @else
                            <button type="submit" name="submitButton" class="btn btn-primary" formaction="/mohit-minerals-admin/addupd-blog">Submit</button>
                        @endif
                        <a href="/mohit-minerals-admin/manage-blog" class="btn btn-dark">Back</a>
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
    $(function () {
        //Network
        var val = '/mohit-minerals-admin/manage-blog';
        $('.menu-item > a[href="' + val + '"]').parent('.menu-item').addClass('active');
        $('.sub_active.active').parents('.active_Submenu_by_js').addClass("active open");
        var val = $('select#Network').val();
        CheckNetworkHand(val);
        function CheckNetworkHand(e){
            $('.row[data-network]').each(function(){
                var net = $(this).attr('data-network');
                if(net == e){
                    $(this).show()
                }
                else{
                    $(this).hide();
                }
            })
        };
        $('select#Network').on('change', function(){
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
                onInit: function () {
                    $placeholder.show();
                },
                onFocus: function () {
                    $placeholder.hide();
                },
                onBlur: function () {
                    var $self = $(this);
                    setTimeout(function () {
                        if ($self.summernote('isEmpty') && !$self.summernote('codeview.isActivated')) {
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
    $(document).ready(function () {
        if(location.search == "") {
            // $(".autosuggest").keyup(function () {
            //     var Url = $('#BlogName').val().replace(" ", "-");
            //     $('#BlogNameURL').val(Url.replace(" ", "-").toLowerCase())
            // });
            $('#BlogName').keyup(function() {
                var inputValue = $(this).val();
                var urlFriendlyVal = generateURLFriendly(inputValue);
                $('#BlogNameURL').val(urlFriendlyVal);
                $('#MetaTitle').val(inputValue+" | Mohit Minerals");
            });
            function generateURLFriendly(input) {
                var urlFriendly = input
                    .toLowerCase()
                    .replace(/[^\w-]+/g, '-') // Replace non-word characters with hyphens
                    .replace(/--+/g, '-')     // Replace multiple consecutive hyphens with a single hyphen
                    .replace(/^-+|-+$/g, ''); // Remove leading and trailing hyphens
                return urlFriendly;
            }
        }
    });
    if(location.search != ""){
        $("#formValidationExamples").validate(
        {
            rules:  {
                BlogName:
                {
                    required: true
                },
                BlogNameURL:
                {
                    required: true
                }
            },
            messages: {
                BlogName:
                {
                    required: "Please enter title."
                },
                BlogNameURL:
                {
                    required: "Please enter title url."
                }
            }
        });
    }
    else{
        $("#formValidationExamples").validate(
        {
            rules:  {
                BlogName:
                {
                    required: true
                },
                BlogNameURL:
                {
                    required: true
                },
                BlogImage:
                {
                    required: true
                },
                BlogBannerImage:
                {
                    required: true
                }
            },
            messages: {
                BlogNameURL:
                {
                    required: "Please enter title."
                },
                BlogNameURL:
                {
                    required: "Please enter title url."
                },
                BlogImage:
                {
                    required: "Please choose image."
                },
                BlogBannerImage:
                {
                    required: "Please choose banner."
                }
            }
        });
    }
});
</script>
@endsection
