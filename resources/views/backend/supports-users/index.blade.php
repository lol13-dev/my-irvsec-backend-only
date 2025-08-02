@extends ('backend.layouts.app', ['title' => 'Supports Page | '])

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
                    <a href="{{ route ('backend.supports-users.create') }}" class="text-white">Create Data</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Comments</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($supports as $support)
                        <tr>
                            <td>{{ $supports->firstItem() + $loop->index }}</td>
                            <td>{{ $support->first_name }}</td>
                            <td>{{ $support->last_name }}</td>
                            <td>{{ $support->email }}</td>
                            <td>{{ $support->comments }}</td>
                            <td>
                                <a href="{{ route ('backend.supports-users.edit', $support->id) }}" class="btn btn-sm btn-primary"> <i class="fa-solid fa-pencil"></i> Edit</a>
                                <form action="{{ route ('backend.supports-users.destroy', $support->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm ('Yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger">
                                       <i class="fa-solid fa-triangle-exclamation"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">No support message found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection