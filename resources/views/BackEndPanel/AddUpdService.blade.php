@extends('layouts.adminMaster')
@section('title')
    Mohit Minerals| Add/Upt Service : Administrator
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
                <h5 class="card-header">Add/Update Service Data</h5>
                <form id="formValidationExamples" name="formValidationExamples" method="post"
                    class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    @if (isset($Service->ServiceID))
                        {{ method_field('PUT') }}
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="Service_data" role="tabpanel">
                            <div class="card-body">
                                <div class="form row">
                                    <div class="col-md-5 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceName">*Title</label>
                                        <input type="text" id="ServiceName"
                                            class="form-control autosuggest @error('ServiceName') is-invalid @enderror"
                                            placeholder="Bio-Fuel" name="ServiceName"
                                            value="{{ isset($Service->ServiceName) ? $Service->ServiceName : old('ServiceName') }}" />
                                        @error('ServiceName')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-5 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceNameURL">*Title URL</label>
                                        <input type="text" id="ServiceNameURL"
                                            class="form-control @error('ServiceNameURL') is-invalid @enderror"
                                            placeholder="bio-fuel" name="ServiceNameURL"
                                            value="{{ isset($Service->ServiceNameURL) ? $Service->ServiceNameURL : old('ServiceNameURL') }}" />
                                        @error('ServiceNameURL')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title url.</div>
                                        @enderror
                                    </div>
                                     <div class="col-md-2 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceStorage">*Storage</label>
                                        <input type="text" id="ServiceStorage"
                                            class="form-control autosuggest @error('ServiceStorage') is-invalid @enderror"
                                            placeholder="6 MTPA" name="ServiceStorage"
                                            value="{{ isset($Service->ServiceStorage) ? $Service->ServiceStorage : old('ServiceStorage') }}" />
                                        @error('ServiceStorage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceTagline">*Tagline</label>
                                        <input type="text" id="ServiceTagline" class="form-control"
                                            placeholder="Developing Bio-fuel and processing plants" name="ServiceTagline"
                                            value="{{ isset($Service->ServiceTagline) ? $Service->ServiceTagline : old('ServiceTagline') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceHeaderTagline">*Header Tagline</label>
                                        <input type="text" id="ServiceHeaderTagline" class="form-control"
                                            placeholder="Developing Bio-fuel and processing plants"
                                            name="ServiceHeaderTagline"
                                            value="{{ isset($Service->ServiceHeaderTagline) ? $Service->ServiceHeaderTagline : old('ServiceHeaderTagline') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceHeading">*Heading</label>
                                        <input type="text" id="ServiceHeading" class="form-control"
                                            placeholder="Developing Bio-fuel and processing plants" name="ServiceHeading"
                                            value="{{ isset($Service->ServiceHeading) ? $Service->ServiceHeading : old('ServiceHeading') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceImage">*Image</label>
                                        <input type="file"
                                            class="form-control @error('ServiceImage') is-invalid @enderror"
                                            name="ServiceImage" id="ServiceImage" accept="image/png, image/gif, image/jpeg">
                                        <span style="font-size:11px; color: Red;">(Image Size 385px X 263px)</span>
                                        @error('ServiceImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose image to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && $Service->ServiceImage != '')
                                            <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceImage }}"
                                                alt="{{ $Service->ServiceNameURL }}" title="{{ $Service->ServiceName }}"
                                                height="50" />
                                        @endif
                                    </div>
                                        <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceIconImage">*Icon</label>
                                        <input type="file"
                                            class="form-control @error('ServiceIconImage') is-invalid @enderror"
                                            name="ServiceIconImage" id="ServiceIconImage" accept="image/png, image/gif, image/jpeg">
                                        <span style="font-size:11px; color: Red;">(Image Size 385px X 263px)</span>
                                        @error('ServiceIconImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose image to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && $Service->ServiceIconImage != '')
                                            <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceIconImage }}"
                                                alt="{{ $Service->ServiceNameURL }}" title="{{ $Service->ServiceName }}"
                                                height="50" />
                                        @endif
                                    </div>

                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceOverviewImage">*Overview Image</label>
                                        <input type="file"
                                            class="form-control @error('ServiceOverviewImage') is-invalid @enderror"
                                            name="ServiceOverviewImage" id="ServiceOverviewImage"
                                            accept="image/png, image/gif, image/jpeg">
                                        <span style="font-size:11px; color: Red;">(Image Size 385px X 263px)</span>
                                        @error('ServiceOverviewImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose image to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && $Service->ServiceOverviewImage != '')
                                            <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceOverviewImage }}"
                                                alt="{{ $Service->ServiceNameURL }}" title="{{ $Service->ServiceName }}"
                                                height="50" />
                                        @endif
                                    </div>
                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceBannerImage">*Banner 1 (Image/Video)</label>
                                        <input type="file"
                                            class="form-control @error('ServiceBannerImage') is-invalid @enderror"
                                            name="ServiceBannerImage" id="ServiceBannerImage"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml, video/mp4, video/webm, video/ogg">
                                        <span style="font-size:11px; color: Red;">(Image Size: 1580* 925px(200 KB) | Video
                                            Format: MP4, WEBM(4 MB))</span>
                                        @error('ServiceBannerImage')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose media to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && !empty($Service->ServiceBannerImage))
                                            @php
                                                $fileExtension = pathinfo(
                                                    $Service->ServiceBannerImage,
                                                    PATHINFO_EXTENSION,
                                                );
                                            @endphp
                                            @if (in_array($fileExtension, ['png', 'gif', 'jpeg', 'jpg', 'svg']))
                                                <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage }}"
                                                    alt="{{ $Service->ServiceNameURL }}"
                                                    title="{{ $Service->ServiceName }}" height="50" />
                                            @elseif (in_array($fileExtension, ['mp4', 'webm', 'ogg']))
                                                <video width="100" height="50" controls>
                                                    <source
                                                        src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage }}"
                                                        type="video/{{ $fileExtension }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        @endif
                                    </div>

                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceBannerImage2">*Banner 2
                                            (Image/Video)</label>
                                        <input type="file"
                                            class="form-control @error('ServiceBannerImage2') is-invalid @enderror"
                                            name="ServiceBannerImage2" id="ServiceBannerImage2"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml, video/mp4, video/webm, video/ogg">
                                        <span style="font-size:11px; color: Red;">(Image Size: 1580* 925px(200 KB) | Video
                                            Format: MP4, WEBM(4 MB))</span>
                                        @error('ServiceBannerImage2')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose media to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && !empty($Service->ServiceBannerImage2))
                                            @php
                                                $fileExtension = pathinfo(
                                                    $Service->ServiceBannerImage2,
                                                    PATHINFO_EXTENSION,
                                                );
                                            @endphp
                                            @if (in_array($fileExtension, ['png', 'gif', 'jpeg', 'jpg', 'svg']))
                                                <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage2 }}"
                                                    alt="{{ $Service->ServiceNameURL }}"
                                                    title="{{ $Service->ServiceName }}" height="50" />
                                            @elseif (in_array($fileExtension, ['mp4', 'webm', 'ogg']))
                                                <video width="100" height="50" controls>
                                                    <source
                                                        src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage2 }}"
                                                        type="video/{{ $fileExtension }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        @endif
                                    </div>


                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceBannerImage3">*Banner 3
                                            (Image/Video)</label>
                                        <input type="file"
                                            class="form-control @error('ServiceBannerImage3') is-invalid @enderror"
                                            name="ServiceBannerImage3" id="ServiceBannerImage3"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml, video/mp4, video/webm, video/ogg">
                                        <span style="font-size:11px; color: Red;">(Image Size: 1580* 925px(200 KB) | Video
                                            Format: MP4, WEBM(4 MB))</span>
                                        @error('ServiceBannerImage3')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose media to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && !empty($Service->ServiceBannerImage3))
                                            @php
                                                $fileExtension = pathinfo(
                                                    $Service->ServiceBannerImage3,
                                                    PATHINFO_EXTENSION,
                                                );
                                            @endphp
                                            @if (in_array($fileExtension, ['png', 'gif', 'jpeg', 'jpg', 'svg']))
                                                <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage3 }}"
                                                    alt="{{ $Service->ServiceNameURL }}"
                                                    title="{{ $Service->ServiceName }}" height="50" />
                                            @elseif (in_array($fileExtension, ['mp4', 'webm', 'ogg']))
                                                <video width="100" height="50" controls>
                                                    <source
                                                        src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage3 }}"
                                                        type="video/{{ $fileExtension }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        @endif
                                    </div>

                                    <div class="col-md-3 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceBannerImage4">*Banner 4
                                            (Image/Video)</label>
                                        <input type="file"
                                            class="form-control @error('ServiceBannerImage4') is-invalid @enderror"
                                            name="ServiceBannerImage4" id="ServiceBannerImage4"
                                            accept="image/png, image/gif, image/jpeg, image/svg+xml, video/mp4, video/webm, video/ogg">
                                        <span style="font-size:11px; color: Red;">(Image Size: 1580* 925px(200 KB) | Video
                                            Format: MP4, WEBM(4 MB))</span>
                                        @error('ServiceBannerImage4')
                                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"
                                                style="display:block;">Choose media to upload.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 fv-plugins-icon-container"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if (isset($Service->ServiceID) && !empty($Service->ServiceBannerImage4))
                                            @php
                                                $fileExtension = pathinfo(
                                                    $Service->ServiceBannerImage4,
                                                    PATHINFO_EXTENSION,
                                                );
                                            @endphp
                                            @if (in_array($fileExtension, ['png', 'gif', 'jpeg', 'jpg', 'svg']))
                                                <img src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage4 }}"
                                                    alt="{{ $Service->ServiceNameURL }}"
                                                    title="{{ $Service->ServiceName }}" height="50" />
                                            @elseif (in_array($fileExtension, ['mp4', 'webm', 'ogg']))
                                                <video width="100" height="50" controls>
                                                    <source
                                                        src="../BackEndImage/ServiceImage/{{ $Service->ServiceBannerImage4 }}"
                                                        type="video/{{ $fileExtension }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        @endif
                                    </div>


                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceSmallDescription">*Small Description</label>
                                        <textarea id="ServiceSmallDescription" name="ServiceSmallDescription" class="form-control">{{ isset($Service->ServiceSmallDescription) ? $Service->ServiceSmallDescription : old('ServiceSmallDescription') }}</textarea>
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceOverview">Overview</label>
                                        <textarea id="ServiceOverview" name="ServiceOverview" class="mnswnvr">{{ isset($Service->ServiceOverview) ? $Service->ServiceOverview : old('ServiceOverview') }}</textarea>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="ServiceSpecification">Specification</label>
                                        <textarea id="ServiceSpecification" name="ServiceSpecification" class="mnswnvr">{{ isset($Service->ServiceSpecification) ? $Service->ServiceSpecification : old('ServiceSpecification') }}</textarea>
                                    </div>
                                    <div class="col-md-2 fv-plugins-icon-container">
                                        <label class="form-label" for="DisplayOrder">Display Order</label>
                                        <input type="number" id="DisplayOrder" class="form-control" placeholder="0"
                                            name="DisplayOrder" onkeypress="return numeralsOnly(event)"
                                            value="{{ isset($Service->DisplayOrder) ? $Service->DisplayOrder : (isset($DisplayOrder) ? $DisplayOrder : 0) }}" />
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
                                                {{ old('ActiveStatus', isset($Service->ActiveStatus) ? $Service->ActiveStatus : 1) == 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                     <div class="col-md-3 fv-plugins-icon-container">
                                        <div class="form-check" style="margin-top: 36px;margin-bottom:0rem">
                                            <label class="form-check-label"
                                                for="DisplayOnHome">Display On Home(Yes/No)</label>
                                            <input type="checkbox" class="form-check-input" id="DisplayOnHome"
                                                name="DisplayOnHome"
                                                {{ old('DisplayOnHome', isset($Service->DisplayOnHome) ? $Service->DisplayOnHome : 1) == 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2" />
                                        <h6 class="mt-2">Only for Seo Purpose (Meta Title, Meta Keywords and Meta
                                            Descriptions)</h6>
                                        <hr class="mt-0" />
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="MetaTitle">MetaTitle</label>
                                        <input type="text" id="MetaTitle" class="form-control"
                                            placeholder="Board and Train Programs | Mohit Minerals" name="MetaTitle"
                                            value="{{ isset($Service->MetaTitle) ? $Service->MetaTitle : old('MetaTitle') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="MetaKeywords">MetaKeywords</label>
                                        <input type="text" id="MetaKeywords" class="form-control"
                                            placeholder="Board and Train Programs | Mohit Minerals" name="MetaKeywords"
                                            value="{{ isset($Service->MetaKeywords) ? $Service->MetaKeywords : old('MetaKeywords') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="SamllDescription">MetaDescriptions</label>
                                        <input type="text" id="MetaDescriptions" class="form-control"
                                            placeholder="Board and Train Programs | Mohit Minerals"
                                            name="MetaDescriptions"
                                            value="{{ isset($Service->MetaDescriptions) ? $Service->MetaDescriptions : old('MetaDescriptions') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                    <div class="col-md-12 fv-plugins-icon-container">
                                        <label class="form-label" for="MetaSchema">MetaSchema</label>
                                        <input type="text" id="MetaSchema" class="form-control" placeholder=""
                                            name="MetaSchema"
                                            value="{{ isset($Service->MetaSchema) ? $Service->MetaSchema : old('MetaDescriptions') }}" />
                                        <div
                                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="form row">
                                    <div class="col-12" style="margin-top: 10px;">
                                        <hr class="mt-0" />
                                        <h6 class="mt-2">Available Industry</h6>
                                        <hr class="mt-0" />
                                    </div>
                                    @foreach ($Industry as $key => $item)
                                        <div class="col-md-3 fv-plugins-icon-container">
                                            <div class="form-check mt-3">
                                                @php
                                                    $checked = in_array($item->IndustryID, $ServiceIndustry ?? []);
                                                @endphp
                                                <input class="form-check-input" name="IndustrykBox[]" type="checkbox"
                                                    value="{{ $item->IndustryID }}" id="defaultCheck{{ $key + 1 }}"
                                                    {{ $checked ? 'checked' : '' }}>
                                                <label class="form-check-label" for="defaultCheck{{ $key + 1 }}">
                                                    {{ $item->IndustryName }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            @if (isset($Service->ServiceID))
                                <button type="submit" name="UpdateButton" class="btn btn-primary"
                                    formaction="{{ url('/mohit-minerals-admin/addupd-service/' . $Service->ServiceID) }}">Update</button>
                            @else
                                <button type="submit" name="submitButton" class="btn btn-primary"
                                    formaction="/mohit-minerals-admin/addupd-service">Submit</button>
                            @endif
                            <a href="/mohit-minerals-admin/manage-service" class="btn btn-dark">Back</a>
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
            var val = '/mohit-minerals-admin/manage-service';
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
                    //     var Url = $('#ServiceName').val().replace(" ", "-");
                    //     $('#ServiceNameURL').val(Url.replace(" ", "-").toLowerCase())
                    // });
                    $('#ServiceName').keyup(function() {
                        var inputValue = $(this).val();
                        var urlFriendlyVal = generateURLFriendly(inputValue);
                        $('#ServiceNameURL').val(urlFriendlyVal);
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
                        ServiceName: {
                            required: true
                        },
                        ServiceNameURL: {
                            required: true
                        }
                    },
                    messages: {
                        ServiceName: {
                            required: "Please enter title."
                        },
                        ServiceNameURL: {
                            required: "Please enter title url."
                        }
                    }
                });
            } else {
                $("#formValidationExamples").validate({
                    rules: {
                        ServiceName: {
                            required: true
                        },
                        ServiceNameURL: {
                            required: true
                        },
                        ServiceImage: {
                            required: true
                        },
                        ServiceBanner: {
                            required: true
                        }
                    },
                    messages: {
                        ServiceNameURL: {
                            required: "Please enter title."
                        },
                        ServiceNameURL: {
                            required: "Please enter title url."
                        },
                        ServiceImage: {
                            required: "Please choose image."
                        },
                        ServiceBanner: {
                            required: "Please choose banner."
                        }
                    }
                });
            }
        });
    </script>
@endsection
