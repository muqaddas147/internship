<x-layout>
    <section class="hero">
        <h1>About Us</h1>
        <p>Students who learn, build and grow together.</p>
        <a class="button" href="{{ route('home') }}">Back to Home</a>
        <a class="button" href="{{ route('contact') }}">Contact Us</a>
    </section>

    <section class="cards">
        <div class="card">
            <h3>Who We Are</h3>
            <p>A campus club for students who are interested in coding.</p>
        </div>
        <div class="card">
            <h3>Our Goal</h3>
            <p>To help beginners gain confidence through practice.</p>
        </div>
        <div class="card">
            <h3>What We Do</h3>
            <p>Study sessions, small projects and friendly discussions.</p>
        </div>
    </section>
</x-layout>