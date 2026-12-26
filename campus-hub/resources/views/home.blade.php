<x-layout>
    <section class="hero">
        <h1>Welcome to Campus Coding Club</h1>
        <p>{{ $tagline }}</p>
        <a class="button" href="{{ route('about') }}">About Us</a>
        <a class="button" href="{{ route('contact') }}">Join Us</a>
    </section>

    <section class="cards">
        <div class="card">
            <h3>Learn</h3>
            <p>Practise web development and programming with other students.</p>
        </div>
        <div class="card">
            <h3>Build</h3>
            <p>Turn your ideas into small, real projects.</p>
        </div>
        <div class="card">
            <h3>Share</h3>
            <p>Help each other and present what you have made.</p>
        </div>
    </section>
</x-layout>