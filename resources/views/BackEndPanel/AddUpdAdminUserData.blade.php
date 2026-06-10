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
            <h5 class="card-header">Add/Update User Data</h5>
            <form id="formValidationExamples" name="formValidationExamples" method="post" class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation" enctype="multipart/form-data">
                {{ csrf_field() }}
                @if (isset($User->loginID))
                    {{ method_field('PUT') }}
                @endif
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="Blog_data" role="tabpanel">
                        <div class="card-body">
                            <div class="form row">
                                <div class="col-md-4 fv-plugins-icon-container">
                                    <label class="form-label" for="FullName">*Full Name</label>
                                    <input type="text" id="FullName" class="form-control autosuggest @error('FullName') is-invalid @enderror" placeholder="Mohit Minerals" name="FullName" value="{{ isset($User->FullName) ? $User->FullName : old('FullName') }}" />
                                    @error('FullName')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title.</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 fv-plugins-icon-container">
                                    <label class="form-label" for="EmailID">*Email</label>
                                    <input type="text" id="EmailID" class="form-control autosuggest @error('EmailID') is-invalid @enderror" placeholder="mohitminerals@info.com" name="EmailID" value="{{ isset($User->EmailID) ? $User->EmailID : old('EmailID') }}" />
                                    @error('EmailID')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title.</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 fv-plugins-icon-container">
                                    <label class="form-label" for="PhoneNumber">*Email</label>
                                    <input type="text" id="PhoneNumber" class="form-control autosuggest @error('PhoneNumber') is-invalid @enderror" placeholder="9999999990" name="PhoneNumber" value="{{ isset($User->PhoneNumber) ? $User->PhoneNumber : old('PhoneNumber') }}" />
                                    @error('PhoneNumber')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title.</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 fv-plugins-icon-container">
                                    <label class="form-label" for="ProfileImage">Profile Image</label>
                                    <input type="file" class="form-control @error('ProfileImage') is-invalid @enderror" name="ProfileImage" id="ProfileImage" accept="image/png, image/gif, image/jpeg">
                                    <span style="font-size:11px; color: Red;">(Image Size 385px X 263px)</span>
                                    @error('ProfileImage')
                                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Choose image to upload.</div>
                                    @enderror
                                </div>
                                <div class="col-md-2 fv-plugins-icon-container" style="display: flex; justify-content: center; align-items: center;">
                                    @if (isset($User->loginID) && $User->ProfileImage != "")
                                        <img src="../BackEndImage/ProfileImage/{{ $User->ProfileImage }}" alt="{{ $User->UserName }}" title="{{ $User->UserName }}" height="50" />
                                    @endif
                                </div>
                                <div class="col-md-3 fv-plugins-icon-container">
                                    <div class="form-check" style="margin-top: 36px;margin-bottom:0rem">
                                        <label class="form-check-label" for="ActiveStatus">Status(Active/Inactive)</label>
                                        <input type="checkbox" class="form-check-input" id="ActiveStatus" name="ActiveStatus" {{ isset($User->ActiveStatus) && $User->ActiveStatus == 1 ? 'checked' : '' }}>
                                    </div>
                                </div>
                                @if (isset($User->loginID))
                                    <div class="col-12">
                                        <h6 class="mt-2">Log-In Credentials Info</h6>
                                        <hr class="mt-0" />
                                    </div>
                                    <div class="col-md-4 fv-plugins-icon-container">
                                        <label class="form-label" for="UserName">*Full Name</label>
                                        <input type="text" id="UserName" class="form-control autosuggest @error('UserName') is-invalid @enderror" placeholder="Surinder Saini" name="UserName" value="{{ isset($User->UserName) ? $User->UserName : old('UserName') }}" readonly/>
                                        @error('UserName')
                                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 fv-plugins-icon-container">
                                        <label class="form-label" for="Passwords">*Full Name</label>
                                        <input type="text" id="Passwords" class="form-control autosuggest @error('Passwords') is-invalid @enderror" placeholder="Surinder Saini" name="Passwords" value="{{ isset($User->Passwords) ? $User->Passwords : old('Passwords') }}" />
                                        @error('Passwords')
                                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter title.</div>
                                        @enderror
                                    </div>
                                @endif
                                <div class="col-12 mt-3">
                                    <hr class="mt-0" />
                                    <h6 class="mt-2">Activity Permission</h6>
                                    <hr class="mt-0" />
                                </div>
                                <div class="col-md-12 fv-plugins-icon-container">
                                    <table class="datatables-basic table border-top dataTable no-footer dtr-column" id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info" style="width: 1391px;">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="control sorting_disabled dtr-hidden remove_modification_delete" rowspan="1" colspan="1" style="width: 0px; display: none;" aria-label=""></th>
                                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width:300px; color: #fff;" aria-label="Name: activate to sort column ascending">Page Name</th>
                                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width:100px; color: #fff;" aria-label="Email: activate to sort column ascending">Read</th>
                                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width:100px; color: #fff;" aria-label="Status: activate to sort column ascending">Add</th>
                                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width:100px; color: #fff;" aria-label="Date: activate to sort column ascending">Edit</th>
                                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width:100px; color: #fff;" aria-label="Date: activate to sort column ascending">Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($PagesModel as $item)
                                                @php
                                                    $perm = $PageUserPermission->get($item->PageID);
                                                @endphp

                                                <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }}">
                                                    <td style="{{ in_array($item->PageID, [2]) ? 'display:none;' : '' }}">{{ $item->PageName }}</td>

                                                    {{-- READ --}}
                                                    <td>
                                                        <input type="checkbox"
                                                            name="permission[{{ $item->PageID }}][read]"
                                                            class="form-check-input"
                                                            {{ ($perm && $perm->ReadOnly == 1) ? 'checked' : '' }} style="{{ in_array($item->PageID, [2]) ? 'display:none;' : '' }}">
                                                    </td>

                                                    {{-- ADD --}}
                                                    <td>
                                                        <input type="checkbox"
                                                            name="permission[{{ $item->PageID }}][add]"
                                                            class="form-check-input"
                                                            {{ ($perm && $perm->AddOnly == 1) ? 'checked' : '' }} style="{{ in_array($item->PageID, [1,4,2, 5]) ? 'display:none;' : '' }}">
                                                    </td>

                                                    {{-- EDIT --}}
                                                    <td>
                                                        <input type="checkbox"
                                                            name="permission[{{ $item->PageID }}][edit]"
                                                            class="form-check-input"
                                                            {{ ($perm && $perm->ModifiedOnly == 1) ? 'checked' : '' }} style="{{ in_array($item->PageID, [1, 4,2]) ? 'display:none;' : '' }}">
                                                    </td>

                                                    {{-- DELETE --}}
                                                    <td>
                                                        <input type="checkbox" name="permission[{{ $item->PageID }}][delete]"
                                                            class="form-check-input"
                                                            {{ ($perm && $perm->DeleteOnly == 1) ? 'checked' : '' }} style="{{ in_array($item->PageID, [1, 5,2]) ? 'display:none;' : '' }}">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        @if (isset($User->loginID))
                            <button type="submit" name="UpdateButton" class="btn btn-primary" formaction="{{url('/mohit-minerals-admin/add-upd-user-list/'.$User->loginID)}}">Update</button>
                        @else
                            <button type="submit" name="submitButton" class="btn btn-primary" formaction="/mohit-minerals-admin/add-upd-user-list">Submit</button>
                        @endif
                        <a href="/mohit-minerals-admin/manage-user-list" class="btn btn-dark">Back</a>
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
        var val = '/mohit-minerals-admin/manage-user-list';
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
$(function () {

    $("#formValidationExamples").validate({
        rules: {
            FullName: {
                required: true,
                minlength: 3
            },
            EmailID: {
                required: true,
                email: true
            },
            PhoneNumber: {
                required: true,
                digits: true,
                minlength: 10,
                maxlength: 10
            }
        },
        messages: {
            FullName: {
                required: "Please enter full name.",
                minlength: "Name must be at least 3 characters."
            },
            EmailID: {
                required: "Please enter email.",
                email: "Please enter a valid email address."
            },
            PhoneNumber: {
                required: "Please enter phone number.",
                digits: "Only numbers allowed.",
                minlength: "Phone number must be 10 digits.",
                maxlength: "Phone number must be 10 digits."
            }
        }
    });

});
</script>
@endsection
