    <!DOCTYPE html>
    <html>

    <head>
        <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    </head>

    <body>
        <div class="flex justify-center  items-center h-screen">
            <div class="card w-64 bg-base-100 shadow-xl">
                <div class="card-body space-y-2">
                    <h3 class="card-title justify-center">SchoolCare</h3>
                    <form method="POST" action="/login" class="bg bg-center space-y-4">
                        @csrf
                        <select name="role" id="role" class="select select-primary " required>
                            <option value="" disabled selected>~ login Sebagai ~</option>
                            <option value="admin">Admin</option>
                            <option value="siswa">Siswa</option>
                        </select>
                        <input type="text" name="login" placeholder="Username / NIS" class="input input-primary "
                            required>
                        <input type="password" name="password" placeholder="Password/NIS" class="input input-primary">
                        <div class="dropdown">
                        </div>

                        <button type="submit" class="btn btn-primary `">Login</button>
                    </form>
                    @if (session('error'))
                        <p style="color:red">{{ session('error') }}</p>
                    @endif
                </div>
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </body>

    </html>
