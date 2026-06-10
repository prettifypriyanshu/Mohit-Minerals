@extends('layouts.adminMaster')
@section('title')
    Mohit Minerals | Add/Upt Industry : Administrator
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
                <h5 class="card-header">Add/Update Industry Data</h5>
                <form id="formValidationExamples" name="formValidationExamples" method="post"
                    class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    @if (isset($Industry->IndustryID))
                        {{ method_field('PUT') }}
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="Industry_data" role="tabpanel">
                            <div class="card-body">
                                <div class="form row">

                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="IndustryName">*Title</label>
                                        <input type="text" id="IndustryName"
                                            class="form-control autosuggest @error('IndustryName') is-invalid @enderror"
                                            placeholder="Steel & Metal Industries" name="IndustryName"
                                            value="{{ isset($Industry->IndustryName) ? $Industry->IndustryName : old('IndustryName') }}" />
                                        @error('IndustryName')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 fv-plugins-icon-container">
                                        <label class="form-label" for="IndustryImage">*Image</label>
                                        <input type="file" class="form-control @error('IndustryImage') is-invalid @enderror"
                                            name="IndustryImage" id="IndustryImage"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml">
                                        <span style="font-size:11px; color: Red;">(Image Size 620px X 573px)</span>
                                        @error('IndustryImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose image to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Industry->IndustryID) && $Industry->IndustryImage != '')
                                            <img src="../BackEndImage/IndustryImage/{{ $Industry->IndustryImage }}"
                                                alt="{{ $Industry->IndustryNameURL }}" title="{{ $Industry->IndustryName }}"
                                                height="50" />
                                        @endif
                                    </div>
                                    <div class="col-md-2 fv-plugins-icon-container">
                                        <label class="form-label" for="DisplayOrder">Display Order</label>
                                        <input type="number" id="DisplayOrder" class="form-control" placeholder="0"
                                            name="DisplayOrder" onkeypress="return numeralsOnly(event)"
                                            value="{{ isset($Industry->DisplayOrder) ? $Industry->DisplayOrder : (isset($DisplayOrder) ? $DisplayOrder : 0) }}" />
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
                                                {{ isset($Industry->ActiveStatus) && $Industry->ActiveStatus == 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            @if (isset($Industry->IndustryID))
                                <button type="submit" name="UpdateButton" class="btn btn-primary"
                                    formaction="{{ url('/mohit-minerals-admin/addupd-industry/' . $Industry->IndustryID) }}">Update</button>
                            @else
                                <button type="submit" name="submitButton" class="btn btn-primary"
                                    formaction="/mohit-minerals-admin/addupd-industry">Submit</button>
                            @endif
                            <a href="/mohit-minerals-admin/manage-industry" class="btn btn-dark">Back</a>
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
            var val = '/mohit-minerals-admin/manage-industry';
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
                    //     var Url = $('#IndustryName').val().replace(" ", "-");
                    //     $('#IndustryNameURL').val(Url.replace(" ", "-").toLowerCase())
                    // });
                    $('#IndustryName').keyup(function() {
                        var inputValue = $(this).val();
                        var urlFriendlyVal = generateURLFriendly(inputValue);
                        $('#IndustryNameURL').val(urlFriendlyVal);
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
                        IndustryName: {
                            required: true
                        }
                    },
                    messages: {
                        IndustryName: {
                            required: "Please enter title."
                        }
                    }
                });
            } else {
                $("#formValidationExamples").validate({
                    rules: {
                        IndustryName: {
                            required: true
                        },
                        IndustryImage: {
                            required: true
                        }
                    },
                    messages: {
                        IndustryName: {
                            required: "Please enter title."
                        },
                        IndustryImage: {
                            required: "Please select image."
                        }
                    }
                });
            }
        });
    </script>
@endsection
