@extends ('frontend.layouts.app')

@section ('title', 'Smart Yet Safe')

@section('content')
    <div class="kid-1">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="content-part-1">
                        <h1>Small Hands. Big Screens. Bigger Impact.</h1>
                        <p>Discover why early exposure to smartphones can harm young minds — and how you can help.</p>
                    </div>
                    <div class="cta-button-part-1">
                        <a href="{{ route ('frontend.parental-guide.index') }}" type="button" class="btn btn-outline-dark">Parental Guide</a>
                        <a href="{{ route ('frontend.contact-resources.index') }}"  type="button" class="btn btn-outline-dark">Join The Campaign</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="kid-sad-2">
        <div class="container">
            <div class="row">
                <div class="col text-end">
                    <div class="content-part-2">
                        <h1>We Can't Ignore This Anymore</h1>
                        <p>In the digital era, children under the age of 10 are increasingly exposed to smartphone
                            screens earlier than ever before. Unfortunately, excessive use can significantly affect
                            their mental, social, and physical development.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="kids-happy-3">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="content-part-3-l">
                        <h1>Our Campaign</h1>
                        <p>Mobilizing Hearts. Protecting Minds.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="content-part-3-r">
                        <ol>
                            <li>#OfflineIsOkay</li>
                            <p>A social campaign inviting parents and children to take part in the challenge '1 Day
                                Without Gadgets' every week, to rebuild face-to-face interaction habits and outdoor
                                activities.</p>
                            <li>Screen-Free Sunday</li>
                            <p> A monthly community movement to invite families to enjoy screen-free Sundays — with
                                activities supported by schools, parks, or community centers.</p>
                            <li>Digital Literacy for Parents</li>
                            <p>Webinar sessions and free e-books to equip parents with knowledge about technology,
                                algorithms, and how to set healthy digital boundaries at home.</p>
                            <li>Art From Young Eyes</li>
                            <p>National art competition for children aged 6-10 years with the theme 'How I Feel About My
                                Screen', as a way to creatively listen to children's voices.</p>
                            <li>Safe Tech Pledge</li>
                            <p>A digital petition initiative where parents and teachers commit to creating a healthy and
                                aware digital environment for children under the age of 10.</p>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection