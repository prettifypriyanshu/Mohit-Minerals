@extends('layouts.adminMaster')
@section('title')
Mohit Minerals| Manage Enquiry : Administrator
@endsection
@section('content')
@php
    $PageID = 4;
    $canAdd = false;
    $canEdit = false;
    $canDelete = false;
    if ((int) Session::get('loginID') === 1) {
        $canAdd = true;
        $canEdit = true;
        $canDelete = true;
    } else {
        $permission = DB::table('mst_pageuserpermission')
            ->where('PageID', $PageID)
            ->where('RoleID', Session::get('loginID'))
            ->where('ActiveStatus', 1)
            ->first();

        if ($permission) {
            $canAdd = (int) $permission->AddOnly === 1;
            $canEdit = (int) $permission->ModifiedOnly === 1;
            $canDelete = (int) $permission->DeleteOnly === 1;
        }
    }
@endphp
<div class="card">
    @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    <div class="card-datatable table-responsive">
        <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
            <div class="card-header flex-column flex-md-row">
                <div class="head-label text-center"><h5 class="card-title mb-0">Manage Contact Enquiry</h5></div>
                <div class="dt-action-buttons text-end pt-3 pt-md-0">
                    <div class="dt-buttons">
                        <a href="/mohit-minerals-admin/manage-contact-us" class="dt-button create-new btn btn-primary reset_data" tabindex="0" aria-controls="DataTables_Table_0">
                            <span><i class="bx bx-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Reset</span></span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <form enctype="multipart/form-data" method="get" style="display: flex;">
                    <div class="col-sm-12 col-md-2">
                        <div class="dataTables_length" id="DataTables_Table_0_length">
                            <label>
                                Show
                                <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize" class="form-select">
                                    <option value="25" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 50 ? 'selected' : '' }}>50</option>
                                    <option value="75" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 75 ? 'selected' : '' }}>75</option>
                                    <option value="100" {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                entries
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <div class="dataTables_length" id="DataTables_Table_0_length">
                            <select role="EnquiryType" id="EnquiryType" name="EnquiryType" aria-controls="EnquiryType" class="form-select">
                                <option value="" >Select Type</option>
                                @foreach($EnquiryTypes as $EnquiryType)
                                    <option value="{{ $EnquiryType->EnquiryType }}"
                                        @if (isset($_GET['EnquiryType']) && $_GET['EnquiryType'] == $EnquiryType->EnquiryType)
                                            selected
                                        @endif
                                    >
                                        {{ $EnquiryType->EnquiryType }}
                                    </option>
                                @endforeach
                            </select>
                            <button id="data_Filter" class="dt-button create-new btn btn-primary" style="margin-left: 10px; display: none;">Search</button>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <div class="dataTables_length" id="DataTables_Table_0_length">
                            <select role="EnquiryFor" id="EnquiryFor" name="EnquiryFor" aria-controls="EnquiryFor" class="form-select">
                                <option value="">Select For</option>
                                @foreach($EnquiryFors as $EnquiryFor)
                                    <option value="{{ $EnquiryFor->EnquiryFor }}"
                                        @if (isset($_GET['EnquiryFor']) && $_GET['EnquiryFor'] == $EnquiryFor->EnquiryFor)
                                            selected
                                        @endif
                                    >
                                        {{ $EnquiryFor->EnquiryFor }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            @if ($Contact->isEmpty())
                <div class="alert alert-danger" role="alert">Record Not Found</div>
            @else
                <table class="datatables-basic table border-top dataTable no-footer dtr-column" id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info" style="width: 1274px;">
                    <thead>
                        <tr>
                            <th class="control sorting_disabled dtr-hidden" aria-label="">S.No.</th>
                            <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 284px;" aria-label="Name: activate to sort column ascending">Name</th>
                            <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Email</th>
                            <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Phone</th>
                            <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Enquiry</th>
                            <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Posted Date</th>
                            <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 127px;" aria-label="Status: activate to sort column ascending">Message</th>
                            @if($canDelete)
                                <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 77px;" aria-label="Delete">Delete</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($Contact as $data)
                        <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }}">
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
                                            <div class="avatar me-2 modal-open" data-bs-target="#{{ $data->ContactID }}">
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
                                <td>{{ date('d-m-Y', strtotime($data->PostedDate)) }}</td>
                                <td>
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-primary modal-open" data-bs-target="#{{ $data->ContactID }}">Show</button>
                                        <div class="modal fade msg_show" data-id="#{{ $data->ContactID }}" tabindex="-1" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalCenterTitle">{{ $data->EnquiryType }}, Posted on  {{$data->PostedDate}}</h5>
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
                                @if($canDelete)
                                    <td>
                                        <form action="{{url('/mohit-minerals-admin/manage-contact-us-delete/'.$data->ContactID)}}" method="POST">
                                            {{ csrf_field() }}
                                            {{ method_field('DELETE') }}
                                            <button type="submit" class="btn btn-sm btn-icon item-edit" onclick="return confirm('Are you sure you want to delete this record?')"><i class="bx bxs-box"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="row">
                    {{$Contact->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
<div class="over_lay"></div>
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
        $("#EnquiryFor").change(function() {
            //alert($('option:selected', this).text());
            $('#data_Filter').trigger('click');
        });
        $('#data_Filter').on('click', function(){
            //alert('dddd')
        });
    });
</script>
@endsection
