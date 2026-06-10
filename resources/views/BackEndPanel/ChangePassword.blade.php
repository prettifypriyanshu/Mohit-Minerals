@extends('layouts.adminMaster')
@section('title')
Mohit Minerals | Change Password: Administrator
@endsection
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            @if (Session::has('fail'))
                <div class="alert alert-danger" role="alert">{{ session('fail') }}</div>
            @elseif (Session::has('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif
            <h5 class="card-header">Change Password</h5>
            <div class="card-body">
                <form id="ChangePasswordformValidation" action="{{url('/')}}/mohit-minerals-admin/change-password" name="formValidationExamples" method="post" class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework browser-default-validation">
                    {{ csrf_field() }}
                    <div class="col-md-6 fv-plugins-icon-container">
                        <label class="form-label" for="oldPassword">*Old Password</label>
                        <input type="text" id="oldPassword" class="form-control @error('oldPassword') is-invalid @enderror" placeholder="Please enter old password" name="oldPassword" value="{{old('oldPassword')}}" />
                        @error('oldPassword')
                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter old password.</div>
                        @enderror
                    </div>
                    <div class="col-md-6 fv-plugins-icon-container">
                        <label class="form-label" for="newPassword">*New Password</label>
                        <input type="text" id="newPassword" class="form-control @error('newPassword') is-invalid @enderror" placeholder="Please enter new password" name="newPassword" value="{{old('newPassword')}}" />
                        @error('newPassword')
                            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter new password.</div>
                        @enderror
                    </div>
                    <div class="col-md-6 fv-plugins-icon-container">
                        <label class="form-label" for="newPassword_confirmation">*Confirm password</label>
                        <input type="text" id="newPassword_confirmation" class="form-control @error('newPassword_confirmation') is-invalid @enderror" placeholder="Please enter confirm password" name="newPassword_confirmation" value="{{old('newPassword_confirmation')}}" />
                        @error('newPassword_confirmation')
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback" style="display:block;">Please enter confirm password.</div>
                        @enderror
                    </div>
                    <div class="col-6 fv-plugins-icon-container" style="margin-top: 43px;">
                        <button type="submit" name="a" class="btn btn-primary">Update</button>
                        <a href="/mohit-minerals-admin/home" class="btn btn-dark">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.js"></script>
<script type="text/javascript">
$(function() {
    $("#ChangePasswordformValidation").validate(
    {
        rules:  {
            oldPassword:
            {
                required: true
            },
            newPassword:
            {
                required: true
            },
            newPassword_confirmation:
            {
                required: true
            }
        },
        messages: {
            oldPassword:
            {
                required: "Please enter old password."
            },
            newPassword:
            {
                required: "Please enter new password."
            },
            newPassword_confirmation:
            {
                required: "Please enter Confirm password."
            }
        }
    });
});
</script>
@endsection
