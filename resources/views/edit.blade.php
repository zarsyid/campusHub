<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - TeKom49.03</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
    <link rel="icon" type="image/png" href="LogoTkCH.png">
</head>

<body class="min-h-screen bg-gradient-to-br from-[#0f1d47] via-[#1c4296] to-[#2563eb] flex items-center justify-center p-4 font-sans relative">

    <!-- HEADER -->
    <header class="absolute top-0 left-0 w-full p-5 md:p-8 flex items-center gap-3">

        <div class="bg-white p-2 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-[#1c4296]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3L1 9L5 11.18V17.18L12 21L19 17.18V11.18L21 10.09V17H23V9L12 3ZM18.82 9L12 12.72L5.18 9L12 5.28L18.82 9Z"/>
            </svg>
        </div>

        <div>
            <a href="/admin">
                <h1 class="text-white font-bold text-lg md:text-xl leading-tight">
                    TeKom49.03
                </h1>

                <p class="text-white/80 text-xs md:text-sm font-light">
                    Informasi Tugas Kelas
                </p>
            </a>
        </div>

    </header>

    <!-- CARD -->
    <main class="w-full max-w-lg bg-[#f8fafc]/95 p-4 md:p-8 rounded-2xl shadow-2xl mt-20 md:mt-0">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">

            <h2 class="text-center font-extrabold text-xl md:text-2xl mb-8 text-gray-900 tracking-wide">
                Edit Tugas
            </h2>

            <form
                action="/update/{{ $task->id }}"
                method="POST"
                class="space-y-4"
            >

                @csrf
                @method('PUT')

                <!-- JUDUL -->
                <div>
                    <input
                        type="text"
                        name="judul_tugas"
                        value="{{ $task->judul_tugas }}"
                        placeholder="Judul Tugas"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-100 rounded-lg px-4 py-3.5 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- DESKRIPSI -->
                <div>
                    <input
                        type="text"
                        name="deskripsi_tugas"
                        value="{{ $task->deskripsi_tugas }}"
                        placeholder="Deskripsi Tugas"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-100 rounded-lg px-4 py-3.5 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- MATA KULIAH -->
                <div>
                    <select
                        name="mata_kuliah"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-100 rounded-lg px-4 py-3.5 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all cursor-pointer"
                    >
                        <option value="" disabled selected>
                            Mata Kuliah
                        </option>

                        <option value="MATDIS">
                            MATDIS
                        </option>

                        <option value="ALPRO">
                            ALPRO
                        </option>

                        <option value="KALKULUS II">
                            KALKULUS II
                        </option>

                        <option value="JARKOMDAT">
                            JARKOMDAT
                        </option>

                        <option value="FISIKA II">
                            FISIKA II
                        </option>
                    </select>
                </div>

                <!-- DEADLINE -->
                <div>
                    <input
                        type="date"
                        name="tanggal_deadline"
                        value="{{ $task->tanggal_deadline }}"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-100 rounded-lg px-4 py-3.5 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- LINK TUGAS -->
                <div>
                    <input
                        type="url"
                        name="link_tugas"
                        value="{{ $task->link_tugas }}"
                        placeholder="Link Tugas"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-100 rounded-lg px-4 py-3.5 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- LINK PENGUMPULAN -->
                <div>
                    <input
                        type="url"
                        name="link_pengumpulan"
                        value="{{ $task->link_pengumpulan }}"
                        placeholder="Link Upload"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-100 rounded-lg px-4 py-3.5 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <!-- BUTTON -->
                <div class="pt-6 text-center">
                    <button
                        type="submit"
                        class="bg-[#3b82f6] hover:bg-[#2563eb] text-white font-semibold py-2.5 px-10 rounded-md transition duration-200 shadow-md hover:shadow-lg"
                    >
                        Update
                    </button>
                </div>

            </form>

        </div>
    </main>

</body>
</html>