@extends('layouts.adminMaster')
@section('title')
    Mohit Minerals| Manage Services : Administrator
@endsection
@section('content')
    @php
        $PageID = 6;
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
        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        <div class="card-datatable table-responsive">
            <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                <div class="card-header flex-column flex-md-row">
                    <div class="head-label text-center">
                        <h5 class="card-title mb-0">Manage Service Data</h5>
                    </div>
                    <div class="dt-action-buttons text-end pt-3 pt-md-0">
                        <div class="dt-buttons">
                            <a href="/mohit-minerals-admin/manage-service"
                                class="dt-button buttons-collection btn btn-label-primary me-2 reset_data" tabindex="0"
                                aria-controls="DataTables_Table_0">
                                <span class="d-none d-sm-inline-block">Reset</span></span>
                            </a>
                            @if ($Service->isEmpty())
                                @if ($canAdd)
                                    <a href="/mohit-minerals-admin/addupd-service"
                                        class="dt-button create-new btn btn-primary" tabindex="0"
                                        aria-controls="DataTables_Table_0">
                                        <span><i class="bx bx-plus me-sm-1"></i> <span
                                                class="d-none d-sm-inline-block">Create New Service</span></span>
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row">
                    <form enctype="multipart/form-data" method="get" style="display: flex;">
                        <div class="col-sm-12 col-md-2">
                            <div class="dataTables_length" id="DataTables_Table_0_length">
                                <label>
                                    Show
                                    <select role="PageSize" id="PageSize" name="PageSize" aria-controls="PageSize"
                                        class="form-select">
                                        <option value="25"
                                            {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 25 ? 'selected' : '' }}>25
                                        </option>
                                        <option value="50"
                                            {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 50 ? 'selected' : '' }}>50
                                        </option>
                                        <option value="75"
                                            {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 75 ? 'selected' : '' }}>75
                                        </option>
                                        <option value="100"
                                            {{ isset($_GET['PageSize']) && $_GET['PageSize'] == 100 ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                    entries
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-2">
                            <div class="dataTables_length" id="DataTables_Table_0_length">
                                <select role="ActiveStatus" id="ActiveStatus" name="ActiveStatus"
                                    aria-controls="ActiveStatus" class="form-select">
                                    <option value="">Select Status</option>
                                    <option value="1"
                                        {{ isset($_GET['ActiveStatus']) && $_GET['ActiveStatus'] == 1 ? 'selected' : '' }}>
                                        Active</option>
                                    <option value="0"
                                        {{ isset($_GET['ActiveStatus']) && $_GET['ActiveStatus'] == 0 ? 'selected' : '' }}>
                                        In Active</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-8 d-flex justify-content-center justify-content-md-end">
                            <div id="DataTables_Table_0_filter" class="dataTables_length" style="display: flex;">
                                <input type="search" id="search" name="search" class="form-control"
                                    placeholder="Search Keyword" aria-controls="DataTables_Table_0"
                                    value="{{ old('search') }}" />
                                <button id="data_Filter" class="dt-button create-new btn btn-primary"
                                    style="margin-left: 10px;">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
                @if ($Service->isEmpty())
                    <div class="alert alert-danger" role="alert">Record Not Found</div>
                @else
                    <form id="updateDisplayOrderForm" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="dt-buttons" style="text-align: right; margin-bottom: 10px;margin-right: 29px;">
                            @if ($canEdit)
                                <button formaction="{{ url('/mohit-minerals-admin/display-order-service') }}" type="submit"
                                    class="dt-button create-new btn btn-primary" tabindex="0"
                                    aria-controls="DataTables_Table_0">
                                    <span><span class="d-none d-sm-inline-block">Update Display Order</span></span>
                                </button>
                            @endif
                            @if ($canAdd)
                                <a href="/mohit-minerals-admin/addupd-service" class="dt-button create-new btn btn-primary"
                                    tabindex="0" aria-controls="DataTables_Table_0">
                                    <span><i class="bx bx-plus me-sm-1"></i><span class="d-none d-sm-inline-block">Create
                                            New</span></span>
                                </a>
                            @endif
                        </div>
                        <table class="datatables-basic table border-top dataTable no-footer dtr-column"
                            id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info" style="width: 1274px;">
                            <thead>
                                <tr>
                                    <th class="control sorting_disabled dtr-hidden" aria-label="">S.No.</th>
                                    <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0"
                                        rowspan="1" colspan="1" style="width: 284px;"
                                        aria-label="Name: activate to sort column ascending">Name</th>
                                    {{-- <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 284px;" aria-label="Name: activate to sort column ascending">Banner</th> --}}
                                    <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0"
                                        rowspan="1" colspan="1" style="width: 284px;"
                                        aria-label="Name: activate to sort column ascending">Display Order</th>
                                    <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0"
                                        rowspan="1" colspan="1" style="width: 127px;"
                                        aria-label="Status: activate to sort column ascending">Status</th>
                                    @if ($canEdit)
                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 77px;"
                                            aria-label="Edit">Edit</th>
                                    @endif
                                    @if ($canDelete)
                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 77px;"
                                            aria-label="Delete">Delete</th>
                                    @endif
                                    <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0"
                                        rowspan="1" colspan="1" style="width: 284px;"
                                        aria-label="Phone: activate to sort column ascending">Create On</th>
                                    <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0"
                                        rowspan="1" colspan="1" style="width: 284px;"
                                        aria-label="Phone: activate to sort column ascending">Update On</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Service as $data)
                                    <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }}">
                                        <td class="control" tabindex="0">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex justify-content-start align-items-center user-name">
                                                <div class="avatar-wrapper">
                                                    <div class="avatar me-2">
                                                        <div class='avatar me-2'>
                                                            <img src="{{ asset('BackEndImage/ServiceImage/' . $data->ServiceImage) }}"
                                                                alt="{{ $data->ServiceName }}" class='rounded-circle' />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="emp_name text-truncate">{{ $data->ServiceName }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="hidden" name="display_order[]" value="{{ $data->ServiceID }}">
                                            <input type="text" name="txtDisplayOrder[]" id="txtDisplayOrder"
                                                value="{{ $data->DisplayOrder }}" class="form-control"
                                                style=" width: 46px; ">
                                        </td>
                                        @if ($data->ActiveStatus == 1)
                                            <td><span class="badge bg-label-success">Active</span></td>
                                        @else
                                            <td><span class="badge bg-label-danger">Inactive</span></td>
                                        @endif
                                        @if ($canEdit)
                                            <td><a href="{{ url('/mohit-minerals-admin/addupd-service?id=' . $data->ServiceID) }}"
                                                    class="btn btn-sm btn-icon item-edit"><i class="bx bxs-edit"></i></a>
                                            </td>
                                        @endif
                                        @if ($canDelete)
                                            <td>
                                                <button
                                                    formaction="{{ url('/mohit-minerals-admin/manage-service-delete/' . $data->ServiceID) }}"
                                                    type="submit" class="btn btn-sm btn-icon item-edit"
                                                    onclick="return confirm('Are you sure you want to delete this record?')"><i
                                                        class="bx bxs-box"></i></button>
                                            </td>
                                        @endif
                                        <td style="font-size: 14px;">
                                            {{ \Carbon\Carbon::parse($data->CreatedOn)->format('d M Y, h:i A') }}<br /> By
                                            {{ $data->CreatedBy }}</td>
                                        <td style="font-size: 14px;">
                                            @if ($data->UpdatedBy)
                                                {{ \Carbon\Carbon::parse($data->UpdatedOn)->format('d M Y, h:i A') }}<br />
                                                By {{ $data->UpdatedBy }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            {{ $Service->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script type="text/javascript">
        if (location.search == "") {
            $('.reset_data').addClass('d-none');
        } else {
            $('.reset_data').removeClass('d-none');
        }
        $(function() {
            $("#PageSize").change(function() {
                //alert($('option:selected', this).text());
                $('#data_Filter').trigger('click');
            });
            $("#ActiveStatus").change(function() {
                //alert($('option:selected', this).text());
                $('#data_Filter').trigger('click');
            });
            $('#data_Filter').on('click', function() {
                //alert('dddd')
            });
        });
    </script>
@endsection
