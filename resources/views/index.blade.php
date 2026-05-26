<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TeKom49.03 - Tugas</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="icon" type="image/png" href="LogoTkCH.png">
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .card-shadow { box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.05); }
    .btn-primary { background: linear-gradient(135deg, #2563eb, #1d4ed8); transition: all 0.2s ease; }
    .btn-primary:hover { background: linear-gradient(135deg, #1d4ed8, #1e40af); transform: translateY(-1px); }
    body { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); background-attachment: fixed; }
    .scrollable::-webkit-scrollbar { width: 4px; }
    .scrollable::-webkit-scrollbar-track { background: #e2e8f0; border-radius: 10px; }
    .scrollable::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 10px; }
    .task-item { transition: all 0.2s ease; cursor: pointer; }
    .task-item:hover { transform: translateX(2px); }

    .task-item.active {
      border-left: 4px solid #2563eb;
      background: #eff6ff;
    }
    
    /* Mobile: sembunyikan detail panel, tampilkan accordion */
    @media (max-width: 1023px) {
      .desktop-detail-panel { display: none; }
      .mobile-accordion { display: block; }
    }
    
    /* Desktop: sembunyikan accordion, tampilkan panel detail */
    @media (min-width: 1024px) {
      .mobile-accordion { display: none; }
      .desktop-detail-panel { display: flex; }
    }
  </style>
</head>
<body class="p-3 md:p-6 flex items-start justify-center min-h-screen">

<div class="w-full max-w-[1200px]">

  <!------Header----->
  <header class="flex flex-col md:flex-row md:items-center justify-between mb-4 md:mb-6 px-1 gap-4">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-white text-blue-700 flex items-center justify-center shadow-lg">
        <svg class="w-6 h-6 md:w-7 md:h-7" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
        </svg>
      </div>
      <div>
        <h1 class="text-white font-bold text-lg md:text-2xl">TeKom49.03</h1>
        <p class="text-blue-100 text-xs md:text-sm font-medium">Informasi Tugas Kelas</p>
      </div>
    </div>
    <div class="relative w-full md:w-auto">
      <input type="text" id="searchInput" placeholder="Cari tugas, mata kuliah..." 
        class="w-full md:w-80 pl-4 pr-10 py-2.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-blue-100 text-sm focus:outline-none focus:ring-2 focus:ring-white/40" />
      <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-blue-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
      </svg>
    </div>
  </header>

  <div class="bg-[#f8fafc] rounded-2xl md:rounded-3xl p-3 md:p-6 card-shadow">

    <!------Statistics----->
    <div class="grid grid-cols-2 gap-2 md:gap-4 mb-4 md:mb-6">
      <div class="bg-white rounded-xl md:rounded-2xl p-3 md:p-5 card-shadow">
        <p class="text-gray-500 text-[10px] md:text-sm font-semibold">Total Tugas</p>
        <p class="text-gray-800 text-2xl md:text-4xl font-extrabold" id="totalTasks">0</p>
      </div>
      <div class="bg-white rounded-xl md:rounded-2xl p-3 md:p-5 card-shadow">
        <p class="text-gray-500 text-[10px] md:text-sm font-semibold">Deadline Minggu Ini</p>
        <p class="text-gray-800 text-2xl md:text-4xl font-extrabold" id="deadlineWeek">0</p>
      </div>
    </div>

    <!------Main Layout: Sidebar Kiri + Detail Kanan (Desktop)----->
    <div class="flex flex-col lg:flex-row gap-4 md:gap-6">
      
      <!------SIDEBAR KIRI: Daftar Tugas----->
      <div class="w-full lg:w-[450px] flex-shrink-0">
        
        <!------Filter----->
        <div class="relative mb-4">
          <select id="courseFilter" class="w-full border border-gray-200 rounded-xl py-2.5 pl-3 pr-8 text-sm text-gray-700 font-semibold bg-white shadow-sm">
            <option value="all">Semua Mata Kuliah</option>
            @php $uniqueCourses = $tasks->pluck('mata_kuliah')->unique(); @endphp
            @foreach($uniqueCourses as $matkul)
              <option value="{{ $matkul }}">{{ $matkul }}</option>
            @endforeach
          </select>
        </div>

        <!------Task List (Scrollable)----->
        <div id="taskListContainer" class="scrollable lg:overflow-y-auto flex flex-col gap-3 lg:pr-2 lg:max-h-[600px]">
          @foreach($tasks as $index => $task)
          <div class="task-item bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm" data-task-id="{{ $index }}" data-task='@json($task)'>
            <!------Header Tugas (selalu terlihat)----->
            <div class="task-header p-3 md:p-4 flex items-center justify-between">
              <div class="flex items-center gap-3 flex-1">
                <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/>
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-gray-900 font-bold text-sm truncate">{{ $task->judul_tugas }}</p>
                  <p class="text-gray-500 text-xs mt-0.5">{{ $task->mata_kuliah }}</p>
                </div>
              </div>
              <div class="hidden lg:block">
                <span class="text-xs font-bold bg-green-200 px-2 py-0.5 rounded-md">{{ \Carbon\Carbon::parse($task->deadline)->format('d/m/Y') }}</span>
              </div>
              <svg class="lg:hidden w-5 h-5 text-gray-400 ml-2 transition-transform duration-200 arrow-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
              </svg>
            </div>

            <!------MOBILE ACCORDION: Detail tugas yang muncul saat dipencet (HANYA di HP)----->
            <div class="mobile-accordion hidden border-t border-gray-100 bg-white p-4">
              <div class="flex items-center gap-2 text-gray-800 font-bold mb-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>{{ \Carbon\Carbon::parse($task->deadline)->format('d/m/Y') }}</span>
                <span class="ml-auto text-sm">-</span>
              </div>
              
              <div class="text-sm text-gray-600 mb-4">
                <p>{{ $task->deskripsi_tugas }}</p>
              </div>

              <div class="mb-4">
                <p class="text-xs font-semibold text-gray-500 flex items-center gap-1 mb-1">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                  </svg>
                  File Tugas
                </p>
                <a href="{{ $task->link_tugas }}" target="_blank" class="text-sm text-blue-600 hover:underline break-all">{{ $task->link_tugas }}</a>
              </div>

              <div class="mb-4">
                <p class="text-xs font-semibold text-gray-500 mb-1">Dosen Pengampu</p>
                <p class="text-gray-900 font-medium">Ibu Lisa Alinia, S.T, S.Kom</p>
              </div>

              <button class="btn-primary w-full py-2.5 rounded-xl text-white text-sm font-semibold">
                <a href="{{ $task->link_pengumpulan }}" target="_blank">Buka Link Pengumpulan</a>
              </button>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!------DESKTOP DETAIL PANEL: Kotak besar sebelah kanan (HANYA di Desktop)----->
      <div class="desktop-detail-panel flex-1 bg-white rounded-3xl border border-gray-100 p-8 card-shadow min-h-[500px]">
        <div id="desktopDetailContent">
          <div class="flex items-center justify-center h-full text-gray-400">
            Klik tugas di sebelah kiri untuk melihat detail
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  // ========== DATA DARI SERVER ==========
  const tasksData = @json($tasks);
  
  // ========== FUNGSI SORTING OTOMATIS (DEADLINE TERDEKAT) ==========
  function sortByDeadline(tasks) {
    return [...tasks].sort((a, b) => {
      const dateA = new Date(a.tanggal_deadline);
      const dateB = new Date(b.tanggal_deadline);
      return dateA - dateB; // Ganti jadi dateB - dateA kalau mau terbalik
    });
  }
  
  // ========== MAPPING DOSEN PER MATA KULIAH ==========
  const dosenMap = {
    'KALKULUS II': 'Alfiatri Arif Susilo',
    'ALPRO': 'Astri Novianty',
    'JARKOMDAT': 'Budhi Irawan',
    'MATDIS': 'Ashri Dinimaharawati',
    'FISIKA II': 'Reza Rendian Septiawan',
    'default': 'unknown'
  };
  
  function getDosenByMatkul(mataKuliah) {
    return dosenMap[mataKuliah] || dosenMap['default'];
  }
  
  // ========== FUNGSI FORMAT TANGGAL ==========
  function formatTanggal(tanggal) {
    if (!tanggal) return 'Tidak ada tanggal';
    
    let tgl = new Date(tanggal);
    
    if (isNaN(tgl.getTime())) {
      let bagian = tanggal.split(/[-/]/);
      if (bagian.length >= 3) {
        if (bagian[0].length === 4) {
          tgl = new Date(bagian[0], bagian[1] - 1, bagian[2]);
        } else {
          tgl = new Date(bagian[2], bagian[1] - 1, bagian[0]);
        }
      }
    }
    
    if (isNaN(tgl.getTime())) return tanggal;
    
    return tgl.getDate().toString().padStart(2,'0') + '/' + 
           (tgl.getMonth()+1).toString().padStart(2,'0') + '/' + 
           tgl.getFullYear();
  }
  
  // ========== AMBIL ELEMENT ==========
  const taskListContainer = document.getElementById('taskListContainer');
  const desktopDetailContent = document.getElementById('desktopDetailContent');
  const courseFilter = document.getElementById('courseFilter');
  const searchInput = document.getElementById('searchInput');
  const totalTasksSpan = document.getElementById('totalTasks');
  const deadlineWeekSpan = document.getElementById('deadlineWeek');
  const completedTasksSpan = document.getElementById('completedTasks');
  
  let currentActiveTaskId = null;
  
  // ========== UPDATE STATISTIK ==========
  function updateStats(tasks) {
    totalTasksSpan.textContent = tasks.length;
    const today = new Date();
    const endOfWeek = new Date(today);
    endOfWeek.setDate(today.getDate() + (7 - today.getDay()));
    let deadlineWeekCount = tasks.filter(t => new Date(t.tanggal_deadline) <= endOfWeek).length;
    deadlineWeekSpan.textContent = deadlineWeekCount;
    if (completedTasksSpan) {
      completedTasksSpan.textContent = Math.floor(tasks.length * 0.6);
    }
  }
  
  // ========== ESCAPE HTML ==========
  function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
      if (m === '&') return '&amp;';
      if (m === '<') return '&lt;';
      if (m === '>') return '&gt;';
      return m;
    });
  }
  
  // ========== RENDER DETAIL DESKTOP ==========
  function renderDesktopDetail(task) {
    if (!task) {
      desktopDetailContent.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400">Klik tugas di sebelah kiri</div>';
      return;
    }
    
    const formattedDeadline = formatTanggal(task.tanggal_deadline);
    const namaDosen = getDosenByMatkul(task.mata_kuliah);
    
    desktopDetailContent.innerHTML = `
      <div>
        <div class="flex items-start justify-between border-b border-gray-100 pb-6 mb-6">
          <div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-2">${escapeHtml(task.judul_tugas)}</h2>
            <p class="text-gray-500 font-medium">${escapeHtml(task.deskripsi_tugas)}</p>
          </div>
          <span class="text-xs font-bold text-red-500 bg-red-50 border border-red-100 px-3 py-1.5 rounded-full whitespace-nowrap">
            ${formattedDeadline}
          </span>
        </div>
        
        <div class="grid grid-cols-2 gap-8 mb-8">
          <div class="space-y-6">
            <div>
              <p class="text-xs font-semibold text-gray-400 mb-0.5">Deadline</p>
              <p class="text-sm font-bold">Cek LMS Untuk Lebih Pastinya</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-400 mb-0.5">Mata Kuliah</p>
              <p class="text-gray-900 font-bold">${escapeHtml(task.mata_kuliah)}</p>
            </div>
            <div>
              <p class="text-xs font-semibold text-gray-400 mb-0.5">Dosen Pengampu</p>
              <p class="text-gray-900 font-bold">${escapeHtml(namaDosen)}</p>
            </div>
          </div>
          <div>
            <p class="text-xs font-semibold text-gray-500 mb-1">File Tugas</p>
            <a href="${escapeHtml(task.link_tugas)}" target="_blank" class="text-sm text-blue-600 hover:underline break-all">
              ${escapeHtml(task.link_tugas)}
            </a>
          </div>
        </div>
        
        <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4 flex gap-3 mb-8">
          <div class="w-6 h-6 rounded-full bg-blue-500 text-white flex items-center justify-center flex-shrink-0 font-bold text-sm">!</div>
          <div>
            <p class="text-sm font-bold text-gray-900 mb-0.5">Catatan</p>
            <p class="text-sm text-gray-600">-</p>
          </div>
        </div>
        
        <a href="${escapeHtml(task.link_pengumpulan)}" target="_blank" class="btn-primary w-full flex items-center justify-center gap-2 py-3.5 rounded-xl text-white text-sm font-bold">
          Buka Link Pengumpulan
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
          </svg>
        </a>
      </div>
    `;
  }
  
  // ========== RENDER DAFTAR TUGAS ==========
  function filterAndRender() {
    const selectedCourse = courseFilter.value;
    const searchTerm = searchInput.value.toLowerCase();
    
    let filteredTasks = tasksData.filter(task => {
      const matchCourse = selectedCourse === 'all' || task.mata_kuliah === selectedCourse;
      const matchSearch = task.judul_tugas.toLowerCase().includes(searchTerm) || 
                          task.mata_kuliah.toLowerCase().includes(searchTerm);
      return matchCourse && matchSearch;
    });
    
    // ========== URUTKAN OTOMATIS BERDASARKAN DEADLINE TERDEKAT ==========
    filteredTasks = sortByDeadline(filteredTasks);
    
    taskListContainer.innerHTML = '';
    if (filteredTasks.length === 0) {
      taskListContainer.innerHTML = '<div class="text-center text-gray-500 py-8">Tidak ada tugas</div>';
      desktopDetailContent.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400">Tidak ada tugas</div>';
      updateStats([]);
      return;
    }
    
    filteredTasks.forEach((task, idx) => {
      const taskDiv = document.createElement('div');
      taskDiv.className = 'task-item bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm';
      taskDiv.setAttribute('data-task-id', idx);
      taskDiv.setAttribute('data-task', JSON.stringify(task));
      
      const formattedDeadline = formatTanggal(task.tanggal_deadline);
      const namaDosen = getDosenByMatkul(task.mata_kuliah);
      
      taskDiv.innerHTML = `
        <div class="task-header p-3 md:p-4 flex items-center justify-between">
          <div class="flex items-center gap-3 flex-1">
            <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/>
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-gray-900 font-bold text-sm truncate">${escapeHtml(task.judul_tugas)}</p>
              <p class="text-gray-500 text-xs mt-0.5">${escapeHtml(task.mata_kuliah)}</p>
            </div>
          </div>
          <div class="hidden lg:block">
            <span class="text-xs font-bold bg-green-200 px-2 py-0.5 rounded-md">${formattedDeadline}</span>
          </div>
          <svg class="lg:hidden w-5 h-5 text-gray-400 ml-2 transition-transform duration-200 arrow-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
          </svg>
        </div>
        <div class="mobile-accordion hidden border-t border-gray-100 bg-white p-4">
          <div class="flex items-center gap-2 text-gray-800 font-bold mb-3">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span>${formattedDeadline}</span>
            <span class="ml-auto text-sm">23:59 WIB</span>
          </div>
          <div class="text-sm text-gray-600 mb-4">${escapeHtml(task.deskripsi_tugas)}</div>
          <div class="mb-4">
            <p class="text-xs font-semibold text-gray-500 mb-1">File Tugas</p>
            <a href="${escapeHtml(task.link_tugas)}" target="_blank" class="text-sm text-blue-600 hover:underline break-all">${escapeHtml(task.link_tugas)}</a>
          </div>
          <div class="mb-4">
            <p class="text-xs font-semibold text-gray-500 mb-1">Dosen Pengampu</p>
            <p class="text-gray-900 font-medium">${escapeHtml(namaDosen)}</p>
          </div>
          <a href="${escapeHtml(task.link_pengumpulan)}" target="_blank" class="btn-primary w-full py-2.5 rounded-xl text-white text-sm font-semibold block text-center">
            Buka Link Pengumpulan
          </a>
        </div>
      `;
      
      taskListContainer.appendChild(taskDiv);
    });
    
    attachEventListeners();
    updateStats(filteredTasks);
    
    if (filteredTasks.length > 0) {
      const firstTask = filteredTasks[0];
      renderDesktopDetail(firstTask);
      const firstTaskElement = taskListContainer.querySelector('.task-item');
      if (firstTaskElement) {
        document.querySelectorAll('.task-item').forEach(el => el.classList.remove('active'));
        firstTaskElement.classList.add('active');
        currentActiveTaskId = firstTaskElement.getAttribute('data-task-id');
      }
    }
  }
  
  // ========== EVENT LISTENER UNTUK KLIK TUGAS ==========
  function attachEventListeners() {
    document.querySelectorAll('.task-item').forEach(item => {
      const header = item.querySelector('.task-header');
      const accordion = item.querySelector('.mobile-accordion');
      const arrow = item.querySelector('.arrow-icon');
      
      // Hapus listener lama biar ga dobel
      const newHeader = header.cloneNode(true);
      header.parentNode.replaceChild(newHeader, header);
      
      newHeader.addEventListener('click', (e) => {
        e.stopPropagation();
        
        if (window.innerWidth >= 1024) {
          const taskData = JSON.parse(item.getAttribute('data-task'));
          renderDesktopDetail(taskData);
          document.querySelectorAll('.task-item').forEach(el => el.classList.remove('active'));
          item.classList.add('active');
        } else {
          const mobileAccordion = item.querySelector('.mobile-accordion');
          const mobileArrow = item.querySelector('.arrow-icon');
          mobileAccordion.classList.toggle('hidden');
          if (mobileArrow) {
            mobileArrow.style.transform = mobileAccordion.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
          }
        }
      });
      
      // Update referensi
      item.querySelector('.task-header').removeAttribute('style');
    });
  }
  
  // ========== JALANKAN ==========
  courseFilter.addEventListener('change', filterAndRender);
  searchInput.addEventListener('input', filterAndRender);
  filterAndRender();
</script>

</body>
</html>