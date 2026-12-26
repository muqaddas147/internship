<x-layout>
    <section class="hero">
        <h1>Contact Us</h1>
        <p>We would love to meet you.</p>
        <a class="button" href="{{ route('home') }}">Back to Home</a>
        <a class="button" href="{{ route('about') }}">About Us</a>
    </section>

    <section class="cards">
        <div class="card">
            <h3>Visit</h3>
            <p>Computer lab, after classes.</p>
        </div>
        <div class="card">
            <h3>Join</h3>
            <p>Talk to any club member to become part of the club.</p>
        </div>
        <div class="card">
            <h3>Ask</h3>
            <p>Bring your coding questions and we will solve them together.</p>
        </div>
    </section>
</x-layout>