@extends('frontend.layouts.app')

@section('title', 'Contact & Resources, Successfully')

@section('content')

    <div class="support-sent">
        <div class="container">
            <div class="row">
                <div class="col text-center">
                    <div class="description-sent">
                        <h1>Your support has been successfully submitted.</h1>
                        <h1>Thank you for contributing to this campaign.</h1>
                    </div>
                    <div class="description-sent-button mt-4">
                        <div class="col">
                            <a class="btn btn-outline-dark" href="{{ route ('frontend.index') }}" role="button">Back to Home Page</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection