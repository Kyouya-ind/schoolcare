<div class="drawer-side">
    <label for="drawer" class="drawer-overlay"></label>

    <aside class="w-64 bg-base-200 min-h-full">
        <ul class="menu p-4 gap-1">
            <li class="menu-title">Menu</li>

            <li>
                <a href="/admin/home">
                    Home
                </a>
            </li>

            <li>
                <details open>
                    <summary class="flex items-center gap-2">
                        User
                    </summary>
                    <ul>
                        <li>
                            <a href="{{ route('admin.user.admin.index') }}">
                                Admin
                            </a>
                        </li>
                        <li>
                             <a href=" {{ route('admin.user.siswa.index') }} "> 
                                Siswa
                            </a>
                        </li>
                    </ul>
                </details>
            </li>

            <li>
                <details>
                    <summary class="flex items-center gap-2">
                        Akademik
                    </summary>
                    <ul>
                        <li>
                            <a href="{{-- {{ route('admin.akademik.kelas.index') }} --}}">
                                Kelas
                            </a>
                        </li>
                        <li>
                            <a href=" {{-- {{ route('admin.akademik.jurusan.index') }} --}}">
                                Jurusan
                            </a>
                        </li>
                    </ul>
                </details>
            </li>


        </ul>
    </aside>
</div>
