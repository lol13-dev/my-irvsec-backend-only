@extends ('frontend.layouts.app')

@section('title', 'Contact & Resources')

@section('content')

    <div class="contact-resources-section-part-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1>We’re Here to Support You</h1>
                    <h5>Got questions, ideas, or need help navigating the issue? Reach <br> out to our team — we’re
                        listening.</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="contact-resources-section-part-2">
        <div class="container">
            <div class="contact-form">
                <div class="row">
                    <div class="col-lg-5">
                        <form action="{{ route('frontend.contact-resources.submit') }}" method="POST"
                            class="first-and-last-name row">
                            @csrf
                            <div class="col">
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                    placeholder="First name" aria-label="First name" name="first_name"
                                    value="{{ old('first_name') }}">
                                @error('first_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col">
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                    placeholder="Last name" aria-label="Last name" name="last_name"
                                    value="{{ old('last_name') }}">
                                @error('last_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="email-form mt-3">
                                <div class="col">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="exampleFormControlInput1" placeholder="Email Address" name="email"
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mt-3">
                                <textarea name="comments" class="form-control @error('comments') is-invalid @enderror" placeholder="Comments"
                                    rows="4">{{ old('comments') }}</textarea>
                                @error('comments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-button mt-3">
                                <button type="submit" class="btn btn-outline-secondary">Submit</button>
                            </div>
                        </form>
                    </div>
                    <div class="col">
                        <div class="call-supports text-start">
                            <h5>Alternative contact:</h5>
                            <p>📧 Email: support@irvawareness.org</p>
                            <p>📞 Phone: +1-800-IRV-HELP</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="contact-resources-section-part-3">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="contact-resources-descriptions">
                        <h2>Equip Yourself with the Right Knowledge.</h2>
                    </div>
                </div>
                <div class="col">
                    <div class="contact-resources-lists">
                        <ol>
                            <li><a href="#">Parent’s Guide PDF</a></li>
                            <p>A comprehensive digital guide on managing screen time</p>
                            <li><a href="#">Conversation Starters</a></li>
                            <p>Tips on how to talk to your child about screen use</p>
                            <li><a href="#">Printable Screen Time Tracker</a></li>
                            <p>A comprehensive digital guide on managing screen time</p>
                            <li><a href="#">Educational Slides</a></li>
                            <p>Perfect for teachers or community speakers</p>
                            <li><a href="#">Recommended Apps</a></li>
                            <p>Perfect for teachers or community speakers</p>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="final-contact-resources-section">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h2>Awareness is the first step to protection. Let’s build a safer digital world for our children.</h2>
                </div>
            </div>
        </div>
    </div>

@endsection
