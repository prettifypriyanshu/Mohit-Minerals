@extends('layouts.adminMaster')
@section('title')
Mohit Minerals| Dashboard : Administrator
@endsection
@section('content')
<div class="card">
    @if(session('Permission'))
        <div class="alert alert-danger" role="alert">{{ session('Permission') }}</div>
    @endif
    <h5 class="card-header">Dashboard</h5>
    <div class="row">
        <div class="col-lg-8 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Welcome Mohit Minerals! 🎉</h5>
                            <p class="mb-4">Delivering trusted solutions across coal, logistics, mining, and real estate with a commitment to growth, reliability, and long-term value.</p>
                            <a href="/" class="btn btn-sm btn-outline-primary" target="_blank">View Website</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="../admin-assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 order-1">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <a href="/mohit-minerals-admin/manage-category">
                                    <div class="avatar flex-shrink-0">
                                        <i class="rounded bx bx-buildings"></i>
                                    </div>
                                </a>
                            </div>
                            <span class="fw-medium d-block mb-1">Total</span>
                            <h3 class="card-title mb-2">{{ isset($TotalBlogRows) ? $TotalBlogRows: 0 }}</h3>
                            <small class="text-success fw-medium"><i class="bx bx-up-arrow-alt"></i>Blogs</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <a href="/mohit-minerals-admin/manage-service">
                                    <div class="avatar flex-shrink-0">
                                        <i class="rounded bx bx bxs-buildings"></i>
                                    </div>
                                </a>
                            </div>
                            <span>Total</span>
                            <h3 class="card-title text-nowrap mb-1">{{ isset($TotalProjectRows) ? $TotalProjectRows: 0 }}</h3>
                            <small class="text-success fw-medium"><i class="bx bx-up-arrow-alt"></i>Service</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-md-8 col-lg-12 order-3 order-md-2">
            <div class="card">
                <div class="card-datatable table-responsive">
                    <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                        <div class="card-header flex-column flex-md-row">
                            <div class="head-label text-center"><h5 class="card-title mb-0">Recent Visitor Inquiry ({{ isset($TotalEnquiryRows) ? $TotalEnquiryRows: 0 }})</h5></div>
                            <a href="/mohit-minerals-admin/manage-contact-us" class="dt-button create-new btn btn-primary" tabindex="0" aria-controls="DataTables_Table_0" style="text-align: right;">
                                <span class="d-none d-sm-inline-block">View All</span></span>
                            </a>
                        </div>
                    </div>
                    <table class="datatables-basic table border-top dataTable no-footer dtr-column collapsed" id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info" style="width: 1274px;">
                        <thead>
                            <tr>
                                <th class="control sorting_disabled dtr-hidden" aria-label="">S.No.</th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 284px;" aria-label="Name: activate to sort column ascending">Name</th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Email</th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Phone</th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Enquiry</th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Posted Date</th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php
                            use Carbon\Carbon;
                        @endphp
                        @foreach($Contact as $data)
                            <tr class="odd">
                                <td class="control" tabindex="0">{{ $loop->iteration }}</td>
                                @php
                                    $firstLetterFirstName = substr($data->FullName, 0, 1);
                                    // Find the position of the space
                                    $spacePosition = strpos($data->FullName, ' ');
                                    // Get the first letter of the last name
                                    $firstLetterLastName = substr($data->FullName, $spacePosition + 1, 1);
                                    // Combine the first letters
                                    $firstLetters = $firstLetterFirstName . $firstLetterLastName;
                                @endphp
                                <td>
                                    <div class="d-flex justify-content-start align-items-center user-name">
                                        <div class="avatar-wrapper">
                                            <div class="avatar me-2 modal-open" data-bs-target="#{{ $data->_id }}">
                                                <span class="avatar-initial rounded-circle bg-label-dark">{{ $firstLetters }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="emp_name text-truncate">{{ $data->FullName }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $data->EmailID }}</td>
                                <td>{{ $data->PhoneNo }}</td>
                                <td>{{ $data->EnquiryType }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->PostedDate)->format('D d M Y') }}</td>
                                <td>
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-primary modal-open" data-bs-target="#{{ $data->ContactID }}">Show</button>
                                        <div class="modal fade msg_show" data-id="#{{ $data->ContactID }}" tabindex="-1" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalCenterTitle">{{ $data->EnquiryType }}, Posted on  {{ \Carbon\Carbon::parse($data->PostedDate)->format('D d M Y') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><b>Full Name</b> : {{$data->FullName}}</p>
                                                       @if(!empty($data->EmailID) && $data->EmailID !='')
                                                        <p><b>Email ID</b> : {{$data->EmailID}}</p>
                                                        @endif
                                                        <p><b>Phone No.</b> : {{$data->PhoneNo}}</p>
                                                        @if(!empty($data->Subject) && $data->Subject !='')
                                                        <p><b>Subject.</b> : {{$data->Subject}}</p>
                                                        @endif
                                                        @if(!empty($data->Message) && $data->Message !='')
                                                        <p><b>Message.</b> : {{$data->Message}}</p>
                                                        @endif
                                                        <p><b>Enquiry Type.</b> : {{$data->EnquiryType}}</p>
                                                        <p><b>Enquiry For.</b> : {{$data->EnquiryFor}}</p>
                                                        <p><b>Url</b> : <a href="{{$data->PageName}}" target="_blank">{{$data->PageName}}</a></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="../admin-assets/js/ui-popover.js"></script>
<script type="text/javascript">
    $(function(){
        $('.modal-open').on('click', function(e){
            e.preventDefault();
            var mod = $(this).attr('data-bs-target');
            var s = "<div class='modal-backdrop fade show'></div>"
            //modal fade
            $('.msg_show[data-id="' + mod + '"]').addClass('show').show();
            $(".over_lay").append(s);
        })
        $('.btn-close').on('click', function(e){
            e.preventDefault();
            $(this).parents('.modal').removeClass('show').hide();
            $(".over_lay").html(" ");
        })
    })
    if(location.search == "") {
        $('.reset_data').addClass('d-none');
    }
    else{
        $('.reset_data').removeClass('d-none');
    }
   $(function () {
        $("#PageSize").change(function() {
            //alert($('option:selected', this).text());
            $('#data_Filter').trigger('click');
        });
        $("#EnquiryType").change(function() {
            //alert($('option:selected', this).text());
            $('#data_Filter').trigger('click');
        });
        $('#data_Filter').on('click', function(){
            //alert('dddd')
        });
    });
</script>
@endsection
