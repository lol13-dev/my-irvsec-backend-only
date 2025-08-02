@extends ('backend.layouts.app', ['title' => 'Create Support Users | '])

@section('content')
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-6 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Edit Data </h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" action="{{ route ('backend.supports-users.store') }}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="first-name-vertical">First Name</label>
                                                <input type="text" id="first-name-vertical"
                                                    class="form-control @error('first_name') is-invalid @enderror"
                                                    name="first_name" placeholder="First Name">
                                                @error('first_name')
                                                    <div class="text-danger text-start">
                                                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="last-name-vertical">Last Name</label>
                                                <input type="text" id="last-name-vertical"
                                                    class="form-control @error('last_name') is_invalid @enderror"
                                                    name="last_name" placeholder="Last Name">
                                                @error('last_name')
                                                    <div class="text-danger text-start">
                                                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="contact-info-vertical">Email</label>
                                                <input type="email" id="contact-info-vertical" class="form-control @error ('email') is-invalid @enderror"
                                                    name="email" placeholder="Email">
                                                @error('email')
                                                <div class="text-danger text-start">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="comments-vertical">Comments</label>
                                                <input type="text" id="comments-vertical" class="form-control @error ('comments') is-invalid @enderror"
                                                    name="comments" placeholder="Comments">
                                                @error('comments')
                                                <div class="text-danger text-start">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary me-1 mb-1">CREATE</button>
                                            <a href="{{ route ('backend.supports-users.index') }}" class="btn btn-secondary me-1 mb-1">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
