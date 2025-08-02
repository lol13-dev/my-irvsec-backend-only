@extends ('backend.layouts.app', ['title' => 'Template Page'])

@section ('content')


<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Template</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="btn btn-primary">
                    <a href="{{ route ('backend.template.create') }}" class="text-white">Create Data</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Unknown</th>
                            <th>Unknown</th>
                            <th>Unknown</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Loading...</td>
                            <td>Loading...</td>
                            <td>Loading...</td>
                            <td>Loading...</td>
                            <td>
                                <a href="{{ route ('backend.template.edit') }}" class="btn btn-sm btn-primary"> <i class="fa-solid fa-pencil"></i> Edit</a>
                                <form action="" style="display: inline;">
                                    <button onclick="return confirm ('HA? Yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger">
                                       <i class="fa-solid fa-triangle-exclamation"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection