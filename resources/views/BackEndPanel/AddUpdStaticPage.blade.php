@extends('layouts.adminMaster')
@section('title')
    Mohit Minerals | Upt Static Page : Administrator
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
                <h5 class="card-header">Update Static Page Data</h5>
                <form id="formValidationExamples" name="formValidationExamples" method="post"
                    class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    @if (isset($StaticPage->StaticPageID))
                        {{ method_field('PUT') }}
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="StaticPage_data" role="tabpanel">
                            <div class="card-body">
                                <div class="form row">
                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="StaticPageName">*Title</label>
                                        <input type="text" id="StaticPageName"
                                            class="form-control autosuggest flatpickr-input @error('StaticPageName') is-invalid @enderror"
                                            placeholder="About Us" name="StaticPageName"
                                            value="{{ isset($StaticPage->StaticPageName) ? $StaticPage->StaticPageName : old('StaticPageName') }}"
                                            {{ isset($StaticPage->ActiveStatus) && $StaticPage->ActiveStatus == 1 ? 'readonly' : '' }} />
                                        @error('StaticPageName')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3 fv-plugins-icon-container" hidden>
                                        <label class="form-label" for="StaticPageNameURL">URl</label>
                                        <input type="text" id="StaticPageNameURL"
                                            class="form-control @error('StaticPageNameURL') is-invalid @enderror"
                                            placeholder="about-us" name="StaticPageNameURL"
                                            value="{{ isset($StaticPage->StaticPageNameURL) ? $StaticPage->StaticPageNameURL : old('StaticPageNameURL') }}"
                                            {{ isset($StaticPage->ActiveStatus) && $StaticPage->ActiveStatus == 1 ? 'readonly' : '' }} />
                                        @error('StaticPageNameURL')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title url.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 fv-plugins-icon-container" hidden>
                                        <label class="form-label" for="SmallDescription">*Heading</label>
                                        <input type="text" id="SmallDescription"
                                            class="form-control autosuggest @error('SmallDescription') is-invalid @enderror"
                                            placeholder="Mohit Minerals" name="SmallDescription"
                                            value="{{ isset($StaticPage->SmallDescription) ? $StaticPage->SmallDescription : old('SmallDescription') }}" />
                                        @error('SmallDescription')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter small description.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 fv-plugins-icon-container" style="display: none">
                                        <label class="form-label" for="StaticPageImage">*Media (Image/Video)</label>
                                        <input type="file"
                                            class="form-control @error('StaticPageImage') is-invalid @enderror"
                                            name="StaticPageImage" id="StaticPageImage"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml, video/mp4, video/webm, video/ogg">
                                        <span style="font-size:11px; color: Red;">(Image Size: 1580* 925px(200 KB) | Video
                                            Format: MP4, WEBM(4 MB))</span>
                                        @error('StaticPageImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose media to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;" style="display: none">
                                        @if (isset($StaticPage->StaticPageID) && !empty($StaticPage->StaticPageImage))
                                            @php
                                                $fileExtension = pathinfo(
                                                    $StaticPage->StaticPageImage,
                                                    PATHINFO_EXTENSION,
                                                );
                                            @endphp
                                            @if (in_array($fileExtension, ['png', 'gif', 'jpeg', 'jpg', 'svg']))
                                                <img src="../BackEndImage/StaticPageImage/{{ $StaticPage->StaticPageImage }}"
                                                    alt="{{ $StaticPage->StaticPageNameURL }}"
                                                    title="{{ $StaticPage->StaticPageName }}" height="50" />
                                            @elseif (in_array($fileExtension, ['mp4', 'webm', 'ogg']))
                                                <video width="100" height="50" controls>
                                                    <source
                                                        src="../BackEndImage/StaticPageImage/{{ $StaticPage->StaticPageImage }}"
                                                        type="video/{{ $fileExtension }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="col-md-3 fv-plugins-icon-container" style="display:none;">
                                        <div class="form-check" style="margin-top: 36px;margin-bottom:0rem">
                                            <label class="form-check-label"
                                                for="ActiveStatus">Status(Active/Inactive)</label>
                                            <input type="checkbox" class="form-check-input" id="ActiveStatus"
                                                name="ActiveStatus"
                                                {{ isset($StaticPage->ActiveStatus) && $StaticPage->ActiveStatus == 1 ? 'checked' : 'checked' }}>
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container" style="display:none;">
                                        <label class="form-label" for="Description">Description</label>
                                        <textarea id="Description" name="Description" class="mnswnvr">{{ isset($StaticPage->Description) ? $StaticPage->Description : old('Description') }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <h6 class="mt-2"
                                            style="background: #112042;margin-bottom: 0px;color: white;padding: 20px;border-radius: 5px;">
                                            Only for Seo Purpose (Meta Title, Meta Keywords and Meta Descriptions)</h6>
                                        <hr class="mt-0" />
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="MetaTitle">MetaTitle</label>
                                        <input type="text" id="MetaTitle" class="form-control"
                                            placeholder="Mohit Minerals" name="MetaTitle"
                                            value="{{ isset($StaticPage->MetaTitle) ? $StaticPage->MetaTitle : old('MetaTitle') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="MetaKeywords">MetaKeywords</label>
                                        <input type="text" id="MetaKeywords" class="form-control"
                                            placeholder="Mohit Minerals" name="MetaKeywords"
                                            value="{{ isset($StaticPage->MetaKeywords) ? $StaticPage->MetaKeywords : old('MetaKeywords') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="SamllDescription">MetaDescriptions</label>
                                        <input type="text" id="MetaDescriptions" class="form-control"
                                            placeholder="Mohit Minerals" name="MetaDescriptions"
                                            value="{{ isset($StaticPage->MetaDescriptions) ? $StaticPage->MetaDescriptions : old('MetaDescriptions') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="MetaSchema">MetaSchema</label>
                                        <input type="text" id="MetaSchema" class="form-control" placeholder=""
                                            name="MetaSchema"
                                            value="{{ isset($StaticPage->MetaSchema) ? $StaticPage->MetaSchema : old('MetaDescriptions') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            @if (isset($StaticPage->StaticPageID))
                                <button type="submit" name="UpdateButton" class="btn btn-primary"
                                    formaction="{{ url('/mohit-minerals-admin/addupd-static-page/' . $StaticPage->StaticPageID) }}">Update</button>
                            @else
                                <button type="submit" name="submitButton" class="btn btn-primary"
                                    formaction="/mohit-minerals-admin/addupd-static-page">Submit</button>
                            @endif
                            <a href="/mohit-minerals-admin/manage-static-page" class="btn btn-dark">Back</a>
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
            var val = '/mohit-minerals-admin/manage-static-page';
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
    <script>
        function deleteImage(i) {
            var img = document.getElementById('preview' + i);
            if (img) img.style.display = 'none';

            var btn = document.getElementById('deleteBtn' + i);
            if (btn) btn.style.display = 'none';

            var hidden = document.getElementById('delete_Image' + i);
            if (hidden) hidden.value = '1';

            var file = document.getElementById('Image' + i);
            if (file) file.value = '';
        }
    </script>
    <script type="text/javascript">
        $(function() {
            $(document).ready(function() {
                if (location.search == "") {
                    // $(".autosuggest").keyup(function () {
                    //     var Url = $('#StaticPageName').val().replace(" ", "-");
                    //     $('#StaticPageNameURL').val(Url.replace(" ", "-").toLowerCase())
                    // });
                    $('#StaticPageName').keyup(function() {
                        var inputValue = $(this).val();
                        var urlFriendlyVal = generateURLFriendly(inputValue);
                        $('#StaticPageNameURL').val(urlFriendlyVal);
                        $('#MetaTitle').val(inputValue + " | Mohit Minerals");
                    });

                    function generateURLFriendly(input) {
                        var urlFriendly = input
                            .toLowerCase()
                            .replace(/[^\w-]+/g, '-') // Replace non-word characters with hyphens
                            .replace(/--+/g,
                                '-') // Replace multiple consecutive hyphens with a single hyphen
                            .replace(/^-+|-+$/g, ''); // Remove leading and trailing hyphens
                        return urlFriendly;
                    }
                }
            });
            if (location.search != "") {
                $("#formValidationExamples").validate({
                    rules: {
                        StaticPageName: {
                            required: true
                        }
                    },
                    messages: {
                        StaticPageName: {
                            required: "Please enter title."
                        }
                    }
                });
            } else {
                $("#formValidationExamples").validate({
                    rules: {
                        StaticPageName: {
                            required: true
                        }
                    },
                    messages: {
                        StaticPageNameURL: {
                            required: "Please enter title."
                        }
                    }
                });
            }
        });
    </script>
@endsection
