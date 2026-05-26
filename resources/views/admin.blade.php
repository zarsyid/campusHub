<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin - CampusHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="css/admin.css">
  <link rel="icon" type="image/png" href="LogoTkCH.png">
</head>

<body class="min-h-screen p-8">
  <!-- HEADER -->
  <div class="flex justify-between items-center mb-8">
    <div>
      <a href="/">
      <h1 class="text-3xl font-bold text-white">
       Lu Admin Campus Hub
      </h1>
      </a>
    </div>


    <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow-md transition">
    <a href="/create">
    + Create Tugas
    </a>
    </button>
    
  </div>

  <!-- SEARCH -->
  <div class="bg-white p-5 rounded-2xl shadow-sm mb-6">
    <input
      type="text"
      id="searchInput"
      placeholder="Cari judul tugas atau mata kuliah..."
      class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
    />

  </div>

  <!-- TABLE -->
  <div class="bag-tabel rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <!-- TABLE HEAD -->
        <thead class="kepala-tabel">
          <tr>
            <th class="px-6 py-4">No</th>
            <th class="px-6 py-4">Judul Tugas</th>
            <th class="px-6 py-4">Mata Kuliah</th>
            <th class="px-6 py-4">Deadline</th>
            <th class="px-6 py-4">Link Tugas</th>
            <th class="px-6 py-4">File</th>
            <th class="px-6 py-4 text-center">Action</th>
          </tr>
        </thead>

        <!-- TABLE BODY -->
       <tbody id="tableBody" class="divide-y divide-gray-200">

            @foreach($tasks as $task)

            <tr class="hover:bg-gray-50 transition">

                <td class="px-6 py-4">
                    {{ $loop->iteration }}
                </td>

                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $task->judul_tugas }}
                </td>

                <td class="px-6 py-4">
                    {{ $task->mata_kuliah }}
                </td>

                <td class="px-6 py-4">
                    {{ $task->tanggal_deadline }}
                </td>

                <td class="px-6 py-4">
                    <a
                        href="{{ $task->link_tugas }}"
                        target="_blank"
                        class="text-blue-600 hover:underline"
                    >
                        Lihat Link
                    </a>
                </td>

                <td class="px-6 py-4">
                    <a
                        href="{{ $task->link_pengumpulan }}"
                        target="_blank"
                        class="text-blue-600 hover:underline"
                    >
                        Upload Tugas
                    </a>
                </td>

                <td class="px-6 py-4">
                    <div class="flex justify-center gap-3">

                        <a href="/edit/{{ $task->id }}">
                            <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg">
                                Edit
                            </button>
                        </a>

                        <form action="/delete/{{ $task->id }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg"
                            >
                                Delete
                            </button>
                        </form>

                    </div>
                </td>

            </tr>

            @endforeach

        </tbody>

      </table>
    </div>
  </div>

  <script>
    const searchInput = document.getElementById("searchInput");
    const tableBody = document.getElementById("tableBody");
    const rows = tableBody.getElementsByTagName("tr");

    searchInput.addEventListener("keyup", function () {

      const keyword = searchInput.value.toLowerCase();

      for (let i = 0; i < rows.length; i++) {

        const rowText = rows[i].textContent.toLowerCase();

        if (rowText.includes(keyword)) {
          rows[i].style.display = "";
        } else {
          rows[i].style.display = "none";
        }
      }
    });
  </script>

</body>
</html>