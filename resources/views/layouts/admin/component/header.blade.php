<nav class="navbar bg-base-300 px-4">
    <div class="flex-none lg:hidden">
        <label for="drawer" class="btn btn-square btn-ghost">
            ☰
        </label>
    </div>
    <div class="flex-1 font-bold text-lg">
        SchoolCare
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
    <div class="flex-none">
        <button class="btn btn-primary">Logout</button>
    </div>
    </form>

</nav>
