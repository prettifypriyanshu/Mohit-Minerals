@extends('layouts.adminMaster')

@section('title')
    Mohit Minerals Admin | Add/Upt Media : Administrator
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
                <h5 class="card-header">Add/Update Media Data</h5>
                <form id="formValidationExamples" name="formValidationExamples" method="post"
                    class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    @if (isset($NewsLetter->NewsLetterID))
                        {{ method_field('PUT') }}
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="NewsLetter_data" role="tabpanel">
                            <div class="card-body">
                                <div class="form row">
                                    <div class="col-md-6 fv-plugins-icon-container">
                                        <label class="form-label" for="NewsLetterName">*Title</label>
                                        <input type="text" id="NewsLetterName"
                                            class="form-control autosuggest @error('NewsLetterName') is-invalid @enderror"
                                            placeholder="Discover Gurgaon's upcoming prestigious residential zone."
                                            name="NewsLetterName"
                                            value="{{ isset($NewsLetter->NewsLetterName) ? $NewsLetter->NewsLetterName : old('NewsLetterName') }}" />
                                        @error('NewsLetterName')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 fv-plugins-icon-container">
                                        <label class="form-label" for="NewsLetterImage">*Image</label>
                                        <input type="file"
                                            class="form-control @error('NewsLetterImage') is-invalid @enderror"
                                            name="NewsLetterImage" id="NewsLetterImage"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml">
                                        <span style="font-size:11px; color: Red;">(Image Size 639px X 899px)</span>
                                        @error('NewsLetterImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose image to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($NewsLetter->NewsLetterID) && $NewsLetter->NewsLetterImage != '')
                                            <img src="../BackEndImage/NewsLetterImage/{{ $NewsLetter->NewsLetterImage }}"
                                                alt="{{ $NewsLetter->NewsLetterNameURL }}"
                                                title="{{ $NewsLetter->NewsLetterName }}" height="50" />
                                        @endif
                                    </div>
                                    {{-- <div class="col-md-3 fv-plugins-icon-container">
                                    <label class="form-label" for="NewsLetterBrochure">Logo</label>
                                    <input type="file" class="form-control @error('NewsLetterBrochure') is-invalid @enderror" name="NewsLetterBrochure" id="NewsLetterBrochure" accept="image/png, image/gif, image/jpeg, image/svg+xml">
                                    <span style="font-size:11px; color: Red;">(Image Size 100px X 100px)</span>
                                </div>
                                <div class="col-md-1 fv-plugins-icon-container" style="display: flex; justify-content: center; align-items: center;">
                                    @if (isset($NewsLetter->NewsLetterID) && $NewsLetter->NewsLetterBrochure != '')
                                        <img src="../BackEndImage/NewsLetterImage/{{ $NewsLetter->NewsLetterBrochure }}" alt="{{ $NewsLetter->NewsLetterNameURL }}" title="{{ $NewsLetter->NewsLetterName }}" height="50"/>
                                    @endif
                                </div> --}}
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="NewsLetterThirdParty">Third Party</label>
                                        <input type="text" id="NewsLetterThirdParty"
                                            class="form-control autosuggest @error('NewsLetterThirdParty') is-invalid @enderror"
                                            placeholder="https://www.prettifycreative.com" name="NewsLetterThirdParty"
                                            value="{{ isset($NewsLetter->NewsLetterThirdParty) ? $NewsLetter->NewsLetterThirdParty : old('NewsLetterThirdParty') }}" />
                                        @error('NewsLetterThirdParty')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter url.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2 fv-plugins-icon-container" style="display:none;">
                                        <label class="form-label" for="DisplayOrder">Display Order</label>
                                        <input type="number" id="DisplayOrder" class="form-control" placeholder="0"
                                            name="DisplayOrder" onkeypress="return numeralsOnly(event)"
                                            value="{{ isset($NewsLetter->DisplayOrder) ? $NewsLetter->DisplayOrder : (isset($DisplayOrder) ? $DisplayOrder : 0) }}" />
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
                                                {{ isset($NewsLetter->ActiveStatus) && $NewsLetter->ActiveStatus == 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            @if (isset($NewsLetter->NewsLetterID))
                                <button type="submit" name="UpdateButton" class="btn btn-primary"
                                    formaction="{{ url('/mohit-minerals-admin/addupd-news-letter/' . $NewsLetter->NewsLetterID) }}">Update</button>
                            @else
                                <button type="submit" name="submitButton" class="btn btn-primary"
                                    formaction="/mohit-minerals-admin/addupd-news-letter">Submit</button>
                            @endif
                            <a href="/mohit-minerals-admin/manage-news-letter" class="btn btn-dark">Back</a>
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
            var val = '/mohit-minerals-admin/manage-news-letter';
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
        $(function() {
            $(document).ready(function() {
                if (location.search == "") {
                    // $(".autosuggest").keyup(function () {
                    //     var Url = $('#NewsLetterName').val().replace(" ", "-");
                    //     $('#NewsLetterNameURL').val(Url.replace(" ", "-").toLowerCase())
                    // });
                    $('#NewsLetterName').keyup(function() {
                        var inputValue = $(this).val();
                        var urlFriendlyVal = generateURLFriendly(inputValue);
                        $('#NewsLetterNameURL').val(urlFriendlyVal);
                        $('#MetaTitle').val(inputValue + " | Mohit Minerals Admin");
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
                        NewsLetterName: {
                            required: true
                        }
                    },
                    messages: {
                        NewsLetterName: {
                            required: "Please enter title."
                        }
                    }
                });
            } else {
                $("#formValidationExamples").validate({
                    rules: {
                        NewsLetterName: {
                            required: true
                        },
                        NewsLetterImage: {
                            required: true
                        }
                    },
                    messages: {
                        NewsLetterName: {
                            required: "Please enter title."
                        },
                        NewsLetterImage: {
                            required: "Please select image."
                        }
                    }
                });
            }
        });
    </script>
@endsection
