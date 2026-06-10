@extends('layouts.adminMaster')
@section('title')
    Mohit Minerals | Manage Static Page : Administrator
@endsection
@section('content')
    @php
        $PageID = 20;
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
                        <h5 class="card-title mb-0">Manage Static Page Data</h5>
                    </div>
                    <div class="dt-action-buttons text-end pt-3 pt-md-0">
                        <div class="dt-buttons">
                            <a href="/mohit-minerals-admin/manage-static-page"
                                class="dt-button buttons-collection btn btn-label-primary me-2 reset_data" tabindex="0"
                                aria-controls="DataTables_Table_0">
                                <span class="d-none d-sm-inline-block">Reset</span></span>
                            </a>
                            @if ($canAdd)
                                <a href="/mohit-minerals-admin/addupd-static-page" class="dt-button create-new btn btn-primary"
                                    tabindex="0" aria-controls="DataTables_Table_0">
                                    <span><i class="bx bx-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Create
                                            New
                                            Page</span></span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row" style="display:none">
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
                        <div class="col-sm-12 col-md-10 d-flex justify-content-center justify-content-md-end">
                            <div id="DataTables_Table_0_filter" class="dataTables_length" style="display: flex;">
                                <input type="search" id="search" name="search" class="form-control"
                                    placeholder="Search Keyword" aria-controls="DataTables_Table_0"
                                    value="{{ request('search', old('search')) }}" />
                                <button id="data_Filter" class="dt-button create-new btn btn-primary"
                                    style="margin-left: 10px;">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
                @if ($StaticPage->isEmpty())
                    <div class="alert alert-danger" role="alert">Record Not Found</div>
                @else
                    <table class="datatables-basic table border-top dataTable no-footer dtr-column"     id="DataTables_Table_0"
                        aria-describedby="DataTables_Table_0_info" style="width: 1274px;">
                        <thead>
                            <tr>
                                <th class="control sorting_disabled dtr-hidden" aria-label="" style="width:150px;">S.No.
                                </th>
                                <th class="sorting_disabled" tabindex="0" aria-controls="DataTables_Table_0"
                                    rowspan="1" colspan="1" style="width:350px;"
                                    aria-label="Name: activate to sort column ascending">Name</th>

                                @if ($canEdit)
                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 77px;"
                                        aria-label="Edit">Edit</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($StaticPage as $data)
                                <tr class="{{ $loop->iteration % 2 === 1 ? 'even' : 'odd' }}">
                                    <td class="control" tabindex="0">{{ $loop->iteration }}</td>
                                    <td class="control" tabindex="0">{{ $data->StaticPageName }}</td>
                                   
                                    @if ($canEdit)
                                        <td><a href="{{ url('/mohit-minerals-admin/addupd-static-page?id=' . $data->StaticPageID) }}"
                                                class="btn btn-sm btn-icon item-edit"><i class="bx bxs-edit"></i></a></td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="row">
                        {{ $StaticPage->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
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
            $('#data_Filter').on('click', function() {
                //alert('dddd')
            });
        });
    </script>
@endsection
