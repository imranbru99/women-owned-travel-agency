@extends('layouts.app')
@section('title', 'Contact Vellora')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (206) 555-4603, WhatsApp, or send a note — Seattle, WA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (206) 555-4603</p>
                <p><strong>Email:</strong> hello@vellora.example</p>
                <p><strong>Address:</strong> 1201 2nd Avenue, Suite 980, Seattle, WA 98101</p>
                <p><strong>Hours:</strong> Mon-Fri 8am-6pm · Saturday advisor desks 10am-1pm · Trip-week support by chat</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
