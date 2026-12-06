{{-- Navigation (course: "Layout component" > navbar).
     @guest / @auth show parts of the menu depending on the login state.
     Links that point to '#' are features from Part 2 of the course (practice set, results, ...). --}}

{{-- only visible for guests --}}
@guest
    <flux:button.group id="auth-buttons">
        <flux:button icon="user" href="{{ route('login') }}">Inloggen</flux:button>
        <flux:button icon="user-plus" href="{{ route('register') }}">Registreren</flux:button>
    </flux:button.group>
@endguest

{{-- visible for everyone --}}
<flux:sidebar.nav variant="outline">
    <flux:sidebar.item icon="home" href="{{ route('home') }}">Home</flux:sidebar.item>
    <flux:sidebar.item icon="book-open" href="{{ route('words') }}">Woordenlijst</flux:sidebar.item>
    <flux:sidebar.item icon="envelope" href="{{ route('contact') }}">Contact</flux:sidebar.item>
</flux:sidebar.nav>

{{-- only visible for logged-in users --}}
@auth
    <flux:sidebar.nav variant="outline">
        <flux:sidebar.item icon="queue-list" href="#">Mijn oefenset</flux:sidebar.item>
        <flux:sidebar.item icon="chart-bar" href="#">Mijn resultaten</flux:sidebar.item>
    </flux:sidebar.nav>
    {{-- only visible for teachers (users.admin = true) --}}
    @if (auth()->user()->admin)
        <flux:separator variant="subtle"/>
        <flux:sidebar.group expandable heading="Leerkracht">
            <flux:sidebar.item href="{{ route('admin.capita') }}">Capita</flux:sidebar.item>
            <flux:sidebar.item href="{{ route('admin.words') }}">Woorden</flux:sidebar.item>
            <flux:sidebar.item href="{{ route('admin.users') }}">Gebruikers</flux:sidebar.item>
            <flux:sidebar.item href="#">Resultaten</flux:sidebar.item>
        </flux:sidebar.group>
    @endif
@endauth
